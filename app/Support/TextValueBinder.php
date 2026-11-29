<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

/**
 * Value binder for spreadsheet exports. Exported values come from users (client names, descriptions,
 * remarks); PhpSpreadsheet's default binder turns any string starting with "=" into a live formula,
 * which then runs when someone opens the file (formula injection). Such strings are written as text.
 */
class TextValueBinder extends DefaultValueBinder
{
    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value) && str_starts_with(ltrim($value), '=')) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    /**
     * The same protection for CSV files, which Excel opens without any cell types: text that starts
     * with = + - @ (or a tab / carriage return) gets a leading apostrophe so it is shown, not evaluated.
     */
    public static function forCsv(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && ! is_numeric($value) && str_contains("=+-@\t\r", $value[0])) {
            return "'" . $value;
        }

        return $value;
    }
}
