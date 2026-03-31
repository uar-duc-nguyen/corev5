<?php

namespace EssentialEd\Core\Repository\Reporting;

use EssentialEd\Core\Repository\EntityRepository;

class LicenseUsageRepository extends EntityRepository
{
    private function getSchoolLicenseUsageDataQuery(
        $startTime = '',
        $includeSchools = [],
        $excludeSchools = [],
        $excludeDistrictsAndChildren = []
    ) {
        if (empty($startTime)) {
            $startTime = date('Y-m-d h:i:s', strtotime('-1 year'));
        }
        $includeExcludeConditions = "";

        if (!empty($includeSchools) && count($includeSchools) > 0) {
            $includeExcludeConditions .= " AND school_id IN (".implode(',', $includeSchools).") ";
        }
        if (!empty($excludeSchools) && count($excludeSchools) > 0) {
            $includeExcludeConditions .= " AND school_id NOT IN (".implode(',', $excludeSchools).") ";
        }
        if (!empty($excludeDistrictsAndChildren) && count($excludeDistrictsAndChildren) > 0) {
            $includeExcludeConditions .= " AND school.district_id NOT IN (".implode(
                    ',',
                    $excludeDistrictsAndChildren
                ).") ";
        }

        $sql = "
            select
                'School' as type,
                t1.*,
                (t1.unique_students / t1.seat_limit) * 100 as seat_utilization
                from (
                  select
                      school.id as id,
                      school.name as name,
                      lt.name as license_type,
                      sl.seats as seat_limit,
                      (
                          select count(distinct u.id) from user u
                                                        join time_spent on time_spent.user_id = u.id
                                                      where u.school_id = school.id
                                                        and time_spent.start_time >= '%s'
                                                        and time_spent.time > 0
                                                        and time_spent.product_id in (
                                                          select sthp.product_id from seat_type_has_product sthp
                                                                                    join seat_type st on sthp.seat_type_id = st.id
                                                          where st.license_type_id = lt.id
                                                      )
                      ) as unique_students,
                      (
                          -- a student assigned to one or more of the products in a seat_type only counts as using one seat
                          select count(distinct concat(seat_type.id, ' ', user.id)) from seat
                                            join user on user.id = seat.user_id
                                            join product on seat.product_id = product.id
                                            join seat_type on seat_type.license_type_id = seat.license_type_id
                          where seat.license_type_id = lt.id
                            and seat.valid = 1
                            and user.school_id = school.id
                            -- only count student type users when counting seats
                            and user.user_type_id = 2
                            -- most products don't count as a used seat if the student is inactive - this is determined by whether disable_reusable_seats is set.
                            -- For products where that field is 1, then inactive students do still count as a used seat
                            and ( (product.disable_reusable_seats = 0 and user.active = 1) or (product.disable_reusable_seats = 1) )
                      ) as seats_in_use,
                      ( select concat(first_name, ' ', last_name) from user where id = d.account_manager_user_id ) as sales_rep,
                      d.name as district_name
                  from school
                           join school_license sl on school.id = sl.school_id
                           join license_type lt on sl.license_type_id = lt.id
                           join district d on school.district_id = d.id
                      and school.active = 1
                      and sl.seats is not null
                      and sl.enabled = 1
                      %s
            ) t1
        ";

        return sprintf($sql, $startTime, $includeExcludeConditions);
    }

