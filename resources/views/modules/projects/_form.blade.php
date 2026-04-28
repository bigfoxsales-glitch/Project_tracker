@csrf
<div class="grid gap-4 md:grid-cols-2">
    <label class="block"><span class="form-label">Customer</span><select name="customer_id" class="form-control">@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id',$project->customer_id ?? '')==$customer->id)>{{ $customer->name }}</option>@endforeach</select></label>
    <label class="block"><span class="form-label">Manager</span><select name="manager_id" class="form-control">@foreach($managers as $manager)<option value="{{ $manager->id }}" @selected(old('manager_id',$project->manager_id ?? '')==$manager->id)>{{ $manager->name }}</option>@endforeach</select></label>
    <label class="block"><span class="form-label">SO Number</span><input class="form-control" name="sales_order_number" value="{{ old('sales_order_number',$project->sales_order_number ?? '') }}" required></label>
    <label class="block"><span class="form-label">Title</span><input class="form-control" name="title" value="{{ old('title',$project->title ?? '') }}" required></label>
    <label class="block"><span class="form-label">Priority</span><select name="priority" class="form-control">@foreach(['low','normal','high','urgent'] as $priority)<option value="{{ $priority }}" @selected(old('priority',$project->priority ?? 'normal')===$priority)>{{ ucfirst($priority) }}</option>@endforeach</select></label>
    <label class="block"><span class="form-label">Status</span><select name="status" class="form-control">@foreach(['draft','active','on_hold','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(old('status',$project->status ?? 'active')===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>@endforeach</select></label>
    <label class="block"><span class="form-label">SO Value</span><input class="form-control" type="number" step="0.01" name="so_value" value="{{ old('so_value',$project->so_value ?? 0) }}" required></label>
    <label class="block"><span class="form-label">Budget Limit</span><input class="form-control" type="number" step="0.01" name="budget_limit" value="{{ old('budget_limit',$project->budget_limit ?? 0) }}" required></label>
    <label class="block"><span class="form-label">Start Date</span><input class="form-control" type="date" name="start_date" value="{{ old('start_date',isset($project) ? optional($project->start_date)->format('Y-m-d') : now()->format('Y-m-d')) }}"></label>
    <label class="block"><span class="form-label">Target Date</span><input class="form-control" type="date" name="target_date" value="{{ old('target_date',isset($project) ? optional($project->target_date)->format('Y-m-d') : now()->addDays(15)->format('Y-m-d')) }}" required></label>
    <label class="block md:col-span-2"><span class="form-label">Scope</span><textarea class="form-control" name="scope">{{ old('scope',$project->scope ?? '') }}</textarea></label>
</div>
<button class="btn-primary mt-4">Save</button>
