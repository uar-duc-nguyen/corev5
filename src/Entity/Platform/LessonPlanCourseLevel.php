<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanCourseLevelInterface;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanUnitInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\LessonPlanCourseLevelRepository;

/**
 * @ORM\Table("lesson_plan_course_level")
 * @ORM\Entity(repositoryClass=LessonPlanCourseLevelRepository::class)
 */
class LessonPlanCourseLevel implements LessonPlanCourseLevelInterface
{
    use IdAware;

    /**
     * @var integer
     *
     * @ORM\Column(name="course_level_id", type="integer")
     */
    protected $courseLevelId;

    /**
     * @var integer
     *
     * @ORM\Column(name="lesson_plan_id", type="integer")
     */
    protected $lessonPlanId;    

    /**
     * @var integer
     *
     * @ORM\Column(name="final_assessment_content_session_id", type="integer")
     */
    protected $finalAssessmentContentSessionId;

    /**
     * @var integer
     *
     * @ORM\Column(name="current_lesson_plan_unit_id", type="integer")
     */
    protected $currentLessonPlanUnitId;

    /**
     * @var LessonPlanUnitInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\LessonPlanUnit")
     * @ORM\JoinColumn(name="current_lesson_plan_unit_id", referencedColumnName="id")
     */
    protected $currentLessonPlanUnit;

    /**
     * @var integer
     *
     * @ORM\Column(name="final_lesson_plan_course_level_score", type="integer")
     */
    protected $finalLessonPlanCourseLevelScore;

    /**
     * @var datetime
     *
     * @ORM\Column(name="last_updated", type="datetime")
     */
    protected $lastUpdated;

    /**
     * @return integer
     */
    public function getCourseLevelId()
    {
        return $this->courseLevelId;
    }

    /**
     * @param  integer $courseLevelId
     *
     * @return self
     */
    public function setCourseLevelId($courseLevelId)
    {
        $this->courseLevelId = $courseLevelId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getLessonPlanId()
    {
        return $this->lessonPlanId;
    }

    /**
     * @param  integer $lessonPlanId
     *
     * @return self
     */
    public function setLessonPlanId($lessonPlanId)
    {
        $this->lessonPlanId = $lessonPlanId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getFinalAssessmentContentSessionId()
    {
        return $this->finalAssessmentContentSessionId;
    }

    /**
     * @param  integer $finalAssessmentContentSessionId
     *
     * @return self
     */
    public function setFinalAssessmentContentSessionId($finalAssessmentContentSessionId)
    {
        $this->finalAssessmentContentSessionId = $finalAssessmentContentSessionId;
        return $this;
    }
  
    /**
     * @return integer
     */
    public function getCurrentLessonPlanUnitId()
    {
        return $this->currentLessonPlanUnitId;
    }

    /**
     * @param  integer $currentLessonPlanUnitId
     *
     * @return self
     */
    public function setCurrentLessonPlanUnitId($currentLessonPlanUnitId)
    {
        $this->currentLessonPlanUnitId = $currentLessonPlanUnitId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getFinalLessonPlanCourseLevelScore()
    {
        return $this->finalLessonPlanCourseLevelScore;
    }

    /**
     * @param  integer $finalLessonPlanCourseLevelScore
     *
     * @return self
     */
    public function setFinalLessonPlanCourseLevelScore($finalLessonPlanCourseLevelScore)
    {
        $this->finalLessonPlanCourseLevelScore = $finalLessonPlanCourseLevelScore;
        return $this;
    }

    /**
     * @return datetime
     */
    public function getLastUpdated()
    {
        return $this->lastUpdated;
    }

    /**
     * @param datetime $lastUpdated
     *
     * @return self
     */
    public function setLastUpdated($lastUpdated)
    {
        $this->lastUpdated = $lastUpdated;
        return $this;
    }

    /**
     * @return LessonPlanUnitInterface
     */
    public function getCurrentLessonPlanUnit()
    {
        return $this->currentLessonPlanUnit;
    }

    /**
     * @param  LessonPlanUnitInterface $currentLessonPlanUnit
     * @return User
     */
    public function setCurrentLessonPlanUnit($currentLessonPlanUnit)
    {
        Assert::thatNullOr($currentLessonPlanUnit)->isInstanceOf(LessonPlanUnitInterface::class);
        $this->currentLessonPlanUnit = $currentLessonPlanUnit;
        return $this;
    }
}
