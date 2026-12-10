<?php
if (!defined('ABSPATH')) { exit; }
function vlideas_b2b_money($text) {
    if (!is_string($text) || !preg_match('/^(0|[1-9][0-9]{0,7})(\\.[0-9]{1,2})?$/D', $text)) { throw new InvalidArgumentException('Use a positive decimal price with a dot, maximum two decimals. Zero is allowed.'); }
    $parts = explode('.', $text);
    $cents = (int)$parts[0]*100 + (int)str_pad($parts[1] ?? '', 2, '0');
    if ($cents > 1000000000) { throw new InvalidArgumentException('Price too large.'); }
    return $cents;
}
function vlideas_b2b_admin() {
    if (!current_user_can('manage_woocommerce')) { wp_die(esc_html__('Access denied.', 'vlideas-b2b-prices')); }
    echo '<div class="wrap vlideas-b2b"><h1>B2B Prices — Free</h1><p>One existing customer role. Fixed prices for exact product or variation SKUs. Prices use your catalog tax basis; retail prices are never overwritten. Only currencies with two decimals and integer quantities are supported. Users with multiple matching price roles keep retail prices.</p>';
    $config = get_option('vlideas_b2b_free', ['role'=>'', 'items'=>[]]);
    if (isset($_POST['vlideas_b2b_save'])) {
        check_admin_referer('vlideas_b2b_free');
        try {
            $role = sanitize_key(wp_unslash($_POST['role'] ?? ''));
            if (!isset(wp_roles()->roles[$role])) { throw new InvalidArgumentException('Choose an existing role. Assign customers through Users in WordPress.'); }
            $rows = preg_split('/\\r?\\n/', trim(wp_unslash($_POST['prices'] ?? '')));
            $items = [];
            foreach ($rows as $row) {
                if (trim($row) === '') { continue; }
                $cells = str_getcsv($row, ',', '"', '');
                if (count($cells) !== 2) { throw new InvalidArgumentException('Each row must be SKU,price.'); }
                $sku = trim($cells[0]);
                if ($sku === '') { throw new InvalidArgumentException('SKU must not be empty. No prices were saved.'); }
                $id = wc_get_product_id_by_sku($sku);
                if (!$id || isset($items[$id]) || !wc_get_product($id)->is_type(['simple','variation'])) { throw new InvalidArgumentException('Unknown, duplicate or unsupported SKU: '.$cells[0]); }
                $items[$id] = vlideas_b2b_money(trim($cells[1]));
            }
            $config = ['role'=>$role, 'items'=>$items];
            update_option('vlideas_b2b_free', $config, false);
            echo '<div class="notice notice-success"><p>Saved. The table replaces this role’s fixed prices; omitted SKUs return to retail.</p></div>';
        } catch (InvalidArgumentException $e) { echo '<div class="notice notice-error"><p>'.esc_html($e->getMessage()).'</p></div>'; }
    }
    echo '<form method="post">';
    wp_nonce_field('vlideas_b2b_free');
    echo '<p><label>Existing role <select name="role">';
    foreach (wp_roles()->roles as $key=>$role) { echo '<option value="'.esc_attr($key).'" '.selected($config['role'], $key, false).'>'.esc_html($role['name']).'</option>'; }
    echo '</select></label></p><p><label>One SKU,price per line (no header). Example: RED,12.00<br><textarea name="prices" rows="12" cols="65">';
    $text = [];
    foreach ($config['items'] as $id=>$price) { $p=wc_get_product($id); if ($p) { $text[]= '"'.str_replace('"','""',$p->get_sku()).'",'.number_format($price/100,2,'.',''); } }
    echo esc_textarea(implode("\n", $text)).'</textarea></label></p><p>Saving replaces the whole free table. An empty table clears it. No import is applied partially.</p>';
    submit_button('Save fixed prices', 'primary', 'vlideas_b2b_save');
    echo '</form><hr><h2>Pro is a separate add-on</h2><p>Multiple roles, quantity tiers, CSV differences, explicit blank handling and configuration snapshots. Planned price: 149 €/year per site plus applicable taxes, including renewals; twelve months of updates/support. The purchased version does not stop working without renewal. Pro is in preparation and is not available to purchase. Free remains fully usable without an account or subscription.</p><p><a href="'.esc_url('https://vlideas.com/listini-b2b/#prezzo').'" rel="noreferrer noopener">Pro details and planned price (external website)</a></p></div>';
}

/** Escaped, readable summaries for this plugin's own stored minor-unit prices. */
function vlideas_b2b_summary($item) {
    if ($item === null) { return 'Retail fallback'; }
    $parts = ['1+: '.number_format($item['base_cents']/100, 2, '.', '').' '.get_woocommerce_currency()];
    foreach ($item['tiers'] as $tier) { $parts[] = $tier['min'].'+: '.number_format($tier['unit_cents']/100, 2, '.', '').' '.get_woocommerce_currency(); }
    return implode(' · ', $parts);
}
function vlideas_b2b_item_label($id) {
    $p = wc_get_product($id);
    return $p ? $p->get_sku().' — '.$p->get_name().' (#'.$id.')' : 'Item #'.$id;
}
function vlideas_b2b_diff_table(array $differences) {
    if (!$differences) { echo '<p>No price changes in this file.</p>'; return; }
    echo '<div class="vlideas-b2b-table"><table class="widefat striped"><thead><tr><th>Role / exact item</th><th>Before · unit prices</th><th>After · unit prices</th></tr></thead><tbody>';
    foreach ($differences as $d) {
        echo '<tr><td><strong>'.esc_html($d['role']).'</strong><br>'.esc_html(vlideas_b2b_item_label($d['item_id'])).'</td><td>'.esc_html(vlideas_b2b_summary($d['before'])).'</td><td>'.esc_html(vlideas_b2b_summary($d['after'])).'</td></tr>';
    }
    echo '</tbody></table></div>';
}
function vlideas_b2b_config_table(array $lists) {
    $rows = [];
    foreach ($lists as $role=>$items) { foreach ($items as $id=>$item) { $rows[]=['role'=>$role,'item_id'=>$id,'before'=>null,'after'=>$item]; } }
    if (!$rows) { echo '<p>No Pro prices saved. Customers use the free table or retail prices.</p>'; return; }
    echo '<div class="vlideas-b2b-table"><table class="widefat striped"><thead><tr><th>Role / exact item</th><th>Saved unit prices</th></tr></thead><tbody>';
    foreach ($rows as $d) { echo '<tr><td><strong>'.esc_html($d['role']).'</strong><br>'.esc_html(vlideas_b2b_item_label($d['item_id'])).'</td><td>'.esc_html(vlideas_b2b_summary($d['after'])).'</td></tr>'; }
    echo '</tbody></table></div>';
}
