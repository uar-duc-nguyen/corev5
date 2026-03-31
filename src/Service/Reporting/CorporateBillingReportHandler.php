<?php

namespace EssentialEd\Core\Service\Reporting;

use DateTime;
use EssentialEd\Core\Contracts\Service\Reporting\ReportHandlerInterface;
use EssentialEd\Core\Repository\Platform\ProductRepository;
use EssentialEd\Core\Repository\Reporting\TimeSpentRepository;
use EssentialEd\Core\Validator\CorporateBillingReportValidator;
use Exception;

class CorporateBillingReportHandler extends ReportHandler implements ReportHandlerInterface
{
    /**
     * @var TimeSpentRepository
     */
    protected $timeSpentRepository;

    /**
     * @var ProductRepository
     */
    protected $productRepository;

    private $groupsOfProductConfig;
    private $allProductIds;

    /**
     * @param TimeSpentRepository $timeSpentRepository
     * @param ProductRepository $productRepository
     * @param CorporateBillingReportValidator $validator
     */
    public function __construct(
        TimeSpentRepository             $timeSpentRepository,
        ProductRepository               $productRepository,
        CorporateBillingReportValidator $validator
    )
    {
        $this->timeSpentRepository = $timeSpentRepository;
        $this->productRepository = $productRepository;
        $this->validator = $validator;

        $this->groupsOfProductConfig = $this->getGroupsOfProductConfig();
        $this->allProductIds = $this->getAllProductIds();
    }

    /**
     * @return array[]
     */
    private function getGroupsOfProductConfig()
    {
        /**
         * @var array<@PlatformEntity\Product>
         */
        $products = $this->getProductRepository()->findAll();
        $productsAssoc = [];

        foreach ($products as $product) {
            $productsAssoc[$product->getName()] = $product->getId();
        }

        return [
            'GED Academy' => [$productsAssoc['ged']],
            'HiSET Academy' => [$productsAssoc['hiset']],
            'TABE 11/12' => [$productsAssoc['tabe-11-12']],
            'CASAS GOALS' => [$productsAssoc['casas-goals']],
            'College Essentials' => [$productsAssoc['coe']],
            'Work Essentials' => [$productsAssoc['work']],
            'Money Essentials' => [$productsAssoc['money']],
            'DreamCatcher' => [$productsAssoc['dream-catcher']],
            'Academic' => [$productsAssoc['ged'], $productsAssoc['hiset'], $productsAssoc['tabe-11-12'], $productsAssoc['casas-goals']],
            'Work Ready' => [$productsAssoc['work'], $productsAssoc['money'], $productsAssoc['ce'], $productsAssoc['dream-catcher']],
        ];
    }

    /**
     * @return ProductRepository
     */
    public function getProductRepository()
    {
        return $this->productRepository;
    }

    /**
     * @return array
     */
    private function getAllProductIds()
    {
        $ret = [];
        foreach ($this->groupsOfProductConfig as $productIds) {
            $ret = array_merge($ret, $productIds);
        }

        return array_unique($ret);
    }

    /**
     * @param int $districtId
     * @param string $startDate
     * @param string $endDate
     * @param $limit
     * @param $chunkSize
     * @return array
     */
    public function getReportData($districtId, $startDate, $endDate, $limit = 5000, $chunkSize = 10)
    {
        if (!$this->getValidator()->validate($startDate, $endDate)) {
            throw new Exception("Invalid dates format");
        }

        $this->startDate = DateTime::createFromFormat('Y-m-d', $startDate)->setTime(0, 0, 0);
        $this->endDate = DateTime::createFromFormat('Y-m-d', $endDate)->setTime(23, 59, 59);
        $ret = [];

        $numProcessed = 0;
        $loopCount = 0;
        do {
            $users = $this->getTimeSpentRepository()->queryUsersData($districtId, $limit, $numProcessed);

            if ($users) {
                $continue = true;

                if ($arr = $this->processUsers($users, $chunkSize)) {
                    $ret = array_merge($ret, $arr);
                }

                $numProcessed += count($users);
                $loopCount++;

                if ($loopCount == 10) {
                    sleep(1);
                    $loopCount = 0;
                }
                unset($users);
            } else {
                $continue = false;
            }
        } while ($continue);

        return $ret;
    }

    /**
     * @return string[]
     */
    public function getHeaders()
    {
        $startDateLabel = $this->startDate->format('Y-m-d');
        $endDateLabel = $this->endDate->format('Y-m-d');

        $headers = [
            'First Name',
            'Last Name',
            'Email Address',
            'School Name',
            'Date Created',
            'Last Study Day/Time',
            'Total Study Time As Of ' . $startDateLabel,
            'Total Study Time As Of ' . $endDateLabel,
            'Date Total Study Time Reached 2 Hours',
        ];

        foreach ($this->groupsOfProductConfig as $groupName => $productIds) {
            $headers[] = $groupName . ' Study Time As Of ' . $endDateLabel;
        }

        $headers[] = 'Other Study Time As Of ' . $endDateLabel;

        return $headers;
    }

    /**
     * @return TimeSpentRepository
     */
    public function getTimeSpentRepository()
    {
        return $this->timeSpentRepository;
    }

    /**
     * @param array $users
     * @return array
     */
    private function processUsers(array $users, $chunkSize)
    {
        $ret = [];
        $chunkedUsers = array_chunk($users, $chunkSize);

        foreach ($chunkedUsers as $users) {
            if ($arr = $this->fulfillTimeSpentData($users)) {
                $ret = array_merge($ret, $arr);
            }
        }

        unset($chunkedUsers);

        return $ret;
    }

