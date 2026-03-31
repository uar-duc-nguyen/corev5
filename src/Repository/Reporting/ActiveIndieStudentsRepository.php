<?php

namespace EssentialEd\Core\Repository\Reporting;

use EssentialEd\Core\Repository\EntityRepository;

class ActiveIndieStudentsRepository extends EntityRepository
{
    const REPORT_TYPE_TOTAL = 'total';
    const REPORT_TYPE_LIFETIME = 'Lifetime';
    const REPORT_TYPE_MONTHLY = 'Monthly';
    const REPORT_TYPE_VOUCHER = 'Voucher';

    /**
     * @param string $type
     * @param array $config
     * @param string $bundleUid
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function queryActiveIndieStudentsData(
        $type,
        \stdClass $dbConfig,
        $gedMarketplaceSchoolId,
        $indieSchoolId,
        $bundleUid = null,
        $limit = null,
        $page = null
    )
    {
        $dbConfig = json_decode(json_encode($dbConfig), true);
        $this->validateReportConfig($dbConfig);
        $query = $this->getExportQuery($type, $dbConfig, $gedMarketplaceSchoolId, $indieSchoolId, $bundleUid);

        if (!empty($limit)) {
            $query .= " LIMIT {$limit}";
        }

        if (!empty($page)) {
            $offset = ($page - 1) * $limit;
            $query .= " OFFSET {$offset}";
        }

        $stmt = $this->getEntityManager()
            ->getConnection()
            ->prepare($query);

        $result = $this->executeStatement($stmt);

        return $result->fetchAll();
    }

    /**
     * @param array $databasesConfig
     * @param string|null $bundleUUid
     * @param int|null $schoolId
     * @return string
     */
    protected function getLifetimeExportQuery(array $databasesConfig, $bundleUUid = null, $schoolId = null)
    {
        return sprintf(
            "SELECT
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        COALESCE(u.phone, COALESCE(u.normalized_phone, '')) as phone_number,
        s.name AS state,
        b.name AS bundle_name,
        'Lifetime' AS payment_option,
        (SELECT SUM(ts.time_spent) FROM {$databasesConfig['platform']}.time_spent_hourly ts WHERE ts.user_id = u.id AND ts.timestamp >= now() - INTERVAL 30 DAY) AS total_study_time,
        (SELECT SUM(tst.total_time_spent) FROM {$databasesConfig['platform']}.time_spent_total tst WHERE tst.user_id = u.id) AS cumulative_study_time,
        ua.activity_date_time,
        COALESCE(en.created_at , '') as enrollment_date
      FROM {$databasesConfig['platform']}.user u
      INNER JOIN {$databasesConfig['payment']}.user_enrollment en ON en.user_id = u.id AND en.deleted_at IS NULL AND en.lifetime_access = 1
      %s
      INNER JOIN {$databasesConfig['payment']}.bundle b ON b.uuid = en.bundle_uuid
      LEFT JOIN {$databasesConfig['platform']}.user_activity ua ON ua.user_id = u.id
      LEFT JOIN {$databasesConfig['payment']}.billing_address ba ON ba.user_id = u.id
      LEFT JOIN {$databasesConfig['payment']}.state s ON s.id = ba.state_id
      WHERE u.school_id = %s
      AND u.active = 1
      GROUP BY u.id",
            !empty($bundleUUid) ? sprintf("and en.bundle_uuid = '%s'", $bundleUUid) : "",
            $schoolId
        );
    }

    /**
     * @param array $databasesConfig
     * @param string|null $bundleUUid
     * @param int|null $schoolId
     * @return string
     */
    protected function getMonthlyExportQuery(array $databasesConfig, $bundleUUid = null, $schoolId = null)
    {
        return sprintf(
            "SELECT
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        COALESCE(u.phone, COALESCE(u.normalized_phone, '')) as phone_number,
        s.name as state,
        b.name as bundle_name,
        'Monthly' as payment_option,
        (SELECT SUM(ts.time_spent) FROM {$databasesConfig['platform']}.time_spent_hourly ts WHERE ts.user_id = u.id AND ts.timestamp >= now() - INTERVAL 30 DAY) AS total_study_time,
        (SELECT SUM(tst.total_time_spent) FROM {$databasesConfig['platform']}.time_spent_total tst WHERE tst.user_id = u.id) AS cumulative_study_time,
        ua.activity_date_time,
        COALESCE(en.created_at , '') as enrollment_date
      FROM {$databasesConfig['platform']}.user u
      INNER JOIN {$databasesConfig['payment']}.user_enrollment en ON en.user_id = u.id AND en.deleted_at IS NULL AND en.lifetime_access = 0
      %s
      INNER JOIN {$databasesConfig['payment']}.bundle b ON b.uuid = en.bundle_uuid
      INNER JOIN {$databasesConfig['payment']}.user_subscription us ON en.user_subscription_id = us.id
                                                            AND us.deleted_at IS NULL
                                                            AND us.expires_at > now()
      LEFT JOIN {$databasesConfig['platform']}.user_activity ua ON ua.user_id = u.id
      LEFT JOIN {$databasesConfig['payment']}.billing_address ba ON ba.user_id = u.id
      LEFT JOIN {$databasesConfig['payment']}.state s ON s.id = ba.state_id
      WHERE
        u.school_id = %s
        AND u.active = 1
    GROUP BY u.id",
            !empty($bundleUUid) ? sprintf("AND en.bundle_uuid = '%s'", $bundleUUid) : "",
            $schoolId
        );
    }

