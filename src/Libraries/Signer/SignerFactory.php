<?php

namespace EssentialEd\Core\Libraries\Signer;

use Exception;

class SignerFactory
{
    protected $signatureKey;
    protected $keyName;
    protected $keysList = [];
    protected $signatureParameter;
    protected $expiresParameter;
    protected $keynameParameter;

    const SIGNER_URL_TYPE = 'url';
    const SIGNER_URL_QUERY_STRING_TYPE = 'url_querystring';
    const SIGNER_DATA_TYPE = 'data';

    protected $types = [
        self::SIGNER_URL_TYPE,
        self::SIGNER_URL_QUERY_STRING_TYPE,
        self::SIGNER_DATA_TYPE
    ];

    /**
     * @param  string  $signatureKey
     * @param  string  $signatureParameter
     * @param  string  $expiresParameter
     *
     * @throws Exception
     */
    public function __construct($signatureKey, $keyName = null, $keysList = [], $signatureParameter = 'signature', $expiresParameter = 'expires', $keynameParameter = 'keyname')
    {
        $this->signatureKey = $signatureKey;
        $this->keyName = $keyName;
        $this->keysList = $keysList;
        $this->expiresParameter = $expiresParameter;
        $this->signatureParameter = $signatureParameter;
        $this->keynameParameter = $keynameParameter;
    }

    /**
     * @param  string      $key
     * @param  string      $type    One of SignerFactory::SIGNER_URL_TYPE,
     *                              SignerFactory::SIGNER_URL_QUERY_STRING_TYPE,
     *                              SignerFactory::SIGNER_DATA_TYPE
     * @param  array|null  $params  $params['signatureParameter'], $params['expiresParameter']
     *
     * @return SignerInterface
     * @throws Exception
     */
    public static function newSigner($key, $type, $params = null)
    {
        $factory = new self($key, $params['signatureParameter'], $params['expiresParameter']);

        if (!is_null($params)) {
            $factory = new self($key);
        }

        return $factory->create($type);
    }

    /**
     * @param $type
     *
     * @return SignerInterface
     * @throws Exception
     */
    public function create($type)
    {
        switch ($type) {
            case self::SIGNER_URL_TYPE:
                return $this->forUrl();
            case self::SIGNER_URL_QUERY_STRING_TYPE:
                return $this->forQueryString();
            case self::SIGNER_DATA_TYPE:
                return $this->forData();
            default:
                throw new Exception("Unrecognized signer type");
        }
    }

    /**
     * @return UrlSigner
     * @throws Exception
     */
    public function forUrl()
    {
        return new UrlSigner($this->signatureKey, $this->keyName, $this->keysList, $this->signatureParameter, $this->expiresParameter, $this->keynameParameter);
    }

    /**
     * @return QueryStringSigner
     * @throws Exception
     */
    public function forQueryString()
    {
        return new QueryStringSigner($this->signatureKey, $this->keyName, $this->keysList,  $this->signatureParameter, $this->expiresParameter, $this->keynameParameter);
    }

    /**
     * @return DataSigner
     * @throws Exception
     */
    public function forData()
    {
        return new DataSigner($this->signatureKey, $this->keyName, $this->keysList,  $this->signatureParameter, $this->expiresParameter, $this->keynameParameter);
    }
}