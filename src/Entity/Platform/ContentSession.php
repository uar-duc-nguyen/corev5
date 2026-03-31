<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\ContentSessionInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;


/**
 * @ORM\Table("contentSession")
 * @ORM\Entity(repositoryClass=ContentSessionRepository::class)
 */
class ContentSession implements ContentSessionInterface
{
    use IdAware;
    use Softdeleteable;
    
    /**
     * @var integer
     *
     * @ORM\Column(name="content_item_id", type="integer")
     */
    protected $contentItemId;

    /**
     * @var integer
     *
     * @ORM\Column(name="user_id", type="integer")
     */
    protected $userId;

    /**
     * @var float
     *
     * @ORM\Column(name="total_possible_points", type="float")
     */
    protected $totalPossiblePoints;

    /**
     * @var boolean
     *
     * @ORM\Column(name="complete", type="boolean")
     */
    protected $complete;

    /**
     * @var integer
     *
     * @ORM\Column(name="product_id", type="integer")
     */
    protected $productId;

    /**
     * @var integer
     *
     * @ORM\Column(name="translation_id", type="integer")
     */
    protected $translationId;

    /**
     * @var integer
     *
     * @ORM\Column(name="lesson_plan_id", type="integer")
     */
    protected $lessonPlanId;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_end_of_level_content_session", type="boolean")
     */
    protected $isEndOfLevelContentSession;

    /**
     * @var datetime
     *
     * @ORM\Column(name="completed_at", type="datetime")
     */
    protected $completedAt;

    /**
     * @var float
     *
     * @ORM\Column(name="score", type="float")
     */
    protected $score;

    /**
     * @var float
     *
     * @ORM\Column(name="points_possible", type="float")
     */
    protected $pointsPossible;

    /**
     * @return integer
     */
    public function getContentItemId()
    {
        return $this->contentItemId;
    }

    /**
     * @param  integer  $contentItemId
     *
     * @return self
     */
    public function setContentItemId($contentItemId)
    {
        $this->contentItemId = $contentItemId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param  integer  $userId
     *
     * @return self
     */
    public function setUserId($userId)
    {
        $this->userId = $userId;
        return $this;
    }

    /**
     * @return float
     */
    public function getTotalPossiblePoints()
    {
        return $this->totalPossiblePoints;
    }

    /**
     * @param  float  $totalPossiblePoints
     *
     * @return self
     */
    public function setTotalPossiblePoints($totalPossiblePoints)
    {
        $this->totalPossiblePoints = $totalPossiblePoints;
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
     * @return integer
     */
    public function getProductId()
    {
        return $this->productId;
    }

    /**
     * @param  integer  $productId
     *
     * @return self
     */
    public function setProductId($productId)
    {
        $this->productId = $productId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getTranslationId()
    {
        return $this->translationId;
    }

    /**
     * @param  integer  $translationId
     *
     * @return self
     */
    public function setTranslationId($translationId)
    {
        $this->translationId = $translationId;
        return $this;
    }

    /**
     * @return datetime
     */
    public function getDeletedAt()
    {
        return $this->deletedAt;
    }

    /**
     * @param  datetime  $deletedAt
     *
     * @return self
     */
    public function setDeletedAt($deletedAt)
    {
        $this->deletedAt = $deletedAt;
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
     * @param  integer  $lessonPlanId
     *
     * @return self
     */
    public function setLessonPlanId($lessonPlanId)
    {
        $this->lessonPlanId = $lessonPlanId;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isEndOfLevelContentSession()
    {
        return $this->isEndOfLevelContentSession;
    }

    /**
     * @param  boolean  $isEndOfLevelContentSession
     *
     * @return self
     */
    public function setIsEndOfLevelContentSession($isEndOfLevelContentSession)
    {
        $this->isEndOfLevelContentSession = $isEndOfLevelContentSession;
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
     * @param  datetime  $completedAt
     *
     * @return self
     */
    public function setCompletedAt($completedAt)
    {
        $this->completedAt = $completedAt;
        return $this;
    }

    /**
     * @return float
     */
    public function getScore()
    {
        return $this->score;
    }

    /**
     * @param  float  $score
     *
     * @return self
     */
    public function setScore($score)
    {
        $this->score = $score;
        return $this;
    }

        /**
     * @return float
     */
    public function getPointsPossible()
    {
        return $this->pointsPossible;
    }

    /**
     * @param  float  $pointsPossible
     *
     * @return self
     */
    public function setPointsPossible($pointsPossible)
    {
        $this->pointsPossible = $pointsPossible;
        return $this;
    }
}
