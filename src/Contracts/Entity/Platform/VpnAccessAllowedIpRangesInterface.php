<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface VpnAccessAllowedIpRangesInterface
{

    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     *
     * @return self
     */
    public function setId($id);

    /**
     * @return string
     */
    public function getAllowedRange();
}