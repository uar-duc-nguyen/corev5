<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface LessonPlanInterface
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
     * @return integer
     */
    public function getUserId();

    /**
     * @param integer $userId
     *
     * @return self
     */
    public function setUserId($userId);

    /**
     * @return integer
     */
    public function getCourseId();

    /**
     * @param integer $courseId
     *
     * @return self
     */
    public function setCourseId($courseId);

    /**
     * @return integer
     */
    public function getInitialAssessmentContentSessionId();

    /**
     * @param integer $initialAssessmentContentSessionId
     *
     * @return self
     */
    public function setinitialAssessmentContentSessionId($initialAssessmentContentSessionId);

    /**
     * @return integer
     */
    public function getCurrentLessonPlanCourseLevelId();

    /**
     * @param integer $currentLessonPlanCourseLevelId
     *
     * @return self
     */
    public function setCurrentLessonPlanCourseLevelId($currentLessonPlanCourseLevelId);

    /**
     * @return integer
     */
    public function getLastLessonPlanUnitContentItemId();

    /**
     * @param integer $lastLessonPlanUnitContentItemId
     *
     * @return self
     */
    public function setLastLessonPlanUnitContentItemId($lastLessonPlanUnitContentItemId);

    /**
     * @return integer
     */
    public function getInitialAssessmentScore();

    /**
     * @param integer $initialAssessmentScore
     *
     * @return self
     */
    public function setInitialAssessmentScore($initialAssessmentScore);

    /**
     * @return integer
     */
    public function getRecommendReviewForContentSessionId();

    /**
     * @param integer $recommendReviewForContentSessionId
     *
     * @return self
     */
    public function setRecommendReviewForContentSessionId($recommendReviewForContentSessionId);

    /**
     * @return boolean
     */
    public function isDisplayCourseIntroVideo();

    /**
     * @param boolean $displayCourseIntroVideo
     *
     * @return self
     */
    public function setDisplayCourseIntroVideo($displayCourseIntroVideo);

    /**
     * @return integer
     */
    public function getPreviousLessonPlanCourseLevelId();

    /**
     * @param integer $previousLessonPlanCourseLevelId
     *
     * @return self
     */
    public function setPreviousLessonPlanCourseLevelId($previousLessonPlanCourseLevelId);

    /**
     * @return integer
     */
    public function getProductId();

    /**
     * @param integer $productId
     *
     * @return self
     */
    public function setProductId($productId);

    /**
     * @return integer
     */
    public function getRecommendedUnitId();

    /**
     * @param integer $recommendedUnitId
     *
     * @return self
     */
    public function setRecommendedUnitId($recommendedUnitId);

    /**
     * @return datetime
     */
    public function getCompletedAt();

    /**
     * @param datetime $completedAt
     *
     * @return self
     */
    public function setCompletedAt($completedAt);

}
