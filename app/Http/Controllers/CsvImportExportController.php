<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use League\Csv\Writer;
use SplTempFileObject;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CsvImportExportController extends Controller
{
    /**
     * Show the import form
     */
    public function showImportForm()
    {
        return view('CSV.import-csv');
    }

    /**
     * Import CSV data
     */
    public function import(Request $request)
    {
        // Validate the uploaded file
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Get the uploaded file
            $file = $request->file('csv_file');
            
            // Create CSV reader
            $csv = Reader::createFromPath($file->getPathname(), 'r');
            $csv->setHeaderOffset(0); // First row as the header
            
            // Start a database transaction
            DB::beginTransaction();
            
            $successCount = 0;
            $errorCount = 0;
            $errors = [];
            
            // Process each row
            foreach ($csv as $index => $row) {
                try {
                    // Required fields validation
                    if (empty($row['Invoice no.']) || empty($row['Client']) || empty($row['Date Issued'])) {
                        $errors[] = "Row #" . ($index + 2) . ": Missing required fields";
                        $errorCount++;
                        continue;
                    }
                    
                    // Find or create client
                    $client = Client::firstOrCreate(
                        ['client_name' => $row['Client']]
                    );
                    
                    // Check if invoice already exists
                    $existingInvoice = Invoice::where('invoice_no', $row['Invoice no.'])->first();
                    if ($existingInvoice) {
                        $errors[] = "Row #" . ($index + 2) . ": Invoice " . $row['Invoice no.'] . " already exists";
                        $errorCount++;
                        continue;
                    }
                    
                    // Create invoice
                    $invoice = new Invoice([
                        'invoice_no' => $row['Invoice no.'],
                        'date_issued' => date('Y-m-d', strtotime($row['Date Issued'])),
                        'currency' => $row['Currency'] ?? 'USD',
                        'amount' => $row['Amount'] ?? 0,
                        'status' => $row['Status'] ?? 'pending',
                        'client_id' => $client->id,
                        'description' => $row['Description'] ?? '',
                        'expenses' => $row['Expenses'] ?? 0,
                        'revenue' => $row['Revenue'] ?? 0,
                        'user_id' => Auth::id()
                    ]);
                    
                    $invoice->save();
                    
                    // Create receipt if remarks exist
                    if (!empty($row['Remarks'])) {
                        $receipt = new Receipt([
                            'invoice_id' => $invoice->id,
                            'remarks' => $row['Remarks'],
                            'grand_total' => $row['Amount'] ?? 0,
                        ]);
                        
                        $receipt->save();
                    }
                    
                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = "Row #" . ($index + 2) . ": " . $e->getMessage();
                    $errorCount++;
                }
            }
            
            // Commit the transaction if no errors, otherwise rollback
            if ($errorCount === 0) {
                DB::commit();
                return redirect()->back()->with('success', "Successfully imported $successCount invoices.");
            } else {
                DB::rollback();
                return redirect()->back()
                    ->with('error', "Import failed: $errorCount errors. $successCount were valid.")
                    ->with('import_errors', $errors);
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('CSV Import error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Export all invoices to CSV
     * */


/**
 * Export invoices with links to receipt details
 */
public function exportInvoices()
{
    try {
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        
        // Set the first sheet as active and name it
        $invoiceSheet = $spreadsheet->getActiveSheet();
        $invoiceSheet->setTitle('Invoices');
        
        // Create second sheet for receipt details
        $receiptSheet = $spreadsheet->createSheet();
        $receiptSheet->setTitle('Receipt Details');
        
        // Add headers to invoice sheet
        $invoiceSheet->setCellValue('A1', 'Invoice no.');
        $invoiceSheet->setCellValue('B1', 'Date Issued');
        $invoiceSheet->setCellValue('C1', 'Currency');
        $invoiceSheet->setCellValue('D1', 'Amount');
        $invoiceSheet->setCellValue('E1', 'Status');
        $invoiceSheet->setCellValue('F1', 'Client');
        $invoiceSheet->setCellValue('G1', 'Description');
        $invoiceSheet->setCellValue('H1', 'Expenses');
        $invoiceSheet->setCellValue('I1', 'Revenue');
        $invoiceSheet->setCellValue('J1', 'Remarks');
        
        // Style header row
        $headerStyle = [
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFD9EAD3',
                ],
            ],
        ];
        $invoiceSheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        
        // Add headers to receipt sheet
        $receiptSheet->setCellValue('A1', 'Invoice no.');
        $receiptSheet->setCellValue('B1', 'Client');
        $receiptSheet->setCellValue('C1', 'Date Issued');
        $receiptSheet->setCellValue('D1', 'Trip Reference');
        $receiptSheet->setCellValue('E1', 'Operator');
        $receiptSheet->setCellValue('F1', 'Aircraft Type');
        $receiptSheet->setCellValue('G1', 'Aircraft Registry');
        $receiptSheet->setCellValue('H1', 'Remarks');
        $receiptSheet->setCellValue('I1', 'Payment Terms');
        $receiptSheet->setCellValue('J1', 'Grand Total');
        $receiptSheet->setCellValue('K1', 'Item Description');
        $receiptSheet->setCellValue('L1', 'Item Currency');
        $receiptSheet->setCellValue('M1', 'Item Unit Price');
        $receiptSheet->setCellValue('N1', 'Item Quantity');
        $receiptSheet->setCellValue('O1', 'Item Rate');
        $receiptSheet->setCellValue('P1', 'Item Total');
        
        // Style header row in receipt sheet
        $receiptSheet->getStyle('A1:P1')->applyFromArray($headerStyle);
        
        // Get all invoices with client and receipts relationships
        $invoices = Invoice::with(['client', 'receipts.receiptItems'])->get();
        
        // Variables to track row positions
        $invoiceRow = 2;
        $receiptRow = 2;
        $invoiceNoToReceiptRow = []; // To track receipt rows by invoice number

        // Add data rows to invoice sheet
        foreach ($invoices as $invoice) {
            // Format the date properly
            $formattedDate = date('Y-m-d', strtotime($invoice->date_issued));
            
            // Get the first receipt remarks if any exist
            $remarks = '';
            if ($invoice->receipts && $invoice->receipts->count() > 0) {
                $remarks = $invoice->receipts->first()->remarks ?? '';
            }
            
            // Insert invoice data
            $invoiceSheet->setCellValue('A' . $invoiceRow, $invoice->invoice_no);
            $invoiceSheet->setCellValue('B' . $invoiceRow, $formattedDate);
            $invoiceSheet->setCellValue('C' . $invoiceRow, $invoice->currency);
            $invoiceSheet->setCellValue('D' . $invoiceRow, $invoice->amount);
            $invoiceSheet->setCellValue('E' . $invoiceRow, $invoice->status);
            $invoiceSheet->setCellValue('F' . $invoiceRow, $invoice->client->client_name ?? '');
            $invoiceSheet->setCellValue('G' . $invoiceRow, $invoice->description);
            $invoiceSheet->setCellValue('H' . $invoiceRow, $invoice->expenses);
            $invoiceSheet->setCellValue('I' . $invoiceRow, $invoice->revenue);
            $invoiceSheet->setCellValue('J' . $invoiceRow, $remarks);
            
            // Keep track of first receipt row for this invoice
            $firstReceiptRowForInvoice = $receiptRow;
            
            // Add receipt data for this invoice to receipt sheet
            foreach ($invoice->receipts as $receipt) {
                // Remember where this invoice's receipt details start
                if (!isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                    $invoiceNoToReceiptRow[$invoice->invoice_no] = $receiptRow;
                }
                
                // Filter receipt items to include only active ones (where active_flag is not 0)
                $activeReceiptItems = $receipt->receiptItems->filter(function($item) {
                    return $item->active_flag != 0;
                });
                
                if (count($activeReceiptItems) > 0) {
                    // Add a row for each active receipt item
                    foreach ($activeReceiptItems as $item) {
                        $itemTotal = $item->unit_price * $item->quantity * ($item->rate / 100);
                        
                        $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                        $receiptSheet->setCellValue('B' . $receiptRow, $invoice->client->client_name ?? '');
                        $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                        $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                        $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                        $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                        $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                        $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                        $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                        $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                        $receiptSheet->setCellValue('K' . $receiptRow, $item->description);
                        $receiptSheet->setCellValue('L' . $receiptRow, $item->currency);
                        $receiptSheet->setCellValue('M' . $receiptRow, $item->unit_price);
                        $receiptSheet->setCellValue('N' . $receiptRow, $item->quantity);
                        $receiptSheet->setCellValue('O' . $receiptRow, $item->rate);
                        $receiptSheet->setCellValue('P' . $receiptRow, $itemTotal);
                        
                        $receiptRow++;
                    }
                } else {
                    // Add a row just for the receipt without items (or if all items were inactive)
                    $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                    $receiptSheet->setCellValue('B' . $receiptRow, $invoice->client->client_name ?? '');
                    $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                    $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                    $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                    $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                    $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                    $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                    $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                    $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                    
                    $receiptRow++;
                }
            }
            
            // Create hyperlink from invoice number to the receipt details
            if (isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                $linkToReceiptRow = $invoiceNoToReceiptRow[$invoice->invoice_no];
                $invoiceSheet->getCell('A' . $invoiceRow)->getHyperlink()
                    ->setUrl("sheet://'Receipt Details'!A$linkToReceiptRow");
                
                // Style the linked cell
                $invoiceSheet->getStyle('A' . $invoiceRow)->applyFromArray([
                    'font' => [
                        'color' => [
                            'argb' => Color::COLOR_BLUE,
                        ],
                        'underline' => true,
                    ],
                ]);
            }
            
            $invoiceRow++;
        }
        
        // Apply auto-size to all columns
        foreach (range('A', 'J') as $column) {
            $invoiceSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        foreach (range('A', 'P') as $column) {
            $receiptSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Add a note to explain that clicking on invoice numbers will show receipt details
        $invoiceSheet->setCellValue('A' . ($invoiceRow + 1), 'Note: Click on any invoice number to view its receipt details in the Receipt Details sheet.');
        $invoiceSheet->getStyle('A' . ($invoiceRow + 1))->applyFromArray([
            'font' => [
                'italic' => true,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_DARKRED,
                ],
            ],
        ]);
        $invoiceSheet->mergeCells('A' . ($invoiceRow + 1) . ':J' . ($invoiceRow + 1));
        
        // Generate filename
        $filename = 'invoices_with_receipts_' . date('Y-m-d_His') . '.xlsx';
        
        // Create Excel file
        $writer = new Xlsx($spreadsheet);
        
        // Set headers for download
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        // Save to temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');
        $writer->save($tempFile);
        
        // Return response
        return response()->download($tempFile, $filename, $headers)->deleteFileAfterSend(true);
        
    } catch (\Exception $e) {
        Log::error('Excel Export error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
    }
}

/**
 * Export invoices by client with links to receipts
 */
public function exportByClient(Request $request)
{
    try {
        $clientId = $request->input('client_id');
        
        if (!$clientId) {
            return redirect()->back()->with('error', 'Please select a client.');
        }
        
        $client = Client::findOrFail($clientId);
        
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        
        // Set the first sheet as active and name it
        $invoiceSheet = $spreadsheet->getActiveSheet();
        $invoiceSheet->setTitle('Invoices');
        
        // Create second sheet for receipt details
        $receiptSheet = $spreadsheet->createSheet();
        $receiptSheet->setTitle('Receipt Details');
        
        // Add headers to invoice sheet
        $invoiceSheet->setCellValue('A1', 'Invoice no.');
        $invoiceSheet->setCellValue('B1', 'Date Issued');
        $invoiceSheet->setCellValue('C1', 'Currency');
        $invoiceSheet->setCellValue('D1', 'Amount');
        $invoiceSheet->setCellValue('E1', 'Status');
        $invoiceSheet->setCellValue('F1', 'Client');
        $invoiceSheet->setCellValue('G1', 'Description');
        $invoiceSheet->setCellValue('H1', 'Expenses');
        $invoiceSheet->setCellValue('I1', 'Revenue');
        $invoiceSheet->setCellValue('J1', 'Remarks');
        
        // Style header row
        $headerStyle = [
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFD9EAD3',
                ],
            ],
        ];
        $invoiceSheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        
        // Add headers to receipt sheet
        $receiptSheet->setCellValue('A1', 'Invoice no.');
        $receiptSheet->setCellValue('B1', 'Client');
        $receiptSheet->setCellValue('C1', 'Date Issued');
        $receiptSheet->setCellValue('D1', 'Trip Reference');
        $receiptSheet->setCellValue('E1', 'Operator');
        $receiptSheet->setCellValue('F1', 'Aircraft Type');
        $receiptSheet->setCellValue('G1', 'Aircraft Registry');
        $receiptSheet->setCellValue('H1', 'Remarks');
        $receiptSheet->setCellValue('I1', 'Payment Terms');
        $receiptSheet->setCellValue('J1', 'Grand Total');
        $receiptSheet->setCellValue('K1', 'Item Description');
        $receiptSheet->setCellValue('L1', 'Item Currency');
        $receiptSheet->setCellValue('M1', 'Item Unit Price');
        $receiptSheet->setCellValue('N1', 'Item Quantity');
        $receiptSheet->setCellValue('O1', 'Item Rate');
        $receiptSheet->setCellValue('P1', 'Item Total');
        
        // Style header row in receipt sheet
        $receiptSheet->getStyle('A1:P1')->applyFromArray($headerStyle);
        
        // Get all invoices for the specific client with receipts relationship
        $invoices = Invoice::with(['receipts.receiptItems'])->where('client_id', $clientId)->get();
        
        // Variables to track row positions
        $invoiceRow = 2;
        $receiptRow = 2;
        $invoiceNoToReceiptRow = []; // To track receipt rows by invoice number
        
        // Add data rows to invoice sheet
        foreach ($invoices as $invoice) {
            // Format the date properly
            $formattedDate = date('Y-m-d', strtotime($invoice->date_issued));
            
            // Get the first receipt remarks if any exist
            $remarks = '';
            if ($invoice->receipts && $invoice->receipts->count() > 0) {
                $remarks = $invoice->receipts->first()->remarks ?? '';
            }
            
            // Insert invoice data
            $invoiceSheet->setCellValue('A' . $invoiceRow, $invoice->invoice_no);
            $invoiceSheet->setCellValue('B' . $invoiceRow, $formattedDate);
            $invoiceSheet->setCellValue('C' . $invoiceRow, $invoice->currency);
            $invoiceSheet->setCellValue('D' . $invoiceRow, $invoice->amount);
            $invoiceSheet->setCellValue('E' . $invoiceRow, $invoice->status);
            $invoiceSheet->setCellValue('F' . $invoiceRow, $client->client_name);
            $invoiceSheet->setCellValue('G' . $invoiceRow, $invoice->description);
            $invoiceSheet->setCellValue('H' . $invoiceRow, $invoice->expenses);
            $invoiceSheet->setCellValue('I' . $invoiceRow, $invoice->revenue);
            $invoiceSheet->setCellValue('J' . $invoiceRow, $remarks);
            
            // Keep track of first receipt row for this invoice
            $firstReceiptRowForInvoice = $receiptRow;
            
            // Add receipt data for this invoice to receipt sheet
            foreach ($invoice->receipts as $receipt) {
                // Remember where this invoice's receipt details start
                if (!isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                    $invoiceNoToReceiptRow[$invoice->invoice_no] = $receiptRow;
                }
                
                // Filter receipt items to include only active ones (where active_flag is not 0)
                $activeReceiptItems = $receipt->receiptItems->filter(function($item) {
                    return $item->active_flag != 0;
                });
                
                if (count($activeReceiptItems) > 0) {
                    // Add a row for each active receipt item
                    foreach ($activeReceiptItems as $item) {
                        $itemTotal = $item->unit_price * $item->quantity * ($item->rate / 100);
                        
                        $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                        $receiptSheet->setCellValue('B' . $receiptRow, $client->client_name);
                        $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                        $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                        $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                        $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                        $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                        $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                        $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                        $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                        $receiptSheet->setCellValue('K' . $receiptRow, $item->description);
                        $receiptSheet->setCellValue('L' . $receiptRow, $item->currency);
                        $receiptSheet->setCellValue('M' . $receiptRow, $item->unit_price);
                        $receiptSheet->setCellValue('N' . $receiptRow, $item->quantity);
                        $receiptSheet->setCellValue('O' . $receiptRow, $item->rate);
                        $receiptSheet->setCellValue('P' . $receiptRow, $itemTotal);
                        
                        $receiptRow++;
                    }
                } else {
                    // Add a row just for the receipt without items (or if all items were inactive)
                    $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                    $receiptSheet->setCellValue('B' . $receiptRow, $client->client_name);
                    $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                    $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                    $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                    $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                    $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                    $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                    $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                    $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                    
                    $receiptRow++;
                }
            }
            
            // Create hyperlink from invoice number to the receipt details
            if (isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                $linkToReceiptRow = $invoiceNoToReceiptRow[$invoice->invoice_no];
                $invoiceSheet->getCell('A' . $invoiceRow)->getHyperlink()
                    ->setUrl("sheet://'Receipt Details'!A$linkToReceiptRow");
                
                // Style the linked cell
                $invoiceSheet->getStyle('A' . $invoiceRow)->applyFromArray([
                    'font' => [
                        'color' => [
                            'argb' => Color::COLOR_BLUE,
                        ],
                        'underline' => true,
                    ],
                ]);
            }
            
            $invoiceRow++;
        }
        
        // Apply auto-size to all columns
        foreach (range('A', 'J') as $column) {
            $invoiceSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        foreach (range('A', 'P') as $column) {
            $receiptSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Add a note to explain that clicking on invoice numbers will show receipt details
        $invoiceSheet->setCellValue('A' . ($invoiceRow + 1), 'Note: Click on any invoice number to view its receipt details in the Receipt Details sheet.');
        $invoiceSheet->getStyle('A' . ($invoiceRow + 1))->applyFromArray([
            'font' => [
                'italic' => true,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_DARKRED,
                ],
            ],
        ]);
        $invoiceSheet->mergeCells('A' . ($invoiceRow + 1) . ':J' . ($invoiceRow + 1));
        
        // Generate filename
        $filename = 'invoices_' . str_replace(' ', '_', strtolower($client->client_name)) . '_' . date('Y-m-d_His') . '.xlsx';
        
        // Create Excel file
        $writer = new Xlsx($spreadsheet);
        
        // Set headers for download
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        // Save to temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');
        $writer->save($tempFile);
        
        // Return response
        return response()->download($tempFile, $filename, $headers)->deleteFileAfterSend(true);
        
    } catch (\Exception $e) {
        Log::error('Excel Export by client error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
    }
}
/**
 * Export invoices by year
 */
public function exportByYear(Request $request)
{
    try {
        $year = $request->input('year');
        
        if (!$year) {
            return redirect()->back()->with('error', 'Please select a year.');
        }
        
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        
        // Set the first sheet as active and name it
        $invoiceSheet = $spreadsheet->getActiveSheet();
        $invoiceSheet->setTitle('Invoices');
        
        // Create second sheet for receipt details
        $receiptSheet = $spreadsheet->createSheet();
        $receiptSheet->setTitle('Receipt Details');
        
        // Add headers to invoice sheet
        $invoiceSheet->setCellValue('A1', 'Invoice no.');
        $invoiceSheet->setCellValue('B1', 'Date Issued');
        $invoiceSheet->setCellValue('C1', 'Currency');
        $invoiceSheet->setCellValue('D1', 'Amount');
        $invoiceSheet->setCellValue('E1', 'Status');
        $invoiceSheet->setCellValue('F1', 'Client');
        $invoiceSheet->setCellValue('G1', 'Description');
        $invoiceSheet->setCellValue('H1', 'Expenses');
        $invoiceSheet->setCellValue('I1', 'Revenue');
        $invoiceSheet->setCellValue('J1', 'Remarks');
        
        // Style header row
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD9EAD3'],
            ],
        ];
        $invoiceSheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        
        // Add headers to receipt sheet
        $receiptSheet->setCellValue('A1', 'Invoice no.');
        $receiptSheet->setCellValue('B1', 'Client');
        $receiptSheet->setCellValue('C1', 'Date Issued');
        $receiptSheet->setCellValue('D1', 'Trip Reference');
        $receiptSheet->setCellValue('E1', 'Operator');
        $receiptSheet->setCellValue('F1', 'Aircraft Type');
        $receiptSheet->setCellValue('G1', 'Aircraft Registry');
        $receiptSheet->setCellValue('H1', 'Remarks');
        $receiptSheet->setCellValue('I1', 'Payment Terms');
        $receiptSheet->setCellValue('J1', 'Grand Total');
        $receiptSheet->setCellValue('K1', 'Item Description');
        $receiptSheet->setCellValue('L1', 'Item Currency');
        $receiptSheet->setCellValue('M1', 'Item Unit Price');
        $receiptSheet->setCellValue('N1', 'Item Quantity');
        $receiptSheet->setCellValue('O1', 'Item Rate');
        $receiptSheet->setCellValue('P1', 'Item Total');
        
        $receiptSheet->getStyle('A1:P1')->applyFromArray($headerStyle);
        
        // Get invoices filtered by year
        $invoices = Invoice::with(['client', 'receipts.receiptItems'])
                    ->whereYear('date_issued', $year)
                    ->get();
        
        $invoiceRow = 2;
        $receiptRow = 2;
        $invoiceNoToReceiptRow = [];
        
        foreach ($invoices as $invoice) {
            $formattedDate = date('Y-m-d', strtotime($invoice->date_issued));
            
            $remarks = '';
            if ($invoice->receipts && $invoice->receipts->count() > 0) {
                $remarks = $invoice->receipts->first()->remarks ?? '';
            }
            
            $invoiceSheet->setCellValue('A' . $invoiceRow, $invoice->invoice_no);
            $invoiceSheet->setCellValue('B' . $invoiceRow, $formattedDate);
            $invoiceSheet->setCellValue('C' . $invoiceRow, $invoice->currency);
            $invoiceSheet->setCellValue('D' . $invoiceRow, $invoice->amount);
            $invoiceSheet->setCellValue('E' . $invoiceRow, $invoice->status);
            $invoiceSheet->setCellValue('F' . $invoiceRow, $invoice->client->client_name ?? '');
            $invoiceSheet->setCellValue('G' . $invoiceRow, $invoice->description);
            $invoiceSheet->setCellValue('H' . $invoiceRow, $invoice->expenses);
            $invoiceSheet->setCellValue('I' . $invoiceRow, $invoice->revenue);
            $invoiceSheet->setCellValue('J' . $invoiceRow, $remarks);
            
            foreach ($invoice->receipts as $receipt) {
                if (!isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                    $invoiceNoToReceiptRow[$invoice->invoice_no] = $receiptRow;
                }
                
                $activeReceiptItems = $receipt->receiptItems->filter(function($item) {
                    return $item->active_flag != 0;
                });
                
                if (count($activeReceiptItems) > 0) {
                    foreach ($activeReceiptItems as $item) {
                        $itemTotal = $item->unit_price * $item->quantity * ($item->rate / 100);
                        
                        $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                        $receiptSheet->setCellValue('B' . $receiptRow, $invoice->client->client_name ?? '');
                        $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                        $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                        $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                        $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                        $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                        $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                        $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                        $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                        $receiptSheet->setCellValue('K' . $receiptRow, $item->description);
                        $receiptSheet->setCellValue('L' . $receiptRow, $item->currency);
                        $receiptSheet->setCellValue('M' . $receiptRow, $item->unit_price);
                        $receiptSheet->setCellValue('N' . $receiptRow, $item->quantity);
                        $receiptSheet->setCellValue('O' . $receiptRow, $item->rate);
                        $receiptSheet->setCellValue('P' . $receiptRow, $itemTotal);
                        
                        $receiptRow++;
                    }
                } else {
                    $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                    $receiptSheet->setCellValue('B' . $receiptRow, $invoice->client->client_name ?? '');
                    $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                    $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                    $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                    $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                    $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                    $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                    $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                    $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                    
                    $receiptRow++;
                }
            }
            
            if (isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                $linkToReceiptRow = $invoiceNoToReceiptRow[$invoice->invoice_no];
                $invoiceSheet->getCell('A' . $invoiceRow)->getHyperlink()
                    ->setUrl("sheet://'Receipt Details'!A$linkToReceiptRow");
                
                $invoiceSheet->getStyle('A' . $invoiceRow)->applyFromArray([
                    'font' => [
                        'color' => ['argb' => Color::COLOR_BLUE],
                        'underline' => true,
                    ],
                ]);
            }
            
            $invoiceRow++;
        }
        
        foreach (range('A', 'J') as $column) {
            $invoiceSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        foreach (range('A', 'P') as $column) {
            $receiptSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        $filename = 'invoices_year_' . $year . '_' . date('Y-m-d_His') . '.xlsx';
        
        $writer = new Xlsx($spreadsheet);
        
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');
        $writer->save($tempFile);
        
        return response()->download($tempFile, $filename, $headers)->deleteFileAfterSend(true);
        
    } catch (\Exception $e) {
        Log::error('Excel Export by year error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
    }
}

/**
 * Export invoices by month
 */
public function exportByMonth(Request $request)
{
    try {
        $year = $request->input('year');
        $month = $request->input('month');
        
        if (!$year || !$month) {
            return redirect()->back()->with('error', 'Please select both year and month.');
        }
        
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        
        // Set the first sheet as active and name it
        $invoiceSheet = $spreadsheet->getActiveSheet();
        $invoiceSheet->setTitle('Invoices');
        
        // Create second sheet for receipt details
        $receiptSheet = $spreadsheet->createSheet();
        $receiptSheet->setTitle('Receipt Details');
        
        // Add headers to invoice sheet
        $invoiceSheet->setCellValue('A1', 'Invoice no.');
        $invoiceSheet->setCellValue('B1', 'Date Issued');
        $invoiceSheet->setCellValue('C1', 'Currency');
        $invoiceSheet->setCellValue('D1', 'Amount');
        $invoiceSheet->setCellValue('E1', 'Status');
        $invoiceSheet->setCellValue('F1', 'Client');
        $invoiceSheet->setCellValue('G1', 'Description');
        $invoiceSheet->setCellValue('H1', 'Expenses');
        $invoiceSheet->setCellValue('I1', 'Revenue');
        $invoiceSheet->setCellValue('J1', 'Remarks');
        
        // Style header row
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD9EAD3'],
            ],
        ];
        $invoiceSheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        
        // Add headers to receipt sheet
        $receiptSheet->setCellValue('A1', 'Invoice no.');
        $receiptSheet->setCellValue('B1', 'Client');
        $receiptSheet->setCellValue('C1', 'Date Issued');
        $receiptSheet->setCellValue('D1', 'Trip Reference');
        $receiptSheet->setCellValue('E1', 'Operator');
        $receiptSheet->setCellValue('F1', 'Aircraft Type');
        $receiptSheet->setCellValue('G1', 'Aircraft Registry');
        $receiptSheet->setCellValue('H1', 'Remarks');
        $receiptSheet->setCellValue('I1', 'Payment Terms');
        $receiptSheet->setCellValue('J1', 'Grand Total');
        $receiptSheet->setCellValue('K1', 'Item Description');
        $receiptSheet->setCellValue('L1', 'Item Currency');
        $receiptSheet->setCellValue('M1', 'Item Unit Price');
        $receiptSheet->setCellValue('N1', 'Item Quantity');
        $receiptSheet->setCellValue('O1', 'Item Rate');
        $receiptSheet->setCellValue('P1', 'Item Total');
        
        $receiptSheet->getStyle('A1:P1')->applyFromArray($headerStyle);
        
        // Get invoices filtered by year and month
        $invoices = Invoice::with(['client', 'receipts.receiptItems'])
                    ->whereYear('date_issued', $year)
                    ->whereMonth('date_issued', $month)
                    ->get();
        
        $invoiceRow = 2;
        $receiptRow = 2;
        $invoiceNoToReceiptRow = [];
        
        foreach ($invoices as $invoice) {
            $formattedDate = date('Y-m-d', strtotime($invoice->date_issued));
            
            $remarks = '';
            if ($invoice->receipts && $invoice->receipts->count() > 0) {
                $remarks = $invoice->receipts->first()->remarks ?? '';
            }
            
            $invoiceSheet->setCellValue('A' . $invoiceRow, $invoice->invoice_no);
            $invoiceSheet->setCellValue('B' . $invoiceRow, $formattedDate);
            $invoiceSheet->setCellValue('C' . $invoiceRow, $invoice->currency);
            $invoiceSheet->setCellValue('D' . $invoiceRow, $invoice->amount);
            $invoiceSheet->setCellValue('E' . $invoiceRow, $invoice->status);
            $invoiceSheet->setCellValue('F' . $invoiceRow, $invoice->client->client_name ?? '');
            $invoiceSheet->setCellValue('G' . $invoiceRow, $invoice->description);
            $invoiceSheet->setCellValue('H' . $invoiceRow, $invoice->expenses);
            $invoiceSheet->setCellValue('I' . $invoiceRow, $invoice->revenue);
            $invoiceSheet->setCellValue('J' . $invoiceRow, $remarks);
            
            foreach ($invoice->receipts as $receipt) {
                if (!isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                    $invoiceNoToReceiptRow[$invoice->invoice_no] = $receiptRow;
                }
                
                $activeReceiptItems = $receipt->receiptItems->filter(function($item) {
                    return $item->active_flag != 0;
                });
                
                if (count($activeReceiptItems) > 0) {
                    foreach ($activeReceiptItems as $item) {
                        $itemTotal = $item->unit_price * $item->quantity * ($item->rate / 100);
                        
                        $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                        $receiptSheet->setCellValue('B' . $receiptRow, $invoice->client->client_name ?? '');
                        $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                        $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                        $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                        $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                        $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                        $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                        $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                        $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                        $receiptSheet->setCellValue('K' . $receiptRow, $item->description);
                        $receiptSheet->setCellValue('L' . $receiptRow, $item->currency);
                        $receiptSheet->setCellValue('M' . $receiptRow, $item->unit_price);
                        $receiptSheet->setCellValue('N' . $receiptRow, $item->quantity);
                        $receiptSheet->setCellValue('O' . $receiptRow, $item->rate);
                        $receiptSheet->setCellValue('P' . $receiptRow, $itemTotal);
                        
                        $receiptRow++;
                    }
                } else {
                    $receiptSheet->setCellValue('A' . $receiptRow, $invoice->invoice_no);
                    $receiptSheet->setCellValue('B' . $receiptRow, $invoice->client->client_name ?? '');
                    $receiptSheet->setCellValue('C' . $receiptRow, $formattedDate);
                    $receiptSheet->setCellValue('D' . $receiptRow, $receipt->trip_reference ?? '');
                    $receiptSheet->setCellValue('E' . $receiptRow, $receipt->operator ?? '');
                    $receiptSheet->setCellValue('F' . $receiptRow, $receipt->aircraft_type ?? '');
                    $receiptSheet->setCellValue('G' . $receiptRow, $receipt->aircraft_registry ?? '');
                    $receiptSheet->setCellValue('H' . $receiptRow, $receipt->remarks ?? '');
                    $receiptSheet->setCellValue('I' . $receiptRow, $receipt->payment_terms ?? '');
                    $receiptSheet->setCellValue('J' . $receiptRow, $receipt->grand_total);
                    
                    $receiptRow++;
                }
            }
            
            if (isset($invoiceNoToReceiptRow[$invoice->invoice_no])) {
                $linkToReceiptRow = $invoiceNoToReceiptRow[$invoice->invoice_no];
                $invoiceSheet->getCell('A' . $invoiceRow)->getHyperlink()
                    ->setUrl("sheet://'Receipt Details'!A$linkToReceiptRow");
                
                $invoiceSheet->getStyle('A' . $invoiceRow)->applyFromArray([
                    'font' => [
                        'color' => ['argb' => Color::COLOR_BLUE],
                        'underline' => true,
                    ],
                ]);
            }
            
            $invoiceRow++;
        }
        
        foreach (range('A', 'J') as $column) {
            $invoiceSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        foreach (range('A', 'P') as $column) {
            $receiptSheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        $filename = 'invoices_' . $monthName . '_' . $year . '_' . date('Y-m-d_His') . '.xlsx';
        
        $writer = new Xlsx($spreadsheet);
        
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');
        $writer->save($tempFile);
        
        return response()->download($tempFile, $filename, $headers)->deleteFileAfterSend(true);
        
    } catch (\Exception $e) {
        Log::error('Excel Export by month error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
    }
}
}
