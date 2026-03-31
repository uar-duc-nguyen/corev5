<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Libraries\PdfGenerator;

use Config;
use Exception;
use Log;
use File;

class PdfGenerationService
{
    protected $pdfGenerator;

    protected $storageDir;
    protected $setOutputFileName;

    function __construct(PdfGenerator $pdfGenerator) {
       $this->pdfGenerator = $pdfGenerator;
    }

    public function setStorageDir($storageDir)
    {
        if ($storageDir) {
            $this->storageDir = $storageDir;
       }
    }

    public function setOutputFileName($setOutputFileName)
    {
        if ($setOutputFileName) {
            $this->setOutputFileName = $setOutputFileName;
       }
    }

    public function setPdfGenerator(PdfGenerator $pdfGenerator)
    {
        $this->pdfGenerator = $pdfGenerator;
    }

    /**
     * @param $html
     * @param $margin
     * @param $paperSize
     * @param $orientation
     *
     * @return string|null
     * @throws Exception
     */
    public function createPdfFile($html, $margin = '1cm', $paperSize = 'A4', $orientation = 'landscape')
    {
        if (empty($this->storageDir)) {
            Log::error('No storage directory specific');
            return null;
        } elseif (!is_dir($this->storageDir)) {
            if (!mkdir($this->storageDir, 0777, true)) {
                Log::error('Unable to create dir: ' . $this->storageDir);
            }
        }

        $tmpFilePath = $this->storageDir . DIRECTORY_SEPARATOR . ($uniqid = uniqid()) . '.html';
        $bytesWritten = file_put_contents($tmpFilePath, $html);
        if ($bytesWritten !== false) {
            $outputFilePath = $this->storageDir . DIRECTORY_SEPARATOR . ($this->setOutputFileName ? $this->setOutputFileName : ($uniqid . '.pdf'));

            $this->pdfGenerator->createPdfFileFromHtmlFile($tmpFilePath, $outputFilePath, $orientation, $margin, $paperSize);

            File::delete($tmpFilePath);

            return $outputFilePath;
        } else {
            Log::error('Unable to write HTML to file:' . $tmpFilePath);
        }

        return null;
    }
}
