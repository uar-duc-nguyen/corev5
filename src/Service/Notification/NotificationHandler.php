<?php

namespace EssentialEd\Core\Service\Notification;

use DateTime;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use EssentialEd\Core\Entity\Platform\NotificationEventType;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Entity\Platform\UserInterface;
use EssentialEd\Core\Manager\NotificationEventManager;
use EssentialEd\Core\Manager\NotificationManager;
use EssentialEd\Core\Repository\Platform\NotificationCountRepository;
use EssentialEd\Core\Repository\Platform\NotificationEventTypeRepository;
use EssentialEd\Core\Repository\Platform\NotificationOptOutRepository;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Validator\NotificationEventValidator;
use Exception;

class NotificationHandler implements NotificationHandlerInterface
{
    const OUTPUT_FORMAT_PLAINTEXT = "plaintext";
    const OUTPUT_FORMAT_HTML = "html";

    const LANGUAGE_ENGLISH = "english";
    const LANGUAGE_SPANISH = "spanish";

    const NULL_ACTOR_USER_ID = 0;

    /** @var int */
    protected $notificationEventTypeId;

    /** @var int */
    protected $entityId;

    /** @var UserInterface */
    protected $actor;

    /** @var string */
    protected $dynamicData;

    /** @var string */
    protected $notificationDynamicData;

    /** @var int */
    protected $notificationEventCategoryId;

    /**
     * @var UserInterface[]
     */
    protected $recipients;

    /**
     * @var string
     */
    protected $sortMessage;

    /** @var UserRepository */
    protected $userRepository;

    /** @var NotificationEventManager */
    protected $notificationEventManager;

    /** @var NotificationManager */
    protected $notificationManager;

    /** @var NotificationEventTypeRepository */
    protected $notificationEventTypeRepository;

    /** @var NotificationEventValidator */
    protected $validator;

    /** @var NotificationCountRepository */
    protected $notificationCountRepository;

    /** @var NotificationOptOutRepository */
    protected $notificationOptOutRepository;

    /** @var DateTime */
    private $now;


    public function __construct(
        NotificationEventManager $notificationEventManager,
        UserRepository $userRepository,
        NotificationEventTypeRepository $notificationEventTypeRepository,
        NotificationManager $notificationManager,
        NotificationEventValidator $validator,
        NotificationCountRepository $notificationCountRepository,
        NotificationOptOutRepository $notificationOptOutRepository
    ) {
        $this->notificationEventManager = $notificationEventManager;
        $this->userRepository = $userRepository;
        $this->notificationEventTypeRepository = $notificationEventTypeRepository;
        $this->notificationManager = $notificationManager;
        $this->notificationCountRepository = $notificationCountRepository;
        $this->notificationOptOutRepository = $notificationOptOutRepository;
        $this->now = new \DateTime();
        $this->validator = $validator;
    }

    protected static function renderActorNameAndTitle(
        NotificationEventInterface $notificationEvent,
        $language,
        $outputFormat
    ) {
        if (!in_array($outputFormat, [self::OUTPUT_FORMAT_HTML, self::OUTPUT_FORMAT_PLAINTEXT])) {
            throw new Exception(
                sprintf(
                    "Invalid output option. Valid output options are %s and %s",
                    self::OUTPUT_FORMAT_HTML,
                    self::OUTPUT_FORMAT_PLAINTEXT
                )
            );
        }

        $role = self::getUserRoleFromUserType($notificationEvent->getActorUserTypeId());

        if ($role === "") {
            return $outputFormat === self::OUTPUT_FORMAT_PLAINTEXT ? "Essential Education," : "<stong>Essential Education,</strong>";
        }

        return sprintf(
            self::OUTPUT_FORMAT_PLAINTEXT ? "%s, %s," : "<strong>%s,</strong> %s",
            $notificationEvent->getActorFullName(),
            $role
        );
    }

    protected static function getUserRoleFromUserType($userTypeId)
    {
        $role = "";

        switch ($userTypeId) {
            case User::USER_TYPE_ID_DISTRICT_ADMIN:
                $role = "District Admin";
                break;
            case User::USER_TYPE_ID_SCHOOL_ADMIN:
                $role = "School Admin";
                break;
            case USER::USER_TYPE_ID_STUDENT:
                $role = "Student";
                break;
            case USER::USER_TYPE_ID_TEACHER:
                $role = "Teacher";
                break;
            default:
                break;
        }

        return $role;
    }

