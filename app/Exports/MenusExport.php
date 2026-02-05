<?php

namespace App\Exports;

use App\Models\Menu;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MenusExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Menu::select(
            'menuid', 
            'categoryid', 
            'menuname', 
            'price', 
            'picture', 
            'detail', 
            'stock', 
            'deleted_at', 
            'created_at', 
            'updated_at'
        )->get();
    }

    public function headings(): array
    {
        // Adjust based on actual columns, but taking all for now is safest for re-import
        return ['Menu ID', 'Category ID', 'Menu Name', 'Price', 'Picture', 'Detail', 'Stock', 'Deleted At', 'Created At', 'Updated At']; 
    }
}
