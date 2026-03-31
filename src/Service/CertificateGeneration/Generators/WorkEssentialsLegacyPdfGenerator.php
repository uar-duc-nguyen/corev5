<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class WorkEssentialsLegacyPdfGenerator extends BaseCertificatePdfGenerator
{
    protected $bladeTemplate = 'work_essentials_legacy';
    protected $generationParams = [
        'userNameTop' => 65,
        'earnDateTop' => 100,
    ];
}
