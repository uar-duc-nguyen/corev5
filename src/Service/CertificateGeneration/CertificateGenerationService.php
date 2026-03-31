<?php
namespace EssentialEd\Core\Service\CertificateGeneration;

use EssentialEd\Core\Entity\Platform\CertEarned;
use EssentialEd\Core\Contracts\Service\CertificateGeneration\CertificateGenerationServiceInterface;

use EssentialEd\Core\Repository\Platform\CertEarnedRepository;
use EssentialEd\Core\Doctrine\PlatformEntityManager;

use EssentialEd\Core\Service\PdfGenerationService;

use EssentialEd\Core\Libraries\ChromiumPdfGenerator;

use Exception;

class CertificateGenerationService implements CertificateGenerationServiceInterface
{
    protected $config;
    private $connectionManager;

    protected $certEarnedRepository;

    private $certificateConfig = null;
    private $chromiumConfig = null;

    public function __construct($certificateConfig, $chromiumConfig)
    {
        $this->certificateConfig = $certificateConfig;
        $this->chromiumConfig = $chromiumConfig;

        $certEarnedManager = app('registry')->getManagerForClass(CertEarned::class);
        $this->certEarnedRepository = $certEarnedManager->getRepository(CertEarned::class);

        $this->connectionManager = app(PlatformEntityManager::class)->getConnection();
    }

    public function generateSingleCertificate($certEarnedUuid) 
    {
        $certEarned = $this->certEarnedRepository->findOneBy(['uuid' => $certEarnedUuid]);
        if (!$certEarned) {
            throw new Exception('No cert earned UUID: ' . $certEarnedUuid);
        }

        $certificateGenerator = $this->getCertificatePdfGenerator($certEarned->getCert());

        $ouputFile = $certificateGenerator->generateSingleCertificate($certEarned);

        return $ouputFile;
    }

    public function doBulkGeneration($userIds, $certId, $jobId)
    {
        $listOfCertEarned = $this->certEarnedRepository->getByUsersAndCert($userIds, $certId);

        if (!$listOfCertEarned) {
            throw new Exception('No cert found');
        }

        $cert = $listOfCertEarned[0]->getCert(); // Because all of the elements in the array belong to the same cert
        $certificateGenerator = $this->getCertificatePdfGenerator($cert);

        $ouputFile = $certificateGenerator->generateMultipleCertificates($cert, $listOfCertEarned, $jobId);

        return $ouputFile;
    }

    private function getCertificatePdfGenerator($cert) 
    {
        $logicClassName = $cert->getGenerationLogicClass();
        if ($logicClassName) {
            /*
             * Because in https://github.com/essentialed/system-admin, we insert just the class name (without namespace) into
             * the cert table so now we need to append the namespace
             */
            $logicClassName = "EssentialEd\\Core\\Service\\CertificateGeneration\\Generators\\$logicClassName";

            $certificateGenerator = new $logicClassName();

            $certificateGenerator->setCertificateConfig($this->certificateConfig);
            $certificateGenerator->setPdfGenerationService(
                new PdfGenerationService(new ChromiumPdfGenerator($this->chromiumConfig))
            );

            return $certificateGenerator;
        }

        return null;
    }
}
