<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanInterface;
use EssentialEd\Core\Contracts\Entity\Platform\LessonPlanCourseLevelInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\LessonPlanRepository;

/**
 * @ORM\Table("lesson_plan")
 * @ORM\Entity(repositoryClass=LessonPlanRepository::class)
 */
class LessonPlan implements LessonPlanInterface
{
    use IdAware;

    /**
     * @var integer
     *
     * @ORM\Column(name="user_id", type="integer")
     */
    protected $userId;

    /**
     * @var integer
     *
     * @ORM\Column(name="course_id", type="integer")
     */
    protected $courseId;

    /**
     * @var integer
     *
     * @ORM\Column(name="initial_assessment_content_session_id", type="integer")
     */
    protected $initialAssessmentContentSessionId;

    /**
     * @var integer
     *
     * @ORM\Column(name="current_lesson_plan_course_level_id", type="integer")
     */
    protected $currentLessonPlanCourseLevelId;

    /**
     * @var LessonPlanCourseLevelInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\LessonPlanCourseLevel")
     * @ORM\JoinColumn(name="current_lesson_plan_course_level_id", referencedColumnName="id")
     */
    protected $currentLessonPlanCourseLevel;

    /**
     * @var integer
     *
     * @ORM\Column(name="last_lesson_plan_unit_content_item_id", type="integer")
     */
    protected $lastLessonPlanUnitContentItemId;

    /**
     * @var integer
     *
     * @ORM\Column(name="initial_assessment_score", type="integer")
     */
    protected $initialAssessmentScore;

    /**
     * @var integer
     *
     * @ORM\Column(name="recommend_review_for_content_session_id", type="integer")
     */
    protected $recommendReviewForContentSessionId;

    /**
     * @var boolean
     *
     * @ORM\Column(name="display_course_intro_video", type="boolean")
     */
    protected $displayCourseIntroVideo;

    /**
     * @var integer
     *
     * @ORM\Column(name="previous_lesson_plan_course_level_id", type="integer")
     */
    protected $previousLessonPlanCourseLevelId;

    /**
     * @var integer
     *
     * @ORM\Column(name="product_id", type="integer")
     */
    protected $productId;

    /**
     * @var integer
     *
     * @ORM\Column(name="recommended_unit_id", type="integer")
     */
    protected $recommendedUnitId;

    /**
     * @var datetime
     *
     * @ORM\Column(name="completed_at", type="datetime")
     */
    protected $completedAt;

    /**
     * @return integer
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param integer $userId
     *
     * @return self
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->notNull()->integer();

        $this->userId = $userId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getCourseId()
    {
        return $this->courseId;
    }

    /**
     * @param integer $courseId
     *
     * @return self
     */
    public function setCourseId($courseId)
    {
        Assert::that($courseId)->notNull()->integer();

        $this->courseId = $courseId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getInitialAssessmentContentSessionId()
    {
        return $this->initialAssessmentContentSessionId;
    }

    /**
     * @param integer $initialAssessmentContentSessionId
     *
     * @return self
     */
    public function setinitialAssessmentContentSessionId($initialAssessmentContentSessionId)
    {
        Assert::that($initialAssessmentContentSessionId)->notNull()->integer();

        $this->initialAssessmentContentSessionId = $initialAssessmentContentSessionId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getCurrentLessonPlanCourseLevelId()
    {
        return $this->currentLessonPlanCourseLevelId;
    }

    /**
     * @param integer $currentLessonPlanCourseLevelId
     *
     * @return self
     */
    public function setCurrentLessonPlanCourseLevelId($currentLessonPlanCourseLevelId)
    {
        $this->currentLessonPlanCourseLevelId = $currentLessonPlanCourseLevelId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getLastLessonPlanUnitContentItemId()
    {
        return $this->lastLessonPlanUnitContentItemId;
    }

    /**
     * @param integer $lastLessonPlanUnitContentItemId
     *
     * @return self
     */
    public function setLastLessonPlanUnitContentItemId($lastLessonPlanUnitContentItemId)
    {
        Assert::that($lastLessonPlanUnitContentItemId)->notNull()->integer();

        $this->lastLessonPlanUnitContentItemId = $lastLessonPlanUnitContentItemId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getInitialAssessmentScore()
    {
        return $this->initialAssessmentScore;
    }

    /**
     * @param integer $initialAssessmentScore
     *
     * @return self
     */
    public function setInitialAssessmentScore($initialAssessmentScore)
    {
        Assert::that($initialAssessmentScore)->notNull()->integer();

        $this->initialAssessmentScore = $initialAssessmentScore;
        return $this;
    }

    /**
     * @return integer
     */
    public function getRecommendReviewForContentSessionId()
    {
        return $this->recommendReviewForContentSessionId;
    }

    /**
     * @param integer $recommendReviewForContentSessionId
     *
     * @return self
     */
    public function setRecommendReviewForContentSessionId($recommendReviewForContentSessionId)
    {
        Assert::that($recommendReviewForContentSessionId)->notNull()->integer();

        $this->recommendReviewForContentSessionId = $recommendReviewForContentSessionId;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isDisplayCourseIntroVideo()
    {
        return $this->displayCourseIntroVideo;
    }

    /**
     * @param boolean $displayCourseIntroVideo
     *
     * @return self
     */
    public function setDisplayCourseIntroVideo($displayCourseIntroVideo)
    {
        $this->displayCourseIntroVideo = $displayCourseIntroVideo;
        return $this;
    }

    /**
     * @return integer
     */
    public function getPreviousLessonPlanCourseLevelId()
    {
        return $this->previousLessonPlanCourseLevelId;
    }

    /**
     * @param integer $previousLessonPlanCourseLevelId
     *
     * @return self
     */
    public function setPreviousLessonPlanCourseLevelId($previousLessonPlanCourseLevelId)
    {
        Assert::that($previousLessonPlanCourseLevelId)->notNull()->integer();

        $this->previousLessonPlanCourseLevelId = $previousLessonPlanCourseLevelId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getProductId()
    {
        return $this->productId;
    }

    /**
     * @param integer $productId
     *
     * @return self
     */
    public function setProductId($productId)
    {
        Assert::that($productId)->notNull()->integer();

        $this->productId = $productId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getRecommendedUnitId()
    {
        return $this->recommendedUnitId;
    }

    /**
     * @param integer $recommendedUnitId
     *
     * @return self
     */
    public function setRecommendedUnitId($recommendedUnitId)
    {
        Assert::that($recommendedUnitId)->notNull()->integer();

        $this->recommendedUnitId = $recommendedUnitId;
        return $this;
    }

    /**
     * @return datetime
     */
    public function getCompletedAt()
    {
        return $this->completedAt;
    }

    /**
     * @param datetime $completedAt
     *
     * @return self
     */
    public function setCompletedAt($completedAt)
    {
        $this->completedAt = $completedAt;
        return $this;
    }

    /**
     * @return LessonPlanCourseLevelInterface
     */
    public function getCurrentLessonPlanCourseLevel()
    {
        return $this->currentLessonPlanCourseLevel;
    }

    /**
     * @param  LessonPlanCourseLevelInterface $currentLessonPlanCourseLevel
     * @return User
     */
    public function setCurrentLessonPlanCourseLevel($currentLessonPlanCourseLevel)
    {
        Assert::thatNullOr($currentLessonPlanCourseLevel)->isInstanceOf(LessonPlanCourseLevelInterface::class);
        $this->currentLessonPlanCourseLevel = $currentLessonPlanCourseLevel;
        return $this;
    }

}