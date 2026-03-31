<?php

namespace EssentialEd\Core\Repository\Reporting;

use DateTime;
use EssentialEd\Core\Repository\EntityRepository;

class TimeSpentRepository extends EntityRepository
{
    const STUDENT_USER_TYPE = 2;

    /**
     * @param array $userIds
     * @return array
     */
    public function getTimeSpentDataByUserIds(array $userIds)
    {
        $sql = 'SELECT TS.*
                FROM time_spent TS
                WHERE TS.time <> 0
                AND TS.user_id IN (%s)
                ORDER BY user_id, start_time ASC';

        $stmt = $this->getConnection()
            ->prepare(sprintf($sql, implode(',', $userIds)));

        $result = $this->executeStatement($stmt);

        return $result->fetchAll();
    }

    /**
     * @param int $districtId
     * @param int $limit
     * @param int $offset
     * @return array|null
     */
    public function queryUsersData($districtId, $limit, $offset)
    {
        $sql = 'SELECT U.id, U.first_name, U.last_name, U.email, U.created_at, S.name AS school_name
                FROM user U
                JOIN school S ON U.school_id = S.id
                WHERE U.district_id = %d
                AND U.user_type_id = %d
                LIMIT %d OFFSET %d';

        $sql = sprintf($sql, $districtId, self::STUDENT_USER_TYPE, $limit, $offset);
        $stmt = $this->getConnection()
            ->prepare($sql);

        $result = $this->executeStatement($stmt);

        return $result->fetchAll();
    }

    /**
     * @param int $districtId
     * @param DateTime $startDate
     * @param DateTime|null $endDate
     * @param array $productId
     * @param int|null $studentIsActive
     * @param string $timezone
     * @param string $appTimezone
     * @return array|null
     */
    public function   queryDistrictTimeSpentData($districtId, $startDate, $endDate, $productId, $studentIsActive, $timezone, $appTimezone)
    {
        $sql = "SELECT
                    `school`.`id`,
                    `school`.`name`,
                    `time_spent_hourly`.`in_class` AS `in_class`,
                    SUM(time_spent_hourly.time_spent) AS time_spent
                FROM `time_spent_hourly`
                INNER JOIN `user` AS `student` ON `student`.`id` = `time_spent_hourly`.`user_id`
                INNER JOIN `school` ON `school`.`id` = `student`.`school_id` AND `school`.`active` = 1
                WHERE `student`.`district_id` IN (%d)
                    AND `student`.`user_type_id` IN (%d)
                    AND `time_spent_hourly`.`product_id` IN (%s)
                    AND `time_spent_hourly`.`time_spent` != 0
                    AND `time_spent_hourly`.`timestamp` >= CONVERT_TZ('%s', '%s', '%s')
                ";
        $sql = sprintf($sql, $districtId, self::STUDENT_USER_TYPE, implode(',', $productId), $startDate->format('Y-m-d H:i:s'), $timezone, $appTimezone);

        if (!is_null($endDate)) {
            $sql .= sprintf("AND `time_spent_hourly`.`timestamp` <= CONVERT_TZ('%s', '%s', '%s') \n", $endDate->format('Y-m-d H:i:s'), $timezone, $appTimezone);
        }

        if (!is_null($studentIsActive)) {
            $sql .= sprintf("AND `student`.`active` = %d \n", $studentIsActive);
        }

        $sql .= "GROUP BY `time_spent_hourly`.`in_class`, `school`.`id`\n";
        $sql .= "ORDER BY `school`.`name` ASC, `time_spent_hourly`.`timestamp` ASC";

        $stmt = $this->getConnection()
            ->prepare($sql);

        $result = $this->executeStatement($stmt);

        return $result->fetchAll();
    }

