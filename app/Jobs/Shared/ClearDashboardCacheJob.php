<?php

namespace App\Jobs\Shared;

use App\Domain\Dashboard\Services\DashboardService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ClearDashboardCacheJob implements ShouldQueue
{
    use Queueable;
    public function __construct(public ?int $branchId = null) {}
    public function handle(DashboardService $dashboard): void { $dashboard->clearCache($this->branchId); }
}
