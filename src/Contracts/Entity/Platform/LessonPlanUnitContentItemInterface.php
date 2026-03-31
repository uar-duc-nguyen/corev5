<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface LessonPlanUnitContentItemInterface
{
     /**
     * @return integer
     */
    public function getLessonPlanUnitId();

    /**
     * @param  integer  $lessonPlanUnitId
     *
     * @return self
     */
    public function setLessonPlanUnitId($lessonPlanUnitId);

    /**
     * @return integer
     */
    public function getUnitContentItemId();

    /**
     * @param  integer  $unitContentItemId
     *
     * @return self
     */
    public function setUnitContentItemId($unitContentItemId);

    /**
     * @return integer
     */
    public function getContentSessionId();

    /**
     * @param  integer  $contentSessionId
     *
     * @return self
     */
    public function setContentSessionId($contentSessionId);

    /**
     * @return integer
     */
    public function getPointsEarned();

    /**
     * @param  integer  $pointsEarned
     *
     * @return self
     */
    public function setPointsEarned($pointsEarned);

    /**
     * @return integer
     */
    public function getPointsPossible();

    /**
     * @param  integer  $pointsPossible
     *
     * @return self
     */
    public function setPointsPossible($pointsPossible);

    /**
     * @return integer
     */
    public function getPassed();

    /**
     * @param  integer  $passed
     *
     * @return self
     */
    public function setPassed($passed);

    /**
     * @return boolean
     */
    public function isComplete();

    /**
     * @param  boolean $complete
     *
     * @return self
     */
    public function setComplete($complete);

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
}
