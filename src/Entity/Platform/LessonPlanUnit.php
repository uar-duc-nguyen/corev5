<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanUnitInterface;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanUnitContentItemInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\LessonPlanUnitRepository;

/**
 * @ORM\Table("lesson_plan_unit")
 * @ORM\Entity(repositoryClass=LessonPlanUnitRepository::class)
 */
class LessonPlanUnit implements LessonPlanUnitInterface
{
    use IdAware;

    /**
     * @var integer
     *
     * @ORM\Column(name="unit_id", type="integer")
     */
    protected $unitId;

    /**
     * @var boolean
     *
     * @ORM\Column(name="optional", type="boolean")
     */
    protected $optional;

    /**
     * @var integer
     *
     * @ORM\Column(name="final_lesson_plan_score", type="integer")
     */
    protected $finalLessonPlanScore;

    /**
     * @var integer
     *
     * @ORM\Column(name="lesson_plan_unit_score_type_id", type="integer")
     */
    protected $lessonPlanUnitScoreTypeId;

    /**
     * @var integer
     *
     * @ORM\Column(name="lesson_plan_course_level_id", type="integer")
     */
    protected $lessonPlanCourseLevelId;

    /**
     * @var integer
     *
     * @ORM\Column(name="current_lesson_plan_unit_content_item_id", type="integer")
     */
    protected $currentLessonPlanUnitContentItemId;

    /**
     * @var LessonPlanUnitContentItemInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\LessonPlanUnitContentItem")
     * @ORM\JoinColumn(name="current_lesson_plan_unit_content_item_id", referencedColumnName="id")
     */
    protected $currentLessonPlanUnitContentItem;

    /**
     * @var boolean
     *
     * @ORM\Column(name="skip", type="boolean")
     */
    protected $skip;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_offered_end_of_level_practice_test", type="boolean")
     */
    protected $isOfferedEndOfLevelPracticeTest;

    /**
     * @var integer
     *
     * @ORM\Column(name="next_unit_id", type="integer")
     */
    protected $nextUnitId;

    /**
     * @var integer
     *
     * @ORM\Column(name="in_lesson_plan_order", type="integer")
     */
    protected $inLessonPlanOrder;

    /**
     * @var integer
     *
     * @ORM\Column(name="previous_unit_id", type="integer")
     */
    protected $previousUnitId;

    /**
     * @return integer
     */
    public function getUnitId()
    {
        return $this->unitId;
    }

    /**
     * @param  integer  $unitId
     *
     * @return self
     */
    public function setUnitId($unitId)
    {
        $this->unitId = $unitId;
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
     * @return boolean
     */
    public function isSkip()
    {
        return $this->skip;
    }

    /**
     * @param  boolean $skip
     *
     * @return self
     */
    public function setSkip($skip)
    {
        $this->skip = $skip;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isOfferedEndOfLevelPracticeTest()
    {
        return $this->isOfferedEndOfLevelPracticeTest;
    }

    /**
     * @param  boolean $isOfferedEndOfLevelPracticeTest
     *
     * @return self
     */
    public function setIsOfferedEndOfLevelPracticeTest($isOfferedEndOfLevelPracticeTest)
    {
        $this->isOfferedEndOfLevelPracticeTest = $isOfferedEndOfLevelPracticeTest;
        return $this;
    }

    /**
     * @return integer
     */
    public function getFinalLessonPlanScore()
    {
        return $this->finalLessonPlanScore;
    }

    /**
     * @param  integer  $finalLessonPlanScore
     *
     * @return self
     */
    public function setFinalLessonPlanScore($finalLessonPlanScore)
    {
        $this->finalLessonPlanScore = $finalLessonPlanScore;
        return $this;
    }

    /**
     * @return integer
     */
    public function getLessonPlanUnitScoreTypeId()
    {
        return $this->lessonPlanUnitScoreTypeId;
    }

    /**
     * @param  integer  $lessonPlanUnitScoreTypeId
     *
     * @return self
     */
    public function setLessonPlanUnitScoreTypeId($lessonPlanUnitScoreTypeId)
    {
        $this->lessonPlanUnitScoreTypeId = $lessonPlanUnitScoreTypeId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getLessonPlanCourseLevelId()
    {
        return $this->lessonPlanCourseLevelId;
    }

    /**
     * @param  integer  $lessonPlanCourseLevelId
     *
     * @return self
     */
    public function setLessonPlanCourseLevelId($lessonPlanCourseLevelId)
    {
        $this->lessonPlanCourseLevelId = $lessonPlanCourseLevelId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getCurrentLessonPlanUnitContentItemId()
    {
        return $this->currentLessonPlanUnitContentItemId;
    }

    /**
     * @param  integer  $currentLessonPlanUnitContentItemId
     *
     * @return self
     */
    public function setCurrentLessonPlanUnitContentItemId($currentLessonPlanUnitContentItemId)
    {
        $this->currentLessonPlanUnitContentItemId = $currentLessonPlanUnitContentItemId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getNextUnitId()
    {
        return $this->nextUnitId;
    }

    /**
     * @param  integer  $nextUnitId
     *
     * @return self
     */
    public function setNextUnitId($nextUnitId)
    {
        $this->nextUnitId = $nextUnitId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getInLessonPlanOrder()
    {
        return $this->inLessonPlanOrder;
    }

    /**
     * @param  integer  $inLessonPlanOrder
     *
     * @return self
     */
    public function setInLessonPlanOrder($inLessonPlanOrder)
    {
        $this->inLessonPlanOrder = $inLessonPlanOrder;
        return $this;
    }

    /**
     * @return integer
     */
    public function getPreviousUnitId()
    {
        return $this->previousUnitId;
    }

    /**
     * @param  integer  $previousUnitId
     *
     * @return self
     */
    public function setPreviousUnitId($previousUnitId)
    {
        $this->previousUnitId = $previousUnitId;
        return $this;
    }

    /**
     * @return LessonPlanUnitContentItemInterface
     */
    public function getCurrentLessonPlanUnitContentItem()
    {
        return $this->currentLessonPlanUnitContentItem;
    }

    /**
     * @param  LessonPlanUnitContentItemInterface $currentLessonPlanUnitContentItem
     * @return User
     */
    public function setCurrentLessonPlanUnitContentItem($currentLessonPlanUnitContentItem)
    {
        Assert::thatNullOr($currentLessonPlanUnitContentItem)->isInstanceOf(LessonPlanUnitContentItemInterface::class);
        $this->currentLessonPlanUnitContentItem = $currentLessonPlanUnitContentItem;
        return $this;
    }

    public function getLastCompletedContentSessionDate()
    {
        if ($this->getCurrentLessonPlanUnitContentItem() && 
            ($lastContentSession = $this->getCurrentLessonPlanUnitContentItem()->getContentSession())) {
            return $lastContentSession->completed_at;
        }

        return null;
    }
}
