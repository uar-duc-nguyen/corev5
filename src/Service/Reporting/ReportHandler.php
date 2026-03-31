<?php

namespace EssentialEd\Core\Service\Reporting;

use EssentialEd\Core\Validator\ReportValidator;

class ReportHandler
{
    /**
     * @var ReportValidator
     */
    protected $validator;

    /**
     * @var DateTime
     */
    protected $startDate;

    /**
     * @var DateTime
     */
    protected $endDate;

    public static function formatSecondsToTimeForExportTotalReport($seconds)
    {
        $formattedTime = null;
        
        if ($seconds) {
            $time = self::secondsToTime($seconds);
            $formattedTime = sprintf("%02d:%'.02d:%'.02d", $time['h'], $time['m'], $time['s']);
        }
        
        return $formattedTime;
    }

    /**
     * Convert number of seconds into hours, minutes and seconds
     * and return an array containing those values
     *
     * @param integer $seconds Number of seconds to parse
     * @return array
     */
    public static function secondsToTime($seconds)
    {
        // extract days
        $days = floor($seconds / (60 * 60 * 24));

        // extract hours
        $hours = floor($seconds / (60 * 60));

        // extract minutes
        $divisor_for_minutes = $seconds % (60 * 60);
        $minutes = floor($divisor_for_minutes / 60);

        // extract the remaining seconds
        $divisor_for_seconds = $divisor_for_minutes % 60;
        $seconds = ceil($divisor_for_seconds);

        // return the final array
        $obj = array(
            "d" => (int)$days,
            "h" => (int)$hours,
            "m" => (int)$minutes,
            "s" => (int)$seconds,
        );

        return $obj;
    }
    
    /**
     * @return ReportValidator
     */
    public function getValidator()
    {
        return $this->validator;
    }

    /**
     * @param array|int $time
     *
     * @return string
     */
    public static function formatTime($time)
    {
        if(!is_array($time)) {
            $time = self::secondsToTime($time);
        }

        if($time['d'] == 0) {
            if($time['h'] == 0) {
                if($time['m'] == 0) {
                    return sprintf("%02d %s", $time['s'], 'seconds');
                }
                return sprintf("%02d:%02d %s", $time['m'], $time['s'], 'minutes');
            }

            return sprintf("%02d:%02d:%02d %s", $time['h'], $time['m'], $time['s'], 'hours');
        }

        return sprintf("%02d %02d:%02d:%02d %s", $time['d'], $time['h'], $time['m'], $time['s'], 'days');
    }
}