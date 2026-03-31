<?php

namespace EssentialEd\Core\Service\Reporting;

use EssentialEd\Core\Contracts\Service\Reporting\ReportHandlerInterface;
use EssentialEd\Core\Repository\Reporting\LicenseUsageRepository;
use EssentialEd\Core\Validator\LicenseUsageReportValidator;
use Exception;

class LicenseUsageReportHandler extends ReportHandler implements ReportHandlerInterface
{

    /**
     * @var LicenseUsageRepository
     */
    protected $licenseUsageRepository;

    /**
     * @param  LicenseUsageRepository  $licenseUsageRepository
     * @param  LicenseUsageReportValidator  $validator
     */
    public function __construct(
        LicenseUsageRepository $licenseUsageRepository,
        LicenseUsageReportValidator $validator
    ) {
        $this->licenseUsageRepository = $licenseUsageRepository;
        $this->validator = $validator;
    }

    /**
     * @throws Exception
     */
    public function getLicenseUsageReportData(
        $startTime = '',
        $includeDistricts = [],
        $excludeDistricts = [],
        $excludeDistrictsAndChildren = [],
        $includeSchools = [],
        $excludeSchools = [],
        $lowUtilizationThreshold = 75,
        $highUtilizationThreshold = 95
    ) {
        if (!$this->validator->validateDateTime($startTime)) {
            throw new Exception("Invalid dates format");
        }

        return $this->licenseUsageRepository->getLicenseUsageReportData(
            $startTime,
            $includeDistricts,
            $excludeDistricts,
            $excludeDistrictsAndChildren,
            $includeSchools,
            $excludeSchools,
            $lowUtilizationThreshold,
            $highUtilizationThreshold
        );
    }

    /**
     * @inheritDoc
     */
    function getHeaders()
    {
        return [
            "Type",
            "ID",
            "Name",
            "License Type",
            "Seat Limit",
            "Uniques Students",
            "Seats In Use",
            "Seat Utilization %",
            "Sales Rep Name",
            "District Name"
        ];
    }
}