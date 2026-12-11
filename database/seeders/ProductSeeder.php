<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Modern Chair', 'chairs', 120, null, 'img/chair.jpg', 'A sculpted armchair with a padded seat and solid oak legs, made for reading corners and home offices.'],
            ['Wooden Table', 'tables', 180, null, 'img/table1.jpg', 'A round side table in oiled walnut that pairs well with sofas and armchairs.'],
            ['Sofa Bed', 'sofas', 250, null, 'img/sofa1.jpg', 'A two-seater that folds out into a comfortable guest bed in seconds.'],
            ['Modern Desk', 'desks', 150, null, 'img/table.jpg', 'A compact desk with clean lines and enough room for a laptop and a lamp.'],
            ['Dining Table', 'tables', 350, null, 'img/heroimage3.jpg', 'A six-seat dining table with a durable, easy-care surface for everyday family meals.', true],
            ['Cozy Sofa', 'sofas', 150, 120, 'img/sofa.jpg', 'Deep cushions and soft upholstery: the sofa you will not want to get up from.'],
            ['Accent Armchair', 'chairs', 220, 180, 'img/chair1.jpg', 'A velvet accent chair with a slim wooden frame that adds colour to any room.'],
            ['Platform Bed', 'beds', 320, 250, 'img/bed.jpg', 'A low platform bed with a padded headboard and a sturdy slatted base.'],
            ['Bedside Table', 'tables', 90, 75, 'img/bedtable.jpg', 'A small bedside table with a drawer for books, glasses and chargers.'],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => Str::slug($p[0])], [
                'name' => $p[0],
                'category' => $p[1],
                'price' => $p[2],
                'sale_price' => $p[3],
                'image' => $p[4],
                'description' => $p[5],
                'is_featured' => $p[6] ?? false,
            ]);
        }
    }
}
