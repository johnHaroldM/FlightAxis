<?php

namespace Tests\Unit;

use App\Http\Controllers\Controller;
use App\Support\TextValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class SafeOutputTest extends TestCase
{
    public function test_error_details_are_only_shown_in_debug_mode(): void
    {
        $controller = new class extends Controller {
            public function message(\Throwable $e): string { return $this->errorMessage($e, 'Export failed.'); }
        };
        $e = new \RuntimeException('SQLSTATE[42S02]: table `invoices` ...');

        config(['app.debug' => false]);
        $this->assertSame('Export failed.', $controller->message($e));

        config(['app.debug' => true]);
        $this->assertStringContainsString('SQLSTATE', $controller->message($e));
    }

    public function test_exported_text_never_becomes_an_excel_formula(): void
    {
        Cell::setValueBinder(new TextValueBinder());
        $sheet = (new Spreadsheet())->getActiveSheet();

        $sheet->setCellValue('A1', '=HYPERLINK("http://evil.example","click")');
        $sheet->setCellValue('A2', 1234.5);

        $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('A1')->getDataType());
        $this->assertSame(DataType::TYPE_NUMERIC, $sheet->getCell('A2')->getDataType());
        $this->assertSame("'=1+1", TextValueBinder::forCsv('=1+1'));
        $this->assertSame('-15.5', TextValueBinder::forCsv('-15.5'));
    }
}
