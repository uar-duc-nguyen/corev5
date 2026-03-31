<?php

namespace EssentialEd\Core\Libraries\Signer;

class UrlSigner extends BaseSigner implements SignerInterface
{
    use UrlTrait;

    /**
     * Signs a full URL
     *
     * @param  string                  $data
     * @param  \DateTimeInterface|int  $expires
     *
     * @return array|string|string[]
     * @throws \Exception
     */
    public function sign($data, $expires = null)
    {
        $data = $this->cleanUrl($data);

        $parameters = $this->getSignParameters($data, $expires);

        $params = $this->parseUrlQuery($data);

        $parsedUrl = parse_url($data);
        if (!empty($params)) {
            $parameters = $params + $parameters;
            return str_replace($parsedUrl['query'], http_build_query($parameters), $data);
        }

        return $data.'?'.http_build_query($parameters);
    }

    /**
     * Validates a signed full url. ( Signed with UrlSigner::signUrl )
     *
     * @param  string  $data
     *
     * @return bool
     */
    public function validate($data)
    {
        $params = $this->parseUrlQuery($data);

        return $this->validateSignature(
            $this->getIntendedUrl($data),
            $params
        );
    }

    /**
     * @param  string  $url
     *
     * @return string
     */
    protected function getIntendedUrl($url)
    {
        $parsedUrl = parse_url($url);
        $query = isset($parsedUrl['query']) ? $parsedUrl['query'] : null;

        if (is_null($query)) {
            return $url;
        }

        parse_str($query, $params);
        $this->clearSignData($params);

        return $this->cleanUrl(str_replace($query, http_build_query($params), $url));
    }
}
