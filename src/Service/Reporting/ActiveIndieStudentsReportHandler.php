<?php

namespace EssentialEd\Core\Service\Reporting;

use EssentialEd\Core\Contracts\Service\Reporting\ReportHandlerInterface;
use EssentialEd\Core\Repository\Reporting\ActiveIndieStudentsRepository;

class ActiveIndieStudentsReportHandler extends ReportHandler implements ReportHandlerInterface
{
    const LOOP_SLEEP_TIME = 1;
    protected $repostiory;

    public function __construct(ActiveIndieStudentsRepository $repostiory)
    {
        $this->repostiory = $repostiory;
    }

    /**
     *
     * @param string $type
     * @param \stdClass $config
     * @param int|null $bundleId
     */
    public function getReportData($type, $config, $gedMarketplaceSchoolId, $indieSchoolId, $bundleId = null)
    {
        $continue = true;
        $data = array();
        $page = 1;
        $limit = 1000;
        $loopCount = 0;

        while ($continue) {
            $result = $this->repostiory->queryActiveIndieStudentsData($type, $config, $gedMarketplaceSchoolId, $indieSchoolId, $bundleId, $limit, $page);

            if (empty($result)) {
                $continue = false;
            } else {
                $data = array_merge($data, $result);
                $page++;
                $loopCount++;

                if ($loopCount >= 10) {
                    sleep(self::LOOP_SLEEP_TIME);
                    $loopCount = 0;
                }
            }
        }

        return array_map(function($row) {
            $dateTimeFormat = 'm/d/Y H:i:s';
            $row['total_study_time'] = self::formatTime($row['total_study_time']);
            $row['cumulative_study_time'] = self::formatTime($row['cumulative_study_time']);
            $row['activity_date_time'] = strtotime($row['activity_date_time']) > 0 ? date($dateTimeFormat, strtotime($row['activity_date_time'])) : '/';
            $row['enrollment_date'] = strtotime($row['enrollment_date']) > 0 ? date($dateTimeFormat, strtotime($row['enrollment_date'])) : '/';
            return $row;
        }, $data);
    }

    /**
     * @return string[]
     */
    public function getHeaders()
    {
        return array(
            'ID',
            'First Name',
            'Last Name',
            'Email',
            'Student phone number',
            'State',
            'Bundle Name',
            'Payment Option',
            'Study Time',
            'Cumulative Study Time',
            'Last Study Time',
            'Enrollment Date'
        );
    }
}
