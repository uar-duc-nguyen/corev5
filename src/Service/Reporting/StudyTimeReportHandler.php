<?php

namespace EssentialEd\Core\Service\Reporting;

use EssentialEd\Core\Contracts\Service\Reporting\ReportHandlerInterface;
use EssentialEd\Core\Repository\Platform\ProductRepository;
use EssentialEd\Core\Repository\Reporting\TimeSpentRepository;
use EssentialEd\Core\Validator\StudyTimeReportValidator;
use Exception;

class StudyTimeReportHandler extends ReportHandler implements ReportHandlerInterface
{
    const IN_AND_OUT_OF_CLASS_KEY = 1;
    const IN_AND_OUT_OF_CLASS_VALUE = 'In and Out of Class';

    const IN_CLASS_KEY = 2;
    const IN_CLASS_VALUE = 'In Class';

    const OUT_OF_CLASS_KEY = 3;
    const OUT_OF_CLASS_VALUE = 'Out of Class';

    protected $classLocations =[
        self::IN_AND_OUT_OF_CLASS_KEY => self::IN_AND_OUT_OF_CLASS_VALUE,
        self::IN_CLASS_KEY => self::IN_CLASS_VALUE,
        self::OUT_OF_CLASS_KEY => self::OUT_OF_CLASS_VALUE
    ];

    protected $classLocation;

    /**
     * @var TimeSpentRepository
     */
    protected $timeSpentRepository;

    /**
     * @var int
     */
    protected $selectedClassLocation;

    /**
     * @param TimeSpentRepository $timeSpentRepository
     * @param StudyTimeReportValidator $validator
     */
    public function __construct(
        TimeSpentRepository      $timeSpentRepository,
        StudyTimeReportValidator $validator
    )
    {
        $this->timeSpentRepository = $timeSpentRepository;
        $this->validator = $validator;
    }

    /**
     * @param int $districtId
     * @param string $startDate
     * @param string $endDate
     * @param int $productId
     * @param int|null $studentIsActive
     * @param string $timezone
     * @param string $appTimezone
     * @return array
     */
    public function getDistrictStudyTimeData($districtId, $startDate, $endDate, $productId, $classLocation, $studentIsActive = null, $timezone = 'UTC', $appTimezone = 'UTC')
    {
        $productId = is_array($productId) ? $productId : [$productId];
        $this->classLocation = $classLocation;

        if (!$this->getValidator()->validate($startDate, $endDate)) {
            throw new Exception("Invalid dates format");
        }

        if (empty($startDate)) {
            $startDate = $this->getTimeSpentRepository()->getTheFirstStudyTimeDateByDistrict($districtId, $productId, $studentIsActive);
        }
        
        if (!empty($startDate)) {
            $startDate = \DateTime::createFromFormat('Y-m-d', $startDate)->setTime(0, 0, 0);
        }  else {
            $startDate = new \DateTime('now', new \DateTimeZone($timezone));
        }

        if (!empty($endDate)) {
            $endDate = \DateTime::createFromFormat('Y-m-d', $endDate)->setTime(23, 59, 59);
        } else {
            $endDate = new \DateTime('now', new \DateTimeZone($timezone));
        }

        $this->classLocation = $classLocation;

        $dataSet = [];

        $dayStart = clone $startDate;
        while ($dayStart->getTimestamp() < $endDate->getTimestamp()) {
            $dayEnd = clone $dayStart;
            $dayEnd->setTime(23, 59, 59);
            
            $dataSet[] = $this->getTimeSpentRepository()->queryDistrictTimeSpentData($districtId, $dayStart, $dayEnd, $productId, $studentIsActive, $timezone, $appTimezone);
            
            sleep(1);
            
            $dayStart->add(new \DateInterval('P1D'));
        }

        $studyTimeData = $this->mergeStudyTimeReportData(array_merge(...$dataSet));
        $studyTimeData = $this->parseTimeSpentExcelTotalReportData($studyTimeData);
        ksort($studyTimeData);
        
        return $studyTimeData;
    }

    /**
     * @return TimeSpentRepository
     */
    public function getTimeSpentRepository()
    {
        return $this->timeSpentRepository;
    }

    private function mergeStudyTimeReportData($studyTimeData)
    {
        $merged_arr = [];
        foreach ($studyTimeData as $studyTimeDataItem) {
            $key = $studyTimeDataItem['name'] . ' ID' . $studyTimeDataItem['id'];
            if (!array_key_exists($key, $merged_arr)) {
                $merged_arr[$key] = [
                    'name' => $studyTimeDataItem['name'],
                    'time_spent' => 0,
                    'in_class' => 0,
                    'out_class' => 0
                ];
            }
            $merged_arr[$key]['time_spent'] += $studyTimeDataItem['time_spent'];
            if ($studyTimeDataItem['in_class'] == 1) {
                $merged_arr[$key]['in_class'] += $studyTimeDataItem['time_spent'];
            } else {
                $merged_arr[$key]['out_class'] += $studyTimeDataItem['time_spent'];
            }
        }

        return $merged_arr;
    }

    public function parseTimeSpentExcelTotalReportData($timeSpentTotalReportData)
    {
        $data = array();

        foreach ($timeSpentTotalReportData as $key => $studyTimesDataByStudent) {
            switch ($this->classLocation) {
                case self::IN_CLASS_KEY:
                    $data[$key] = [
                        /* 0 */
                        $studyTimesDataByStudent['name'],
                        /* 1 */
                        self::formatSecondsToTimeForExportTotalReport($studyTimesDataByStudent['in_class'])
                    ];
                    break;
                case self::OUT_OF_CLASS_KEY:
                    $data[$key] = [
                        /* 0 */
                        $studyTimesDataByStudent['name'],
                        /* 1 */
                        self::formatSecondsToTimeForExportTotalReport($studyTimesDataByStudent['out_class'])
                    ];
                    break;
                default:
                    $data[$key] = [
                        /* 0 */
                        $studyTimesDataByStudent['name'],
                        /* 1 */
                        self::formatSecondsToTimeForExportTotalReport($studyTimesDataByStudent['in_class']),
                        /* 2 */
                        self::formatSecondsToTimeForExportTotalReport($studyTimesDataByStudent['out_class']),
                        /* 3 */
                        self::formatSecondsToTimeForExportTotalReport($studyTimesDataByStudent['time_spent'])
                    ];
            }
        }

        return $data;
    }

    /**
     * @return string[]
     */
    public function getHeaders()
    {
        $headers =  ['School'];
        switch ($this->classLocation) {
            case self::IN_CLASS_KEY:
                $headers[] = 'In Class Time';
                break;
            case self::OUT_OF_CLASS_KEY:
                $headers[] = 'Out Of Class Time';
                break;
            default:
                $headers[] = 'In Class Time';
                $headers[] = 'Out Of Class Time';
                $headers[] = 'In And Out Of Class Time';
        }

        return $headers;
    }
    
    public function getClassLocationNameByKey($key)
    {
        return $this->classLocations[$key];
    }
}