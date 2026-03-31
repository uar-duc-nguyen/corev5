<?php

namespace EssentialEd\Core\Libraries\Signer;

class QueryStringSigner extends BaseSigner implements SignerInterface
{
    use UrlTrait;

    /**
     * Given a full url, it signs the query parameters only
     *
     * @param $data
     * @param $expires
     *
     * @return string
     * @throws \Exception
     */
    public function sign($data, $expires = null)
    {
        $data = $this->cleanUrl($data);
        $query = $this->getUrlQuery($data);

        $data = $this->cleanUrl(str_replace($query, "", $data));

        return $data.'?'.$this->signQueryParameters($query, $expires);
    }

    /**
     * Signs a query string
     *
     * @param  string  $query
     * @param  null    $expires
     *
     * @return string
     * @throws \Exception
     */
    protected function signQueryParameters($query, $expires = null)
    {
        $parameters = $this->getSignParameters($query, $expires);

        $params = $this->parseQueryParams($query);

        if (!empty($params)) {
            $parameters = $params + $parameters;
            return http_build_query($parameters);
        }

        return http_build_query($parameters);
    }

    /**
     * Given a full url, it validates a signed query string
     *
     * @param  string  $data
     *
     * @return bool
     */
    public function validate($data)
    {
        return $this->validateQueryParameters($this->getUrlQuery($data));
    }

    /**
     * Validates a signed query string
     *
     * @param  string  $query
     *
     * @return bool
     */
    protected function validateQueryParameters($query)
    {
        $params = $this->parseQueryParams($query);

        return $this->validateSignature(
            $this->getIntendedQuery($query),
            $params
        );
    }

    /**
     * @param  string  $query
     *
     * @return string
     */
    protected function getIntendedQuery($query)
    {
        $params = $this->parseQueryParams($query);

        $this->clearSignData($params);

        return http_build_query($params);
    }
}