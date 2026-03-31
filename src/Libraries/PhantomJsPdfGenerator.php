<?php

namespace EssentialEd\Core\Libraries;

use Config;
use Exception;
use Log;

class PhantomJsPdfGenerator extends PdfGenerator
{
    /**
     * @param $htmlFile
     * @param $pdfFile
     * @param $orientation
     * @param $margin
     * @param $paperSize
     *
     * @return string
     * @throws Exception
     */
    public function createPdfFileFromHtmlFile($htmlFile, $pdfFile, $orientation, $margin, $paperSize = 'A4')
    {
        list($executableCommand, $html2pdf, $options) = $this->parseConfig();

        $htmlFile = escapeshellarg('file://' . $htmlFile);
        $pdfFile = escapeshellarg($pdfFile);

        $command = $executableCommand . ' ' . $options . ' ' . $html2pdf . " $htmlFile $pdfFile $paperSize $orientation $margin";

        Log::info('Running PDF generation: ' . $command);

        // Call HTML to PDF generation tool
        exec($command, $output, $result);

        if ($result === 0) {
            return $pdfFile;
        }

        throw new Exception('PDF Generation returned an error. ' . $command, $result);
    }

    private function parseConfig()
    {
        $executableCommand = $this->config['phantomjs_path'] . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'phantomjs';
        $html2pdf = $this->config['phantomjs_path'] . DIRECTORY_SEPARATOR . 'services' . DIRECTORY_SEPARATOR . 'html2pdf.js';
        $options = "--ignore-ssl-errors=true --ssl-protocol=any"; // Retrieve CSS and images from HTTPS protocol URLs

        return [$executableCommand, $html2pdf, $options];
    }
}
