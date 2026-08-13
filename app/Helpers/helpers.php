<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('indian_number_format')) {
    function indian_number_format($num, $decimals = 2)
    {
        // Handle null / empty / zero
        if ($num === null || $num === '' || (float)$num == 0) {
            return '0';
        }

        // Remove commas if value is already formatted
        $num = str_replace(',', '', $num);

        // Force numeric
        $num = (float) $num;

        // Ensure decimal places
        $num = number_format($num, $decimals, '.', '');

        // Split integer & decimal parts
        $exploded = explode('.', $num);
        $intPart = $exploded[0];
        $decimalPart = isset($exploded[1]) ? '.' . $exploded[1] : '';

        // Indian number format
        $lastThree = substr($intPart, -3);
        $remaining = substr($intPart, 0, -3);

        if ($remaining !== '') {
            $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
            $intPart = $remaining . ',' . $lastThree;
        }

        return $intPart . $decimalPart;
    }
}

/**
 * Recursively collect user IDs from user_assigned (self + full downline).
 * Single source of truth for dashboard + reports hierarchy filtering.
 */
if (!function_exists('get_hierarchy_user_ids')) {
    function get_hierarchy_user_ids($userId, array &$visited = [])
    {
        $userId = (int) $userId;
        if ($userId <= 0 || in_array($userId, $visited, true)) {
            return [];
        }

        $visited[] = $userId;
        $ids = [$userId];

        $assigned = DB::table('user_assigned')->where('user', $userId)->value('assigned_user');
        if (!empty($assigned)) {
            $children = array_filter(array_map('intval', explode(',', $assigned)));
            foreach ($children as $childId) {
                $ids = array_merge($ids, get_hierarchy_user_ids($childId, $visited));
            }
        }

        return array_values(array_unique($ids));
    }
}

/**
 * Resolve hierarchy user IDs to users.name values.
 */
if (!function_exists('get_hierarchy_user_names')) {
    function get_hierarchy_user_names($userId)
    {
        $ids = get_hierarchy_user_ids($userId);
        if (empty($ids)) {
            return [];
        }

        return DB::table('users')
            ->whereIn('id', $ids)
            ->pluck('name')
            ->toArray();
    }
}

/**
 * Lowercased + trimmed names for SAP column matching (SlpName / SalesEmployee / etc).
 */
if (!function_exists('normalize_hierarchy_names')) {
    function normalize_hierarchy_names(array $names)
    {
        return array_values(array_unique(array_map(function ($name) {
            return strtolower(trim((string) $name));
        }, $names)));
    }
}