    private function getDistrictLicenseUsageDataQuery(
        $startTime = '',
        $includeDistricts = [],
        $excludeDistricts = [],
        $excludeDistrictsAndChildren = []
    ) {
        if (empty($startTime)) {
            $startTime = date('Y-m-d h:i:s', strtotime('-1 year'));
        }
        $includeExcludeConditions = "";

        if (!empty($includeDistricts) && count($includeDistricts) > 0) {
            $includeExcludeConditions .= " AND district.id IN (".implode(',', $includeDistricts).") ";
        }
        if (!empty($excludeDistricts) && count($excludeDistricts) > 0) {
            $includeExcludeConditions .= " AND district.id NOT IN (".implode(',', $excludeDistricts).") ";
        }
        if (!empty($excludeDistrictsAndChildren) && count($excludeDistrictsAndChildren) > 0) {
            $includeExcludeConditions .= " AND district.id NOT IN (".implode(',', $excludeDistrictsAndChildren).") ";
        }

        $sql = "
            select
                'District' as type,
                t2.*,
                (t2.unique_students / t2.seat_limit) * 100 as seat_utilization
            from (
                     select
                         district.id as id,
                         district.name as name,
                         lt.name as license_type,
                         dl.seats as seat_limit,
                         (
                             select count(distinct u.id) from user u
                                join time_spent on time_spent.user_id = u.id
                             where u.district_id = district.id
                               and time_spent.start_time >= '%s'
                               and time_spent.time > 0
                               and time_spent.product_id in (
                                 select sthp.product_id from seat_type_has_product sthp
                                                                 join seat_type st on sthp.seat_type_id = st.id
                                 where st.license_type_id = lt.id
                             )
                         ) as unique_students,
                         (
                             -- a student assigned to one or more of the products in a seat_type only counts as using one seat
                             select count(distinct concat(seat_type.id, ' ', user.id)) from seat
                                                join user on user.id = seat.user_id
                                                join product on seat.product_id = product.id
                                                join seat_type on seat_type.license_type_id = seat.license_type_id
                             where seat.license_type_id = lt.id
                               -- at the district level, we have to check which license type is enabled for the school to determine which license the seat counts against
                               and seat.license_type_id in (select school_license.license_type_id from school_license where school_license.school_id = user.school_id)
                               and seat.valid = 1
                               and user.district_id = district.id
                               -- only count student type users when counting seats
                               and user.user_type_id = 2
                               -- most products don't count as a used seat if the student is inactive - this is determined by whether disable_reusable_seats is set
                               -- for products where that field is 1, then inactive students do still count as a used seat
                               and ( (product.disable_reusable_seats = 0 and user.active = 1) or (product.disable_reusable_seats = 1) )
                         ) as seats_in_use,
                         ( select concat(first_name, ' ', last_name) from user where id = district.account_manager_user_id ) as sales_rep,
                         '' as district_name
                     from district
                              join district_license dl on district.id = dl.district_id
                              join license_type lt on dl.license_type_id = lt.id
                         and district.active = 1
                         and dl.enabled = 1
                         %s
                 ) t2
        ";

        return sprintf($sql, $startTime, $includeExcludeConditions);
    }

    private function getLicenseUsageDataQuery(
        $startTime = '',
        $includeDistricts = [],
        $excludeDistricts = [],
        $excludeDistrictsAndChildren = [],
        $includeSchools = [],
        $excludeSchools = [],
        $lowUtilizationThreshold = 75,
        $highUtilizationThreshold = 95
    ) {
        $schoolUsageQuery = $this->getSchoolLicenseUsageDataQuery(
            $startTime,
            $includeSchools,
            $excludeSchools,
            $excludeDistrictsAndChildren
        );
        $districtUsageQuery = $this->getDistrictLicenseUsageDataQuery(
            $startTime,
            $includeDistricts,
            $excludeDistricts,
            $excludeDistrictsAndChildren
        );

        $sql =
            "SELECT * FROM ( ".
                $schoolUsageQuery .
                " UNION ALL ".
                $districtUsageQuery .
            " ) t" .
            " WHERE t.seat_utilization <= %d || t.seat_utilization >= %d";

        return sprintf($sql, $lowUtilizationThreshold, $highUtilizationThreshold);
    }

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
        $reportQuery = $this->getLicenseUsageDataQuery(
            $startTime,
            $includeDistricts,
            $excludeDistricts,
            $excludeDistrictsAndChildren,
            $includeSchools,
            $excludeSchools,
            $lowUtilizationThreshold,
            $highUtilizationThreshold
        );
        $stmt = $this->getConnection()->prepare($reportQuery);
        $result = $this->executeStatement($stmt);

        return $result->fetchAll();
    }

    protected function getConnection()
    {
        return $this->getEntityManager()->getConnection();
    }
}
