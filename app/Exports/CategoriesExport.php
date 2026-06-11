<?php

namespace App\Exports;

use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoriesExport implements FromCollection, WithHeadings
{
    /**
     * @return Collection
     */
    public function collection()
    {
        return Category::withCount('products')
            ->select('id', 'name', 'status', 'created_at')
            ->get()
            ->map(function ($category) {

                return [
                    'id' => $category->id,
                    'name' => $category->getTranslation('name', app()->getLocale()),
                    'parent' => $category->parent_id ? 'Child' : 'Parent',
                    'status' => $category->format_status,
                    'products_count' => $category->products_count,
                    'created_at' => $category->created_at->format('Y-m-d'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            '#',
            'Name',
            'Type',
            'Status',
            'Products Count',
            'Created At',
        ];
    }
}
