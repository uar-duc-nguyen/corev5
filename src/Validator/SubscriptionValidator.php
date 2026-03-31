<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Entity\Common\Subscription;

/**
 * Class SubscriptionValidator
 * @package EssentialEd\Core\Validator
 */
class SubscriptionValidator implements SubscriptionValidatorInterface
{
    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * SubscriptionValidator constructor.
     * @param UserRepository $userRepository
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @param UserSubscriptionInterface $subscription
     * @return bool
     */
    public function validate(UserSubscriptionInterface $subscription)
    {
        //EEC-7878
        if (empty($subscription->getUserId()) || !$this->getUserRepository()->find($subscription->getUserId())) {
            return false;
        }

        if ($subscription->getGatewayType() == Subscription::PAYMENT_GATEWAY_STRIPE) {
            return true;
        }

        if (
            !empty($subscription->getPaymentIdentifierType()) && !empty($subscription->getGatewayType())
            && in_array($subscription->getGatewayType(), [
                Subscription::PAYMENT_GATEWAY_STRIPE,
                Subscription::PAYMENT_GATEWAY_PAYPAL
            ])
        ) {
            if (!$this->validatePaymentIdentifier($subscription)) {
                return false;
            }
        } else {
            return false;
        }

        return true;
    }

    /**
     * @param UserSubscriptionInterface $subscription
     * @return bool
     */
    public function validatePaymentIdentifier(UserSubscriptionInterface $subscription)
    {
        if ($subscription->getPaymentIdentifierType() == Subscription::PAYMENT_IDENTIFIER_TYPE_OTHER) {
            return true;
        }

        if ($subscription->getGatewayType() == Subscription::PAYMENT_GATEWAY_STRIPE) {
            if (
                in_array($subscription->getPaymentIdentifierType(), $subscription->getPaymentIdentifierTypes())
            ) {
                if (
                    strlen($subscription->getPaymentIdentifierValue()) == 4
                    && is_numeric($subscription->getPaymentIdentifierValue())
                ) {
                    return true;
                }
            }
        } elseif ($subscription->getGatewayType() == Subscription::PAYMENT_GATEWAY_PAYPAL) {
            if (
                in_array($subscription->getPaymentIdentifierType(), [
                    Subscription::PAYMENT_IDENTIFIER_TYPE_EMAIL,
                ])
                && filter_var($subscription->getPaymentIdentifierValue(), FILTER_VALIDATE_EMAIL)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return UserRepository
     */
    private function getUserRepository()
    {
        return $this->userRepository;
    }
}
