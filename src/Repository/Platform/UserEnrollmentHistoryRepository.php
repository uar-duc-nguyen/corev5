<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Contracts\Repository\Platform\UserEnrollmentHistoryRepositoryInterface;
use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use EssentialEd\Core\Entity\Platform\UserEnrollmentHistory;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Repository\Payment\BundleRepository;

class UserEnrollmentHistoryRepository extends EntityRepository implements UserEnrollmentHistoryRepositoryInterface
{
    public function createFromEnrollment(
        UserEnrollmentInterface $enrollment,
        BundleRepository $bundleRepository,
        array $context = []
    )
    {
        $source = isset($context['source']) ? $context['source'] : UserEnrollmentHistory::SOURCE_HOMEROOM;
        $paymentOption = $enrollment->isLifetimeAccess()
            ? UserEnrollmentHistory::PAYMENT_OPTION_SINGLE
            : UserEnrollmentHistory::PAYMENT_OPTION_RECURRING;
        $currentPeriodStart = !$enrollment->isLifetimeAccess()
            ? $enrollment->getSubscription()->getCreatedAt()
            : $enrollment->getCreatedAt();

        $bundle = $bundleRepository->findOneBy(['uuid' => $enrollment->getBundleUuid()]);

        $enrollmentHistory = (new UserEnrollmentHistory())
            ->setUserId($enrollment->getUserId())
            ->setEnrollmentId($enrollment->getId())
            ->setBundleId($bundle->getId())
            ->setPaymentOption($paymentOption)
            ->setCurrentPeriodStart($currentPeriodStart)
            ->setSource($source)
            ->setDeletedAt($enrollment->getDeletedAt())
        ;

        if (!$enrollment->isLifetimeAccess()) {
            $enrollmentHistory
                ->setCurrentPeriodEnd($enrollment->getSubscription()->getExpiresAt())
                ->setCancelledAt($enrollment->getSubscription()->getCancelledAt());
        }

        if (isset($context['voucher_code_id'])) {
            $enrollmentHistory->setVoucherCodeId($context['voucher_code_id']);
        }

        return $enrollmentHistory;
    }

    /**
     * @param $userId
     * @return array<\EssentialEd\Core\Contracts\Entity\Platform\UserEnrollmentHistoryInterface>
     */
    public function getLastByUserId($userId)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->setParameters(
                [
                    'userId' => $userId,
                ]
            )
            ->orderBy('q.id', 'DESC');

        return $qb->getQuery()->getResult();
    }
}