<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface LessonPlanCourseLevelInterface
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
    public function getCourseLevelId();

    /**
     * @param  integer $courseLevelId
     *
     * @return self
     */
    public function setCourseLevelId($courseLevelId);

    /**
     * @return integer
     */
    public function getLessonPlanId();

    /**
     * @param  integer $lessonPlanId
     *
     * @return self
     */
    public function setLessonPlanId($lessonPlanId);

    /**
     * @return integer
     */
    public function getFinalAssessmentContentSessionId();

    /**
     * @param  integer $finalAssessmentContentSessionId
     *
     * @return self
     */
    public function setFinalAssessmentContentSessionId($finalAssessmentContentSessionId);
  
    /**
     * @return integer
     */
    public function getCurrentLessonPlanUnitId();

    /**
     * @param  integer $currentLessonPlanUnitId
     *
     * @return self
     */
    public function setCurrentLessonPlanUnitId($currentLessonPlanUnitId);

    /**
     * @return integer
     */
    public function getFinalLessonPlanCourseLevelScore();

    /**
     * @param  integer $finalLessonPlanCourseLevelScore
     *
     * @return self
     */
    public function setFinalLessonPlanCourseLevelScore($finalLessonPlanCourseLevelScore);

    /**
     * @return datetime
     */
    public function getLastUpdated();

    /**
     * @param datetime $lastUpdated
     *
     * @return self
     */
    public function setLastUpdated($lastUpdated);
}
