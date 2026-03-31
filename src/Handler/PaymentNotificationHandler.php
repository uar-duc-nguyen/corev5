<?php

namespace EssentialEd\Core\Handler;

use EssentialEd\Core\Entity\Payment\UserPayment;
use EssentialEd\Core\Entity\Payment\UserPaymentInterface;
use EssentialEd\Core\Entity\Payment\UserSubscription;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Exception\CoreV5PaymentExistsException;
use EssentialEd\Core\Exception\CoreV5UnknownPaymentException;
use EssentialEd\Core\Manager\SubscriptionManager;
use EssentialEd\Core\Manager\SubscriptionManagerInterface;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\UserPaymentManagerInterface as PaymentManagerInterface;
use EssentialEd\Core\Manager\UserPaymentManager;
use EssentialEd\Core\Repository\Payment\UserSubscriptionRepository;

use EssentialEd\Core\Entity\Payment\PaymentNotification;
use EssentialEd\Core\Entity\Payment\PaymentFailedNotification;
use EssentialEd\Core\Entity\Payment\PaymentSucceededNotification;
use EssentialEd\Core\Entity\Payment\InvoiceVoidedNotification;
use EssentialEd\Core\Entity\Payment\SubscriptionDetedNotification;
use EssentialEd\Core\Entity\Payment\InvoiceCreatedNotification;

/**
 * Class PaymentNotificationHandler
 * @package EssentialEd\Core\Handler
 */
class PaymentNotificationHandler
{
    use LoggerAware;

    /**
     * @var SubscriptionManagerInterface
     */
    protected $subscriptionManager;

    /**
     * @var UserSubscriptionRepository
     */
    protected $subscriptionRepository;

    /**
     * @var PaymentManagerInterface
     */
    protected $paymentManager;

    public function __construct(
        SubscriptionManager $subscriptionManager,
        UserSubscriptionRepository $subscriptionRepository,
        UserPaymentManager $paymentManager,
        LoggerInterface $logger
    ) {

        $this->subscriptionManager = $subscriptionManager;
        $this->subscriptionRepository = $subscriptionRepository;
        $this->paymentManager = $paymentManager;
        $this->logger = $logger;
    }

    public function handle(PaymentNotification $paymentNotification)
    {
        if ($paymentNotification instanceof PaymentSucceededNotification) {
            return $this->handlePaymentSucceeded($paymentNotification);
        }

        if ($paymentNotification instanceof PaymentFailedNotification) {
            return $this->handlePaymentFailure($paymentNotification);
        }

        if ($paymentNotification instanceof InvoiceVoidedNotification) {
            return $this->handleInvoiceVoided($paymentNotification);
        }

        if ($paymentNotification instanceof SubscriptionDetedNotification) {
            return $this->handleSubscriptionDeleted($paymentNotification);
        }

        if ($paymentNotification instanceof InvoiceCreatedNotification) {
            return $this->handleInvoiceCreated($paymentNotification);
        }
    }

    private function handlePaymentSucceeded(PaymentNotification $paymentNotification)
    {
        $userPayment = $this->getUserPayment($paymentNotification);

        if ($userPayment instanceof UserPaymentInterface) {
            return $this->updatePaymentStatus($userPayment, $paymentNotification);
        } elseif (!$paymentNotification->getPayment()->getGatewaySubscriptionId()) {
            throw new CoreV5UnknownPaymentException();
        }

        $userId = $paymentNotification->getPayment()->getUserId();
        $avaTaxDocumentCode = $paymentNotification->getAvaTaxDocumentCode();
        $subscription = null;

        if ($paymentNotification->getPayment()->getGatewaySubscriptionId()) {
            if (!$subscription = $this->getSubscription($paymentNotification)) {
                return null;
            }

            $servicePeriodStart = $paymentNotification->getPayment()->getSubscription()->getServicePeriodStart();
            $expiresAt = $paymentNotification->getPayment()->getSubscription()->getExpiresAt();

            $subscription = $this->getSubscriptionManager()->renew(
                $subscription,
                $expiresAt,
                $paymentNotification->getPayment()->getPaymentIdentifierType(),
                $paymentNotification->getPayment()->getPaymentIdentifierValue(),
                $servicePeriodStart,
                $avaTaxDocumentCode);

            $userId = $subscription->getUserId();

            if ($paymentNotification->getPayment()->isPending()) {
                $subscription->setGracePeriod(true);
            }
        }

        if (empty($userId)) {
            return $paymentNotification;
        }

        $paymentData = [
            'user_id' => $userId,
            'status' => $paymentNotification->getPayment()->getStatus(),
            'gateway_type' => $paymentNotification->getPayment()->getGatewayType(),
            'gateway_subscription_id' => $paymentNotification->getPayment()->getGatewaySubscriptionId(),
            'gateway_transaction_id' => $paymentNotification->getPayment()->getGatewayTransactionId(),
            'gateway_order_id' => $paymentNotification->getPayment()->getGatewayOrderId(),
            'paid_at' => $paymentNotification->getPayment()->getPaidAt(),
            'tax_amount' => $paymentNotification->getPayment()->getTaxAmount(),
            'billing_zip_code' => $paymentNotification->getPayment()->getBillingZipCode(),
            'subtotal' => $paymentNotification->getPayment()->getSubtotal(),
            'service_period_start' => $paymentNotification->getPayment()->getServicePeriodStart(),
            'service_period_end' => $paymentNotification->getPayment()->getServicePeriodEnd(),
            'payment_identifier_type' => $paymentNotification->getPayment()->getPaymentIdentifierType(),
            'payment_identifier_value' => $paymentNotification->getPayment()->getPaymentIdentifierValue(),
            'subscription' => $subscription,
            'avatax_document_code' => $avaTaxDocumentCode,
        ];

        if ($subscription) {
            if ($subscription->getCancelledAt() != null || $subscription->isActive() == false) {
                $paymentData['renewed'] = true;
            } elseif (empty($paymentNotification->getPayment()->getGatewayTransactionId())) { // EEC-7947
                $paymentData['renewed'] = true;
            } else {
                $paymentData['renewed'] = false;
            }

            if ($enrollment = $subscription->getEnrollment()) {
                $paymentData['enrollment'] = $enrollment;
            }
        }

        $userPayment = $this->getPaymentManager()->create($paymentData);

        $paymentNotification->setPayment($userPayment);
        $paymentNotification->setProcessed(true);

        return $paymentNotification;
    }

