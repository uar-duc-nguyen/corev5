<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class CertificateOfParticipationPdfGenerator extends BaseCertificatePdfGenerator 
{ 
    protected $bladeTemplate = 'certificate_of_participation';
    
    protected $generationParams = [
        'userNameTop' => 357,
        'userNameLeft' => -80,
        'earnDateTop' => 428,
        'earnDateLeft' => -80,
    ];
}