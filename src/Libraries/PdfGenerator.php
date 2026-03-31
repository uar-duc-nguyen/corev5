<?php

namespace EssentialEd\Core\Libraries;

use Config;
use Exception;
use Log;

abstract class PdfGenerator
{
    protected $config;

    public function __construct($config)
    {
        $this->config = $config;
    }

    /**
     * @param $htmlFile
     * @param $pdfFile
     * @param $orientation
     * @param $margin
     * @param $paperSize
     *
     * @throws Exception
     * @return mixed
     */
    public abstract function createPdfFileFromHtmlFile($htmlFile, $pdfFile, $orientation, $margin, $paperSize);   
}
