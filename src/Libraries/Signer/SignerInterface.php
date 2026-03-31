<?php

namespace EssentialEd\Core\Libraries\Signer;

interface SignerInterface
{
    public function sign($data, $expires = null);

    public function validate($data);
}