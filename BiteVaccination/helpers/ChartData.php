<?php
/**
 * Build consistent monthly chart labels and series for dashboards.
 */
class ChartData {
    public static function lastMonths($count = 12) {
        $periods = [];
        for ($i = $count - 1; $i >= 0; $i--) {
            $periods[] = date('Y-m', strtotime("-{$i} months"));
        }
        return $periods;
    }

    public static function labelsFromPeriods(array $periods) {
        return array_map(function ($period) {
            return date('M', strtotime($period . '-01'));
        }, $periods);
    }

    public static function seriesFromRows(array $rows, array $periods, $valueKey = 'total') {
        $map = [];
        foreach ($rows as $row) {
            $key = $row['period'] ?? '';
            $map[$key] = (int) ($row[$valueKey] ?? 0);
        }
        $values = [];
        foreach ($periods as $period) {
            $values[] = $map[$period] ?? 0;
        }
        return $values;
    }
}
