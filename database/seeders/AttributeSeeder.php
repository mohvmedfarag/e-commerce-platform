<?php

namespace Database\Seeders;

use App\Models\Attribute;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [

            [
                'name' => [
                    'en' => 'Color',
                    'ar' => 'اللون',
                ],
                'values' => [
                    ['en' => 'Black', 'ar' => 'أسود'],
                    ['en' => 'White', 'ar' => 'أبيض'],
                    ['en' => 'Blue', 'ar' => 'أزرق'],
                    ['en' => 'Red', 'ar' => 'أحمر'],
                    ['en' => 'Green', 'ar' => 'أخضر'],
                    ['en' => 'Gray', 'ar' => 'رمادي'],
                    ['en' => 'Silver', 'ar' => 'فضي'],
                    ['en' => 'Gold', 'ar' => 'ذهبي'],
                ],
            ],

            [
                'name' => [
                    'en' => 'Size',
                    'ar' => 'المقاس',
                ],
                'values' => [
                    ['en' => 'XS', 'ar' => 'XS'],
                    ['en' => 'S', 'ar' => 'S'],
                    ['en' => 'M', 'ar' => 'M'],
                    ['en' => 'L', 'ar' => 'L'],
                    ['en' => 'XL', 'ar' => 'XL'],
                    ['en' => 'XXL', 'ar' => 'XXL'],
                ],
            ],

            [
                'name' => [
                    'en' => 'Storage',
                    'ar' => 'سعة التخزين',
                ],
                'values' => [
                    ['en' => '64 GB', 'ar' => '64 جيجابايت'],
                    ['en' => '128 GB', 'ar' => '128 جيجابايت'],
                    ['en' => '256 GB', 'ar' => '256 جيجابايت'],
                    ['en' => '512 GB', 'ar' => '512 جيجابايت'],
                    ['en' => '1 TB', 'ar' => '1 تيرابايت'],
                ],
            ],

            [
                'name' => [
                    'en' => 'RAM',
                    'ar' => 'الذاكرة',
                ],
                'values' => [
                    ['en' => '4 GB', 'ar' => '4 جيجابايت'],
                    ['en' => '6 GB', 'ar' => '6 جيجابايت'],
                    ['en' => '8 GB', 'ar' => '8 جيجابايت'],
                    ['en' => '12 GB', 'ar' => '12 جيجابايت'],
                    ['en' => '16 GB', 'ar' => '16 جيجابايت'],
                ],
            ],

            [
                'name' => [
                    'en' => 'Material',
                    'ar' => 'الخامة',
                ],
                'values' => [
                    ['en' => 'Cotton', 'ar' => 'قطن'],
                    ['en' => 'Leather', 'ar' => 'جلد'],
                    ['en' => 'Polyester', 'ar' => 'بوليستر'],
                    ['en' => 'Wood', 'ar' => 'خشب'],
                    ['en' => 'Metal', 'ar' => 'معدن'],
                ],
            ],

            [
                'name' => [
                    'en' => 'Capacity',
                    'ar' => 'السعة',
                ],
                'values' => [
                    ['en' => '250 ml', 'ar' => '250 مل'],
                    ['en' => '500 ml', 'ar' => '500 مل'],
                    ['en' => '1 L', 'ar' => '1 لتر'],
                    ['en' => '2 L', 'ar' => '2 لتر'],
                ],
            ],

            [
                'name' => [
                    'en' => 'Weight',
                    'ar' => 'الوزن',
                ],
                'values' => [
                    ['en' => '250 g', 'ar' => '250 جم'],
                    ['en' => '500 g', 'ar' => '500 جم'],
                    ['en' => '1 kg', 'ar' => '1 كجم'],
                    ['en' => '2 kg', 'ar' => '2 كجم'],
                ],
            ],

            [
                'name' => [
                    'en' => 'Length',
                    'ar' => 'الطول',
                ],
                'values' => [
                    ['en' => '30 cm', 'ar' => '30 سم'],
                    ['en' => '50 cm', 'ar' => '50 سم'],
                    ['en' => '100 cm', 'ar' => '100 سم'],
                ],
            ],

        ];

        foreach ($attributes as $item) {

            $attribute = Attribute::create([
                'name' => $item['name'],
            ]);

            foreach ($item['values'] as $value) {

                $attribute->values()->create([
                    'value' => $value,
                ]);
            }
        }
    }
}
