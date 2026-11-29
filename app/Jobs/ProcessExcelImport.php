<?php

// 1. Create a Job class - Run: php artisan make:job ProcessExcelImport
// app/Jobs/ProcessExcelImport.php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Receipt;
use App\Models\ReceiptFile;
use App\Models\ImportProgress; // We'll create this model

class ProcessExcelImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600; // 1 hour timeout
    public $tries = 3;
    
    protected $filePath;
    protected $userId;
    protected $importId;
    protected $originalFilename;

    public function __construct($filePath, $userId, $importId, $originalFilename)
    {
        $this->filePath = $filePath;
        $this->userId = $userId;
        $this->importId = $importId;
        $this->originalFilename = $originalFilename;
    }

   public function handle()
    {
        $importProgress = ImportProgress::find($this->importId);
        session(['import_id' => $importProgress]);
        try {
            $this->updateProgress($importProgress, 'processing', 'Starting import process...', 0);
            
            Log::info('Starting background Excel import process', [
                'user_id' => $this->userId,
                'import_id' => $this->importId,
                'file_path' => $this->filePath,
                'timestamp' => now()
            ]);

            // Load the Excel file
            $spreadsheet = IOFactory::load($this->filePath);
            $worksheetNames = $spreadsheet->getSheetNames();
            $totalSheets = count($worksheetNames);
            
            $this->updateProgress($importProgress, 'processing', "Found {$totalSheets} sheet(s). Processing...", 10);
            
            Log::info('Excel file loaded successfully', [
                'total_sheets' => $totalSheets,
                'worksheet_names' => $worksheetNames,
                'import_id' => $this->importId
            ]);
            
            // Start a database transaction
            DB::beginTransaction();
            
            $overallSuccessCount = 0;
            $overallErrorCount = 0;
            $allErrors = [];
            $sheetResults = [];
            
            // Process each worksheet
            foreach ($worksheetNames as $sheetIndex => $sheetName) {
                $sheetProgress = (($sheetIndex + 1) / $totalSheets) * 80; // 80% for processing, 20% for completion
                $this->updateProgress($importProgress, 'processing', "Processing sheet: {$sheetName}", 10 + $sheetProgress);
                
                Log::info("Processing sheet: $sheetName", [
                    'sheet_index' => $sheetIndex,
                    'sheet_name' => $sheetName,
                    'import_id' => $this->importId
                ]);
                
                try {
                    // Set active sheet
                    $spreadsheet->setActiveSheetIndex($sheetIndex);
                    $worksheet = $spreadsheet->getActiveSheet();
                    
                    // Get the highest row and column numbers
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();
                    
                    // Skip sheets with no data
                    if ($highestRow < 2) {
                        $sheetResults[$sheetName] = [
                            'success_count' => 0,
                            'error_count' => 0,
                            'status' => 'skipped',
                            'message' => 'No data rows found'
                        ];
                        continue;
                    }
                    
                    $sheetSuccessCount = 0;
                    $sheetErrorCount = 0;
                    $sheetErrors = [];
                    
                    // Process each row in the current sheet
                    for ($row = 2; $row <= $highestRow; $row++) {
                        try {
                            // Update progress for large sheets
                            if ($row % 50 === 0) {
                                $rowProgress = (($row - 2) / ($highestRow - 1)) * 10; // 10% per sheet
                                $totalProgress = 10 + ($sheetIndex * 10) + $rowProgress;
                                $this->updateProgress($importProgress, 'processing', "Processing sheet '{$sheetName}' - Row {$row}/{$highestRow}", $totalProgress);
                            }
                            
                            // Extract data from row (same logic as original)
                            $monthRaw = trim($worksheet->getCell('A' . $row)->getValue());
                            $dateIssuedRaw = $worksheet->getCell('C' . $row)->getValue();
                            
                            // Process the row data (same as original implementation)
                            $result = $this->processRowData($worksheet, $row, $monthRaw, $dateIssuedRaw);
                            
                            if ($result['success']) {
                                $sheetSuccessCount++;
                                Log::debug("Sheet '$sheetName', row #$row: Successfully processed", ['import_id' => $this->importId]);
                            } else {
                                $sheetErrors[] = $result['error'];
                                $sheetErrorCount++;
                            }
                            
                        } catch (\Exception $e) {
                            $errorMessage = "Sheet '$sheetName', row #$row: " . $e->getMessage();
                            Log::error("Sheet '$sheetName', row #$row processing failed", [
                                'error' => $e->getMessage(),
                                'import_id' => $this->importId,
                                'trace' => $e->getTraceAsString()
                            ]);
                            $sheetErrors[] = $errorMessage;
                            $sheetErrorCount++;
                        }
                    }
                    
                    // Record sheet results
                    $sheetResults[$sheetName] = [
                        'success_count' => $sheetSuccessCount,
                        'error_count' => $sheetErrorCount,
                        'status' => $sheetErrorCount > 0 ? 'partial' : 'success',
                        'message' => "Processed $sheetSuccessCount records with $sheetErrorCount errors"
                    ];
                    
                    $overallSuccessCount += $sheetSuccessCount;
                    $overallErrorCount += $sheetErrorCount;
                    $allErrors = array_merge($allErrors, $sheetErrors);
                    
                } catch (\Exception $e) {
                    $errorMessage = "Sheet '$sheetName': Critical error - " . $e->getMessage();
                    Log::error("Sheet '$sheetName' processing failed", [
                        'error' => $e->getMessage(),
                        'import_id' => $this->importId,
                        'trace' => $e->getTraceAsString()
                    ]);
                    $allErrors[] = $errorMessage;
                    $overallErrorCount++;
                    
                    $sheetResults[$sheetName] = [
                        'success_count' => 0,
                        'error_count' => 1,
                        'status' => 'failed',
                        'message' => $errorMessage
                    ];
                }
            }
            
            // Finalize the import
            if ($overallErrorCount === 0) {
                DB::commit();
                $this->updateProgress($importProgress, 'completed', "Successfully imported {$overallSuccessCount} invoices from {$totalSheets} sheet(s)", 100, $overallSuccessCount, $overallErrorCount, $sheetResults);
                session()->forget('import_id');
                Log::info('Background import completed successfully', [
                    'imported_invoices' => $overallSuccessCount,
                    'processed_sheets' => $totalSheets,
                    'import_id' => $this->importId
                ]);
            } else {
                DB::rollback();
                $this->updateProgress($importProgress, 'failed', "Import failed: {$overallErrorCount} errors across {$totalSheets} sheet(s)", 100, $overallSuccessCount, $overallErrorCount, $sheetResults, $allErrors);
                
                Log::warning('Background import failed', [
                    'overall_error_count' => $overallErrorCount,
                    'import_id' => $this->importId,
                    'errors' => $allErrors
                ]);
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            $this->updateProgress($importProgress, 'failed', 'Import failed: ' . $e->getMessage(), 100, 0, 1, [], [$e->getMessage()]);
            
            Log::error('Background Excel Import critical error', [
                'error' => $e->getMessage(),
                'import_id' => $this->importId,
                'user_id' => $this->userId,
                'trace' => $e->getTraceAsString()
            ]);
        } finally {
            // Clean up temporary file
            if (Storage::exists($this->filePath)) {
                Storage::delete($this->filePath);
            }
        }
    }
    
  
    
    public function failed(\Exception $exception)
    {
        $importProgress = ImportProgress::find($this->importId);
        $this->updateProgress($importProgress, 'failed', 'Import job failed: ' . $exception->getMessage(), 100, 0, 1, [], [$exception->getMessage()]);
        
        Log::error('Background Excel Import job failed', [
            'import_id' => $this->importId,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
        
        // Clean up temporary file
        if (Storage::exists($this->filePath)) {
            Storage::delete($this->filePath);
        }
    }
    
    private function updateProgress($importProgress, $status, $message, $percentage, $successCount = null, $errorCount = null, $sheetResults = null, $errors = null)
    {
        if ($importProgress) {
            $importProgress->update([
                'status' => $status,
                'progress_percentage' => $percentage,
                'current_message' => $message,
                'success_count' => $successCount ?? $importProgress->success_count,
                'error_count' => $errorCount ?? $importProgress->error_count,
                'sheet_results' => $sheetResults ? json_encode($sheetResults) : $importProgress->sheet_results,
                'errors' => $errors ? json_encode($errors) : $importProgress->errors,
                'updated_at' => now()
            ]);
        }
    }
    
private function processRowData($worksheet, $row, $monthRaw, $dateIssuedRaw)
{
    try {
        // Get cell values (same as original)
        $invoiceCell = $worksheet->getCell('B' . $row);
        $invoiceNo = $invoiceCell->getValue();
        $googleDriveLink = null;
        
        if ($invoiceCell->getHyperlink()) {
            $googleDriveLink = $invoiceCell->getHyperlink()->getUrl();
        }
        
        // Process date (same logic as original)
        $dateIssued = $worksheet->getCell('C' . $row)->getValue();
        $currency = $worksheet->getCell('D' . $row)->getValue();
        $amountRaw = $worksheet->getCell('E' . $row)->getValue();
        $statusRaw = $worksheet->getCell('F' . $row)->getValue();
        $status = ucfirst(strtolower(trim($statusRaw)));
        $clientName = $worksheet->getCell('G' . $row)->getValue();
        $description = $worksheet->getCell('H' . $row)->getValue();
        $expensesRaw = $worksheet->getCell('I' . $row)->getValue();
        $revenueRemarks = $worksheet->getCell('J' . $row)->getValue();
        
        // Skip empty rows
        if (empty($invoiceNo) && empty($clientName) && empty($dateIssued)) {
            return ['success' => true, 'skipped' => true];
        }
        
        // Date parsing (same as original)
        $parsedDate = $this->parseDate($dateIssued);
        
        // Validation (same as original)
        $invoiceNoClean = trim((string)$invoiceNo);
        $clientNameClean = trim((string)$clientName);
        
        if (empty($invoiceNoClean) || empty($clientNameClean) || empty($parsedDate)) {
            return ['success' => false, 'error' => "Row #$row: Missing required fields"];
        }
        
        // Check for duplicate invoice
        $existingInvoice = Invoice::where('invoice_no', $invoiceNoClean)->first();
        if ($existingInvoice) {
            return ['success' => false, 'error' => "Row #$row: Invoice $invoiceNoClean already exists"];
        }
        
        // Process amount with proper decimal handling
        $amount = $this->processDecimalValue($amountRaw);
        $expenses = $this->processDecimalValue($expensesRaw);
        
        // Debug logging to track the exact values
        Log::info("Processing invoice amounts", [
            'row' => $row,
            'original_amount' => $amountRaw,
            'processed_amount' => $amount,
            'original_expenses' => $expensesRaw,
            'processed_expenses' => $expenses,
            'amount_type' => gettype($amount),
            'invoice_no' => $invoiceNoClean,
            'import_id' => $this->importId
        ]);
        
        // Create client and invoice (same as original)
        $clientModel = Client::firstOrCreate(['client_name' => $clientNameClean]);
        
        // Download PDF if needed
        $pdfPath = null;
        if ($googleDriveLink) {
            try {
                $pdfPath = $this->downloadPdfFromGoogleDrive($googleDriveLink, $invoiceNoClean);
            } catch (\Exception $e) {
                Log::warning("PDF download failed for invoice {$invoiceNoClean}", ['error' => $e->getMessage()]);
            }
        }
        
        // Create invoice
        $invoiceData = [
            'invoice_no' => $invoiceNoClean,
            'date_issued' => $parsedDate,
            'currency' => !empty($currency) ? trim($currency) : 'USD',
            'amount' => $amount,  // Now properly formatted to 2 decimal places
            'status' => $status,
            'client_id' => $clientModel->id,
            'description' => !empty($description) ? trim($description) : '',
            'expenses' => $expenses,  // Now properly formatted to 2 decimal places
            // Column J mixes numbers with remarks (e.g. "REVISED"). Only numbers belong in revenue;
            // the remark text itself is kept on the receipt created below.
            'revenue' => $this->processDecimalValue($revenueRemarks),
            'user_id' => $this->userId,
            'gross_month' => $this->calculateGrossMonth($monthRaw, $dateIssued),
            'special_mention' => null,
            'company_address_id' => null,
        ];
        
        $invoice = Invoice::create($invoiceData);
        
        // Create receipt
        $receipt = Receipt::create(['invoice_id' => $invoice->id]);
        
        // Create receipt file if PDF was downloaded
        if ($pdfPath || $googleDriveLink) {
            ReceiptFile::create([
                'receipt_id' => $receipt->id,
                'file_path' => $pdfPath,
                'google_drive_link' => $googleDriveLink
            ]);
        }
        
        // Create receipt with remarks if needed
        if (!empty($revenueRemarks)) {
            Receipt::create([
                'invoice_id' => $invoice->id,
                'remarks' => trim($revenueRemarks),
                'grand_total' => $amount,  // Use the properly formatted amount
                'description' => !empty($description) ? trim($description) : ''
            ]);
        }
        
        return ['success' => true];
        
    } catch (\Exception $e) {
        return ['success' => false, 'error' => "Row #$row: " . $e->getMessage()];
    }
}


    private function processDecimalValue($value)
{
    if (empty($value) || !is_numeric($value)) {
        return '0.00';
    }
    
    // Convert to string first to avoid float precision issues
    $stringValue = (string)$value;
    
    // Handle scientific notation if present
    if (strpos(strtolower($stringValue), 'e') !== false) {
        $stringValue = sprintf('%.10f', (float)$value);
    }
    
    // Use bcmath for precise decimal handling if available
    if (function_exists('bcadd')) {
        // bcmath works with strings and maintains precision
        return bcadd($stringValue, '0.00', 2);
    }
    
    // Fallback: use number_format to ensure 2 decimal places
    // This truncates rather than rounds if there are more than 2 decimal places
    $decimalValue = (float)$stringValue;
    
    // To avoid rounding, truncate to 2 decimal places manually
    $truncated = floor($decimalValue * 100) / 100;
    
    return number_format($truncated, 2, '.', '');
}
    
    private function parseDate($dateIssued)
    {
        // Same date parsing logic as original
        $parsedDate = null;
        
        try {
            if ($dateIssued instanceof \DateTime) {
                $parsedDate = $dateIssued->format('Y-m-d');
            } elseif (is_numeric($dateIssued)) {
                $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateIssued);
                $parsedDate = $excelDate->format('Y-m-d');
            } elseif (is_string($dateIssued) && !empty($dateIssued)) {
                $dateFormats = ['Y-m-d', 'm/d/Y', 'd/m/Y', 'Y/m/d', 'm-d-Y', 'd-m-Y'];
                
                foreach ($dateFormats as $format) {
                    $date = \DateTime::createFromFormat($format, $dateIssued);
                    if ($date !== false) {
                        $parsedDate = $date->format('Y-m-d');
                        break;
                    }
                }
                
                if ($parsedDate === null) {
                    $timestamp = strtotime($dateIssued);
                    if ($timestamp !== false) {
                        $parsedDate = date('Y-m-d', $timestamp);
                    }
                }
            }
            
            if ($parsedDate === null) {
                throw new \Exception("Invalid date format: " . var_export($dateIssued, true));
            }
            
        } catch (\Exception $e) {
            throw new \Exception("Date parsing failed: " . $e->getMessage());
        }
        
        return $parsedDate;
    }
    
    private function calculateGrossMonth($monthRaw, $dateIssued)
    {
        // Same gross month calculation logic as original
        try {
            if (is_numeric($dateIssued)) {
                $invoiceDate = \Carbon\Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateIssued)
                );
            } else {
                $invoiceDate = \Carbon\Carbon::parse($dateIssued);
            }
            $year = $invoiceDate->year;
        } catch (\Exception $e) {
            $year = date('Y');
        }
        
        $monthNumber = null;
        if (is_numeric($monthRaw)) {
            $monthNumber = str_pad($monthRaw, 2, '0', STR_PAD_LEFT);
        } elseif (!empty($monthRaw) && strtotime("1 $monthRaw") !== false) {
            $monthNumber = date('m', strtotime("1 $monthRaw"));
        } else {
            $monthNumber = '01';
        }
        
        return "{$year}-{$monthNumber}-01";
    }
    
    private function downloadPdfFromGoogleDrive($googleDriveLink, $invoiceNo)
    {
        // Same PDF download logic as original
        $fileId = $this->extractGoogleDriveFileId($googleDriveLink);
        
        if (!$fileId) {
            throw new \Exception("Could not extract file ID from Google Drive link");
        }
        
        $downloadUrl = "https://drive.google.com/uc?export=download&id=" . $fileId;
        // Private storage: invoice PDFs are served only through the authorized files.invoice-pdf route.
        $storageDir = \App\Support\StoredFiles::newPath('receipts');
        
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0755, true);
        }
        
        $version = 1;
        $filename = $invoiceNo . '_ver_' . $version . '.pdf';
        $fullSystemPath = $storageDir . '/' . $filename;
        $relativePath = 'storage/receipts/' . $filename;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $downloadUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        // Trust the OS certificate store too, so verification works on Windows PHP builds that ship
        // without a CA bundle (no effect where curl already uses the system bundle).
        if (defined('CURLSSLOPT_NATIVE_CA')) {
            curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        
        $pdfContent = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        if ($error) {
            throw new \Exception("cURL error: " . $error);
        }
        
        if ($httpCode !== 200) {
            throw new \Exception("HTTP error: " . $httpCode);
        }
        
        if (empty($pdfContent)) {
            throw new \Exception("Empty file content");
        }
        
        if (substr($pdfContent, 0, 4) !== '%PDF') {
            throw new \Exception("Downloaded file is not a valid PDF");
        }
        
        if (file_put_contents($fullSystemPath, $pdfContent) === false) {
            throw new \Exception("Failed to save PDF file");
        }
        
        return $relativePath;
    }
    
    private function extractGoogleDriveFileId($url)
    {
        // Same file ID extraction logic as original
        $patterns = [
            '/\/d\/([a-zA-Z0-9-_]+)/',
            '/id=([a-zA-Z0-9-_]+)/',
            '/\/file\/d\/([a-zA-Z0-9-_]+)/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }
}
