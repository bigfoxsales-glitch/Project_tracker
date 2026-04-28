<?php

namespace App\Domain\Reports\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateReportExportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $name, public array $rows) {}

    public function handle(): void
    {
        $csv = implode(',', array_keys($this->rows[0] ?? ['status' => 'empty'])).PHP_EOL;
        foreach ($this->rows as $row) $csv .= implode(',', array_map(fn ($v) => '"'.str_replace('"', '""', (string) $v).'"', $row)).PHP_EOL;
        Storage::put('exports/'.$this->name.'-'.now()->format('YmdHis').'.csv', $csv);
    }
}
