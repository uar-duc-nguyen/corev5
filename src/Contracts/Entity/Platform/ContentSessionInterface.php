<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface ContentSessionInterface
{

    /**
     * @return integer
     */
    public function getContentItemId();

    /**
     * @param  integer  $contentItemId
     *
     * @return self
     */
    public function setContentItemId($contentItemId);

    /**
     * @return integer
     */
    public function getUserId();

    /**
     * @param  integer  $userId
     *
     * @return self
     */
    public function setUserId($userId);

    /**
     * @return float
     */
    public function getTotalPossiblePoints();

    /**
     * @param  float  $totalPossiblePoints
     *
     * @return self
     */
    public function setTotalPossiblePoints($totalPossiblePoints);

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
     * @return integer
     */
    public function getProductId();

    /**
     * @param  integer  $productId
     *
     * @return self
     */
    public function setProductId($productId);

    /**
     * @return integer
     */
    public function getTranslationId();

    /**
     * @param  integer  $translationId
     *
     * @return self
     */
    public function setTranslationId($translationId);

    /**
     * @return datetime
     */
    public function getDeletedAt();

    /**
     * @param  datetime  $deletedAt
     *
     * @return self
     */
    public function setDeletedAt($deletedAt);

    /**
     * @return integer
     */
    public function getLessonPlanId();

    /**
     * @param  integer  $lessonPlanId
     *
     * @return self
     */
    public function setLessonPlanId($lessonPlanId);

    /**
     * @return boolean
     */
    public function isEndOfLevelContentSession();

    /**
     * @param  boolean  $isEndOfLevelContentSession
     *
     * @return self
     */
    public function setIsEndOfLevelContentSession($isEndOfLevelContentSession);

    /**
     * @return datetime
     */
    public function getCompletedAt();

    /**
     * @param  datetime  $completedAt
     *
     * @return self
     */
    public function setCompletedAt($completedAt);

    /**
     * @return float
     */
    public function getScore();

    /**
     * @param  float  $score
     *
     * @return self
     */
    public function setScore($score);

    /**
     * @return float
     */
    public function getPointsPossible();

    /**
     * @param  float  $pointsPossible
     *
     * @return self
     */
    public function setPointsPossible($pointsPossible);
}
