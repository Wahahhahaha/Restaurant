<?php

namespace App\Imports;

use App\Models\Menu;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MenusImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Skip if required fields are missing
        if (!isset($row['menu_name']) || !isset($row['price'])) {
            return null;
        }

        // Try to find existing menu by ID if provided
        if (isset($row['menu_id']) && $row['menu_id']) {
            $menu = Menu::find($row['menu_id']);
            if ($menu) {
                $menu->update([
                    'categoryid' => $row['category_id'] ?? $menu->categoryid,
                    'menuname'   => $row['menu_name'],
                    'price'      => $row['price'],
                    'picture'    => $row['picture'] ?? $menu->picture,
                    'detail'     => $row['detail'] ?? $menu->detail,
                    'stock'      => $row['stock'] ?? $menu->stock,
                ]);
                return $menu;
            }
        }

        // Create new menu
        return new Menu([
            'categoryid' => $row['category_id'] ?? 0,
            'menuname'   => $row['menu_name'],
            'price'      => $row['price'],
            'picture'    => $row['picture'] ?? 'default.jpg',
            'detail'     => $row['detail'] ?? '',
            'stock'      => $row['stock'] ?? 0,
        ]);
    }
}
