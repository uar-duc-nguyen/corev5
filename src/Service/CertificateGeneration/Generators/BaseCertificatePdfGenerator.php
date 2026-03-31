<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

use EssentialEd\Core\Service\PdfGenerationService;
use Illuminate\Support\Facades\View;
use Exception;

abstract class BaseCertificatePdfGenerator
{
    protected $orientation = 'landscape';
    protected $paperSize = 'A4';
    protected $margin = '1cm 0';

    protected $bladeTemplate = null;

    /** @var PdfGenerationService | null  */
    protected $pdfGenerationService = null;
    protected $certificateConfig = null;

    protected $generationParams = [];

    public function setPdfGenerationService($pdfGenerationService)
    {
        $this->pdfGenerationService = $pdfGenerationService;
    }

    public function setCertificateConfig($certificateConfig)
    {
        $this->certificateConfig = $certificateConfig;
    }

    public function generateSingleCertificate($certEarned)
    {
        return $this->generateMultipleCertificates($certEarned->getCert(), [$certEarned]);
    }

    /**
     * @param $cert
     * @param $listOfCertEarned
     * @param $jobId
     *
     * @return string|null
     * @throws Exception
     */
    public function generateMultipleCertificates($cert, $listOfCertEarned, $jobId = null)
    {
        $data = $this->getGenerationParams($cert);
        $bladeTemplate = $this->bladeTemplate;
        $orientation = isset($data['orientation']) ? $data['orientation'] : $this->orientation;
        $margin = isset($data['margin']) ? $data['margin'] : $this->margin;
        $paperSize = isset($data['paperSize']) ? $data['paperSize'] : $this->paperSize;

        if (is_null($bladeTemplate)) {
            throw new Exception('No blade template defined for cert: ' . $cert->getTitle());
        }

        if (isset($data['orientation']) && $data['orientation']) {
            $orientation = $data['orientation'];
        }

        if ($orientation == 'portrait') {
            $bladeTemplate = $bladeTemplate.'_portrait';
        }

        $normalizeCertData = [];
        foreach ($listOfCertEarned as $certEarned) {
            $certEarnedExtraData = ($certEarnedExtraData = $certEarned->getExtraData()) ?
                unserialize($certEarnedExtraData) :
                [];

            $normalizeCertData[] = [
                'backgroundImage' => $this->getBackgroundImage($certEarned),
                'userName' => $certEarned->getUser()->formatUserDisplayName(),
                'earnDate' => $certEarned->getEarnedAt()->format('F j, Y'),
                'extraData' => $certEarnedExtraData,
                'useOriginalCertificate' => $certEarned->isUseLegacyVersion(),
            ];
        }

        $data['description'] = $cert->getDescription();
        $data['certs'] = $normalizeCertData;
        $data['pageSettings'] = [
            'margin' => $margin,
            'size' => $paperSize,
            'orientation' => $orientation,
        ];

        View::addLocation($this->certificateConfig['blade_template_path']);

        $html = View::make($bladeTemplate, $data)->render();

        return $this->generateCertificate($html, null, $orientation, $paperSize, $margin);
    }

    /**
     * @param $html
     * @param $filename
     * @param $orientation
     * @param $paperSize
     * @param $margin
     *
     * @return string|null
     * @throws Exception
     */
    protected function generateCertificate($html, $filename, $orientation, $paperSize, $margin)
    {
        $this->pdfGenerationService->setStorageDir($this->certificateConfig['output_path']);
        $this->pdfGenerationService->setOutputFileName($filename);

        return $this->pdfGenerationService->createPdfFile($html, $margin, $paperSize, $orientation);
    }

    protected function getBackgroundImage($certEarned)
    {
        if ($bgImg = $certEarned->getCert()->getCertificateTemplate()) {
            $pathToFile = $this->certificateConfig['images_upload_path'] . DIRECTORY_SEPARATOR . $bgImg;

            return 'data:image/png;base64,' . base64_encode(file_get_contents($pathToFile));
        }

        return null;
    }
    
    protected function getGenerationParams($cert)
    {
        $defaultConfig = $this->defineGenerationParams();
        $generationParams = $cert->getGenerationParams();

        if ($generationParams) {
            $certConfig = json_decode($generationParams, true);
            if (!$certConfig) {
                $certConfig = unserialize($generationParams);
            }
        } else {
            $certConfig = [];
        }

        $ret = array_merge($defaultConfig, $certConfig);

        return $ret;
    }

    protected function defineGenerationParams()
    {
        return $this->generationParams;
    }
}