    public function queryDistrictTimeSpentGroupedBySubjectData($districtId, $startDate, $endDate, $productId, $studentIsActive, $timezone, $appTimezone, $groupedByLevel = false)
    {
        $sql = "SELECT 
                `time_spent_hourly`.`id`, 
                `time_spent_hourly`.`in_class` AS `in_class`, 
                COALESCE(NULLIF(student.email,''), NULLIF(student.username,'')) AS student_login, 
                `student`.`first_name` AS `student_first_name`, 
                `student`.`last_name` AS `student_last_name`, 
                `school`.`name` AS `school_name`,
                `personal_teacher`.`id` AS `teacher_id`, 
                `personal_teacher`.`first_name` AS `teacher_first_name`, 
                `personal_teacher`.`last_name` AS `teacher_last_name`, 
                `student`.`foreign_id` AS `student_foreign_id`, 
                `student`.`id` AS `student_id`, 
                `product_has_course`.`course_id` AS `course_id`,"
                . ($groupedByLevel ? "`level`.`name` as `level_name`," : "" ) .
                "CASE 
                    WHEN product_has_course.short_name = '' OR product_has_course.short_name IS NULL 
                    THEN course.short_name 
                    ELSE product_has_course.short_name 
                END AS course_name, 
                `product`.`id` AS `product_id`, 
                `product`.`title` AS `product_name`, 
                SUM(`time_spent_hourly`.`time_spent`) AS `time_spent`
            FROM `time_spent_hourly`
            INNER JOIN `user` AS `student` ON `student`.`id` = `time_spent_hourly`.`user_id`
            LEFT JOIN `user` AS `personal_teacher` ON `personal_teacher`.`id` = `student`.`teacher_user_id`
            LEFT JOIN `school` ON `school`.`id` = `student`.`school_id`
            LEFT JOIN `course` ON `course`.`id` = `time_spent_hourly`.`course_id`
            LEFT JOIN `product_has_course` ON `product_has_course`.`product_id` = `time_spent_hourly`.`product_id` 
                AND `product_has_course`.`course_id` = `time_spent_hourly`.`course_id`
            LEFT JOIN `product` ON `product`.`id` = `time_spent_hourly`.`product_id`"
            . ($groupedByLevel ? "LEFT JOIN `level` on `level`.`id` = `time_spent_hourly`.`level_id`" : "" ) .
            "WHERE `student`.`district_id` = %d
                AND `student`.`user_type_id` IN (%d)
                AND `time_spent_hourly`.`time_spent` != 0
                AND `time_spent_hourly`.`timestamp` >= CONVERT_TZ('%s', '%s', '%s')
        ";

        $sql = sprintf(
            $sql,
            $districtId,
            self::STUDENT_USER_TYPE,
            $startDate->format('Y-m-d H:i:s'),
            $timezone,
            $appTimezone
        );

        if (!is_null($endDate)) {
            $sql .= sprintf(
                " AND `time_spent_hourly`.`timestamp` <= CONVERT_TZ('%s', '%s', '%s')",
                $endDate->format('Y-m-d H:i:s'),
                $timezone,
                $appTimezone
            );
        }

        if (!is_null($studentIsActive)) {
            $sql .= sprintf(" AND `student`.`active` = %d", $studentIsActive);
        }

        $sql .= sprintf(" AND `time_spent_hourly`.`product_id` IN (%s)", implode(',', $productId));

        $sql .= "
            GROUP BY 
                `time_spent_hourly`.`in_class`, 
                `student`.`id`, 
                `time_spent_hourly`.`course_id`, 
                `product`.`id`"
                . ($groupedByLevel ? ",`time_spent_hourly`.`level_id`" : "" ) .
            "ORDER BY 
                `school`.`name` ASC,
                `personal_teacher`.`last_name` ASC,
                `personal_teacher`.`first_name` ASC,
                `student`.`last_name` ASC, 
                `student`.`first_name` ASC
        ";

        $stmt = $this->getConnection()->prepare($sql);
        $result = $this->executeStatement($stmt);

        return $result->fetchAll();
    }

    public function getTheFirstStudyTimeDateByDistrict($districtId, $productId, $studentIsActive)
    {
        $sql = "SELECT
                    MIN(DATE(`time_spent_hourly`.`timestamp`)) as start_date
                FROM `time_spent_hourly`
                INNER JOIN `user` AS `student` ON `student`.`id` = `time_spent_hourly`.`user_id`
                WHERE `student`.`district_id` IN (%d)
                    AND `student`.`user_type_id` IN (%d)
                    AND `time_spent_hourly`.`product_id` IN (%s)
                ";
        $sql = sprintf($sql, $districtId, self::STUDENT_USER_TYPE, implode(',', $productId));

        if (!is_null($studentIsActive)) {
            $sql .= sprintf("AND `student`.`active` = %d \n", $studentIsActive);
        }

        $stmt = $this->getConnection()
            ->prepare($sql);

        $result = $this->executeStatement($stmt);

        return $result->fetchOne();
    }

    protected function getConnection()
    {
        return $this->getEntityManager()->getConnection();
    }
}
