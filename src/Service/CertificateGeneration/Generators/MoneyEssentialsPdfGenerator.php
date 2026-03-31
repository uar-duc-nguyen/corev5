<?php
namespace EssentialEd\Core\Service\CertificateGeneration\Generators;

class MoneyEssentialsPdfGenerator extends BaseCertificatePdfGenerator
{
    protected $bladeTemplate = 'money_essentials';
    protected $generationParams = [];
}
