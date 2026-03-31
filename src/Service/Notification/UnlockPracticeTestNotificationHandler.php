<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use EssentialEd\Core\Service\Notification\NotificationHandler;

use Exception;

class UnlockPracticeTestNotificationHandler extends NotificationHandler implements NotificationHandlerInterface {
    
    protected $notificationEventTypeId = 10;
    protected $notificationEventCategoryId = 3;

    private $practiceTestName;
    private $learningPlanUrl;

    public function setPracticeTestName($practiceTestName)
    {
        $this->practiceTestName = $practiceTestName;
    }

    public function setLearningPlanUrl($learningPlanUrl)
    {
        $this->learningPlanUrl = $learningPlanUrl;
    }

    public function create($actorId, $entityId, $recipients)
    {
        if (!isset($this->practiceTestName)) {
            throw new Exception('Missing $practiceTestName');
        }

        if (!isset($this->learningPlanUrl)) {
            throw new Exception('Missing $learningPlanUrl');
        }

        $setDynamicData = [
            'practice_test_name' => $this->practiceTestName,
            'learning_plan_url' => $this->learningPlanUrl,
        ];

        $this->setDynamicData(json_encode($setDynamicData));

        return parent::create($actorId, $entityId, $recipients);
    }

    public static function renderNotificationMessageText(NotificationEventInterface $notificationEvent, $language, $outputFormat)
    {
        $notificationEventDynamicData = json_decode($notificationEvent->getDynamicData(), true);

        return sprintf(
            '%s is ready to take a %s practice test. Your approval is needed before they can continue.',
            self::renderActorNameAndTitle($notificationEvent, $language, $outputFormat),
            $notificationEventDynamicData['practice_test_name']
        );
    }
    
    public static function getViewUrl(NotificationEventInterface $notificationEvent)
    {
        $notificationEventDynamicData = json_decode($notificationEvent->getDynamicData(), true);

        return $notificationEventDynamicData['learning_plan_url'];
    }
}