    public function create($actorId, $entityId, $recipients)
    {
        if (empty($recipients)) {
            return;
        }

        if (!is_null($actorId)) {
            $this->setActor($this->getUserRepository()->find($actorId));
        }

        if (!is_null($entityId)) {
            $this->setEntityId($entityId);
        }

        if (!is_null($recipients)) {
            $this->prepareRecipients($recipients);
        }

        $input = $this->prepareData();
        $notificationEvent = $this->getNotificationEventManager()->create($input);

        $notificationData = $this->prepareNotificationData($notificationEvent);
        $this->getNotificationManager()->createBulk($notificationData);

        //Update count of unread notifications
        $this->updateRecipientsUnreadNotificationCount();

        return $notificationEvent;
    }

    /** @return UserRepository */
    public function getUserRepository()
    {
        return $this->userRepository;
    }

    /**
     * @return Doctrine\Common\Collections\ArrayCollection|UserInterface[]
     * *@var array $recipients
     */
    protected function prepareRecipients($recipients)
    {
        return $this->setRecipients(
            $this->getUserRepository()
                ->findBy(["id" => $this->filterRecipients($recipients)])
        )->getRecipients();
    }

    /** @return Doctrine\Common\Collections\ArrayCollection|UserInterface[] */
    public function getRecipients()
    {
        return $this->recipients;
    }

    /**
     * @param Doctrine\Common\Collections\ArrayCollection|UserInterface[] $recipients
     * @return NotificationHandlerInterface
     */
    public function setRecipients($recipients)
    {
        $this->recipients = $recipients;
        return $this;
    }

    protected function getCanOptOutNotificationEventTypes()
    {
        $canOptOutNotEventTypes = $this->getNotificationEventTypeRepository()->getByCanOptOut();
        return array_map(function($a){ return $a->getId(); }, $canOptOutNotEventTypes);
    }
    /**
     * @param int[] $recipients
     * @return Doctrine\Common\Collections\ArrayCollection|UserInterface[]|int[]
     */
    protected function filterRecipients($recipients)
    {
        // Check if the Notification Event Type can be opted out
        if(!in_array($this->getNotificationEventTypeId(), $this->getCanOptOutNotificationEventTypes())) {
            return $recipients;
        }

        return array_diff($recipients, $this->getOptOutRecipients($recipients));
    }

    public function getOptOutRecipients($userIds)
    {
        $result = $this->notificationOptOutRepository->getByUserIds($userIds, [
            'notificationEventTypeId' => $this->getNotificationEventTypeId()
        ]);
        return array_map(function($a){ return $a->getUserId(); }, $result);
    }

    /** @return int */
    public function getNotificationEventTypeId()
    {
        return $this->notificationEventTypeId;
    }

    /** @return array */
    protected function prepareData()
    {
        return array(
            "notification_event_type" => $this->getNotificationEventManager()->getEntityManager()->getReference(
                NotificationEventType::class,
                $this->getNotificationEventTypeId()
            ),
            "entity_id" => $this->getEntityId(),
            "actor_user_id" => !is_null($this->getActor()) ? $this->getActor()->getId() : null,
            "dynamic_data" => $this->getDynamicData(),
            "actor_user_type_id" => !is_null($this->getActor()) ? $this->getActor()->getUserTypeId(
            ) : self::NULL_ACTOR_USER_ID,
            "actor_full_name" => !is_null($this->getActor()) ? $this->getActor()->getFullName() : null,
            "created_at" => $this->now,
        );
    }

    /** @return NotificationEventManager */
    public function getNotificationEventManager()
    {
        return $this->notificationEventManager;
    }

    /** @return int */
    public function getEntityId()
    {
        return $this->entityId;
    }

    /**
     * @param int $entityId
     * @return NotificationHandlerInterface
     */
    public function setEntityId($entityId)
    {
        $this->entityId = $entityId;
        return $this;
    }

    /** @return UserInterface */
    public function getActor()
    {
        return $this->actor;
    }

    /**
     * @param UserInterface $actor
     * @return NotificationHandlerInterface
     */
    public function setActor(UserInterface $actor)
    {
        $this->actor = $actor;
        return $this;
    }

    /** @return string */
    public function getDynamicData()
    {
        return $this->dynamicData;
    }

