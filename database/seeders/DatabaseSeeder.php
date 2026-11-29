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
                'phone' => '(206) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@voltline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@voltline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Voltline Gadgets',
            'company_phone' => '(206) 555-0615',
            'company_email' => 'hello@voltline.example',
            'whatsapp' => '12065550615',
            'service_area' => 'Seattle, University District, Capitol Hill & King County',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Smartphone Mid-Tier', 'sku' => 'VL-PHN', 'category' => 'devices', 'unit_cost' => 280, 'unit_price' => 599, 'stock_qty' => 22],
            ['name' => 'Laptop 14in', 'sku' => 'VL-LAP14', 'category' => 'devices', 'unit_cost' => 520, 'unit_price' => 999, 'stock_qty' => 12],
            ['name' => 'Wireless Earbuds', 'sku' => 'VL-EAR', 'category' => 'audio', 'unit_cost' => 45, 'unit_price' => 129, 'stock_qty' => 40],
            ['name' => 'USB-C Charger 65W', 'sku' => 'VL-CHG65', 'category' => 'accessories', 'unit_cost' => 18, 'unit_price' => 49, 'stock_qty' => 60],
            ['name' => 'Phone Case Assortment', 'sku' => 'VL-CASE', 'category' => 'accessories', 'unit_cost' => 6, 'unit_price' => 29, 'stock_qty' => 90],
            ['name' => 'Screen Repair Labor', 'sku' => 'VL-SCR', 'category' => 'repair', 'unit_cost' => 25, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'Battery Repair Labor', 'sku' => 'VL-BAT', 'category' => 'repair', 'unit_cost' => 20, 'unit_price' => 79, 'stock_qty' => 999],
            ['name' => 'Trade-In Credit SKU', 'sku' => 'VL-TI', 'category' => 'ops', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Mina Park', 'email' => 'mina@example.com', 'phone' => '(206) 555-4401', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98105', 'address' => '4500 University Way NE'],
            ['name' => 'Chris Alvarez', 'email' => 'chris@udistrictlabs.example', 'phone' => '(206) 555-4410', 'company' => 'U-District Labs', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98105', 'address' => '5000 25th Ave NE'],
            ['name' => 'Taylor Nguyen', 'email' => 'ops@capitolav.example', 'phone' => '(206) 555-4499', 'company' => 'Capitol AV', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98102', 'address' => '300 E Pike St'],
            ['name' => 'Jordan Smith', 'email' => 'jordan.smith@example.com', 'phone' => '(206) 555-4188', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1000 1st Ave'],
            ['name' => 'Avery Kim', 'email' => 'avery@kingco.example', 'phone' => '(206) 555-4177', 'company' => 'King Co Offices', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98104', 'address' => '700 5th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Phone + case — Park', 'service_type' => 'device', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 628],
            ['customer' => 1, 'title' => 'Laptop bulk — U-District Labs', 'service_type' => 'bulk', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 4995],
            ['customer' => 2, 'title' => 'Screen repair — Capitol AV', 'service_type' => 'repair', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 89],
            ['customer' => 3, 'title' => 'Trade-in + earbuds — Smith', 'service_type' => 'tradein', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 180, 'final_amount' => 175],
            ['customer' => 4, 'title' => 'Protection + charger — King Co', 'service_type' => 'protect', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Voltline ERP.',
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
            ['title' => 'Repair pickup — Capitol AV'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(12, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[2]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bulk handoff — U-District Labs'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'handoff',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Serial Capture Saves Warranty Headaches',
                'excerpt' => 'A missing serial slows every claim.',
                'cover' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1200&q=80',
                'body' => "Voltline logs device IDs at sale so repair and warranty start clean.",
            ],
            [
                'title' => 'Repair Intake Without False Same-Day Promises',
                'excerpt' => 'Bench capacity is finite.',
                'cover' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We queue intake against technician slots visible in the ERP.",
            ],
            [
                'title' => 'Trade-Ins With Shared Assessment Notes',
                'excerpt' => 'Floor and manager should quote the same credit.',
                'cover' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Condition notes live on the ticket — not in someone's head.",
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
            ['category' => 'issues', 'title' => 'Repair ETA slipped', 'body' => "Check bench queue. Update appointment. Notify customer from order notes."],
            ['category' => 'issues', 'title' => 'Trade-in credit mismatch', 'body' => "Compare assessment ticket. Recheck condition photos. Manager overrides only with notes."],
            ['category' => 'guides', 'title' => 'Prep for repair drop-off', 'body' => "1. Back up data.
2. Bring charger if asked.
3. Note passcode policy.
4. Keep intake receipt."],
            ['category' => 'guides', 'title' => 'From sale to protection attach', 'body' => "Device sale.
Serial capture.
Accessory bundle.
Protection SKU.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create sales/repair tickets.
3. Schedule pickups.
4. Track device stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Serial missing on sold device', 'body' => "Edit order notes. Pull POS log. Update before warranty claims."],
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
