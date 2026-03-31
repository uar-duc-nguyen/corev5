<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Payment\Bundle;
use EssentialEd\Core\Entity\Payment\UserEnrollment;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Entity\Platform\UserInterface;
use EssentialEd\Core\Repository\Payment\UserEnrollmentRepository;

abstract class UpgradeOptionLogicEntity
{
    const HSE_PREP_DISCOUNT_UUID = '823f0c3a-0257-11e8-b217-b8e856495142';
    const HSE_PLUS_DISCOUNT_UUID = '9d80fa92-5358-11e8-ad9b-720000b9c5b0';
    const WORK_READY_DISCOUNT_UUID = '498f0b3a-317c-11ec-9e05-acde48001122';

    const WORK_READY_MONTHLY_TO_HSE_PLUS_ONE_TIME_DISCOUNT_UUID = '57ebe10e-3c5c-11ec-9e05-acde48001122';

    const WORK_READY_ONE_TIME_TO_HSE_PLUS_ONE_TIME_DISCOUNT_UUID = '864b2a0a-3c5c-11ec-9e05-acde48001122';

    const HSE_PREP_BUNDLE_UUID = '52af5962-2d6e-11e8-ae46-00ff88ea10ca';
    const HSE_PLUS_BUNDLE_UUID = '87444d8e-2d6e-11e8-ae46-00ff88ea10ca';

    const WORK_READY_BUNDLE_UUID = '6905634a-3156-11ec-9e05-acde48001122';

    const GED_MARKETPLACE_ACADEMY_BUNDLE_UUID = '54ac5344-ff3d-11e7-b217-b8e856495142';
    const GED_MARKETPLACE_WT_BUNDLE_UUID = 'b59ac3e8-0ba4-11e8-bd31-b8e856495142';

    const HSE_PREP_MONTHLY = 'hse-prep-monthly';
    const HSE_PREP_ONE_TIME = 'hse-prep-one-time';

    const HSE_PLUS_MONTHLY = 'hse-plus-monthly';
    const HSE_PLUS_ONE_TIME = 'hse-plus-one-time';

    const GED_MARKETPLACE_ACADEMY = 'ged-marketplace-academy';
    const GED_MARKETPLACE_WT = 'ged-marketplace-wt';

    const WORK_READY_MONTHLY = 'work-ready-monthly';
    const WORK_READY_ONE_TIME = 'work-ready-one-time';

    const MONTHLY_PAYMENT_OPTION_ID = 1;
    const LIFETIME_PAYMENT_OPTION_ID = 2;

    const NEW_PURCHASE = 'new';
    const UPGRADE_PURCHASE = 'upgrade';

    protected $matrix = [
        self::NEW_PURCHASE => [],
        self::UPGRADE_PURCHASE => [],
    ];

    public function replacesBundles()
    {
        return [];
    }

    public function getUpgrades()
    {
        return [];
    }

    public function canPurchase(UserInterface $user, $isUpgradePurchase = false)
    {
        $products = $this->getCurrentProductsByUser($user);

        if ($products) { // Returning customer
            $matrix = $isUpgradePurchase ?
                $this->getUpgradePurchaseMatrix() :
                $this->getNewPurchaseMatrix();

            foreach ($products as $product) {
                if (empty($matrix[$product])) {
                    return false;
                }
            }

            return true;
        } else { // New customer
            return true;
        }
    }

    protected function getUpgradePurchaseMatrix()
    {
        return $this->matrix[self::UPGRADE_PURCHASE];
    }

    protected function getNewPurchaseMatrix()
    {
        return $this->matrix[self::NEW_PURCHASE];
    }

    protected function getCurrentProductsByUser(UserInterface $user)
    {
        $enrollmentRepository = app('registry')
            ->getManagerForClass(UserEnrollment::class)
            ->getRepository(UserEnrollment::class);

        $enrollments = $enrollmentRepository->findByUserId($user->getId());

        $ret = [];
        foreach ($enrollments as $enrollment) {
            switch ($enrollment->getBundleUuid()) {
                case UpgradeOptionLogicEntity::WORK_READY_BUNDLE_UUID:
                    $ret[] = $enrollment->isLifetimeAccess() ?
                        UpgradeOptionLogicEntity::WORK_READY_ONE_TIME :
                        UpgradeOptionLogicEntity::WORK_READY_MONTHLY;

                    break;
                case UpgradeOptionLogicEntity::HSE_PREP_BUNDLE_UUID:
                    $ret[] = $enrollment->isLifetimeAccess() ?
                        UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME :
                        UpgradeOptionLogicEntity::HSE_PREP_MONTHLY;

                    break;
                case UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID:
                    $ret[] = $enrollment->isLifetimeAccess() ?
                        UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME :
                        UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY;

                    break;
                case UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY_BUNDLE_UUID:
                    $ret[] = UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY;
                    break;
                case UpgradeOptionLogicEntity::GED_MARKETPLACE_WT_BUNDLE_UUID:
                    $ret[] = UpgradeOptionLogicEntity::GED_MARKETPLACE_WT;
                    break;
            }
        }

        return $ret;
    }

    public static function getInstanceByBundleUuidAndPaymentType($bundleUuid, $isSubscription)
    {
        switch ($bundleUuid) {
            case UpgradeOptionLogicEntity::WORK_READY_BUNDLE_UUID:
                return $isSubscription ? new WorkReadyMonthly() : new WorkReadyOneTime();
            case UpgradeOptionLogicEntity::HSE_PREP_BUNDLE_UUID:
                return $isSubscription ? new HSEPrepMonthly() : new HSEPrepOneTime();
            case UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID:
                return $isSubscription ? new HSEPlusMonthly() : new HSEPlusOneTime();
            case UpgradeOptionLogicEntity::GED_MARKETPLACE_WT_BUNDLE_UUID:
                return new GEDMPWritingTutor();
            case UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY_BUNDLE_UUID:
                return new GEDMPAcademy();
        }

        return null;
    }

