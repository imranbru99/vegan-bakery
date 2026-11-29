<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(206) 555-0147',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bloomcrumb.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0147',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bakery@bloomcrumb.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0147',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bloomcrumb Bakery',
            'company_phone' => '(206) 555-0147',
            'company_email' => 'hello@bloomcrumb.example',
            'whatsapp' => '12065550147',
            'service_area' => 'Seattle, Capitol Hill, Ballard, Bellevue cafe wholesale & Eastside pickup',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Vegan Croissant', 'sku' => 'VG-CRX', 'category' => 'product', 'unit_cost' => 1.8, 'unit_price' => 5.5, 'stock_qty' => 200],
            ['name' => 'Cookie Box', 'sku' => 'VG-CK-BX', 'category' => 'product', 'unit_cost' => 5.0, 'unit_price' => 22.0, 'stock_qty' => 90],
            ['name' => 'Celebration Cake (8 in)', 'sku' => 'VG-CAKE-8', 'category' => 'service', 'unit_cost' => 26.0, 'unit_price' => 85.0, 'stock_qty' => 999],
            ['name' => 'Cinnamon Roll Dozen', 'sku' => 'VG-ROLL-DZ', 'category' => 'product', 'unit_cost' => 9.0, 'unit_price' => 38.0, 'stock_qty' => 60],
            ['name' => 'Cafe Wholesale Tray', 'sku' => 'VG-WH', 'category' => 'service', 'unit_cost' => 20.0, 'unit_price' => 70.0, 'stock_qty' => 999],
            ['name' => 'Sweet Box Month', 'sku' => 'VG-SUB', 'category' => 'service', 'unit_cost' => 16.0, 'unit_price' => 42.0, 'stock_qty' => 999],
            ['name' => 'Plant Butter Case', 'sku' => 'SUP-PBUT', 'category' => 'supplies', 'unit_cost' => 18.0, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Cake Board Pack', 'sku' => 'SUP-BRD', 'category' => 'supplies', 'unit_cost' => 4.0, 'unit_price' => 0, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sage Nguyen', 'email' => 'sage@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98122', 'address' => '500 E Pine St'],
            ['name' => 'Jordan Ellis', 'email' => 'jordan@capitolcafes.co', 'phone' => '(206) 555-3310', 'company' => 'Capitol Cafes Co', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98102', 'address' => '200 Broadway E'],
            ['name' => 'Priya Menon', 'email' => 'ops@ballardbakes.com', 'phone' => '(206) 555-3399', 'company' => 'Ballard Bakes Partner', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98107', 'address' => '5400 Ballard Ave NW'],
            ['name' => 'Chris Ortiz', 'email' => 'chris.ortiz@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '100 Bellevue Way'],
            ['name' => 'Amina Cole', 'email' => 'amina@eastsideevents.org', 'phone' => '(206) 555-3177', 'company' => 'Eastside Events', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98005', 'address' => '300 112th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Croissant wholesale — Capitol Cafes', 'service_type' => 'wholesale', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 220],
            ['customer' => 1, 'title' => 'Celebration cake — Eastside Events', 'service_type' => 'cake', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 140],
            ['customer' => 2, 'title' => 'Cookie boxes — Ortiz office', 'service_type' => 'cookie', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 176],
            ['customer' => 3, 'title' => 'Cinnamon rolls — Ballard partner', 'service_type' => 'roll', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 114, 'final_amount' => 114],
            ['customer' => 4, 'title' => 'Sweet box — Nguyen sub', 'service_type' => 'sub_box', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 42, 'final_amount' => 42],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Bloomcrumb ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Cake consult — Eastside Events'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'cake',
                'starts_at' => now()->addDays(1)->setTime(13, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale load — Capitol Cafes'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(7, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Laminating Without Butter',
                'excerpt' => 'Plant fats need discipline, not apologies.',
                'cover' => 'https://images.unsplash.com/photo-1517433367423-c1e6922f2547?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bloomcrumb logs fold schedules so croissant layers stay flaky for morning cafe trays.",
            ],
            [
                'title' => 'Vegan Celebration Cakes That Travel',
                'excerpt' => 'Frosting and Seattle hills both need planning.',
                'cover' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We confirm box support and pickup windows before bake day.",
            ],
            [
                'title' => 'Wholesale for Plant-Based Cafes',
                'excerpt' => 'SKU mixes beat last-minute texts.',
                'cover' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partners get tray tickets with counts and allergen notes.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Croissant layers collapse after delivery', 'body' => "Review cool-down and bag vents; adjust next load packing notes."],
            ['category' => 'issues', 'title' => 'Guest asks if icing contains dairy', 'body' => "Confirm plant icing recipe on the ticket and update FAQ if wording was unclear."],
            ['category' => 'guides', 'title' => 'Ordering a vegan celebration cake', 'body' => "1. Share date and servings.
2. Confirm nut allergies.
3. Pick frosting.
4. Lock pickup."],
            ['category' => 'guides', 'title' => 'From proof to cafe tray', 'body' => "Mix.
Proof.
Bake.
Cool.
Tray.
Load.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create bake orders.
3. Schedule loads and pickups.
4. Track plant butter and trays.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter and bakery updates."],
            ['category' => 'troubleshoot', 'title' => 'Plant butter case shows zero', 'body' => "Return unused cases from completed bakes. Adjust after delivery. Check open jobs holding supplies."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
