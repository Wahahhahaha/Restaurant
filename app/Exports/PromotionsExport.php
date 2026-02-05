<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PromotionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return DB::table('promotion')
            ->join('menu', 'promotion.menuid', '=', 'menu.menuid')
            ->whereNull('promotion.deleted_at')
            ->select(
                DB::raw('promotion.promotionname as promotion_name'),
                DB::raw('menu.menuid as menu_id'),
                DB::raw('menu.menuname as menu_name'),
                DB::raw('promotion.prices as price'),
                DB::raw('promotion.start_time as start_time'),
                DB::raw('promotion.end_time as end_time')
            )
            ->orderBy('promotion.promotionname')
            ->get();
    }

    public function headings(): array
    {
        return ['Promotion Name', 'Menu ID', 'Menu Name', 'Price', 'Start Time', 'End Time'];
    }
}
