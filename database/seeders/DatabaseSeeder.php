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
                'phone' => '(312) 555-0983',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cutivisderm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0983',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@cutivisderm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0983',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cutivis Dermatology Hospital',
            'company_phone' => '(312) 555-0983',
            'company_email' => 'hello@cutivisderm.example',
            'whatsapp' => '13125550983',
            'service_area' => 'Chicago, Evanston, Oak Park & Chicagoland',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Medical Dermatology Visit', 'sku' => 'CV-MED', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Phototherapy Session', 'sku' => 'CV-PHO', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Skin Biopsy Pathway', 'sku' => 'CV-BIO', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Inpatient Derm Consult', 'sku' => 'CV-INP', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Patch Testing Series', 'sku' => 'CV-PAT', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Biologic Education', 'sku' => 'CV-BIOE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Biopsy Kit Pack', 'sku' => 'CV-KIT', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Phototherapy Eye Shield Pack', 'sku' => 'CV-SHI', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@example.com', 'phone' => '(312) 555-8401', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '676 N St Clair St'],
            ['name' => 'Omar Rahman', 'email' => 'omar@evanstonderm.example', 'phone' => '(847) 555-8410', 'company' => 'Evanston Derm Partners', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '2650 Ridge Ave'],
            ['name' => 'Grace Liu', 'email' => 'ops@oakparkskin.org', 'phone' => '(708) 555-8499', 'company' => 'Oak Park Skin Network', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '3 Erie Ct'],
            ['name' => 'Theo Marsh', 'email' => 'theo.marsh@example.com', 'phone' => '(312) 555-4188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2300 N Lincoln Ave'],
            ['name' => 'Nina Costa', 'email' => 'nina@chicagolandderm.example', 'phone' => '(312) 555-4177', 'company' => 'Chicagoland Derm Group', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '233 S Wacker Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Medical derm — Park', 'service_type' => 'medical', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'Phototherapy — Evanston Derm', 'service_type' => 'photo', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 760],
            ['customer' => 2, 'title' => 'Biopsy pathway — Oak Park Skin', 'service_type' => 'biopsy', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Patch testing — Marsh', 'service_type' => 'patch', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
            ['customer' => 4, 'title' => 'Inpatient consult — Chicagoland Derm', 'service_type' => 'inpatient', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Cutivis ERP.',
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
            ['title' => 'Medical — Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'medical',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Phototherapy — Evanston'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'photo',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Biopsy Kit Checks Belong on the Pathway Board',
                'excerpt' => 'Missing kits delay pathology.',
                'cover' => 'https://images.unsplash.com/photo-1449426468159-d96dbf08f19f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cutivis verifies kit lots before every biopsy.",
            ],
            [
                'title' => 'Phototherapy Doses Patients Can Actually Track',
                'excerpt' => 'Light sessions need clocks.',
                'cover' => 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish cumulative dose notes beside the visit.",
            ],
            [
                'title' => 'Medical Derm Boards Without Inbox Chaos',
                'excerpt' => 'Lesion maps need one file.',
                'cover' => 'https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1200&q=80',
                'body' => "Medical jobs attach photos next to the claim.",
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
            ['category' => 'issues', 'title' => 'Biopsy kit delayed', 'body' => "1. Pause procedure.
2. Confirm supply board.
3. Reschedule same week if needed.
4. Note on pathway job."],
            ['category' => 'issues', 'title' => 'Phototherapy shield stock low', 'body' => "Check open photo visits. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First dermatology hospital visit checklist', 'body' => "1. Bring medication list.
2. Note prior skin treatments.
3. Arrive without makeup if biopsied.
4. Ask about phototherapy hours."],
            ['category' => 'guides', 'title' => 'From clinic to pathology close', 'body' => "Clinic.
Biopsy.
Pathology.
Treatment.
Follow-up.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create derm pathways.
3. Schedule photo/biopsy.
4. Track kits and shields.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Phototherapy booth double-booked', 'body' => "Check appointment board for overlapping sessions. Move elective education."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
