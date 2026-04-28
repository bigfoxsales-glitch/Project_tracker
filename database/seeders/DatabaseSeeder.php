<?php

namespace Database\Seeders;

use App\Domain\Branches\Models\Branch;
use App\Domain\Expenses\Models\ExpenseCategory;
use App\Domain\Projects\Models\Customer;
use App\Domain\Projects\Models\DocumentCategory;
use App\Domain\Projects\Models\Project;
use App\Domain\Settings\Models\Setting;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::firstOrCreate(['code' => 'HO'], ['name' => 'Head Office', 'country' => 'India', 'is_active' => true]);

        $roleNames = ['Admin','Management','Project Manager','Accounts','Viewer'];
        foreach ($roleNames as $name) Role::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'is_system' => true]);

        $permissions = ['dashboard.view','projects.view','projects.create','projects.update','projects.delete','daily_updates.view','daily_updates.create','expenses.view','expenses.create','expenses.approve','reports.view','settings.manage'];
        foreach ($permissions as $slug) Permission::updateOrCreate(['slug' => $slug], ['name' => Str::headline(str_replace('.', ' ', $slug)), 'module' => explode('.', $slug)[0]]);
        Role::where('slug','admin')->first()->permissions()->sync(Permission::pluck('id'));
        Role::where('slug','project-manager')->first()->permissions()->sync(Permission::whereIn('slug', ['dashboard.view','projects.view','projects.create','projects.update','daily_updates.view','daily_updates.create','expenses.view','expenses.create'])->pluck('id'));
        Role::where('slug','accounts')->first()->permissions()->sync(Permission::whereIn('slug', ['dashboard.view','projects.view','expenses.view','expenses.create','expenses.approve','reports.view'])->pluck('id'));

        $admin = User::updateOrCreate(['email' => 'admin@bigfox.test'], ['branch_id' => $branch->id, 'role_id' => Role::where('slug','admin')->value('id'), 'name' => 'Admin User', 'password' => Hash::make('password'), 'is_active' => true, 'email_verified_at' => now()]);
        $manager = User::updateOrCreate(['email' => 'pm@bigfox.test'], ['branch_id' => $branch->id, 'role_id' => Role::where('slug','project-manager')->value('id'), 'name' => 'Project Manager', 'password' => Hash::make('password'), 'is_active' => true, 'email_verified_at' => now()]);

        foreach (['Fuel','Food','Labour','Material','Travel','Misc'] as $i => $name) ExpenseCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'is_active' => true, 'sort_order' => $i + 1]);
        foreach (['Sales Order','Drawing','Site Photo','Invoice','Bill','Completion Certificate','Other'] as $i => $name) DocumentCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'allowed_extensions' => ['pdf','jpg','jpeg','png','webp'], 'is_active' => true, 'sort_order' => $i + 1]);

        $customer = Customer::firstOrCreate(['name' => 'Demo Customer'], ['branch_id' => $branch->id, 'email' => 'customer@example.com', 'phone' => '9999999999', 'status' => 'active', 'created_by' => $admin->id]);
        Project::firstOrCreate(['sales_order_number' => 'SO-DEMO-001'], ['branch_id' => $branch->id, 'customer_id' => $customer->id, 'manager_id' => $manager->id, 'title' => 'Demo Installation Project', 'priority' => 'high', 'status' => 'active', 'health_status' => 'yellow', 'so_value' => 500000, 'budget_limit' => 350000, 'start_date' => now()->toDateString(), 'target_date' => now()->addDays(20)->toDateString(), 'created_by' => $admin->id, 'updated_by' => $admin->id]);

        Setting::updateOrCreate(['group' => 'dashboard', 'key' => 'tv_refresh_seconds'], ['value' => 60, 'type' => 'number', 'is_public' => true]);
    }
}
