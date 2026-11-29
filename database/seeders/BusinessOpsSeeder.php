<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Estimate;
use App\Models\EstimateItem;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class BusinessOpsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->first();
        $customers = Customer::query()->orderBy('id')->get();
        $projects = Project::query()->orderBy('id')->get();
        $products = Product::query()->orderBy('id')->get();

        if ($customers->isEmpty()) {
            return;
        }

        $leads = [
            ['name' => 'Ava Morales', 'email' => 'ava@northridgegc.com', 'company' => 'Northridge GC', 'source' => 'referral', 'status' => 'qualified', 'score' => 82, 'estimated_value' => 6400],
            ['name' => 'Ben Okoye', 'email' => 'ben@lakefrontown.com', 'company' => 'Lakefront Owners Assoc', 'source' => 'website', 'status' => 'contacted', 'score' => 61, 'estimated_value' => 2800],
            ['name' => 'Chloe Park', 'email' => 'chloe.park@example.com', 'company' => null, 'source' => 'ads', 'status' => 'new', 'score' => 44, 'estimated_value' => 950],
            ['name' => 'Diego Ruiz', 'email' => 'diego@summitfacilities.com', 'company' => 'Summit Facilities', 'source' => 'partner', 'status' => 'won', 'score' => 90, 'estimated_value' => 11200],
        ];
        $leadModels = [];
        foreach ($leads as $i => $lead) {
            $leadModels[] = Lead::query()->updateOrCreate(
                ['email' => $lead['email']],
                $lead + [
                    'phone' => '(555) 010-'.str_pad((string) (200 + $i), 4, '0', STR_PAD_LEFT),
                    'assigned_to' => $admin?->id,
                    'next_follow_up' => now()->addDays($i + 1)->toDateString(),
                    'notes' => 'Seeded sales pipeline lead.',
                ]
            );
        }

        $estimate = Estimate::query()->updateOrCreate(
            ['estimate_number' => 'EST-26001'],
            [
                'customer_id' => $customers[0]->id,
                'lead_id' => $leadModels[0]->id,
                'title' => 'Discovery + scoped proposal',
                'status' => 'sent',
                'subtotal' => 4200,
                'tax' => 348.72,
                'total' => 4548.72,
                'valid_until' => now()->addDays(21)->toDateString(),
                'notes' => 'Demo estimate with line items.',
            ]
        );
        EstimateItem::query()->where('estimate_id', $estimate->id)->delete();
        foreach ([
            ['description' => 'On-site assessment', 'qty' => 1, 'unit_price' => 350],
            ['description' => 'Core service package', 'qty' => 1, 'unit_price' => 3200],
            ['description' => 'Documentation pack', 'qty' => 1, 'unit_price' => 650],
        ] as $row) {
            EstimateItem::query()->create([
                'estimate_id' => $estimate->id,
                'product_id' => $products->first()?->id,
                'description' => $row['description'],
                'qty' => $row['qty'],
                'unit_price' => $row['unit_price'],
                'line_total' => $row['qty'] * $row['unit_price'],
            ]);
        }

        $vendors = [
            ['name' => 'Harbor Supply Co', 'category' => 'materials', 'email' => 'orders@harborsupply.example', 'city' => 'Dallas', 'state' => 'TX'],
            ['name' => 'FieldGear Rentals', 'category' => 'equipment', 'email' => 'desk@fieldgear.example', 'city' => 'Fort Worth', 'state' => 'TX'],
            ['name' => 'Clearpath Labs', 'category' => 'lab', 'email' => 'intake@clearpath.example', 'city' => 'Austin', 'state' => 'TX'],
        ];
        $vendorModels = [];
        foreach ($vendors as $i => $vendor) {
            $vendorModels[] = Vendor::query()->updateOrCreate(
                ['name' => $vendor['name']],
                $vendor + [
                    'phone' => '(555) 220-'.str_pad((string) (100 + $i), 4, '0', STR_PAD_LEFT),
                    'payment_terms' => 'Net 30',
                    'is_active' => true,
                ]
            );
        }

        PurchaseOrder::query()->updateOrCreate(
            ['po_number' => 'PO-26001'],
            [
                'vendor_id' => $vendorModels[0]->id,
                'status' => 'ordered',
                'order_date' => now()->subDays(4)->toDateString(),
                'expected_date' => now()->addDays(3)->toDateString(),
                'subtotal' => 1860,
                'tax' => 154.38,
                'total' => 2014.38,
                'notes' => 'Restock consumables.',
            ]
        );

        foreach ([
            ['category' => 'fuel', 'amount' => 128.40],
            ['category' => 'materials', 'amount' => 640.00],
            ['category' => 'software', 'amount' => 89.00],
        ] as $i => $expense) {
            Expense::query()->updateOrCreate(
                ['reference' => 'EXP-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'vendor_id' => $vendorModels[$i % count($vendorModels)]->id,
                    'project_id' => $projects[$i % max(1, $projects->count())]->id ?? null,
                    'category' => $expense['category'],
                    'amount' => $expense['amount'],
                    'expense_date' => now()->subDays($i)->toDateString(),
                    'payment_method' => 'card',
                    'is_billable' => $i === 1,
                    'notes' => 'Seeded operating expense.',
                ]
            );
        }

        $employees = [
            ['name' => 'Jordan Lee', 'role_title' => 'Crew Lead', 'department' => 'Field', 'hourly_rate' => 38],
            ['name' => 'Sam Rivera', 'role_title' => 'Technician', 'department' => 'Field', 'hourly_rate' => 29],
            ['name' => 'Morgan Blake', 'role_title' => 'Office Coordinator', 'department' => 'Ops', 'hourly_rate' => 26],
        ];
        $employeeModels = [];
        foreach ($employees as $i => $emp) {
            $employeeModels[] = Employee::query()->updateOrCreate(
                ['email' => strtolower(str_replace(' ', '.', $emp['name'])).'@demo.local'],
                $emp + [
                    'phone' => '(555) 330-'.str_pad((string) (10 + $i), 4, '0', STR_PAD_LEFT),
                    'hire_date' => now()->subMonths(8 - $i)->toDateString(),
                    'employment_status' => 'active',
                    'user_id' => $i === 0 ? $admin?->id : null,
                ]
            );
        }

        $wo = WorkOrder::query()->updateOrCreate(
            ['wo_number' => 'WO-26001'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projects->first()?->id,
                'assigned_to' => $admin?->id,
                'title' => 'Kickoff site preparation',
                'priority' => 'high',
                'status' => 'scheduled',
                'scheduled_for' => now()->addDays(1)->setTime(8, 30),
                'checklist' => ['Confirm access', 'Load truck', 'Capture before photos'],
                'notes' => 'Seeded work order.',
            ]
        );
        WorkOrder::query()->updateOrCreate(
            ['wo_number' => 'WO-26002'],
            [
                'customer_id' => $customers[min(1, $customers->count() - 1)]->id,
                'project_id' => $projects->skip(1)->first()?->id,
                'assigned_to' => $admin?->id,
                'title' => 'Follow-up punch list',
                'priority' => 'normal',
                'status' => 'open',
                'scheduled_for' => now()->addDays(4)->setTime(13, 0),
                'checklist' => ['Walk punch list', 'Upload photos'],
            ]
        );

        Contract::query()->updateOrCreate(
            ['contract_number' => 'CTR-26001'],
            [
                'customer_id' => $customers[0]->id,
                'title' => 'Annual service agreement',
                'type' => 'retainer',
                'status' => 'active',
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->endOfYear()->toDateString(),
                'value' => 9600,
                'billing_cycle' => 'monthly',
                'notes' => 'Includes priority scheduling.',
            ]
        );

        Asset::query()->updateOrCreate(
            ['asset_tag' => 'AST-1001'],
            [
                'name' => 'Primary service van',
                'category' => 'vehicle',
                'status' => 'in_use',
                'assigned_to' => $employeeModels[0]->id,
                'purchase_date' => now()->subYears(2)->toDateString(),
                'purchase_cost' => 28500,
            ]
        );
        Asset::query()->updateOrCreate(
            ['asset_tag' => 'AST-2044'],
            [
                'name' => 'Diagnostic kit',
                'category' => 'equipment',
                'status' => 'available',
                'assigned_to' => null,
                'purchase_date' => now()->subMonths(5)->toDateString(),
                'purchase_cost' => 1450,
            ]
        );

        TimeEntry::query()->updateOrCreate(
            [
                'employee_id' => $employeeModels[0]->id,
                'work_date' => now()->subDay()->toDateString(),
                'work_order_id' => $wo->id,
            ],
            [
                'project_id' => $projects->first()?->id,
                'hours' => 6.5,
                'billable' => true,
                'hourly_rate' => $employeeModels[0]->hourly_rate,
                'notes' => 'Seeded labor entry.',
            ]
        );

        $invoice = Invoice::query()->orderBy('id')->first();
        if ($invoice) {
            InvoiceItem::query()->where('invoice_id', $invoice->id)->delete();
            InvoiceItem::query()->create([
                'invoice_id' => $invoice->id,
                'product_id' => $products->first()?->id,
                'description' => 'Primary billed service',
                'qty' => 1,
                'unit_price' => $invoice->subtotal,
                'line_total' => $invoice->subtotal,
            ]);
            if (! $invoice->payment_terms) {
                $invoice->update(['payment_terms' => 'Net 15']);
            }
        }

        ActivityLog::query()->updateOrCreate(
            ['event' => 'seed.ops', 'description' => 'Business ops demo data loaded'],
            [
                'user_id' => $admin?->id,
                'subject_type' => 'system',
                'subject_id' => 0,
                'properties' => ['modules' => ['leads', 'estimates', 'work_orders', 'vendors', 'employees']],
            ]
        );
    }
}
