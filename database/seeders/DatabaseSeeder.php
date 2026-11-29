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
                'phone' => '(713) 555-0424',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@jetcrest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0424',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@jetcrest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0424',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Jetcrest Pressure Wash',
            'company_phone' => '(713) 555-0424',
            'company_email' => 'hello@jetcrest.example',
            'whatsapp' => '17135550424',
            'service_area' => 'Houston, Katy, Sugar Land, The Woodlands & Greater Houston',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Soft Wash Visit', 'sku' => 'PW-SOFT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Driveway Clean', 'sku' => 'PW-DRV', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Roof Soft Wash', 'sku' => 'PW-ROOF', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Soft Wash Concentrate', 'sku' => 'SUP-SW', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Degreaser Gallon', 'sku' => 'SUP-DEG', 'category' => 'supplies', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Plant Guard Spray', 'sku' => 'SUP-PLT', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Surface Cleaner Tip Set', 'sku' => 'EQ-TIP', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 20],
            ['name' => 'HOA Route Stop', 'sku' => 'PW-HOA', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 280, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Brian Holt', 'email' => 'brian@katyhoa.example', 'phone' => '(713) 555-4401', 'company' => 'Katy Oaks HOA', 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '2400 Cinco Ranch'],
            ['name' => 'Amelia Cruz', 'email' => 'amelia.cruz@example.com', 'phone' => '(281) 555-4410', 'company' => null, 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77479', 'address' => '1600 Highway 6'],
            ['name' => 'Noah Patel', 'email' => 'ops@woodlandspm.example', 'phone' => '(281) 555-4499', 'company' => 'Woodlands PM', 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '1001 Lake Robbins'],
            ['name' => 'Chloe Ng', 'email' => 'chloe.ng@example.com', 'phone' => '(713) 555-4188', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77019', 'address' => '1900 Westheimer'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan@gulfcoastfleet.example', 'phone' => '(713) 555-4177', 'company' => 'Gulf Coast Fleet', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '1200 Smith St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'House soft wash — Cruz', 'service_type' => 'softwash', 'status' => 'scheduled', 'sq_ft' => 2800, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Driveway + sidewalk — Ng', 'service_type' => 'concrete', 'status' => 'in_progress', 'sq_ft' => 900, 'quoted_amount' => 260],
            ['customer' => 2, 'title' => 'Roof soft wash — Woodlands PM', 'service_type' => 'roof', 'status' => 'quoted', 'sq_ft' => 2200, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'HOA common areas — Katy Oaks', 'service_type' => 'hoa', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 2400, 'final_amount' => 2350],
            ['customer' => 4, 'title' => 'Fleet pad degrease — Gulf Coast', 'service_type' => 'fleet', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 540, 'final_amount' => 520],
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
                    'notes' => 'Seeded demo job for Jetcrest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Soft wash — Cruz residence'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'softwash',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'HOA route — Katy Oaks'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'hoa',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Soft Wash Beats High PSI on Painted Siding',
                'excerpt' => 'Paint fails when pressure wins.',
                'cover' => 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1200&q=80',
                'body' => "Jetcrest soft-washes Houston siding so algae leaves without scarring finishes.",
            ],
            [
                'title' => 'Roof Algae Needs Dwell Time, Not a Blaster',
                'excerpt' => 'Granules are not dirt.',
                'cover' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80',
                'body' => "We treat and rinse asphalt roofs with methods that protect the shingle surface.",
            ],
            [
                'title' => 'Driveway Oil Spots Need a Map',
                'excerpt' => 'One tip pressure is not a plan.',
                'cover' => 'https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1200&q=80',
                'body' => "Concrete jobs note oil zones and rinse paths before the wand starts.",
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
            ['category' => 'issues', 'title' => 'Paint mottling after wash', 'body' => "1. Review PSI notes.
2. Switch to soft wash.
3. Neutralize residue.
4. Document follow-up."],
            ['category' => 'issues', 'title' => 'Algae returns on north elevation', 'body' => "Schedule soft wash with longer dwell; trim shading plants if safe."],
            ['category' => 'guides', 'title' => 'Homeowner prep for wash day', 'body' => "1. Close windows.
2. Move cars.
3. Note delicate plants.
4. Share gate codes."],
            ['category' => 'guides', 'title' => 'From estimate to rinse-off', 'body' => "Estimate.
Surface map.
Protect.
Wash.
Rinse.
Punch photos.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a wash job.
3. Schedule crews.
4. Track chemistry.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Soft-wash concentrate low mid-route', 'body' => "Reorder concentrate. Adjust after delivery. Hold lots against open HOA jobs."],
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
