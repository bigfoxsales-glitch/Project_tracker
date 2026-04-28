<?php

namespace Tests\Feature;

use App\Domain\Expenses\Models\Expense;
use App\Domain\Expenses\Models\ExpenseCategory;
use App\Domain\Projects\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertOk()->assertSee('BigFox Project Tracking');
    }

    public function test_admin_can_view_dashboard(): void
    {
        $admin = User::where('email', 'admin@bigfox.test')->firstOrFail();
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Dashboard');
    }

    public function test_admin_can_create_project(): void
    {
        $admin = User::where('email', 'admin@bigfox.test')->firstOrFail();
        $pm = User::where('email', 'pm@bigfox.test')->firstOrFail();
        $customer = \App\Domain\Projects\Models\Customer::firstOrFail();
        $this->actingAs($admin)->post('/projects', [
            'customer_id' => $customer->id,
            'manager_id' => $pm->id,
            'sales_order_number' => 'SO-TEST-001',
            'title' => 'Test Project',
            'priority' => 'normal',
            'so_value' => 100000,
            'budget_limit' => 75000,
            'target_date' => now()->addDays(10)->format('Y-m-d'),
        ])->assertRedirect();
        $this->assertDatabaseHas('projects', ['sales_order_number' => 'SO-TEST-001']);
    }

    public function test_expense_approval_updates_project_totals(): void
    {
        $admin = User::where('email', 'admin@bigfox.test')->firstOrFail();
        $project = Project::firstOrFail();
        $category = ExpenseCategory::firstOrFail();
        $expense = Expense::create([
            'branch_id' => $project->branch_id,
            'project_id' => $project->id,
            'expense_category_id' => $category->id,
            'expense_date' => today(),
            'description' => 'Fuel',
            'amount' => 100,
            'tax_amount' => 18,
            'total_amount' => 118,
            'approval_status' => 'pending',
            'submitted_by' => $admin->id,
        ]);
        $this->actingAs($admin)->post(route('expenses.approve', $expense))->assertRedirect();
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'approved_expense_total' => 118]);
    }
}
