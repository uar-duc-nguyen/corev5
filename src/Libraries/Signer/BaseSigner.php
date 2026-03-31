<?php

namespace EssentialEd\Core\Libraries\Signer;

abstract class BaseSigner implements SignerInterface
{
    const SIGNATURE = 'signature';
    const KEYNAME = 'keyname';
    const EXPIRATION = 'expiration';
    const DEFAULT_KEY_NAME = 'default';

    protected $keyName;
    protected $keysList = [];
    protected $signatureParameter;
    protected $expiresParameter;
    protected $keynameParameter;

    /**
     * @param  string  $signatureKey (deprecated - this parameter is no longer used)
     *
     * @throws \Exception
     */
    public function __construct($signatureKey = null, $keyName = null, $keysList = [], $signatureParameter = 'signature', $expiresParameter = 'expires', $keynameParameter = 'keyname')
    {
        if (empty($keysList)) {
            throw new \InvalidArgumentException('The keys list and the signature key are empty');
        }

        if (array_key_exists($keyName, $keysList) === false) {
            throw new \InvalidArgumentException('The API key name is not in the keys list');
        }

        $this->keyName = $keyName;
        $this->keysList = $keysList;
        $this->expiresParameter = $expiresParameter;
        $this->signatureParameter = $signatureParameter;
        $this->keynameParameter = $keynameParameter;
    }

    protected function getSignatureValues($data)
    {
        if (!$this->validateSignParams($data)) {
            return false;
        }

        $values = [
            self::SIGNATURE => $data[$this->signatureParameter],
            self::EXPIRATION => isset($data[$this->expiresParameter]) ? $data[$this->expiresParameter] : null
        ];

        if (!empty($data[$this->keynameParameter])) {
            $values[self::KEYNAME] = $data[$this->keynameParameter];
        }

        return $values;
    }

    protected function validateSignature($value, $data)
    {
        if (!($signature = $this->getSignatureValues($data))) {
            return false;
        }

        $keyname = isset($signature[self::KEYNAME]) ? $signature[self::KEYNAME] : self::DEFAULT_KEY_NAME;

        if ($keyname && !isset($this->keysList[$keyname])) {
            return false;
        }

        $validSignature = $this->createSignature($value, $signature[self::EXPIRATION], $keyname);

        return hash_equals($validSignature, $signature[self::SIGNATURE]);
    }

    /**
     * @param $params
     *
     * @return bool
     */
    protected function validateSignParams($params)
    {
        if (!$this->hasSignatureParam($params)) {
            return false;
        }

        if (isset($params[$this->expiresParameter]) &&
            !$this->isFuture($params[$this->expiresParameter])
        ) {
            return false;
        }

        return true;
    }

    /**
     * @param  array  $params
     *
     * @return bool
     */
    protected function hasSignatureParam($params)
    {
        if (!isset($params[$this->signatureParameter])) {
            return false;
        }

        return true;
    }

    /**
     * @param  string|array            $value
     * @param  \DateTimeInterface|int  $expires
     *
     * @return array
     * @throws \Exception
     */
    protected function getSignParameters($value, $expires = null)
    {
        if ($expires) {
            $expires = $this->getExpirationTimestamp($expires);
        }

        $signature = $this->createSignature($value, $expires, $this->keyName);

        $parameters =  [
            $this->signatureParameter => $signature,
            $this->expiresParameter => $expires
        ];

        if (!empty($this->keyName) && $this->keyName !== SELF::DEFAULT_KEY_NAME) {
            $parameters[$this->keynameParameter] = $this->keyName;
        }

        return $parameters;
    }

    /**
     * @param  string|array  $data
     * @param  int     $expires  Timestamp
     *
     * @return string
     */
    protected function createSignature($data, $expires, $keyName)
    {
        if (is_array($data)) {
            $data = json_encode($data);
        }

        $signatureKey = $this->getSignatureKey($keyName);

        $signString = "{$data}::{$signatureKey}";

        if ($expires) {
            $signString = "{$data}::{$expires}::{$signatureKey}";
        }

        if (!empty($keyName) && $keyName !== self::DEFAULT_KEY_NAME) {
            $signString .= "::{$keyName}";
        }

        return hash_hmac('sha256', $signString, $signatureKey);
    }

    /**
     * @param  \DateTimeInterface|int  $expiration
     *
     * @return string
     * @throws \Exception
     */
    protected function getExpirationTimestamp($expiration)
    {
        if (is_int($expiration)) {
            $expiration = (new \DateTime())->modify((int)$expiration.' seconds');
        }

        if (!$expiration instanceof \DateTime) {
            throw new \Exception('Expiration date must be an instance of DateTime or an integer');
        }

        if (!$this->isFuture($expiration->getTimestamp())) {
            throw new \Exception('Expiration date must be in the future');
        }

        return (string)$expiration->getTimestamp();
    }

    /**
     * @param  int  $timestamp
     *
     * @return bool
     */
    protected function isFuture($timestamp)
    {
        return ((int)$timestamp) >= (new \DateTime())->getTimestamp();
    }

    protected function clearSignData(&$data)
    {
        unset($data[$this->signatureParameter]);
        unset($data[$this->expiresParameter]);
        unset($data[$this->keynameParameter]);
    }

    protected function getSignatureKey($keyName)
    {
        return !empty($keyName) ? $this->keysList[$keyName] : $this->keysList[self::DEFAULT_KEY_NAME];
    }
}
