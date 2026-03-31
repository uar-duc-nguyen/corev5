<?php

namespace EssentialEd\Core\Libraries\Signer;

class DataSigner extends BaseSigner implements SignerInterface
{

    /**
     * @throws \Exception
     */
    public function sign($data, $expires = null)
    {
        $parameters = $this->getSignParameters($data, $expires);

        return $data + $parameters;
    }

    public function validate($data)
    {
        return $this->validateSignature(
            $this->getIntendedData($data),
            $data
        );
    }

    protected function getIntendedData($data)
    {
        $this->clearSignData($data);

        return $data;
    }
}