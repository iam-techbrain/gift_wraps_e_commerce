<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GiftWrapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cat1 = Category::create([
            'name' => 'Birthday Wraps',
            'slug' => 'birthday-wraps',
            'description' => 'Vibrant, fun, and colourful wrapping papers for birthday surprises.',
            'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?q=80&w=600&auto=format&fit=crop',
            'is_active' => true,
        ]);

        $cat2 = Category::create([
            'name' => 'Wedding & Anniversary',
            'slug' => 'wedding-anniversary',
            'description' => 'Luxury foil prints, soft pastel wrapping sheets, and elegant ribbons.',
            'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=600&auto=format&fit=crop',
            'is_active' => true,
        ]);

        $cat3 = Category::create([
            'name' => 'Bows & Satin Ribbons',
            'slug' => 'bows-satin-ribbons',
            'description' => 'Handcrafted velvet, satin, and metallic bows for extra flair.',
            'image' => 'https://images.unsplash.com/photo-1512909006721-3d6018887383?q=80&w=600&auto=format&fit=crop',
            'is_active' => true,
        ]);

        $cat4 = Category::create([
            'name' => 'Luxury Gift Boxes',
            'slug' => 'luxury-gift-boxes',
            'description' => 'Magnetic closure rigid boxes and decorative gift boxes.',
            'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=600&auto=format&fit=crop',
            'is_active' => true,
        ]);

        // Products
        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Golden Confetti Glossy Wrap',
            'slug' => 'golden-confetti-glossy-wrap',
            'sku' => 'GIFT-BD-001',
            'description' => 'High quality 90GSM glossy paper with metallic gold confetti dots. Perfect for birthdays of all ages.',
            'price' => 299.00,
            'sale_price' => 249.00,
            'stock_quantity' => 50,
            'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?q=80&w=800&auto=format&fit=crop',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Rose Gold Floral Foil Roll',
            'slug' => 'rose-gold-floral-foil-roll',
            'sku' => 'GIFT-WD-002',
            'description' => 'Metallic rose gold foil floral wrapping paper roll (5 meters). Luxury texture for weddings and anniversaries.',
            'price' => 499.00,
            'sale_price' => 399.00,
            'stock_quantity' => 35,
            'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=800&auto=format&fit=crop',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cat3->id,
            'name' => 'Double-Sided Crimson Satin Ribbon',
            'slug' => 'double-sided-crimson-satin-ribbon',
            'sku' => 'GIFT-RB-003',
            'description' => '2-inch wide premium red silk satin ribbon spool (25 meters). Smooth sheen finish.',
            'price' => 199.00,
            'sale_price' => null,
            'stock_quantity' => 100,
            'image' => 'https://images.unsplash.com/photo-1512909006721-3d6018887383?q=80&w=800&auto=format&fit=crop',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cat4->id,
            'name' => 'Matte Black Magnetic Gift Box',
            'slug' => 'matte-black-magnetic-gift-box',
            'sku' => 'GIFT-BX-004',
            'description' => 'Heavy-duty rigid cardboard gift box with magnetic lid closure and velvet interior padding.',
            'price' => 599.00,
            'sale_price' => 499.00,
            'stock_quantity' => 20,
            'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=800&auto=format&fit=crop',
            'is_featured' => true,
            'is_active' => true,
        ]);
    }
}
