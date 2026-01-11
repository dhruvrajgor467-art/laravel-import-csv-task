<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\ImportReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportOrdersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $path;
    public int $reportId;

    public int $timeout = 0; // long-running job
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(string $path,int $reportId)
    {
        $this->path = $path;
        $this->reportId = $reportId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $report = ImportReport::findOrFail($this->reportId);

        if (!Storage::disk('local')->exists($this->path)) {
            throw new \Exception("CSV file not found: {$this->path}");
        }

        $fullPath = Storage::disk('local')->path($this->path);

        $handle = fopen($fullPath, 'r');

        fgetcsv($handle); 

        $chunkSize = 1000;
        $batch = [];
        $failedRows = [];

        while (($row = fgetcsv($handle)) !== false) {
            try {

                if (count($row) < 14) {
                    throw new \Exception('Invalid column count');
                }

                if (empty($row[6])) {
                    throw new \Exception('Order ID missing');
                }
                
                $batch[] = $this->mapRow($row);

                if (count($batch) === $chunkSize) {
                    $this->processChunk($batch, $report, $failedRows);
                    $batch = [];
                }
            } catch (\Throwable $e) {
                $failedRows[] = [
                    'order_id' => $row[6] ?? null,
                    'error' => $e->getMessage(),
                ];

                $report->increment('failed');
            }
        }

        if (!empty($batch)) {
            $this->processChunk($batch, $report, $failedRows);
        }

        $report->update([
            'failed_rows' => $failedRows
        ]);

        fclose($handle);
    }

    private function processChunk(array $data, ImportReport $report, array &$failedRows): void
    {
        // DB::table('orders')->insertOrIgnore($data);

        // $orderIds = collect($data)->pluck('order_id');

        // $existing = DB::table('orders')
        //     ->whereIn('order_id', $orderIds)
        //     ->pluck('order_id')
        //     ->toArray();

        // $duplicates = count($data) - count($existing);
        // $imported = count($existing);

        // $report->increment('imported', $imported);
        // $report->increment('duplicates', $duplicates);
        $orderIds = collect($data)->pluck('order_id');

        // Find existing order IDs BEFORE insert
        $existingOrderIds = DB::table('orders')
            ->whereIn('order_id', $orderIds)
            ->pluck('order_id')
            ->toArray();

        $duplicates = 0;
        $insertData = [];

        foreach ($data as $row) {
            if (in_array($row['order_id'], $existingOrderIds)) {
                $duplicates++;
            } else {
                $insertData[] = $row;
            }
        }

        if (!empty($insertData)) {
            DB::table('orders')->insert($insertData);
        }

        // Update report counters
        $report->increment('imported', count($insertData));
        $report->increment('duplicates', $duplicates);
    }

    private function mapRow(array $row): array
    {
        return [
            'region' => $row[0],
            'country' => $row[1],
            'item_type' => $row[2],
            'sales_channel' => $row[3],
            'order_priority' => $row[4],
            'order_date' => date('Y-m-d', strtotime($row[5])),
            'order_id' => $row[6],
            'ship_date' => date('Y-m-d', strtotime($row[7])),
            'units_sold' => (int)$row[8],
            'unit_price' => $row[9],
            'unit_cost' => $row[10],
            'total_revenue' => $row[11],
            'total_cost' => $row[12],
            'total_profit' => $row[13],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
