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
                'phone' => '(303) 555-4104',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sunnestkindergarten.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-4104',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'office@sunnestkindergarten.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-4104',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sunnest Kindergarten',
            'company_phone' => '(303) 555-4104',
            'company_email' => 'hello@sunnestkindergarten.example',
            'whatsapp' => '13035554104',
            'service_area' => 'Denver, Aurora, Lakewood, Arvada & Metro Denver',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Kindergarten Annual Enrollment', 'sku' => 'SNK-ENR', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 9800, 'stock_qty' => 999],
            ['name' => 'Play Studio Rotation (month)', 'sku' => 'SNK-PLAY', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Early Care Add-On (month)', 'sku' => 'SNK-EC', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Parent Orientation', 'sku' => 'SNK-OR', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Speech Screening Referral', 'sku' => 'SNK-SLP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Summer Kinder Camp (week)', 'sku' => 'SNK-CAMP', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Snack & Allergy-Safe Pantry Box', 'sku' => 'SNK-SNACK', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Take-Home Learning Kit', 'sku' => 'SNK-KIT', 'category' => 'supplies', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 75],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Julia Nasser', 'email' => 'julia.nasser@example.com', 'phone' => '(303) 555-6201', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1200 Acoma St'],
            ['name' => 'Aurora Kinder Collective', 'email' => 'hello@aurorakinder.example', 'phone' => '(303) 555-6210', 'company' => 'Aurora Kinder Collective', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '1500 Havana St'],
            ['name' => 'Mark Sullivan', 'email' => 'mark.s@example.com', 'phone' => '(303) 555-6299', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '500 S Wadsworth Blvd'],
            ['name' => 'Priya Desai', 'email' => 'priya.desai@example.com', 'phone' => '(303) 555-6188', 'company' => null, 'city' => 'Arvada', 'state' => 'CO', 'zip' => '80002', 'address' => '7100 Ralston Rd'],
            ['name' => 'Metro Denver Early Years', 'email' => 'earlyyears@metrodenver.example', 'phone' => '(303) 555-6177', 'company' => 'Metro Denver Early Years', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 E Colfax Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Fall enrollment — Nasser', 'service_type' => 'enrollment', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 9800],
            ['customer' => 1, 'title' => 'Play studio — Aurora Collective', 'service_type' => 'play', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Early care — Sullivan', 'service_type' => 'earlycare', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 2750],
            ['customer' => 3, 'title' => 'Summer camp — Desai', 'service_type' => 'camp', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 885, 'final_amount' => 885],
            ['customer' => 4, 'title' => 'Orientation — Early Years', 'service_type' => 'orientation', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Sunnest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Classroom visit — Julia Nasser'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'visit',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Speech screening — Mark Sullivan'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'screening',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Full-Day Kindergarten Needs a Posted Rhythm',
                'excerpt' => 'Predictable blocks calm both children and parents.',
                'cover' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sunnest shares daily rhythm in the portal so pickup conversations match classroom reality.",
            ],
            [
                'title' => 'Snack Allergies Belong on the ERP, Not a Fridge Magnet',
                'excerpt' => 'Kitchen orders must respect every child.',
                'cover' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Allergy flags drive pantry purchasing and substitute snacks before Monday.",
            ],
            [
                'title' => 'Early Care Without Chaos at the Door',
                'excerpt' => 'Quiet starts need arrival logs.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Early care timestamps sync with homeroom attendance.",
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
            ['category' => 'issues', 'title' => 'Child refused nap transition', 'body' => "1. Review nap notes with lead teacher.
2. Offer quiet book corner.
3. Message guardian with plan.
4. Log on child record."],
            ['category' => 'issues', 'title' => 'Unauthorized pickup attempt', 'body' => "Verify ID against portal list; call guardian; document incident on record."],
            ['category' => 'guides', 'title' => 'First two weeks of kindergarten', 'body' => "1. Confirm allergy form.
2. Set authorized pickups.
3. Review studio schedule.
4. Enable portal alerts."],
            ['category' => 'guides', 'title' => 'From visit to first studio day', 'body' => "Visit.
Apply.
Orientation.
Supply drop.
First studio.
Daily photo digest."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add children and guardians.
2. Manage class rosters.
3. Track snack inventory.
4. Schedule visits and screenings.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rosters, pantry inventory, invoices.
Staff: classroom and pickup updates."],
            ['category' => 'troubleshoot', 'title' => 'Learning kit shortage', 'body' => "Recount kits; release waitlist holds; adjust stock."],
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
    }
}
