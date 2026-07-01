<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use ZipArchive;

class FileUploadController extends Controller
{
    public function extract(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:txt,md,csv,docx,pdf|max:10240'
        ]);

        $file = $request->file('file');

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $text = '';

        try {

            // TXT / MD / CSV
            if (
                $extension === 'txt' ||
                $extension === 'md' ||
                $extension === 'csv'
            ) {

                $text = file_get_contents(
                    $file->getRealPath()
                );
            }

            // PDF
            elseif ($extension === 'pdf') {

                $parser = new Parser();

                $pdf = $parser->parseFile(
                    $file->getRealPath()
                );

                $text = $pdf->getText();
            }

            // DOCX
            elseif ($extension === 'docx') {

                $zip = new ZipArchive();

                if (
                    $zip->open($file->getRealPath()) === true
                ) {

                    $xml = $zip->getFromName(
                        'word/document.xml'
                    );

                    $text = strip_tags($xml);

                    $zip->close();
                } else {

                    throw new \Exception(
                        'Failed to open DOCX file'
                    );
                }
            }

            if (empty(trim($text))) {

                return response()->json([
                    'success' => false,
                    'message' => 'No text found in file'
                ], 422);
            }

            return response()->json([
                'success' => true,
                'text' => trim($text)
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}