    private function handlePaymentFailure(PaymentNotification $paymentNotification)
    {
        $userPayment = $this->getUserPayment($paymentNotification);

        if ($userPayment instanceof UserPaymentInterface) {
            return $this->updatePaymentStatus($userPayment, $paymentNotification);
        }

        $invoice = $paymentNotification->getInvoice();

        /** @var UserSubscription $subscription */
        $subscription = $this->getSubscriptionRepository()->findOneByGatewayTypeAndGatewaySubscriptionId(
            $invoice->getGatewayType(),
            $invoice->getGatewaySubscriptionId()
        );

        if ($subscription) {
            $subscription->setPaymentFailedAt($paymentNotification->getPayment()->getFailedAt());
            /** TODO: This should be set based on a configuration indicating if the grace period is enabled or not */
            $subscription->setGracePeriod(true);

            $paymentNotification->setSubscription($subscription);

            $paymentData = [
                'user_id' => $subscription->getUserId(),
                'status' => UserPayment::STATUS_FAILED,
                'gateway_type' => $paymentNotification->getPayment()->getGatewayType(),
                'gateway_subscription_id' => $paymentNotification->getPayment()->getGatewaySubscriptionId(),
                'gateway_transaction_id' => $paymentNotification->getPayment()->getGatewayTransactionId(),
                'paid_at' => null,
                'failed_at' => $paymentNotification->getPayment()->getFailedAt(),
                'tax_amount' => 0,
                'billing_zip_code' => $paymentNotification->getPayment()->getBillingZipCode(),
                'subtotal' => 0,
                'service_period_start' => $subscription->getServicePeriodStart(),
                'service_period_end' => $subscription->getExpiresAt(),
                'payment_identifier_type' => $paymentNotification->getPayment()->getPaymentIdentifierType(),
                'payment_identifier_value' => $paymentNotification->getPayment()->getPaymentIdentifierValue(),
                'subscription' => $subscription,
                'renewed' => false
            ];

            if ($enrollment = $subscription->getEnrollment()) {
                $paymentData['enrollment'] = $enrollment;
            }

            /** @var UserPayment $userPayment */
            $userPayment = $this->getPaymentManager()->create($paymentData);

            $paymentNotification->setPayment($userPayment);
            $paymentNotification->setProcessed(true);

            return $paymentNotification;
        }

        return null;
    }

    private function handleInvoiceVoided(PaymentNotification $paymentNotification)
    {
        $invoice = $paymentNotification->getInvoice();

        $subscription = $this->getSubscriptionRepository()->findOneByGatewayTypeAndGatewaySubscriptionId(
            $invoice->getGatewayType(),
            $invoice->getGatewaySubscriptionId()
        );

        if ($subscription) {
            if ($subscription->getCancelledAt() == null) {
                $this->getSubscriptionManager()->cancel($subscription, true);
            }

            $paymentNotification->setSubscription($subscription);
        }

        $paymentNotification->setProcessed(true);

        return $paymentNotification;
    }

    private function handleSubscriptionDeleted(PaymentNotification $paymentNotification)
    {
        $subscription = $this->getSubscriptionRepository()->findOneByGatewayTypeAndGatewaySubscriptionId(
            $paymentNotification->getSubscription()->getGatewayType(),
            $paymentNotification->getSubscription()->getGatewaySubscriptionId()
        );

        if ($subscription && $subscription->getCancelledAt() == null) {
            $this->getSubscriptionManager()->cancel($subscription, true);

            $paymentNotification->setSubscription($subscription);
        } else {
            $paymentNotification->setSubscription(  null);
        }

        $paymentNotification->setProcessed(true);

        return $paymentNotification;
    }

