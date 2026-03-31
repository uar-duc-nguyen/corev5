<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Contracts\Entity\Platform\VpnAccessAllowedIpRangesInterface;

/**
 * @ORM\Table("vpn_access_allowed_ip_ranges")
 * @ORM\Entity(repositoryClass=VpnAccessAllowedIpRangesRepository::class)
 */
class VpnAccessAllowedIpRanges implements VpnAccessAllowedIpRangesInterface
{
    use IdAware;

    /**
     * @var string
     *
     * @ORM\Column(name="allowed_range", type="string")
     */
    protected $allowedRange;

    public function setAllowedRange($allowedRange)
    {
        $this->allowedRange = $allowedRange;
    }

    public function getAllowedRange()
    {
        return $this->allowedRange;
    }
}
