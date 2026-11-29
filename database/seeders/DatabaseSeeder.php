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
                'phone' => '(802) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sapstonesugarbush.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(802) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'sugarhouse@sapstonesugarbush.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(802) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sapstone Sugarbush',
            'company_phone' => '(802) 555-0142',
            'company_email' => 'hello@sapstonesugarbush.example',
            'whatsapp' => '18025550142',
            'service_area' => 'Stowe, Waterbury, Burlington & northern Vermont wholesale',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Golden Maple Pint', 'sku' => 'MPL-GLD-PT', 'category' => 'product', 'unit_cost' => 4.5, 'unit_price' => 12.0, 'stock_qty' => 180],
            ['name' => 'Amber Maple Quart', 'sku' => 'MPL-AMB-QT', 'category' => 'product', 'unit_cost' => 7.0, 'unit_price' => 18.5, 'stock_qty' => 220],
            ['name' => 'Dark Maple Half-Gallon', 'sku' => 'MPL-DRK-HG', 'category' => 'product', 'unit_cost' => 12.0, 'unit_price' => 32.0, 'stock_qty' => 90],
            ['name' => 'Gift Jug Trio', 'sku' => 'MPL-GIFT-3', 'category' => 'product', 'unit_cost' => 16.0, 'unit_price' => 42.0, 'stock_qty' => 60],
            ['name' => 'Empty Jug Case (24)', 'sku' => 'SUP-JUG-24', 'category' => 'supplies', 'unit_cost' => 18.0, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Label Roll (season)', 'sku' => 'SUP-LBL', 'category' => 'supplies', 'unit_cost' => 6.0, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Wholesale Case Amber', 'sku' => 'WS-AMB-CASE', 'category' => 'service', 'unit_cost' => 55.0, 'unit_price' => 140.0, 'stock_qty' => 999],
            ['name' => 'Sugarhouse Tour Slot', 'sku' => 'TOUR-SLOT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 15.0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(802) 555-3301', 'company' => null, 'city' => 'Stowe', 'state' => 'VT', 'zip' => '05672', 'address' => '210 Main St'],
            ['name' => 'Liam Ortiz', 'email' => 'liam@greenmountgrocer.com', 'phone' => '(802) 555-3310', 'company' => 'Green Mount Grocer', 'city' => 'Waterbury', 'state' => 'VT', 'zip' => '05676', 'address' => '18 Stowe St'],
            ['name' => 'Priya Nair', 'email' => 'ops@lakechamplainmarket.com', 'phone' => '(802) 555-3399', 'company' => 'Lake Champlain Market', 'city' => 'Burlington', 'state' => 'VT', 'zip' => '05401', 'address' => '45 Church St'],
            ['name' => 'Eli Pike', 'email' => 'eli.pike@example.com', 'phone' => '(802) 555-3188', 'company' => null, 'city' => 'Morrisville', 'state' => 'VT', 'zip' => '05661', 'address' => '90 Lower Main'],
            ['name' => 'Grace Kim', 'email' => 'grace@mapleandpine.org', 'phone' => '(802) 555-3177', 'company' => 'Maple & Pine Gifts', 'city' => 'Montpelier', 'state' => 'VT', 'zip' => '05602', 'address' => '12 State St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wholesale amber — Green Mount case run', 'service_type' => 'wholesale', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Boil week — stand B gravity', 'service_type' => 'boiling', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Gift trio — Champlain Market', 'service_type' => 'bottling', 'status' => 'quoted', 'sq_ft' => 36, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'Farm shop restock — March weekend', 'service_type' => 'retail', 'status' => 'completed', 'sq_ft' => 80, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Tapping — north ridge lines', 'service_type' => 'tapping', 'status' => 'invoiced', 'sq_ft' => 400, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Sapstone ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Wholesale pickup — Green Mount'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sugarhouse tour — Hale party'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Grade Vermont Maple Honestly',
                'excerpt' => 'Hydrometer, taste, and light — not marketing adjectives.',
                'cover' => 'https://images.unsplash.com/photo-1418065460487-3e41a6c84dc5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sapstone logs density and color against Vermont standards before a jug gets a grade sticker. Buyers see lot notes with wholesale invoices.",
            ],
            [
                'title' => 'What Freeze-Thaw Means for Sap Runs',
                'excerpt' => 'The best boils follow the weather, not the calendar.',
                'cover' => 'https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule collection and evaporator fuel against forecast swings so brix stays productive without burning pans.",
            ],
            [
                'title' => 'Receiving Checklist for Maple Retailers',
                'excerpt' => 'Case counts, lot codes, and cool storage.',
                'cover' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Match lot codes to the invoice, store cool and dark, and report damaged seals the same day.",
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
            ['category' => 'issues', 'title' => 'Wholesale order short on dark grade', 'body' => "1. Check open bottling jobs holding dark lots.
2. Offer amber substitute with buyer approval.
3. Adjust ERP stock after physical count.
4. Reschedule next boil priority."],
            ['category' => 'issues', 'title' => 'Farm shop sold out of gift trios', 'body' => "Pull spare pints from wholesale hold if contracts allow, rebuild trios, and update the retail SKU qty."],
            ['category' => 'guides', 'title' => 'Buyer prep before wholesale pickup', 'body' => "1. Confirm case counts.
2. Bring coolers if warm.
3. Verify PO number.
4. Sign lot sheet."],
            ['category' => 'guides', 'title' => 'From sap run to bottled lot', 'body' => "Collect.
Boil.
Grade.
Bottle.
Label.
Fulfill."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a boil/bottling job.
3. Schedule pickups and tours.
4. Track jugs and labels.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: lots, inventory, invoices, scheduling.
Staff: sugarhouse and farm-shop records."],
            ['category' => 'troubleshoot', 'title' => 'Jug stock zero but warehouse has glass', 'body' => "Return unused cases from open jobs. Adjust stock after count. Re-link SKUs to bottling lots."],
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
