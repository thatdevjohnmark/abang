<?php

namespace App\Console\Commands;

use App\Services\DriverLocationService;
use App\Services\ReservationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GenerateSystemReport extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'abang:report 
                            {--format=table : Output format (table, json, csv)}
                            {--save : Save report to file}';

    /**
     * The console command description.
     */
    protected $description = 'Generate comprehensive system performance and usage report';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating ABANG Transportation System Report...');
        $this->newLine();

        $format = $this->option('format');
        $save = $this->option('save');

        // Collect system data
        $report = $this->collectSystemData();

        // Display report
        $this->displayReport($report, $format);

        // Save report if requested
        if ($save) {
            $this->saveReport($report, $format);
        }

        return 0;
    }

    /**
     * Collect comprehensive system data
     */
    private function collectSystemData(): array
    {
        $driverLocationService = app(DriverLocationService::class);
        $reservationService = app(ReservationService::class);

        return [
            'timestamp' => now()->toISOString(),
            'system_info' => [
                'app_name' => config('app.name'),
                'app_version' => config('app.version', '1.0.0'),
                'environment' => config('app.env'),
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
            ],
            'location_statistics' => $driverLocationService->getLocationStatistics(),
            'reservation_statistics' => $reservationService->getReservationStatistics(),
            'cache_statistics' => $this->getCacheStatistics(),
            'database_statistics' => $this->getDatabaseStatistics(),
        ];
    }

    /**
     * Display report in specified format
     */
    private function displayReport(array $report, string $format): void
    {
        switch ($format) {
            case 'json':
                $this->line(json_encode($report, JSON_PRETTY_PRINT));
                break;
            case 'csv':
                $this->displayCsvReport($report);
                break;
            default:
                $this->displayTableReport($report);
        }
    }

    /**
     * Display report in table format
     */
    private function displayTableReport(array $report): void
    {
        $this->info('=== ABANG TRANSPORTATION SYSTEM REPORT ===');
        $this->newLine();

        // System Information
        $this->info('System Information:');
        $this->table(
            ['Property', 'Value'],
            collect($report['system_info'])->map(fn($value, $key) => [$key, $value])->toArray()
        );
        $this->newLine();

        // Location Statistics
        $this->info('Driver Location Statistics:');
        $this->table(
            ['Metric', 'Value'],
            collect($report['location_statistics'])->map(fn($value, $key) => [$key, $value])->toArray()
        );
        $this->newLine();

        // Reservation Statistics
        $this->info('Reservation Statistics:');
        $this->table(
            ['Metric', 'Value'],
            collect($report['reservation_statistics'])->map(fn($value, $key) => [$key, $value])->toArray()
        );
        $this->newLine();

        // Cache Statistics
        $this->info('Cache Statistics:');
        $this->table(
            ['Metric', 'Value'],
            collect($report['cache_statistics'])->map(fn($value, $key) => [$key, $value])->toArray()
        );
        $this->newLine();

        // Database Statistics
        $this->info('Database Statistics:');
        $this->table(
            ['Metric', 'Value'],
            collect($report['database_statistics'])->map(fn($value, $key) => [$key, $value])->toArray()
        );
    }

    /**
     * Display report in CSV format
     */
    private function displayCsvReport(array $report): void
    {
        $this->line('Metric,Value');
        
        foreach ($report['system_info'] as $key => $value) {
            $this->line("system_info.{$key},{$value}");
        }
        
        foreach ($report['location_statistics'] as $key => $value) {
            $this->line("location_statistics.{$key},{$value}");
        }
        
        foreach ($report['reservation_statistics'] as $key => $value) {
            $this->line("reservation_statistics.{$key},{$value}");
        }
        
        foreach ($report['cache_statistics'] as $key => $value) {
            $this->line("cache_statistics.{$key},{$value}");
        }
        
        foreach ($report['database_statistics'] as $key => $value) {
            $this->line("database_statistics.{$key},{$value}");
        }
    }

    /**
     * Save report to file
     */
    private function saveReport(array $report, string $format): void
    {
        $filename = 'abang_report_' . now()->format('Y-m-d_H-i-s') . '.' . $format;
        $filepath = storage_path('reports/' . $filename);
        
        // Ensure directory exists
        if (!is_dir(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }

        $content = match ($format) {
            'json' => json_encode($report, JSON_PRETTY_PRINT),
            'csv' => $this->generateCsvContent($report),
            default => $this->generateTextContent($report),
        };

        file_put_contents($filepath, $content);
        $this->info("Report saved to: {$filepath}");
    }

    /**
     * Get cache statistics
     */
    private function getCacheStatistics(): array
    {
        try {
            $redis = Cache::getRedis();
            $info = $redis->info();
            
            return [
                'redis_version' => $info['redis_version'] ?? 'N/A',
                'used_memory' => $info['used_memory_human'] ?? 'N/A',
                'connected_clients' => $info['connected_clients'] ?? 'N/A',
                'total_commands_processed' => $info['total_commands_processed'] ?? 'N/A',
                'keyspace_hits' => $info['keyspace_hits'] ?? 'N/A',
                'keyspace_misses' => $info['keyspace_misses'] ?? 'N/A',
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'Unable to retrieve cache statistics: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get database statistics
     */
    private function getDatabaseStatistics(): array
    {
        try {
            return [
                'connection' => config('database.default'),
                'driver' => config('database.connections.' . config('database.default') . '.driver'),
                'database' => config('database.connections.' . config('database.default') . '.database'),
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'Unable to retrieve database statistics: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate CSV content
     */
    private function generateCsvContent(array $report): string
    {
        $lines = ['Metric,Value'];
        
        foreach ($report['system_info'] as $key => $value) {
            $lines[] = "system_info.{$key},{$value}";
        }
        
        foreach ($report['location_statistics'] as $key => $value) {
            $lines[] = "location_statistics.{$key},{$value}";
        }
        
        foreach ($report['reservation_statistics'] as $key => $value) {
            $lines[] = "reservation_statistics.{$key},{$value}";
        }
        
        foreach ($report['cache_statistics'] as $key => $value) {
            $lines[] = "cache_statistics.{$key},{$value}";
        }
        
        foreach ($report['database_statistics'] as $key => $value) {
            $lines[] = "database_statistics.{$key},{$value}";
        }
        
        return implode("\n", $lines);
    }

    /**
     * Generate text content
     */
    private function generateTextContent(array $report): string
    {
        $content = "ABANG TRANSPORTATION SYSTEM REPORT\n";
        $content .= "Generated: {$report['timestamp']}\n\n";
        
        $content .= "SYSTEM INFORMATION:\n";
        foreach ($report['system_info'] as $key => $value) {
            $content .= "  {$key}: {$value}\n";
        }
        
        $content .= "\nLOCATION STATISTICS:\n";
        foreach ($report['location_statistics'] as $key => $value) {
            $content .= "  {$key}: {$value}\n";
        }
        
        $content .= "\nRESERVATION STATISTICS:\n";
        foreach ($report['reservation_statistics'] as $key => $value) {
            $content .= "  {$key}: {$value}\n";
        }
        
        $content .= "\nCACHE STATISTICS:\n";
        foreach ($report['cache_statistics'] as $key => $value) {
            $content .= "  {$key}: {$value}\n";
        }
        
        $content .= "\nDATABASE STATISTICS:\n";
        foreach ($report['database_statistics'] as $key => $value) {
            $content .= "  {$key}: {$value}\n";
        }
        
        return $content;
    }
}
