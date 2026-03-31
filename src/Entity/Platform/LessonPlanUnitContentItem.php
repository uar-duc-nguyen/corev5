<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanUnitContentItemInterface;
use EssentialEd\Core\Contracts\Entity\Platform\ContentSessionInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Repository\Platform\LessonPlanUnitContentItemRepository;
use EssentialEd\Core\Entity\Platform\ContentSession;

/**
 * @ORM\Table("lesson_plan_unit_content_item")
 * @ORM\Entity(repositoryClass=LessonPlanUnitContentItemRepository::class)
 */
class LessonPlanUnitContentItem implements LessonPlanUnitContentItemInterface
{
    use IdAware;

    /**
     * @var integer
     *
     * @ORM\Column(name="lesson_plan_unit_id", type="integer")
     */
    protected $lessonPlanUnitId;

    /**
     * @var integer
     *
     * @ORM\Column(name="points_earned", type="integer")
     */
    protected $pointsEarned;

    /**
     * @var integer
     *
     * @ORM\Column(name="points_possible", type="integer")
     */
    protected $pointsPossible;

    /**
     * @var integer
     *
     * @ORM\Column(name="unit_content_item_id", type="integer")
     */
    protected $unitContentItemId;

    /**
     * @var integer
     *
     * @ORM\Column(name="content_session_id", type="integer")
     */
    protected $contentSessionId;

    /**
     * @var ContentSessionInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\ContentSession")
     * @ORM\JoinColumn(name="content_session_id", referencedColumnName="id")
     */
    protected $contentSession;

    /**
     * @var integer
     *
     * @ORM\Column(name="passed", type="integer")
     */
    protected $passed;

    /**
     * @var boolean
     *
     * @ORM\Column(name="complete", type="boolean")
     */
    protected $complete;

    /**
     * @var boolean
     *
     * @ORM\Column(name="optional", type="boolean")
     */
    protected $optional;



    /**
     * @return integer
     */
    public function getLessonPlanUnitId()
    {
        return $this->lessonPlanUnitId;
    }

    /**
     * @param  integer  $lessonPlanUnitId
     *
     * @return self
     */
    public function setLessonPlanUnitId($lessonPlanUnitId)
    {
        $this->lessonPlanUnitId = $lessonPlanUnitId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getUnitContentItemId()
    {
        return $this->unitContentItemId;
    }

    /**
     * @param  integer  $unitContentItemId
     *
     * @return self
     */
    public function setUnitContentItemId($unitContentItemId)
    {
        $this->unitContentItemId = $unitContentItemId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getContentSessionId()
    {
        return $this->contentSessionId;
    }

    /**
     * @param  integer  $contentSessionId
     *
     * @return self
     */
    public function setContentSessionId($contentSessionId)
    {
        $this->contentSessionId = $contentSessionId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getPointsEarned()
    {
        return $this->pointsEarned;
    }

    /**
     * @param  integer  $pointsEarned
     *
     * @return self
     */
    public function setPointsEarned($pointsEarned)
    {
        $this->pointsEarned = $pointsEarned;
        return $this;
    }

    /**
     * @return integer
     */
    public function getPointsPossible()
    {
        return $this->pointsPossible;
    }

    /**
     * @param  integer  $pointsPossible
     *
     * @return self
     */
    public function setPointsPossible($pointsPossible)
    {
        $this->pointsPossible = $pointsPossible;
        return $this;
    }

    /**
     * @return integer
     */
    public function getPassed()
    {
        return $this->passed;
    }

    /**
     * @param  integer  $passed
     *
     * @return self
     */
    public function setPassed($passed)
    {
        $this->passed = $passed;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isComplete()
    {
        return $this->complete;
    }

    /**
     * @param  boolean $complete
     *
     * @return self
     */
    public function setComplete($complete)
    {
        $this->complete = $complete;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isOptional()
    {
        return $this->optional;
    }

    /**
     * @param  boolean $optional
     *
     * @return self
     */
    public function setOptional($optional)
    {
        $this->optional = $optional;
        return $this;
    }

    /**
     * @return ContentSessionInterface
     */
    public function getContentSession()
    {
        return $this->contentSession;
    }

    /**
     * @param  ContentSessionInterface $contentSession
     * @return User
     */
    public function setContentSession($contentSession)
    {
        Assert::thatNullOr($contentSession)->isInstanceOf(ContentSessionInterface::class);
        $this->contentSession = $contentSession;
        return $this;
    }
}
