<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

class DocumentParserService
{
    public function parse($path)
    {
        $parser = new Parser();

        $pdf = $parser->parseFile(storage_path('app/private/' . $path));

        $text = $pdf->getText();

        return $text;
    }
}