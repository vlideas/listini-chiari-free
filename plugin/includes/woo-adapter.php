<?php
if (!defined('ABSPATH')) { exit; }
final class VLideas_B2B_Woo {
    private static $cart_products;
    public static function boot() {
        add_filter('woocommerce_product_get_price', [__CLASS__, 'catalog'], 99, 2);
        add_filter('woocommerce_product_variation_get_price', [__CLASS__, 'catalog'], 99, 2);
        add_filter('woocommerce_variation_prices_price', [__CLASS__, 'variation'], 99, 3);
        add_filter('woocommerce_get_variation_prices_hash', [__CLASS__, 'cache_hash'], 99, 3);
        add_action('woocommerce_before_calculate_totals', [__CLASS__, 'cart'], 99);
        add_filter('woocommerce_get_item_data', [__CLASS__, 'item_data'], 10, 2);
        add_action('woocommerce_checkout_create_order_line_item', [__CLASS__, 'order_line'], 10, 4);
    }
    public static function lists() {
        $free = get_option('vlideas_b2b_free', []);
        $lists = [];
        if (!empty($free['role']) && isset($free['items'])) {
            $lists[$free['role']] = [];
            foreach ($free['items'] as $id => $price) {
                $lists[$free['role']][$id] = ['base_cents' => $price, 'tiers' => []];
            }
        }
        return apply_filters('vlideas_b2b_lists', $lists);
    }
    public static function role(array $lists, $user = null) {
        $user = $user ?: wp_get_current_user();
        $matches = array_values(array_intersect((array) $user->roles, array_keys($lists)));
        // No arbitrary role precedence: multi-role conflicts use unchanged retail.
        return count($matches) === 1 ? $matches[0] : null;
    }
    public static function quote($product, $quantity = 1, $user = null) {
        if (wc_get_price_decimals() !== 2 || !is_numeric($quantity) || (int)$quantity != $quantity || $quantity < 1 || $quantity > 1000000) { return null; }
        $lists = self::lists();
        $role = self::role($lists, $user);
        if (!$role || !isset($lists[$role][$product->get_id()])) { return null; }
        $result = VLideas_B2B_Price_Engine::for_item($lists, $role, $product->get_id(), 0, (int) $quantity);
        $result['role'] = $role;
        $result['item_id'] = $product->get_id();
        return $result;
    }
    public static function catalog($price, $product) {
        if (self::$cart_products && self::$cart_products->contains($product)) { return $price; }
        $q = self::quote($product);
        return $q ? number_format($q['unit_cents'] / 100, 2, '.', '') : $price;
    }
    public static function variation($price, $variation, $parent) { return self::catalog($price, $variation); }
    public static function cache_hash($hash, $product, $display) {
        $hash['vlideas_b2b'] = hash('sha256', wp_json_encode([wp_get_current_user()->roles, self::lists()]));
        return $hash;
    }
    public static function cart($cart) {
        if (is_admin() && !wp_doing_ajax()) { return; }
        $qty = [];
        foreach ($cart->get_cart() as $item) {
            $id = $item['variation_id'] ?: $item['product_id'];
            $qty[$id] = ($qty[$id] ?? 0) + $item['quantity'];
        }
        foreach ($cart->get_cart() as $key => $item) {
            $id = $item['variation_id'] ?: $item['product_id'];
            $fresh = wc_get_product($id);
            if (!$fresh) { continue; }
            $q = self::quote($fresh, $qty[$id]);
            // Recompute from persisted retail every pass; never compound prior cart prices.
            if (!self::$cart_products) { self::$cart_products = new SplObjectStorage(); }
            self::$cart_products->attach($item['data']);
            $item['data']->set_price($q ? number_format($q['unit_cents'] / 100, 2, '.', '') : $fresh->get_price('edit'));
            $cart->cart_contents[$key]['vlideas_b2b'] = $q;
        }
    }
    public static function explanation($q) {
        return sprintf('Role %s · item %d · threshold %s · unit %s (catalog tax basis)', $q['role'], $q['item_id'], $q['threshold'] === null ? 'base' : $q['threshold'], number_format($q['unit_cents']/100, 2, '.', ''));
    }
    public static function item_data($data, $item) {
        if (!empty($item['vlideas_b2b'])) { $data[] = ['key' => 'B2B price', 'value' => self::explanation($item['vlideas_b2b'])]; }
        return $data;
    }
    public static function order_line($line, $key, $values, $order) {
        if (!empty($values['vlideas_b2b'])) { $line->add_meta_data('B2B price', self::explanation($values['vlideas_b2b']), true); }
    }
}
