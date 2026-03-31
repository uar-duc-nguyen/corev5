<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class WorkEssentialsPdfGenerator extends BaseCertificatePdfGenerator
{
    protected $bladeTemplate = 'work_essentials';
    protected $generationParams = [
        'userNameTop' => 275,
        'earnDateTop' => 488,
    ];
}
