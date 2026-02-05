<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class PromotionsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        // Group rows by promotion_name
        $grouped = [];
        foreach ($rows as $row) {
            $promoName = trim((string)($row['promotion_name'] ?? ''));
            $menuId    = $row['menu_id'] ?? null;
            $price     = $row['price'] ?? null;

            if ($promoName === '' || !$menuId || $price === null) {
                continue;
            }

            $grouped[$promoName][] = [
                'menu_id'    => (int)$menuId,
                'menu_name'  => $row['menu_name'] ?? null,
                'price'      => is_numeric($price) ? (int)$price : 0,
                'start_time' => $row['start_time'] ?? null,
                'end_time'   => $row['end_time'] ?? null,
            ];
        }

        foreach ($grouped as $promotionName => $items) {
            // Determine start/end time from the first row
            $startTime = $items[0]['start_time'] ?? null;
            $endTime   = $items[0]['end_time'] ?? null;

            // Remove existing promotion rows for this name
            DB::table('promotion')
                ->where('promotionname', $promotionName)
                ->delete();

            // Insert items
            foreach ($items as $it) {
                DB::table('promotion')->insert([
                    'promotionname' => $promotionName,
                    'menuid'        => $it['menu_id'],
                    'prices'        => $it['price'],
                    'start_time'    => $startTime,
                    'end_time'      => $endTime,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}
