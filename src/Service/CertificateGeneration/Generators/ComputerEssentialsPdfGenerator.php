<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class ComputerEssentialsPdfGenerator extends BaseCertificatePdfGenerator
{
    protected $bladeTemplate = 'computer_essentials';
    protected $generationParams = [
        'userNameTop' => 280,
        'earnDateTop' => 498,
        'levelTop' => 518,
        'earnDatePrefix' => '',
        'levelVisibility' => 'visible',
    ];
}
