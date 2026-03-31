<?php

namespace EssentialEd\Core\Libraries;

use Config;
use Exception;
use Log;

class WkhtmlPdfLocalGenerator extends PdfGenerator
{
    public function createPdfFileFromHtmlFile($htmlFile, $pdfFile, $orientation, $margin, $paperSize = 'A4')
    {
        try {
            $htmlToPdfCommand = $this->config['command'];
            
            // Call HTML to PDF generation tool
            exec($htmlToPdfCommand
                . " --enable-local-file-access -T {$margin} -B {$margin} -L {$margin} -R {$margin} -O {$orientation} -s {$paperSize} "
                . "file://" . escapeshellarg($htmlFile) . ' ' . escapeshellarg($pdfFile),
            $output, $result);
            
            if ($result === 0) { // success
                return $pdfFile;
            }
        } catch(Exception $e) {
            Log::error('Unable to generate PDF: ' . $e->getMessage());
        }

        return false;
    }
}
