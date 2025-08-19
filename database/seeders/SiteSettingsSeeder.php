<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SiteSetting::updateOrCreate([ 'email' => 'info@fashionboutique.com'],[
            'name' => 'Fashion Boutique',
            'phone' => '+1 (555) 123-4567',
            'address' => '123 Fashion Street, Trendy District, 10001',
            'about_us' => 'Welcome to Fashion Boutique - your premier destination for the latest trends in clothing, accessories, and footwear. We bring you quality fashion items at affordable prices.',
            'logo' => 'settings/logo.png', // You'll need to add this file to storage/app/public/settings
            'favicon' => 'settings/favicon.ico', // You'll need to add this file to storage/app/public/settings
            'currency' => '$',
            'currency_code' => 'USD',
            'instagram' => 'https://instagram.com/fashionboutique',
            'facebook' => 'https://facebook.com/fashionboutique',
            'x' => 'https://twitter.com/fashionboutique',
            'pinterest' => 'https://pinterest.com/fashionboutique',
            'tiktok' => 'https://tiktok.com/@fashionboutique',
            'whatsapp' => '+15551234567',
            'shipping_policy' => 'We offer free shipping on orders over $50. Standard shipping takes 3-5 business days. Express shipping available for an additional fee.',
            'return_policy' => 'Items can be returned within 30 days of purchase with original tags attached. Refunds will be issued to the original payment method.',
            'privacy_policy' => 'We respect your privacy and will never share your personal information with third parties without your consent.',
            'terms_conditions' => 'By using our website, you agree to our terms and conditions. Prices are subject to change without notice.',
            'meta_title' => 'Fashion Boutique - Trendy Clothing & Accessories',
            'meta_description' => 'Shop the latest fashion trends at Fashion Boutique. Discover our collection of clothing, accessories, and footwear for men and women.',
            'meta_keywords' => 'fashion, clothing, boutique, trendy, accessories, shoes, online shop',
            'open_hours' => 'Monday-Friday: 9am-8pm, Saturday: 10am-6pm, Sunday: 12pm-5pm',
            'maintenance_mode' => false,
        ]);
    }
}