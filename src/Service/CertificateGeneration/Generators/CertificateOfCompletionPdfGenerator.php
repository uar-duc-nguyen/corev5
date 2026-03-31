<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class CertificateOfCompletionPdfGenerator extends BaseCertificatePdfGenerator 
{
    protected $bladeTemplate = 'certificate_of_completion';
    protected $paperSize = 'A2';

    protected $generationParams = [
        'userNameTop' => 1155,
        'userNameLeft' => 890,
        'earnDateTop' => 1190,
        'earnDateLeft' => 0,
    ];
}