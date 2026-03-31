<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class CertificateOfAttendancePdfGenerator extends BaseCertificatePdfGenerator 
{
    protected $bladeTemplate = 'certificate_of_attendance';
    protected $paperSize = 'A2';

    protected $generationParams = [
        'userNameTop' => 1125,
        'userNameLeft' => 875,
        'earnDateTop' => 1180,
        'earnDateLeft' => 0,
    ];
}