    public static function getUpgradesByEnrollment($enrollment)
    {
        $logicClass = self::getInstanceByBundleUuidAndPaymentType(
            $enrollment->getBundleUuid(),
            !$enrollment->isLifetimeAccess()
        );

        if ($logicClass) {
            return $logicClass->getUpgrades();
        } else {
            return null;
        }
    }

    public static function getUpgradesByEnrollmentAndUserId($enrollment, $userId)
    {
        $userRepository = app('registry')->getManagerForClass(User::class)->getRepository(User::class);

        $eligible = [];
        if ($user = $userRepository->find($userId)) {
            if ($upgrades = self::getUpgradesByEnrollment($enrollment)) {

                foreach ($upgrades as $discountClassUUID => $bundleUUID) {
                    $purchaseInstance = self::getInstanceByBundleUuidAndPaymentType($bundleUUID, false);

                    if ($purchaseInstance->canPurchase($user, true)) {
                        $eligible[$bundleUUID] = $discountClassUUID;
                    }
                }
            }
        }

        return $eligible;
    }

    public static function getPricesByUpgrades($upgrades)
    {
        $em =  app('registry')->getManager();

        $priceAndDiscountedAmount = [];

        foreach ($upgrades as $discountClassUUID => $bundleUUID) {
            $qb = $em->createQueryBuilder();

            $res = $qb->select(['BPO.amount', 'DCBPO.discountedAmount', 'BPO.paymentOptionId', 'DCB.prefix'])
                ->from(Bundle::class, 'B')
                ->innerJoin('B.bundlePaymentOptions', 'BPO')
                ->innerJoin('B.discountClasses', 'DCB')
                ->innerJoin('DCB.discountClassBundlePaymentOption', 'DCBPO')
                ->andWhere('B.uuid = ?1')
                ->andWhere('DCB.uuid = ?2')
                ->andWhere('BPO.id = DCBPO.bundlePaymentOptionId')
                ->setParameter(1, $bundleUUID)
                ->setParameter(2, $discountClassUUID)
                ->getQuery()
                ->getResult();

            if ($res) {
                $priceAndDiscountedAmount[$discountClassUUID] = [
                    'amount' => $res[0]['amount'],
                    'discounted_amount' => $res[0]['discountedAmount'],
                    'is_lifetime_access' => $res[0]['paymentOptionId'] == self::LIFETIME_PAYMENT_OPTION_ID,
                    'discounted_prefix' => $res[0]['prefix'],
                ];
            }
        }

        return $priceAndDiscountedAmount;
    }

    public static function getAvailableUpgradesForUnEnrolledUsers()
    {
        return [
            self::HSE_PREP_ONE_TIME,
            self::HSE_PLUS_ONE_TIME,
            self::WORK_READY_ONE_TIME,
        ];
    }

    public static function getAvailableUpgradesByEnrollment($enrollment)
    {
        switch ($enrollment->getBundleUuid()) {
            case self::HSE_PREP_BUNDLE_UUID:
            case self::HSE_PLUS_BUNDLE_UUID:
                return [
                    self::HSE_PREP_MONTHLY,
                    self::HSE_PREP_ONE_TIME,
                    self::HSE_PLUS_MONTHLY,
                    self::HSE_PLUS_ONE_TIME,
                ];
            case self::WORK_READY_BUNDLE_UUID:
                return [
                    self::WORK_READY_MONTHLY,
                    self::WORK_READY_ONE_TIME,
                    self::HSE_PLUS_MONTHLY,
                    self::HSE_PLUS_ONE_TIME,
                ];
        }

        return [];
    }

    public static function getEligibleUpgradesByEnrollment($enrollment)
    {
        switch ($enrollment->getBundleUuid()) {
            case self::HSE_PREP_BUNDLE_UUID:
                if ($enrollment->isLifetimeAccess()) {
                    return [
                        self::HSE_PLUS_ONE_TIME,
                    ];
                } else {
                    return [
                        self::HSE_PREP_ONE_TIME,
                        self::HSE_PLUS_ONE_TIME,
                    ];
                }
            case self::HSE_PLUS_BUNDLE_UUID:
                if ($enrollment->isLifetimeAccess() === false) {
                    return [
                        self::HSE_PLUS_ONE_TIME,
                    ];
                }
            case self::WORK_READY_BUNDLE_UUID:
                if ($enrollment->isLifetimeAccess() === false) {
                    return [
                        self::WORK_READY_ONE_TIME,
                        self::HSE_PLUS_ONE_TIME,
                    ];
                } else {
                    return [
                        self::HSE_PLUS_ONE_TIME,
                    ];
                }
        }

        return [];
    }

    public static function getCurrentUpgradeByEnrollment($enrollment)
    {
        switch ($enrollment->getBundleUuid()) {
            case self::HSE_PREP_BUNDLE_UUID:
                if ($enrollment->isLifetimeAccess()) {
                    return self::HSE_PREP_ONE_TIME;
                } else {
                    return self::HSE_PREP_MONTHLY;
                }
            case self::HSE_PLUS_BUNDLE_UUID:
                if ($enrollment->isLifetimeAccess()) {
                    return self::HSE_PLUS_ONE_TIME;
                } else {
                    return self::HSE_PLUS_MONTHLY;
                }
            case self::WORK_READY_BUNDLE_UUID:
                if ($enrollment->isLifetimeAccess()) {
                    return self::WORK_READY_ONE_TIME;
                } else {
                    return self::WORK_READY_MONTHLY;
                }
        }

        return null;
    }
}
