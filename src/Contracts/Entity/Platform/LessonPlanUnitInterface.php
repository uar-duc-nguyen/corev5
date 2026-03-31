<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface LessonPlanUnitInterface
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
    public function getUnitId();

    /**
     * @param  integer  $unitId
     *
     * @return self
     */
    public function setUnitId($unitId);

    /**
     * @return boolean
     */
    public function isOptional();

    /**
     * @param  boolean $optional
     *
     * @return self
     */
    public function setOptional($optional);

    /**
     * @return boolean
     */
    public function isSkip();

    /**
     * @param  boolean $skip
     *
     * @return self
     */
    public function setSkip($skip);

    /**
     * @return boolean
     */
    public function isOfferedEndOfLevelPracticeTest();

    /**
     * @param  boolean $isOfferedEndOfLevelPracticeTest
     *
     * @return self
     */
    public function setIsOfferedEndOfLevelPracticeTest($isOfferedEndOfLevelPracticeTest);

    /**
     * @return integer
     */
    public function getFinalLessonPlanScore();

    /**
     * @param  integer  $finalLessonPlanScore
     *
     * @return self
     */
    public function setFinalLessonPlanScore($finalLessonPlanScore);

    /**
     * @return integer
     */
    public function getLessonPlanUnitScoreTypeId();

    /**
     * @param  integer  $lessonPlanUnitScoreTypeId
     *
     * @return self
     */
    public function setLessonPlanUnitScoreTypeId($lessonPlanUnitScoreTypeId);

    /**
     * @return integer
     */
    public function getLessonPlanCourseLevelId();

    /**
     * @param  integer  $lessonPlanCourseLevelId
     *
     * @return self
     */
    public function setLessonPlanCourseLevelId($lessonPlanCourseLevelId);

    /**
     * @return integer
     */
    public function getCurrentLessonPlanUnitContentItemId();

    /**
     * @param  integer  $currentLessonPlanUnitContentItemId
     *
     * @return self
     */
    public function setCurrentLessonPlanUnitContentItemId($currentLessonPlanUnitContentItemId);

    /**
     * @return integer
     */
    public function getNextUnitId();

    /**
     * @param  integer  $nextUnitId
     *
     * @return self
     */
    public function setNextUnitId($nextUnitId);

    /**
     * @return integer
     */
    public function getInLessonPlanOrder();

    /**
     * @param  integer  $inLessonPlanOrder
     *
     * @return self
     */
    public function setInLessonPlanOrder($inLessonPlanOrder);

    /**
     * @return integer
     */
    public function getPreviousUnitId();

    /**
     * @param  integer  $previousUnitId
     *
     * @return self
     */
    public function setPreviousUnitId($previousUnitId);
}
