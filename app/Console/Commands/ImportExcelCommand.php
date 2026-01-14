<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ExcelImportService;
use Illuminate\Support\Facades\Log;

class ImportExcelCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'siphama:import-excel {file : The path to the excel file} {--sheet=all : Sheet name to import, or "all"}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Data Serangan OPT dari File Excel';

    protected $importService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(ExcelImportService $importService)
    {
        parent::__construct();
        $this->importService = $importService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $filePath = $this->argument('file');
        $sheetName = $this->option('sheet');

        if (!file_exists($filePath)) {
            $this->error("File not found: $filePath");
            return 1;
        }

        $this->info("Starting import process...");
        $this->info("File: $filePath");
        $this->info("Target Sheet: $sheetName");

        try {
            $result = $this->importService->import($filePath, $sheetName, $this); // Pass command instance for progress bar output
            
            $this->info("Import completed successfully!");
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Total Rows Processed', $result['processed']],
                    ['Successful Inserts', $result['success']],
                    ['Failed Rows', $result['failed']],
                ]
            );

            if ($result['failed'] > 0) {
                $this->warn("Failed Rows Details:");
                $errors = $this->importService->getErrors(); // Need to implement getErrors getter
                foreach (array_slice($errors, 0, 10) as $error) {
                    $this->error($error);
                }
                if (count($errors) > 10) {
                    $this->line("... and " . (count($errors) - 10) . " more errors.");
                }
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("An error occurred during import: " . $e->getMessage());
            Log::error($e);
            return 1;
        }
    }
}
