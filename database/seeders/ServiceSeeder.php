<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Luxury Gift Wrapping',
                'icon' => 'fa-ribbon',
                'short_description' => 'Custom satin ribbons, handcrafted box wraps, and premium metallic embellishments for any special occasion.',
                'description' => 'Our master wrapping artists turn ordinary gifts into extraordinary treasures. We offer metallic embossed papers, velvet ribbons, dried floral accents, and customized wax seals tailored to your event theme.',
                'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80',
                'status' => 1,
                'sort_order' => 1,
            ],
            [
                'title' => 'Bespoke Hamper Curation',
                'icon' => 'fa-gift',
                'short_description' => 'Handpicked luxury hampers tailored with artisan chocolates, customized keepsakes, and personalized notes.',
                'description' => 'Create unique gift combinations tailored to your loved ones. Choose from gourmet treats, organic skincare, champagne, scented candles, and personalized keepsake items arranged in handcrafted wooden or wicker baskets.',
                'image' => 'https://images.unsplash.com/photo-1576872381149-7847515ce5d8?auto=format&fit=crop&w=800&q=80',
                'status' => 1,
                'sort_order' => 2,
            ],
            [
                'title' => 'Corporate & Bulk Gifting',
                'icon' => 'fa-building-columns',
                'short_description' => 'Custom branded gift boxes, employee appreciation kits, and festive giveaways with your company logo.',
                'description' => 'Elevate your brand with premium corporate gifts. We manage end-to-end design, custom logo packaging, personalized greetings, and multi-location bulk dispatch with guaranteed arrival dates.',
                'image' => 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=800&q=80',
                'status' => 1,
                'sort_order' => 3,
            ],
            [
                'title' => 'Same-Day Express Delivery',
                'icon' => 'fa-truck-fast',
                'short_description' => 'Swift, temperature-controlled delivery service for last-minute celebrations, cakes, and fresh floral bouquets.',
                'description' => 'Never miss a birthday, anniversary, or surprise celebration. Our dedicated express delivery team ensures your gifts are hand-delivered in immaculate condition with real-time tracking.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80',
                'status' => 1,
                'sort_order' => 4,
            ],
            [
                'title' => 'Handwritten Calligraphy Cards',
                'icon' => 'fa-pen-nib',
                'short_description' => 'Personalized handwritten message cards on textured cotton paper with customized wax sealing.',
                'description' => 'Add a touching personal element to your surprise. Our calligraphy experts write your custom messages using fountain ink, gold leaf accents, and custom wax seals.',
                'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80',
                'status' => 1,
                'sort_order' => 5,
            ],
            [
                'title' => 'Event & Party Gift Decor',
                'icon' => 'fa-champagne-glasses',
                'short_description' => 'On-site gift table styling, themed return gift packaging, and decorative displays for weddings & galas.',
                'description' => 'Make your wedding, baby shower, or anniversary memorable. We design cohesive gift tables, custom return gift boxes, and entrance decor styled perfectly to match your event palette.',
                'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                'status' => 1,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                array_merge($service, ['slug' => Str::slug($service['title'])])
            );
        }
    }
}
