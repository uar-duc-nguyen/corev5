<?php

namespace EssentialEd\Core\Service\Reporting;

use EssentialEd\Core\Contracts\Service\Reporting\ReportHandlerInterface;
use EssentialEd\Core\Repository\Reporting\TimeSpentRepository;
use EssentialEd\Core\Validator\StudyTimeReportValidator;
use Exception;

class StudyTimeGroupedBySubjectReportHandler extends ReportHandler implements ReportHandlerInterface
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
    protected $timeSpentRepository;
    protected $groupedByLevel;

    public function __construct(
        TimeSpentRepository      $timeSpentRepository,
        StudyTimeReportValidator $validator
    )
    {
        $this->timeSpentRepository = $timeSpentRepository;
        $this->validator = $validator;
    }

    public function getDistrictTimeSpentGroupedBySubjectData($districtId, $startDate, $endDate, $productId, $classLocation, $studentIsActive = null, $groupedByLevel = false, $timezone = 'UTC', $appTimezone = 'UTC')
    {
        $this->groupedByLevel = $groupedByLevel;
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
            
            $dataSet[] = $this->getTimeSpentRepository()->queryDistrictTimeSpentGroupedBySubjectData($districtId, $dayStart, $dayEnd, $productId, $studentIsActive, $timezone, $appTimezone, $this->groupedByLevel);
            
            sleep(1);
            
            $dayStart->add(new \DateInterval('P1D'));
        }

        $timeSpentData = $this->mergeTimeSpentGroupedBySubjectData(array_merge(...$dataSet));
        $timeSpentData = $this->parseTimeSpentExcelReportGroupedData($timeSpentData);

        return $timeSpentData;
    }

    private function mergeTimeSpentGroupedBySubjectData($timeSpentData)
    {
        $merged_arr = [];
        foreach ($timeSpentData as $timeSpentDataItem) {
            $key = $timeSpentDataItem['product_id'] . '_' . $timeSpentDataItem['course_id'] . '_' . $timeSpentDataItem['student_id'];
            if ($this->groupedByLevel && isset($timeSpentDataItem['level_name'])) {
                $key = $timeSpentDataItem['product_id'] . '_' . $timeSpentDataItem['course_id'] . '_' . $timeSpentDataItem['level_name'] . '_' . $timeSpentDataItem['student_id'];
            }
            if (!array_key_exists($key, $merged_arr)) {
                $merged_arr[$key] = [
                    'school_name' => $timeSpentDataItem['school_name'],
                    'teacher_first_name' => $timeSpentDataItem['teacher_first_name'],
                    'teacher_last_name' => $timeSpentDataItem['teacher_last_name'],
                    'student_first_name' => $timeSpentDataItem['student_first_name'],
                    'student_last_name' => $timeSpentDataItem['student_last_name'],
                    'student_login' => $timeSpentDataItem['student_login'],
                    'student_foreign_id' => $timeSpentDataItem['student_foreign_id'],
                    'product_name' => $timeSpentDataItem['product_name'],
                    'course_name' => $timeSpentDataItem['course_name'],
                    'out_class' => 0,
                    'in_class' => 0,
                ];
            }
            if ($timeSpentDataItem['in_class'] == 1) {
                $merged_arr[$key]['in_class'] += $timeSpentDataItem['time_spent'];
            } else {
                $merged_arr[$key]['out_class'] += $timeSpentDataItem['time_spent'];
            }
            if ($this->groupedByLevel && isset($timeSpentDataItem['level_name'])) {
                $merged_arr[$key]['level_name'] = $timeSpentDataItem['level_name'];
            }
        }

        if (!empty($merged_arr)) {
            $merged_arr = array_values($merged_arr);

            usort($merged_arr, function ($a, $b) {
                $a_school = strtolower(trim($a['school_name']));
                $b_school = strtolower(trim($b['school_name']));
                if ($a_school !== $b_school) {
                    return strcmp($a_school, $b_school);
                }

                $a_teacher_first = strtolower(trim($a['teacher_first_name']));
                $b_teacher_first = strtolower(trim($b['teacher_first_name']));
                if ($a_teacher_first !== $b_teacher_first) {
                    return strcmp($a_teacher_first, $b_teacher_first);
                }

                $a_teacher_last = strtolower(trim($a['teacher_last_name']));
                $b_teacher_last = strtolower(trim($b['teacher_last_name']));
                if ($a_teacher_last !== $b_teacher_last) {
                    return strcmp($a_teacher_last, $b_teacher_last);
                }

                $a_student_first = strtolower(trim($a['student_first_name']));
                $b_student_first = strtolower(trim($b['student_first_name']));
                if ($a_student_first !== $b_student_first) {
                    return strcmp($a_student_first, $b_student_first);
                }

                $a_student_last = strtolower(trim($a['student_last_name']));
                $b_student_last = strtolower(trim($b['student_last_name']));
                return strcmp($a_student_last, $b_student_last);
            });
        }

        return $merged_arr;
    }

    private function parseTimeSpentExcelReportGroupedData($timeSpentReportData)
    {
        $studyTimeExportGroupedExcelData = [];

        foreach ($timeSpentReportData as $studyTimeData) {
            $timeSpentOut = self::formatSecondsToTimeForExportTotalReport($studyTimeData['out_class']);
            $timeSpentIn = self::formatSecondsToTimeForExportTotalReport($studyTimeData['in_class']);

            $totalTimeSpent = intval($studyTimeData['out_class']) + intval($studyTimeData['in_class']);

            if ($totalTimeSpent > 0) {
                $timeSpentTotal = self::formatSecondsToTimeForExportTotalReport($studyTimeData['out_class'] + $studyTimeData['in_class']);
            } else {
                $timeSpentTotal = '0';
            }

            $data = array (
                $studyTimeData['school_name'],
                $studyTimeData['teacher_first_name'],
                $studyTimeData['teacher_last_name'],
                $studyTimeData['student_first_name'],
                $studyTimeData['student_last_name'],
                !empty($studyTimeData['student_login']) ? $studyTimeData['student_login'] : null,
                $studyTimeData['student_foreign_id'],
                $studyTimeData['product_name'] . ' ' . $studyTimeData['course_name']
            );

            if ($this->groupedByLevel) {
                if (isset($studyTimeData['level_name'])) {
                    $data[] = $studyTimeData['level_name'];
                } else {
                    $data[] = null;
                }
            }

            switch ($this->classLocation) {
                case self::IN_CLASS_KEY:
                    $data[] = $timeSpentIn;
                    break;
                case self::OUT_OF_CLASS_KEY:
                    $data[] = $timeSpentOut;
                    break;
                default:
                    array_push($data, $timeSpentOut, $timeSpentIn, $timeSpentTotal);
            }

            array_push(
                $studyTimeExportGroupedExcelData,
                $data
            );
        }

        return $studyTimeExportGroupedExcelData;
    }
    
    public function getTimeSpentRepository()
    {
        return $this->timeSpentRepository;
    }

    public function getHeaders()
    {
        $headers =  [
            'School',
            'Teacher First Name',
            'Teacher Last Name',
            'Student First Name',
            'Student Last Name',
            'Email/Username',
            'Client User ID',
            'Category',
        ];

        if ($this->groupedByLevel) {
            $headers[] = 'Level';
        }

        switch ($this->classLocation) {
            case self::IN_CLASS_KEY:
                $headers[] = 'In Class';
                break;
            case self::OUT_OF_CLASS_KEY:
                $headers[] = 'Out of Class';
                break;
            default:
                $headers[] = 'Out Of Class';
                $headers[] = 'In Class';
                $headers[] = 'Total Time';
        }

        return $headers;
    }
    
    public function getClassLocationNameByKey($key)
    {
        return $this->classLocations[$key];
    }
}