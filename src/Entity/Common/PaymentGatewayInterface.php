<?php

namespace EssentialEd\Core\Entity\Common;

interface PaymentGatewayInterface
{
    const GATEWAY_TYPE_PAYPAL = 'paypal';
    const GATEWAY_TYPE_STRIPE = 'stripe';

    public function getGatewayType();
    public function setGatewayType($gatewayType);
    public function getGatewaySubscriptionId();
    public function setGatewaySubscriptionId($gatewaySubscriptionId);
    public function getGatewayTypes();
}
