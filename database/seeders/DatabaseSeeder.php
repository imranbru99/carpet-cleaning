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
                'phone' => '(602) 555-0612',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@loomfresh.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0612',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@loomfresh.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Loomfresh Carpet Care',
            'company_phone' => '(602) 555-0612',
            'company_email' => 'hello@loomfresh.example',
            'whatsapp' => '16025550612',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Room Extraction Visit', 'sku' => 'LF-EXT', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Whole-Home Extraction', 'sku' => 'LF-HOME', 'category' => 'service', 'unit_cost' => 190, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Pet Odor Zone', 'sku' => 'LF-PET', 'category' => 'service', 'unit_cost' => 58, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Upholstery Seat', 'sku' => 'LF-UPH', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Area Rug Clean', 'sku' => 'LF-RUG', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Pre-Spray Gallon', 'sku' => 'SUP-PRE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Enzyme Quart', 'sku' => 'SUP-ENZ', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 38],
            ['name' => 'Commercial Route Stop', 'sku' => 'LF-COM', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 230, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Voss', 'email' => 'elena@camelbackpm.example', 'phone' => '(602) 555-7201', 'company' => 'Camelback PM', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2400 E Camelback'],
            ['name' => 'Diego Morales', 'email' => 'diego.morales@example.com', 'phone' => '(480) 555-7210', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Indian School'],
            ['name' => 'Hannah Kim', 'email' => 'ops@tempeflats.example', 'phone' => '(480) 555-7299', 'company' => 'Tempe Flats', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 S Mill'],
            ['name' => 'Ryan Cole', 'email' => 'ryan.cole@example.com', 'phone' => '(480) 555-7288', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 N Center'],
            ['name' => 'Lila Chen', 'email' => 'lila@eastvalleyoffices.example', 'phone' => '(602) 555-7277', 'company' => 'East Valley Offices', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85008', 'address' => '3200 E Van Buren'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Whole-home extraction — Morales', 'service_type' => 'extract', 'status' => 'scheduled', 'sq_ft' => 2100, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Pet odor zones — Tempe Flats', 'service_type' => 'pet', 'status' => 'in_progress', 'sq_ft' => 380, 'quoted_amount' => 510],
            ['customer' => 2, 'title' => 'Night route — East Valley Offices', 'service_type' => 'commercial', 'status' => 'quoted', 'sq_ft' => 14000, 'quoted_amount' => 2100],
            ['customer' => 3, 'title' => 'Area rugs — Cole Mesa', 'service_type' => 'rug', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 320, 'final_amount' => 310],
            ['customer' => 4, 'title' => 'Upholstery + rooms — Camelback PM', 'service_type' => 'upholstery', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 290, 'final_amount' => 280],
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
                    'notes' => 'Seeded demo job for Loomfresh ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Extract — Morales Scottsdale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'extract',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Route stop — East Valley Offices'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'commercial',
                'starts_at' => now()->addDays(2)->setTime(19, 0),
                'ends_at' => now()->addDays(2)->setTime(22, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Desert Dust Needs Entry-Mat Discipline',
                'excerpt' => 'Fine soil loads chemistry.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "Loomfresh notes entry soil so Phoenix cleans do not under-treat traffic lanes.",
            ],
            [
                'title' => 'Why We Log Moisture Before Furniture Returns',
                'excerpt' => 'Damp pads cause wick-back.',
                'cover' => 'https://images.unsplash.com/photo-1584622781867-64310d512cd4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Final moisture checks make sofa return windows real.",
            ],
            [
                'title' => 'Pet Odors Need Zones, Not Fragrance',
                'excerpt' => 'Mapped enzyme beats perfume.',
                'cover' => 'https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1200&q=80',
                'body' => "Odor zones stay on the job for monsoon humidity follow-ups.",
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
            ['category' => 'issues', 'title' => 'Wick-back stains after cleaning', 'body' => "1. Check moisture logs.
2. Increase dry airflow.
3. Re-treat residue.
4. Note pad condition."],
            ['category' => 'issues', 'title' => 'Pet odor returns in humidity', 'body' => "Re-map zones, treat subfloor if needed, document follow-up."],
            ['category' => 'guides', 'title' => 'Homeowner prep for cleaning day', 'body' => "1. Clear floors.
2. Lift light furniture if able.
3. Secure pets.
4. Note problem spots."],
            ['category' => 'guides', 'title' => 'From booking to dry-time note', 'body' => "Book.
Pre-inspect.
Treat.
Extract.
Moisture check.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a clean job.
3. Schedule routes.
4. Track chemistry stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Pre-spray inventory low', 'body' => "Reorder gallons. Adjust after delivery. Hold stock against open routes."],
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