    /**
     * @param array $databasesConfig
     * @param string|null $bundleUUid
     * @param int|null $schoolId
     * @return string
     */
    protected function getVoucherExportQuery(array $databasesConfig, $bundleUUid = null, $schoolId = null)
    {
        return sprintf(
            "SELECT
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        COALESCE(u.phone, COALESCE(u.normalized_phone, '')) as phone_number,
        s.name AS state,
        b.name AS bundle_name,
        'Voucher' AS payment_option,
        (SELECT SUM(ts.time_spent) FROM {$databasesConfig['platform']}.time_spent_hourly ts WHERE ts.user_id = u.id AND ts.timestamp >= now() - INTERVAL 30 DAY) AS total_study_time,
        (SELECT SUM(tst.total_time_spent) FROM {$databasesConfig['platform']}.time_spent_total tst WHERE tst.user_id = u.id) AS cumulative_study_time,
        ua.activity_date_time,
        COALESCE(en.created_at , '') as enrollment_date
    FROM {$databasesConfig['platform']}.user u      
    INNER JOIN {$databasesConfig['platform']}.voucher_code vc ON vc.user_id = u.id
    INNER JOIN {$databasesConfig['payment']}.user_enrollment en ON en.user_id = u.id AND en.deleted_at IS NULL
      %s
    INNER JOIN {$databasesConfig['payment']}.bundle b ON b.uuid = en.bundle_uuid
    LEFT JOIN {$databasesConfig['platform']}.user_activity ua ON ua.user_id = u.id
    LEFT JOIN {$databasesConfig['payment']}.billing_address ba ON ba.user_id = u.id
    LEFT JOIN {$databasesConfig['payment']}.state s ON s.id = ba.state_id
    WHERE u.school_id = %s AND u.active = 1
    GROUP BY u.id",
            !empty($bundleUUid) ? sprintf("AND en.bundle_uuid = '%s'", $bundleUUid) : "",
            $schoolId
        );
    }

    /**
     * @param array $databasesConfig
     * @param int $gedMarketplaceSchoolId
     * @param int $indieSchoolId
     * @param string|null $bundleUid
     * @return string
     */
    protected function getTotalsExportQuery(array $databasesConfig, $gedMarketplaceSchoolId, $indieSchoolId, $bundleUid = null)
    {
        $query = "select * from (
          {$this->getLifetimeExportQuery($databasesConfig, $bundleUid, $indieSchoolId)}
          union all
          {$this->getMonthlyExportQuery($databasesConfig, $bundleUid, $indieSchoolId)}
          union all
          {$this->getVoucherExportQuery($databasesConfig, $bundleUid,  $gedMarketplaceSchoolId)}
      ) as result
      order by bundle_name, payment_option";

        return $query;
    }

    /**
     * @param string $type
     * @param array $databasesConfig
     * @param int $gedMarketplaceSchoolId
     * @param int $indieSchoolId
     * @param string|null $bundleUuid
     * @return string
     * @throws \Exception
     */
    protected function getExportQuery($type, array $databasesConfig, $gedMarketplaceSchoolId, $indieSchoolId, $bundleUuid = null)
    {
        $query = null;

        switch ($type) {
            case self::REPORT_TYPE_TOTAL:
                $query = $this->getTotalsExportQuery($databasesConfig, $gedMarketplaceSchoolId, $indieSchoolId, $bundleUuid);
                break;
            case self::REPORT_TYPE_MONTHLY:
                $query = $this->getMonthlyExportQuery($databasesConfig, $bundleUuid, $indieSchoolId);
                break;
            case self::REPORT_TYPE_VOUCHER:
                $query = $this->getVoucherExportQuery($databasesConfig, $bundleUuid, $gedMarketplaceSchoolId);
                break;
            case self::REPORT_TYPE_LIFETIME:
                $query = $this->getLifetimeExportQuery($databasesConfig, $bundleUuid, $indieSchoolId);
                break;
            default:
                throw new \Exception("Invalid export type");
        }

        return $query;
    }

    private function validateReportConfig(array $config)
    {
        if (
            !isset($config["payment"])
            || !isset($config["platform"])
        ) {
            throw new \Exception(
                "Required config parameters are missing. Expected 'payment', 'platform', Got "
                . implode(",", array_keys($config))
            );
        }
    }
}
