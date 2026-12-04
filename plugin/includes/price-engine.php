<?php
/** Deterministic unit-price selection. No WordPress state, network, tax or coupon side effects. */
final class VLideas_B2B_Price_Engine {
    private static function integer($value, $min, $max) {
        if (!is_int($value) || $value < $min || $value > $max) {
            throw new InvalidArgumentException('Out of range integer.');
        }
        return $value;
    }
    /** Amounts are integer minor units. Tiers are per product/variation, never inherited implicitly. */
    public static function quote($base_cents, $quantity, array $tiers) {
        self::integer($base_cents, 0, 1000000000);
        self::integer($quantity, 1, 1000000);
        $seen = array();
        foreach ($tiers as $tier) {
            if (!is_array($tier) || !array_key_exists('min', $tier) || !array_key_exists('unit_cents', $tier)) {
                throw new InvalidArgumentException('Incomplete tier.');
            }
            self::integer($tier['min'], 1, 1000000);
            self::integer($tier['unit_cents'], 0, 1000000000);
            if (isset($seen[$tier['min']])) {
                throw new InvalidArgumentException('Ambiguous threshold.');
            }
            $seen[$tier['min']] = true;
        }
        usort($tiers, static function ($a, $b) { return $a['min'] <=> $b['min']; });
        $unit = $base_cents;
        $applied = null;
        foreach ($tiers as $tier) {
            if ($quantity < $tier['min']) { break; }
            $unit = $tier['unit_cents'];
            $applied = $tier['min'];
        }
        return array('unit_cents' => $unit, 'line_cents' => $unit * $quantity, 'threshold' => $applied);
    }
    /** Select a single explicit list for a role and exact item ID; base-price fallback is visible. */
    public static function for_item(array $lists, $role, $item_id, $base_cents, $quantity) {
        if (!is_string($role) || $role === '' || !is_int($item_id) || $item_id < 1) {
            throw new InvalidArgumentException('Invalid role/item.');
        }
        self::integer($base_cents, 0, 1000000000);
        if (isset($lists[$role]) && !is_array($lists[$role])) {
            throw new InvalidArgumentException('Malformed role list.');
        }
        $list = isset($lists[$role][$item_id]) ? $lists[$role][$item_id] : null;
        if ($list !== null && (!is_array($list) || !array_key_exists('base_cents', $list) || !isset($list['tiers']) || !is_array($list['tiers']))) {
            throw new InvalidArgumentException('Malformed item list.');
        }
        $result = self::quote($list === null ? $base_cents : $list['base_cents'], $quantity, $list === null ? array() : $list['tiers']);
        $result['source'] = $list === null ? 'retail-fallback' : 'role-list';
        return $result;
    }
}
