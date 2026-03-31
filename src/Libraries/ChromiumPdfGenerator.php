<?php

namespace EssentialEd\Core\Libraries;

use Config;
use Exception;
use Log;

class ChromiumPdfGenerator extends PdfGenerator
{
    /**
     * @param $htmlFile
     * @param $pdfFile
     *
     * @return string
     * @throws Exception
     */
    public function createPdfFileFromHtmlFile($htmlFile, $pdfFile, $orientation = null, $margin = null, $paperSize = null)
    {
        $htmlFile = escapeshellarg('file://' . $htmlFile);
        $pdfFile = escapeshellarg($pdfFile);
        $command = $this->getExecutableCommand($htmlFile, $pdfFile);

        Log::info('Running Chromium PDF generation: ' . $command);

        // The putenv calls are a fix for what seems to be a bug in Chrome.  See:
        // https://github.com/puppeteer/puppeteer/issues/11023
        // https://github.com/chrome-php/chrome/issues/649
        // https://indocoding.vesocial.com/dev/new-version-of-chrome-broke-chrom-php-headless-chromium
        putenv('XDG_CONFIG_HOME=/tmp/.chromium');
        putenv('XDG_CACHE_HOME=/tmp/.chromium');
        
        exec($command, $output, $result);

        if ($result === 0) {
            return $pdfFile;
        }

        throw new Exception("PDF Generation returned an error. [Command: $command - Result: $result]");
    }

    private function getExecutableCommand($htmlFile, $pdfFile)
    {
        $command = $this->config['path'] . DIRECTORY_SEPARATOR . $this->config['command'];
        $parameters = '--headless --disable-gpu --no-sandbox --no-pdf-header-footer --print-to-pdf=' . $pdfFile . ' ' . $htmlFile;
        return $command . " " . $parameters;
    }
}
