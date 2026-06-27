<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Career;
use App\Models\ContactUs;
use App\Models\Department;
use App\Models\EventCategory;
use App\Models\EventImage;
use App\Models\Events;
use App\Models\HeroBanner;
use App\Models\ManagementTeam;
use App\Models\OurTeam;
use App\Models\Partner;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductsCompany;
use App\Models\Service;
use App\Models\JobType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    /**
     * Seed demo content for the public website sections.
     */
    public function run(): void
    {
        $productCategories = [
            ['name' => 'Poultry Starter Feed', 'image' => 'uploads/demo/product-categories/starter-feed.jpg'],
            ['name' => 'Grower Feed', 'image' => 'uploads/demo/product-categories/grower-feed.jpg'],
            ['name' => 'Layer Feed', 'image' => 'uploads/demo/product-categories/layer-feed.jpg'],
        ];

        $companies = [
            ['title' => 'Provet Nutrition', 'image' => 'uploads/demo/companies/provet-nutrition.png'],
            ['title' => 'Premium Feed Solutions', 'image' => 'uploads/demo/companies/premium-feed-solutions.png'],
        ];

        $categories = [];
        foreach ($productCategories as $item) {
            $categories[] = ProductCategory::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                ['name' => $item['name'], 'image' => $item['image'], 'status' => true]
            );
        }

        $companiesModels = [];
        foreach ($companies as $item) {
            $companiesModels[] = ProductsCompany::firstOrCreate(
                ['slug' => Str::slug($item['title'])],
                ['title' => $item['title'], 'image' => $item['image'], 'status' => true]
            );
        }

        $categories[0]->companies()->syncWithoutDetaching([$companiesModels[0]->id]);
        $categories[1]->companies()->syncWithoutDetaching([$companiesModels[0]->id, $companiesModels[1]->id]);
        $categories[2]->companies()->syncWithoutDetaching([$companiesModels[1]->id]);

        $products = [
            [
                'title' => 'Provet Starter 1',
                'subtitle' => 'Balanced nutrition for day-old chicks',
                'image' => 'uploads/demo/products/starter-1.jpg',
                'rate' => 28.5,
                'description' => 'A high-quality starter formula designed to support early growth, immunity, and strong flock uniformity.',
                'category_id' => $categories[0]->id,
                'product_company_id' => $companiesModels[0]->id,
            ],
            [
                'title' => 'Provet Grower 2',
                'subtitle' => 'Support healthy development through the grower stage',
                'image' => 'uploads/demo/products/grower-2.jpg',
                'rate' => 26.0,
                'description' => 'A practical grower feed made for steady weight gain and efficient feed conversion.',
                'category_id' => $categories[1]->id,
                'product_company_id' => $companiesModels[1]->id,
            ],
            [
                'title' => 'Provet Layer Max',
                'subtitle' => 'Consistent egg production and shell quality',
                'image' => 'uploads/demo/products/layer-max.jpg',
                'rate' => 30.0,
                'description' => 'A layer feed formulated to help sustain laying performance and egg quality over time.',
                'category_id' => $categories[2]->id,
                'product_company_id' => $companiesModels[0]->id,
            ],
        ];

        foreach ($products as $item) {
            Product::firstOrCreate(
                ['slug' => Str::slug($item['title'])],
                $item + ['status' => true]
            );
        }

        $services = [
            [
                'title' => 'Feed Formulation Support',
                'media_type' => 'image',
                'file' => 'uploads/demo/services/feed-formulation.jpg',
                'height' => 720,
                'width' => 1280,
                'description' => 'Technical support for selecting the right nutrition program for your flock.',
                'status' => true,
            ],
            [
                'title' => 'Field Advisory Visits',
                'media_type' => 'gif',
                'file' => 'uploads/demo/services/advisory.gif',
                'height' => 720,
                'width' => 1280,
                'description' => 'On-site recommendations to improve farm performance and feed management.',
                'status' => true,
            ],
        ];

        foreach ($services as $item) {
            Service::firstOrCreate(['title' => $item['title']], $item);
        }

        $heroBanners = [
            [
                'title' => 'Healthy Flocks Start Here',
                'subtitle' => 'Reliable poultry nutrition for better farm results',
                'slug' => 'healthy-flocks-start-here',
                'image' => 'uploads/demo/banners/banner-1.jpg',
                'status' => true,
            ],
            [
                'title' => 'Grow With Confidence',
                'subtitle' => 'Trusted products, practical guidance, consistent output',
                'slug' => 'grow-with-confidence',
                'image' => 'uploads/demo/banners/banner-2.jpg',
                'status' => true,
            ],
        ];

        foreach ($heroBanners as $item) {
            HeroBanner::firstOrCreate(['slug' => $item['slug']], $item);
        }

        $teams = [
            [
                'name' => 'Md. Arif Hossain',
                'designation' => 'Managing Director',
                'mail' => 'arif.hossain@example.com',
                'phone_number' => '+8801700000001',
                'description' => 'Leads business strategy and long-term growth initiatives.',
                'image' => 'uploads/demo/teams/arif-hossain.jpg',
                'order' => 1,
                'status' => true,
            ],
            [
                'name' => 'Nusrat Jahan',
                'designation' => 'Head of Nutrition',
                'mail' => 'nusrat.jahan@example.com',
                'phone_number' => '+8801700000002',
                'description' => 'Oversees feed formulation and nutrition quality control.',
                'image' => 'uploads/demo/teams/nusrat-jahan.jpg',
                'order' => 2,
                'status' => true,
            ],
        ];

        foreach ($teams as $item) {
            OurTeam::firstOrCreate(['name' => $item['name']], $item);
        }

        $managementTeams = [
            [
                'name' => 'Sajib Ahmed',
                'designation' => 'Chief Executive Officer',
                'mail' => 'sajib.ahmed@example.com',
                'phone_number' => '+8801700000003',
                'description' => 'Leads company operations and strategic planning.',
                'image' => 'uploads/demo/management/sajib-ahmed.jpg',
                'order' => 1,
                'status' => true,
            ],
            [
                'name' => 'Farhana Akter',
                'designation' => 'Operations Director',
                'mail' => 'farhana.akter@example.com',
                'phone_number' => '+8801700000004',
                'description' => 'Focuses on operational excellence and delivery.',
                'image' => 'uploads/demo/management/farhana-akter.jpg',
                'order' => 2,
                'status' => true,
            ],
        ];

        foreach ($managementTeams as $item) {
            ManagementTeam::firstOrCreate(['name' => $item['name']], $item);
        }

        $partners = [
            ['name' => 'Bangla Agro', 'image' => 'uploads/demo/partners/bangla-agro.png'],
            ['name' => 'FarmTech', 'image' => 'uploads/demo/partners/farmtech.png'],
            ['name' => 'Poultry Care BD', 'image' => 'uploads/demo/partners/poultry-care-bd.png'],
        ];

        foreach ($partners as $item) {
            Partner::firstOrCreate(['name' => $item['name']], $item + ['status' => true]);
        }

        $eventCategories = [
            ['name' => 'Training', 'slug' => 'training'],
            ['name' => 'Workshop', 'slug' => 'workshop'],
        ];

        $eventCategoryModels = [];
        foreach ($eventCategories as $item) {
            $eventCategoryModels[] = EventCategory::firstOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'status' => true]
            );
        }

        $events = [
            [
                'title' => 'Poultry Nutrition Training 2026',
                'slug' => 'poultry-nutrition-training-2026',
                'location' => 'Dhaka',
                'event_date' => Carbon::now()->addDays(14)->toDateString(),
                'description' => 'A practical training session on feed management, bird health, and farm efficiency.',
                'thumbnail' => 'uploads/demo/events/training-2026.jpg',
                'category_id' => $eventCategoryModels[0]->id,
                'status' => true,
            ],
            [
                'title' => 'Regional Farm Workshop',
                'slug' => 'regional-farm-workshop',
                'location' => 'Chattogram',
                'event_date' => Carbon::now()->addDays(30)->toDateString(),
                'description' => 'Hands-on workshop for farmers covering brooding, growth, and layer management.',
                'thumbnail' => 'uploads/demo/events/farm-workshop.jpg',
                'category_id' => $eventCategoryModels[1]->id,
                'status' => true,
            ],
        ];

        foreach ($events as $item) {
            $event = Events::firstOrCreate(['slug' => $item['slug']], $item);

            EventImage::firstOrCreate(
                ['event_id' => $event->id, 'image' => 'uploads/demo/events/' . $event->slug . '-1.jpg'],
                ['event_id' => $event->id, 'image' => 'uploads/demo/events/' . $event->slug . '-1.jpg']
            );
        }

        $blogCategories = [
            ['name' => 'Nutrition Tips', 'slug' => 'nutrition-tips'],
            ['name' => 'Farm Management', 'slug' => 'farm-management'],
        ];

        $blogCategoryModels = [];
        foreach ($blogCategories as $item) {
            $blogCategoryModels[] = BlogCategory::firstOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'status' => true]
            );
        }

        $blogs = [
            [
                'title' => 'Five Ways to Improve Feed Conversion',
                'slug' => 'five-ways-to-improve-feed-conversion',
                'description' => 'Practical steps to reduce waste, improve consistency, and get better flock performance.',
                'image' => 'uploads/demo/blogs/feed-conversion.jpg',
                'status' => 'published',
                'category_id' => $blogCategoryModels[0]->id,
            ],
            [
                'title' => 'Managing Heat Stress in Poultry',
                'slug' => 'managing-heat-stress-in-poultry',
                'description' => 'A short guide to help farmers protect birds during warmer months.',
                'image' => 'uploads/demo/blogs/heat-stress.jpg',
                'status' => 'published',
                'category_id' => $blogCategoryModels[1]->id,
            ],
        ];

        foreach ($blogs as $item) {
            Blog::firstOrCreate(['slug' => $item['slug']], $item);
        }

        $departments = [
            ['name' => 'Sales', 'slug' => 'sales'],
            ['name' => 'Nutrition', 'slug' => 'nutrition'],
            ['name' => 'Operations', 'slug' => 'operations'],
        ];

        foreach ($departments as $item) {
            Department::firstOrCreate(['slug' => $item['slug']], $item + ['status' => true]);
        }

        $jobTypes = [
            ['name' => 'Full Time', 'slug' => 'full-time'],
            ['name' => 'Contract', 'slug' => 'contract'],
        ];

        foreach ($jobTypes as $item) {
            JobType::firstOrCreate(['slug' => $item['slug']], $item + ['status' => true]);
        }

        $department = Department::where('slug', 'sales')->first();
        $jobType = JobType::where('slug', 'full-time')->first();

        if ($department && $jobType) {
            Career::firstOrCreate(
                ['slug' => 'territory-sales-executive'],
                [
                    'title' => 'Territory Sales Executive',
                    'location' => 'Dhaka',
                    'department_id' => $department->id,
                    'job_type_id' => $jobType->id,
                    'link' => 'https://example.com/careers/territory-sales-executive',
                    'status' => true,
                ]
            );
        }

        $contactMessages = [
            [
                'first_name' => 'Imran',
                'last_name' => 'Hossain',
                'email' => 'imran.hossain@example.com',
                'phone_number' => '+8801700000005',
                'description' => 'We are looking for a reliable poultry feed supplier for our farm.',
            ],
            [
                'first_name' => 'Nabila',
                'last_name' => 'Rahman',
                'email' => 'nabila.rahman@example.com',
                'phone_number' => '+8801700000006',
                'description' => 'Please share your latest product catalog and price list.',
            ],
        ];

        foreach ($contactMessages as $item) {
            ContactUs::firstOrCreate(
                ['email' => $item['email'], 'phone_number' => $item['phone_number']],
                $item
            );
        }
    }
}
