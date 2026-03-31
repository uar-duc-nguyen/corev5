<?php

namespace EssentialEd\Core\Libraries\Signer;

trait UrlTrait
{
    /**
     * @param  string  $url
     *
     * @return array|string
     */
    protected function getUrlQuery($url)
    {
        $parsedUrl = parse_url($url);

        if (isset($parsedUrl['query'])) {
            return $parsedUrl['query'];
        }

        return "";
    }

    /**
     * Extract the query string parameters from an url
     *
     * @param  string  $url
     *
     * @return array
     */
    protected function parseUrlQuery($url)
    {
        $query = $this->getUrlQuery($url);

        return $this->parseQueryParams($query);
    }

    /**
     * @param  string  $value
     *
     * @return array
     */
    protected function parseQueryParams($value)
    {
        if (is_array($value)) {
            return $value;
        }

        parse_str($value, $params);

        return $params;
    }

    /**
     * @param  string  $url
     *
     * @return string
     */
    protected function cleanUrl($url)
    {
        return rtrim($url, '?');
    }
}