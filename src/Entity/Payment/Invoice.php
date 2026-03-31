<?php

namespace EssentialEd\Core\Entity\Payment;

class Invoice
{
    /**
     * @var string
     */
    protected $gatewayType;

    /**
     * @var string
     */
    protected $gatewayInvoiceId;

    /**
     * @var string
     */
    protected $gatewaySubscriptionId;

    /**
     * @var string
     */
    protected $gatewayCustomerId;

    /**
     * @var float
     */
    protected $total;

    /**
     * @var float
     */
    protected $subtotal;

    /**
     * @var float
     */
    protected $tax;

    /**
     * @var string
     */
    protected $avataxDocumentCode;

    /**
     * @var float
     */
    protected $discountAmount;

    /**
     * @return string
     */
    public function getGatewayType()
    {
        return $this->gatewayType;
    }

    /**
     * @param string $gatewayType
     * @return self
     */
    public function setGatewayType($gatewayType)
    {
        $this->gatewayType = $gatewayType;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewayInvoiceId()
    {
        return $this->gatewayInvoiceId;
    }

    /**
     * @param string $gatewayInvoiceId
     * @return self
     */
    public function setGatewayInvoiceId($gatewayInvoiceId)
    {
        $this->gatewayInvoiceId = $gatewayInvoiceId;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewaySubscriptionId()
    {
        return $this->gatewaySubscriptionId;
    }

    /**
     * @param string $gatewaySubscriptionId
     * @return self
     */
    public function setGatewaySubscriptionId($gatewaySubscriptionId)
    {
        $this->gatewaySubscriptionId = $gatewaySubscriptionId;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewayCustomerId()
    {
        return $this->gatewayCustomerId;
    }

    /**
     * @param string $gatewayCustomerId
     * @return self
     */
    public function setGatewayCustomerId($gatewayCustomerId)
    {
        $this->gatewayCustomerId = $gatewayCustomerId;
        return $this;
    }

    /**
     * @return float
     */
    public function getTotal()
    {
        return $this->total;
    }

    /**
     * @param float $total
     * @return self
     */
    public function setTotal($total)
    {
        $this->total = $total;
        return $this;
    }

    /**
     * @return float
     */
    public function getSubtotal()
    {
        return $this->subtotal;
    }

    /**
     * @param float $subtotal
     * @return self
     */
    public function setSubtotal($subtotal)
    {
        $this->subtotal = $subtotal;
        return $this;
    }

    /**
     * @return float
     */
    public function getTax()
    {
        return $this->tax;
    }

    /**
     * @param float $tax
     * @return self
     */
    public function setTax($tax)
    {
        $this->tax = $tax;
        return $this;
    }

    /**
     * @param string $avataxDocumentCode
     * @return self
     */
    public function setAvataxDocumentCode($avataxDocumentCode)
    {
        $this->avataxDocumentCode = $avataxDocumentCode;
        return $this;
    }

    /**
     * @return string
     */
    public function getAvataxDocumentCode()
    {
        return $this->avataxDocumentCode;
    }

    /**
     * @return float
     */
    public function getDiscountAmount()
    {
        return $this->discountAmount;
    }

    /**
     * @param float $discountAmount
     */
    public function setDiscountAmount($discountAmount)
    {
        $this->discountAmount = $discountAmount;
        return $this;
    }
}
