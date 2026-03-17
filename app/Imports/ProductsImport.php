<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $category = Category::firstOrCreate(
            ['slug' => Str::slug($row['category'] ?? 'general')],
            ['name' => $row['category'] ?? 'General', 'status' => true]
        );

        return new Product([
            'category_id' => $category->id,
            'name' => $row['name'] ?? 'Untitled Product',
            'slug' => Str::slug(($row['name'] ?? 'product') . '-' . uniqid()),
            'sku' => $row['sku'] ?? null,
            'short_description' => $row['short_description'] ?? null,
            'description' => $row['description'] ?? null,
            'price' => $row['price'] ?? 0,
            'compare_price' => $row['compare_price'] ?? null,
            'stock' => $row['stock'] ?? 0,
            'low_stock_threshold' => $row['low_stock_threshold'] ?? 5,
            'status' => isset($row['status']) ? (bool) $row['status'] : true,
            'featured' => isset($row['featured']) ? (bool) $row['featured'] : false,
            'meta_title' => $row['meta_title'] ?? null,
            'meta_description' => $row['meta_description'] ?? null,
            'meta_keywords' => $row['meta_keywords'] ?? null,
        ]);
    }
}
