<?php

namespace EssentialEd\Core\Entity\Reporting;

use Assert\Assert;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Repository\Reporting\TimeSpentRepository;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * @ORM\Table("study_time")
 * @ORM\Entity(repositoryClass=TimeSpentRepository::class)
 */
class TimeSpent
{
    use IdAware;
}