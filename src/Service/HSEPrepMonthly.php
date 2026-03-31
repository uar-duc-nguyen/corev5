<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

class HSEPrepMonthly extends HSEPrep
{

    protected $matrix = [
        self::NEW_PURCHASE => [
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY => true,
            UpgradeOptionLogicEntity::WORK_READY_ONE_TIME => true,

            UpgradeOptionLogicEntity::HSE_PREP_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME => false,

            UpgradeOptionLogicEntity::GED_MARKETPLACE_WT => false,
            UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY => false,
        ],
        self::UPGRADE_PURCHASE => [
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY => false,
            UpgradeOptionLogicEntity::WORK_READY_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PREP_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME => false,

            UpgradeOptionLogicEntity::GED_MARKETPLACE_WT => false,
            UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY => false,
        ],
    ];
}