    /**
     * @param string $dynamicData
     * @return NotificationHandlerInterface
     */
    public function setDynamicData($dynamicData)
    {
        $this->dynamicData = $dynamicData;
        return $this;
    }

    /**
     * @param NotificationEventInterface $notificationEvent
     * @return array
     */
    protected function prepareNotificationData(NotificationEventInterface $notificationEvent)
    {
        $notificationData = array();
        $notificationMessageText = $this->renderNotificationMessageText(
            $notificationEvent,
            self::LANGUAGE_ENGLISH,
            self::OUTPUT_FORMAT_PLAINTEXT
        );
        $sortMessage = strlen($notificationMessageText) <= 72 ? $notificationMessageText : substr(
            $notificationMessageText,
            0,
            72
        );

        foreach ($this->getRecipients() as $recipient) {
            $notificationData[] = array(
                "notification_event" => $notificationEvent,
                "user" => $recipient,
                "is_read" => false,
                "dynamic_data" => $this->getNotificationDynamicData(),
                "created_at" => $this->now,
                "sort_notification_category" => $this->getNotificationEventCategoryId(),
                "sort_label" => $this->getSortLabelFromUserType($notificationEvent->getActorUserTypeId()),
                "sort_message" => $sortMessage,
            );
        }

        return $notificationData;
    }

    /**
     * @param NotificationEventInterface $notificationEvent
     * @param string $language
     * @param string $outputFormat
     * @return string
     */
    public static function renderNotificationMessageText(
        NotificationEventInterface $notificationEvent,
        $language,
        $outputFormat
    ) {
        return '';
    }

    /**
     * Get the value of notificationDynamicData
     */
    public function getNotificationDynamicData()
    {
        return $this->notificationDynamicData;
    }

    /**
     * Set the value of notificationDynamicData
     *
     * @return  self
     */
    public function setNotificationDynamicData($notificationDynamicData)
    {
        $this->notificationDynamicData = $notificationDynamicData;
        return $this;
    }

    /**
     * Get the value of notificationEventCategoryId
     */
    public function getNotificationEventCategoryId()
    {
        return $this->notificationEventCategoryId;
    }

    /**
     * Set the value of notificationEventCategoryId
     *
     * @return  self
     */
    public function setNotificationEventCategoryId($notificationEventCategoryId)
    {
        $this->notificationEventCategoryId = $notificationEventCategoryId;

        return $this;
    }

    /**
     * @param int $user
     * @return int
     * @throws Exception
     */
    protected function getSortLabelFromUserType($userTypeId)
    {
        if (!$this->getValidator()->validateUserType($userTypeId)) {
            throw new Exception("Invalid user type specified");
        }

        $sortLabel = 0;

        switch ($userTypeId) {
            case User::USER_TYPE_ID_DISTRICT_ADMIN:
                $sortLabel = 1;
                break;
            case User::USER_TYPE_ID_SCHOOL_ADMIN:
                $sortLabel = 3;
                break;
            case USER::USER_TYPE_ID_STUDENT:
                $sortLabel = 4;
                break;
            case USER::USER_TYPE_ID_TEACHER:
                $sortLabel = 5;
                break;
            default:
                $sortLabel = 2;
                break;
        }

        return $sortLabel;
    }

    /**
     * Get the value of validator
     */
    public function getValidator()
    {
        return $this->validator;
    }

    /**
     * Get the value of notificationManager
     */
    public function getNotificationManager()
    {
        return $this->notificationManager;
    }

    protected function updateRecipientsUnreadNotificationCount()
    {
        foreach ($this->getRecipients() as $recipient) {
            $this->getNotificationManager()->updateUserUnreadNotificationCount(
                $recipient->getId(),
                $this->getNotificationEventCategoryId()
            );
        }
    }

    /**
     * @param int $notificationEventTypeId
     * @return NotificationHandlerInterface
     */
    public function setNotificationEventyTypeId($notificationEventTypeId)
    {
        $this->notificationEventTypeId = $notificationEventTypeId;
        return $this;
    }

    /**
     * Get the value of notificationEventTypeRepository
     */
    public function getNotificationEventTypeRepository()
    {
        return $this->notificationEventTypeRepository;
    }

    /**
     * Get the value of notificationCountRepository
     */
    public function getNotificationCountRepository()
    {
        return $this->notificationCountRepository;
    }
}