    private function handleInvoiceCreated(PaymentNotification $paymentNotification)
    {
        $invoice = $paymentNotification->getInvoice();

        $subscription = $this->getSubscriptionRepository()->findOneByGatewayTypeAndGatewaySubscriptionId(
            $invoice->getGatewayType(),
            $invoice->getGatewaySubscriptionId()
        );

        if ($subscription) {
            $paymentNotification->setSubscription($subscription);
        }

        $paymentNotification->setProcessed(true);

        return $paymentNotification;
    }

    /**
     * @return SubscriptionManagerInterface
     */
    public function getSubscriptionManager()
    {
        return $this->subscriptionManager;
    }

    /**
     * @param SubscriptionManagerInterface $subscriptionManager
     * @return PaymentNotificationHandler
     */
    public function setSubscriptionManager(SubscriptionManagerInterface $subscriptionManager)
    {
        $this->subscriptionManager = $subscriptionManager;
        return $this;
    }

    /**
     * @return PaymentManagerInterface
     */
    public function getPaymentManager()
    {
        return $this->paymentManager;
    }

    /**
     * @param PaymentManagerInterface $paymentManager
     * @return PaymentNotificationHandler
     */
    public function setPaymentManager(PaymentManagerInterface $paymentManager)
    {
        $this->paymentManager = $paymentManager;
        return $this;
    }

    private function getSubscriptionRepository()
    {
        return $this->subscriptionRepository;
    }

    /**
     * @param PaymentNotification $paymentNotification
     * @return UserSubscriptionInterface|mixed|object|null
     */
    public function getSubscription(PaymentNotification $paymentNotification)
    {
        $subscription = $this
            ->getSubscriptionRepository()
            ->findOneByGatewayTypeAndGatewaySubscriptionId(
                $paymentNotification->getPayment()->getGatewayType(),
                $paymentNotification->getPayment()->getGatewaySubscriptionId()
            );

        if (!($subscription instanceof UserSubscriptionInterface)) {
            // Subscription has not inserted yet, this action might be retried
            $this->getLogger()->info('Subscription not found', [
                'gatewaySubscriptionId' => $paymentNotification->getPayment()->getGatewaySubscriptionId(),
                'gatewayTransactionId' => $paymentNotification->getPayment()->getGatewayTransactionId(),
                'gatewayType' => $paymentNotification->getPayment()->getGatewayType(),
            ]);

            return false;
        }

        return $subscription;
    }

    /**
     * @param UserPaymentInterface $userPayment
     * @param PaymentNotification $paymentNotification
     * @return PaymentNotification
     */
    public function updatePaymentStatus(UserPaymentInterface $userPayment, PaymentNotification $paymentNotification)
    {
        if ($paymentNotification->getPayment()->getStatus() !== $userPayment->getStatus()) {
            $userPayment->setStatus($paymentNotification->getPayment()->getStatus());
            if ($paymentNotification->getPayment()->isFailed()) {
                $userPayment->setPaidAt(null);
                $userPayment->setFailedAt(new \DateTime());
            }

            $this->getPaymentManager()->update($userPayment, [
                'pending_order_is_paid' => $paymentNotification->getPayment()->isPaid(),
                'pending_order_is_failed' => $paymentNotification->getPayment()->isFailed()
            ]);

            if ($subscription = $this->getSubscription($paymentNotification)) {
                $subscription->setGracePeriod($userPayment->isPending());
                $this->getSubscriptionManager()->update($subscription);
            }
        }

        $paymentNotification->setPayment($userPayment);
        $paymentNotification->setProcessed(true);

        return $paymentNotification;
    }

    /**
     * @param PaymentNotification $paymentNotification
     * @return object|null
     */
    public function getUserPayment(PaymentNotification $paymentNotification)
    {
        $userPayment = null;
        if (!empty($paymentNotification->getPayment()->getGatewayTransactionId())) {
            $userPayment = $this->getPaymentManager()
                ->getUserPaymentRepository()
                ->findOneBy([
                    'gatewayTransactionId' => $paymentNotification->getPayment()->getGatewayTransactionId(),
                    'gatewayType' => $paymentNotification->getPayment()->getGatewayType(),
                ]);
        }

        if (empty($userPayment) && !empty($paymentNotification->getPayment()->getGatewayOrderId())) {
            $userPayment = $this->getPaymentManager()
                ->getUserPaymentRepository()
                ->findOneBy([
                    'gatewayOrderId' => $paymentNotification->getPayment()->getGatewayOrderId(),
                    'gatewayType' => $paymentNotification->getPayment()->getGatewayType(),
                ]);
        }

        return $userPayment;
    }
}
