<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

class WorkReadyMonthly extends WorkReady
{

    protected $matrix = [
        self::NEW_PURCHASE => [
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY => false,
            UpgradeOptionLogicEntity::WORK_READY_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PREP_MONTHLY => true,
            UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME => true,

            UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME => false,

            UpgradeOptionLogicEntity::GED_MARKETPLACE_WT => true,
            UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY => true,
        ],
        self::UPGRADE_PURCHASE => [
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY => false,
            UpgradeOptionLogicEntity::WORK_READY_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PREP_MONTHLY => true,
            UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME => true,

            UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME => false,

            UpgradeOptionLogicEntity::GED_MARKETPLACE_WT => true,
            UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY => true,
        ],
    ];

    public function getUpgrades()
    {
        return [
            UpgradeOptionLogicEntity::WORK_READY_DISCOUNT_UUID => UpgradeOptionLogicEntity::WORK_READY_BUNDLE_UUID,
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY_TO_HSE_PLUS_ONE_TIME_DISCOUNT_UUID => UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID,
        ];
    }
}
