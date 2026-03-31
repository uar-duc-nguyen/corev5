<?php

namespace EssentialEd\Core\Factory;

use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use EssentialEd\Core\Entity\Common\Subscription;
use EssentialEd\Core\Entity\Payment\Invoice;
use EssentialEd\Core\Entity\Payment\InvoiceCreatedNotification;
use EssentialEd\Core\Entity\Payment\InvoiceVoidedNotification;
use EssentialEd\Core\Entity\Payment\PaymentFailedNotification;
use EssentialEd\Core\Entity\Payment\PaymentSucceededNotification;
use EssentialEd\Core\Entity\Payment\SubscriptionDetedNotification;
use EssentialEd\Core\Entity\Payment\UserPayment;
use EssentialEd\Core\Entity\Payment\UserSubscription;
use EssentialEd\Core\Repository\Payment\UserSubscriptionRepository;

class PaymentNotificationFactory
{
    /**
     * @var  UserSubscriptionRepository
     */
    protected $userSubscriptionRepository;

    /**
     * @param  UserSubscriptionRepository  $userSubscriptionRepository
     */
    public function __construct(
        UserSubscriptionRepository $userSubscriptionRepository
    )
    {
        $this->userSubscriptionRepository = $userSubscriptionRepository;
    }

    public function createFromPaypalNotification($attributes, $paypalTimezone = 'UTC', $appTimezone = 'UTC')
    {
        if (!isset($attributes['txn_type'])) {
            return null;
        }

        $paymentNotification = null;
        $paymentDate = null;
        $nextPaymentDate = null;
        $paymentFailedDate = null;
        $periodStart = null;

        if (isset($attributes['payment_date'])) {
            $paymentFailedDate = $paymentDate = $this->convertTimezone(
                $attributes['payment_date'],
                $paypalTimezone,
                $appTimezone
            );

            if (isset($attributes['payment_failed_at'])) {
                $paymentFailedDate = $this->convertTimezone(
                    $attributes['payment_failed_at'],
                    $paypalTimezone,
                    $appTimezone
                );
            }

            if (isset($attributes['next_payment_date'])) {
                $nextPaymentDate = $this->convertTimezone(
                    $attributes['next_payment_date'],
                    $paypalTimezone,
                    $appTimezone
                );
                //Fixing time for the next payment date EEC-8154
                $nextPaymentDate->setTime(23, 59, 59);
            }

            if (isset($attributes['period_start'])) {
                $periodStart = $this->convertTimezone(
                    $attributes['period_start'],
                    $paypalTimezone,
                    $appTimezone
                );
            } else {
                $periodStart = $this->getPeriodStartDateTime($paymentDate);
            }
        }

        if (isset($attributes['recurring_payment_id'])) {
            /** @var UserSubscription $existingSubscription */
            $existingSubscription = $this->userSubscriptionRepository
                ->findOneByGatewayTypeAndGatewaySubscriptionId(
                    Subscription::PAYMENT_GATEWAY_PAYPAL,
                    $attributes['recurring_payment_id']
                );

            if ($existingSubscription && !isset($attributes['period_start'])) {
                $periodStart = $existingSubscription->getExpiresAt();
            }
        }

        $tax = isset($attributes['tax']) ? floatval($attributes['tax']) : 0;
        $amount = isset($attributes['amount']) ? floatval($attributes['amount']) : 0;
        $subtotal = isset($attributes['subtotal']) ? floatval($attributes['subtotal']) : $amount - $tax;

        switch ($attributes['txn_type']) {
            case 'recurring_payment':
                $status = UserPayment::translatePaypalPaymentStatus($attributes['payment_status']);
                $payment = (new UserPayment())
                    ->setStatus($status)
                    ->setGatewayType(Subscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewaySubscriptionId($attributes['recurring_payment_id'])
                    ->setGatewayTransactionId($attributes['txn_id'])
                    ->setPaymentIdentifierType($attributes['payer_identifier_type'])
                    ->setPaymentIdentifierValue($attributes['payer_identifier_value'])
                    ->setBillingZipCode($attributes['address_zip'])
                    ->setPaidAt($paymentDate)
                    ->setServicePeriodStart($periodStart)
                    ->setServicePeriodEnd($nextPaymentDate)
                    ->setSubtotal($subtotal)
                    ->setTaxAmount($tax);

                $subscription = (new UserSubscription())
                    ->setGatewayType(Subscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewaySubscriptionId($attributes['recurring_payment_id'])
                    ->setPlanId(isset($attributes['plan_id']) ? $attributes['plan_id'] : null)
                    ->setPaymentIdentifierType($attributes['payer_identifier_type'])
                    ->setPaymentIdentifierValue($attributes['payer_identifier_value'])
                    ->setServicePeriodStart($periodStart)
                    ->setExpiresAt($nextPaymentDate);

                $payment->setSubscription($subscription);

                $paymentNotification = new PaymentSucceededNotification();
                $paymentNotification->setPayment($payment);
                $paymentNotification->setDraftOrderProcessingRequired(
                    isset($attributes['draft_order_processing']) ? $attributes['draft_order_processing'] : false
                );
                break;
            case 'recurring_payment_failed':
            case 'recurring_payment_suspended_due_to_max_failed_payment':
                $payment = (new UserPayment())
                    ->setGatewayType(Subscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewaySubscriptionId($attributes['recurring_payment_id'])
                    ->setGatewayTransactionId($attributes['txn_id'] ?: null)
                    ->setSubtotal($subtotal)
                    ->setPaymentIdentifierType($attributes['payer_identifier_type'])
                    ->setPaymentIdentifierValue($attributes['payer_identifier_value'])
                    ->setFailedAt($paymentFailedDate)
                    ->setServicePeriodStart($paymentDate)
                    ->setServicePeriodEnd($nextPaymentDate)
                    ->setTaxAmount($tax);

                $invoice = (new Invoice())
                    ->setGatewayType(Subscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewaySubscriptionId($attributes['recurring_payment_id'])
                    ->setSubtotal($subtotal)
                    ->setTotal(floatval($attributes['amount']))
                    ->setTax($tax);

                $paymentNotification = new PaymentFailedNotification();
                $paymentNotification->setInvoice($invoice);
                $paymentNotification->setPayment($payment);
                $paymentNotification->setDraftOrderProcessingRequired(
                    isset($attributes['draft_order_processing']) ? $attributes['draft_order_processing'] : false
                );
                break;
            case 'billing_subscription_cancelled':
                $paymentNotification = new SubscriptionDetedNotification();
                $subscription = (new UserSubscription())
                    ->setGatewayType(UserSubscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewaySubscriptionId($attributes['recurring_payment_id']);

                $paymentNotification->setSubscription($subscription);
                break;
            case 'payment_capture':
                $paymentNotification = new PaymentSucceededNotification();
                $status = UserPayment::translatePaypalPaymentStatus($attributes['payment_status']);
                $payment = (new UserPayment())
                    ->setStatus($status)
                    ->setGatewayType(Subscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewayOrderId($attributes['order_id'])
                    ->setGatewayTransactionId($attributes['transaction_id']);
                $paymentNotification->setPayment($payment);
                $paymentNotification->setDraftOrderProcessingRequired($attributes['draft_order_processing']);
                break;
            case 'payment_capture_denied':
                $paymentNotification = new PaymentFailedNotification();
                $status = UserPayment::translatePaypalPaymentStatus($attributes['payment_status']);
                $payment = (new UserPayment())
                    ->setStatus($status)
                    ->setGatewayType(Subscription::PAYMENT_GATEWAY_PAYPAL)
                    ->setGatewayTransactionId($attributes['transaction_id']);
                $paymentNotification->setPayment($payment);
                $paymentNotification->setDraftOrderProcessingRequired($attributes['draft_order_processing']);
                break;
        }

        return $paymentNotification;
    }

    public function createFromStripeNotification($attributes)
    {
        if (empty($attributes)) {
            return null;
        }

        switch ($attributes['event_type']) {
            case 'invoice.payment_succeeded':
                $payment = (new UserPayment())
                    ->setGatewayType(UserSubscription::PAYMENT_GATEWAY_STRIPE)
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                    ->setGatewayTransactionId(!empty($attributes['transaction_id']) ? $attributes['transaction_id'] : null)
                    ->setGatewayOrderId(!empty($attributes['invoice_id']) ? $attributes['invoice_id'] : null)
                    ->setPaymentIdentifierType($attributes['card_brand'])
                    ->setPaymentIdentifierValue($attributes['card_last_four'])
                    ->setBillingZipCode($attributes['zip_code'])
                    ->setPaidAt(\DateTime::createFromFormat('U', $attributes['paid_at']))
                    ->setTaxAmount(floatval($attributes['tax']))
                    ->setSubtotal($attributes['subtotal'])
                ;
                if ($attributes['subscription_id']) {
                    $payment->setServicePeriodStart(\DateTime::createFromFormat('U', $attributes['current_period_start']))
                        ->setServicePeriodEnd(\DateTime::createFromFormat('U', $attributes['current_period_end']));

                    $subscription = (new UserSubscription())
                        ->setGatewayType(UserSubscription::PAYMENT_GATEWAY_STRIPE)
                        ->setGatewaySubscriptionId($attributes['subscription_id'])
                        ->setPaymentIdentifierType($attributes['card_brand'])
                        ->setPaymentIdentifierValue($attributes['card_last_four'])
                        ->setServicePeriodStart(\DateTime::createFromFormat('U', $attributes['current_period_start']))
                        ->setExpiresAt(\DateTime::createFromFormat('U', $attributes['current_period_end']));
                    $payment->setSubscription($subscription);
                }

                $invoice = (new Invoice())
                    ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
                    ->setGatewayInvoiceId($attributes['invoice_id'])
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                    ->setGatewayCustomerId($attributes['customer_id'])
                    ->setSubtotal($attributes['subtotal'])
                    ->setTotal($attributes['total'])
                    ->setTax($attributes['tax'])
                ;

                $paymentNotification = new PaymentSucceededNotification();
                $paymentNotification->setAvaTaxDocumentCode($attributes['avatax_document_code']);
                $paymentNotification->setPayment($payment);
                $paymentNotification->setInvoice($invoice);
                $paymentNotification->setDraftOrderProcessingRequired($attributes['draft_order_processing']);

                return $paymentNotification;
            case 'invoice.payment_failed':
                if (empty($attributes['subscription_id'])) { // We dont need to process those events with no subscription ID (https://essentialed.atlassian.net/browse/EE-672)
                    return null;
                }

                $payment = (new UserPayment())
                    ->setGatewayType(UserSubscription::PAYMENT_GATEWAY_STRIPE)
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                    ->setGatewayTransactionId($attributes['transaction_id'] ?: null)
                    ->setSubtotal($attributes['subtotal'])
                    ->setPaymentIdentifierType($attributes['card_brand'])
                    ->setPaymentIdentifierValue($attributes['card_last_four'])
                    ->setFailedAt(\DateTime::createFromFormat('U', $attributes['payment_failed_at']))
                    ->setServicePeriodStart(\DateTime::createFromFormat('U', $attributes['current_period_start']))
                    ->setServicePeriodEnd(\DateTime::createFromFormat('U', $attributes['current_period_end']))
                    ->setTaxAmount(floatval($attributes['tax']))
                ;

                $invoice = (new Invoice())
                    ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
                    ->setGatewayInvoiceId($attributes['invoice_id'])
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                    ->setGatewayCustomerId($attributes['customer_id'])
                    ->setSubtotal($attributes['subtotal'])
                    ->setTotal($attributes['total'])
                    ->setTax($attributes['tax'])
                ;

                $paymentNotification = new PaymentFailedNotification();
                $paymentNotification->setInvoice($invoice);
                $paymentNotification->setPayment($payment);

                return $paymentNotification;
            case 'invoice.voided':
                $invoice = (new Invoice())
                    ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
                    ->setGatewayInvoiceId($attributes['invoice_id'])
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                    ->setGatewayCustomerId($attributes['customer_id'])
                    ->setSubtotal($attributes['subtotal'])
                    ->setTotal($attributes['total'])
                    ->setTax($attributes['tax'])
                    ->setAvataxDocumentCode($attributes['avatax_document_code'])
                ;

                $paymentNotification = new InvoiceVoidedNotification();
                $paymentNotification->setInvoice($invoice);

                return $paymentNotification;
            case 'customer.subscription.deleted':
                $paymentNotification = new SubscriptionDetedNotification();

                $subscription = (new UserSubscription())
                    ->setGatewayType(UserSubscription::PAYMENT_GATEWAY_STRIPE)
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                ;

                $paymentNotification->setSubscription($subscription);

                return $paymentNotification;
            case 'invoice.created':
                $invoice = (new Invoice())
                    ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
                    ->setGatewayInvoiceId($attributes['invoice_id'])
                    ->setGatewaySubscriptionId($attributes['subscription_id'])
                    ->setSubtotal($attributes['subtotal'])
                    ->setTotal($attributes['total'])
                    ->setTax($attributes['tax'])
                    ->setDiscountAmount($attributes['discount'])
                ;

                $paymentNotification = new InvoiceCreatedNotification();
                $paymentNotification->setInvoice($invoice);

                return $paymentNotification;
        }

        return null;
    }

    /**
     * @param string $dateTime
     * @param string $baseTimezone
     * @param string $toTimezone
     *
     * @return \DateTime
     * @throws \Exception
     */
    protected function convertTimezone($dateTime, $baseTimezone = 'UTC', $toTimezone = 'UTC')
    {
        $fromTimezone = new \DateTimeZone($baseTimezone);
        $dateTime = new \DateTime($dateTime, $fromTimezone);
        $dateTime->setTimezone(new \DateTimeZone($toTimezone));
        return $dateTime;
    }

    /**
     * Fixing time for the next payment date EEC-8154
     *
     * @param \DateTime $paymentDate
     * @return \DateTime
     */
    protected function getNextPaymentDateTime($paymentDate)
    {
        $nextPaymentDate = clone $paymentDate;
        $oldDay = $nextPaymentDate->format('d');
        $nextPaymentDate->add(new \DateInterval('P1M'));
        $nextPaymentDate->setTime(23, 59, 59);

        $newDay = $nextPaymentDate->format('d');

        if($oldDay != $newDay) {
            // Check if the day is changed, if so we skipped to the next month.
            // Substract days to go back to the last day of previous month.
            $nextPaymentDate->sub(new \DateInterval('P' . $newDay . 'D'));
        }

        return $nextPaymentDate;
    }

    protected function getPeriodStartDateTime($date)
    {
        $nextPaymentDate = clone $date;

        $oldDay = $nextPaymentDate->format('d');

        $nextPaymentDate->sub(new \DateInterval('P1M'));
        $nextPaymentDate->setTime(23, 59, 59);

        $newDay = $nextPaymentDate->format('d');

        if($oldDay != $newDay) {
            // Check if the day is changed, if so we skipped to the next month.
            // Substract days to go back to the last day of previous month.
            $nextPaymentDate->sub(new \DateInterval('P' . $newDay . 'D'));
        }

        return $nextPaymentDate;
    }
}
