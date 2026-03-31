<?php

namespace EssentialEd\Core\Contracts\Service\CertificateGeneration;

interface CertificateGenerationServiceInterface
{

    /**
     * @param string $certEarnedUuid
     * @return 
     * @throws CoreV5Exception
     */
    public function generateSingleCertificate($certEarnedUuid);

    public function doBulkGeneration($usersId, $certId, $jobId);

}