    /**
     * @param $users
     * @return array
     */
    private function fulfillTimeSpentData($users)
    {
        $ret = [];
        $normalizedUsers = [];

        foreach ($users as $user) {
            $normalizedUsers[$user['id']] = $user;
        }

        $timeSpentData = $this->getTimeSpentRepository()->getTimeSpentDataByUserIds(array_keys($normalizedUsers));

        if ($timeSpentData) {
            $timeSpentData = $this->normalizeTimeSpentData($timeSpentData);
            foreach ($timeSpentData as $userId => $userTimeSpentData) {
                // A student should only be listed in the report if $totalStudyTimeAsOfStartDate
                // is less than 2 and $totalStudyTimeAsOfEndDate is greater than or equal to 2
                $totalStudyTimeAsOfStartDate = $this->getTotalStudyTimeAsOfStartDate($userTimeSpentData, $this->startDate);
                if ($totalStudyTimeAsOfStartDate >= 2 ) {
                    continue;
                }

                $totalStudyTimeAsOfEndDate = $this->getTotalStudyTimeAsOfEndDate($userTimeSpentData, $this->endDate);
                if ($totalStudyTimeAsOfEndDate < 2) {
                    continue;
                }

                $lastStudyDayTime = $this->getLastStudyDayTime($userTimeSpentData);
                $dateTotalStudyTimeReached2Hours = $this->getDateTotalStudyTimeReached2Hours($userTimeSpentData);

                $firstName = $normalizedUsers[$userId]['first_name'];
                $lastName = $normalizedUsers[$userId]['last_name'];
                $email = $normalizedUsers[$userId]['email'];
                $school = $normalizedUsers[$userId]['school_name'];
                $dateCreated = $normalizedUsers[$userId]['created_at'];

                $row = [$firstName, $lastName, $email, $school, $dateCreated, $lastStudyDayTime, $totalStudyTimeAsOfStartDate, $totalStudyTimeAsOfEndDate, $dateTotalStudyTimeReached2Hours];

                foreach ($this->groupsOfProductConfig as $productIds) {
                    $row[] = $this->getGroupStudyTimeAsOfEndDate($userTimeSpentData, $this->endDate, $productIds);
                }

                $row[] = $this->getGroupStudyTimeAsOfEndDate($userTimeSpentData, $this->endDate, $this->allProductIds, false);

                $ret[] = $row;
            }
        }

        unset($userTimeSpentData);

        return $ret;
    }

    /**
     * @param array $timeSpentData
     * @param DateTime $startDate
     * @return float
     */
    private function getTotalStudyTimeAsOfStartDate(array $timeSpentData, DateTime $startDate)
    {
        $endTime = $startDate->getTimestamp();

        $total = 0;
        foreach ($timeSpentData as $timeSpent) {
            $time = DateTime::createFromFormat('Y-m-d H:i:s', $timeSpent['start_time'])->getTimestamp();

            if ($time < $endTime) {
                $total += $timeSpent['time'];
            }
        }

        return round($total/3600, 2);
    }

    /**
     * @param array $timeSpentData
     * @param DateTime $endDate
     * @return float
     */
    private function getTotalStudyTimeAsOfEndDate(array $timeSpentData, DateTime $endDate)
    {
        $endTime = $endDate->getTimestamp();

        $total = 0;
        foreach ($timeSpentData as $timeSpent) {
            $time = DateTime::createFromFormat('Y-m-d H:i:s', $timeSpent['start_time'])->getTimestamp();

            if ($time <= $endTime) {
                $total += $timeSpent['time'];
            }
        }

        return round($total/3600, 2);
    }

    /**
     * @param array $timeSpentData
     * @return string
     */
    private function getLastStudyDayTime(array $timeSpentData)
    {
        return $timeSpentData[count($timeSpentData) - 1]['end_time'];
    }

    /**
     * @param array $timeSpentData
     * @return string|null
     */
    private function getDateTotalStudyTimeReached2Hours(array $timeSpentData)
    {
        $total = 0;
        foreach ($timeSpentData as $timeSpent) {
            $total += $timeSpent['time'];

            if ($total >= 7200) { // 2 hours
                return $timeSpent['start_time'];
            }
        }

        return null;
    }

    private function getGroupStudyTimeAsOfEndDate(array $timeSpentData, DateTime $endDate, array $productIds, $belongToProductIds = true)
    {
        $endTime = $endDate->getTimestamp();

        $total = 0;
        foreach ($timeSpentData as $timeSpent) {
            if ($belongToProductIds) {
                if (!in_array($timeSpent['product_id'], $productIds)) {
                    continue;
                }
            } else {
                if (in_array($timeSpent['product_id'], $productIds)) {
                    continue;
                }
            }

            $time = DateTime::createFromFormat('Y-m-d H:i:s', $timeSpent['start_time'])->getTimestamp();

            if ($time <= $endTime) {
                $total += $timeSpent['time'];
            }
        }

        return round($total/3600, 2);
    }

    /**
     * @param array $result
     * @return array
     */
    private function normalizeTimeSpentData(array $result)
    {
        $data = [];
        foreach ($result as $row) {
            $data[$row['user_id']][] = $row;
        }

        return $data;
    }
}