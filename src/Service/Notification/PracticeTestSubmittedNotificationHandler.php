<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use Exception;

class PracticeTestSubmittedNotificationHandler extends NotificationHandler implements NotificationHandlerInterface
{

    protected $notificationEventTypeId = 9;
    protected $notificationEventCategoryId = 3;

    private $practiceTestOverviewUrl;

    public function setPracticeTestOverviewUrl($practiceTestOverviewUrl)
    {
        $this->practiceTestOverviewUrl = $practiceTestOverviewUrl;
    }

    public function create($actorId, $entityId, $recipients)
    {
        if (!isset($this->practiceTestOverviewUrl)) {
            throw new Exception('Missing $practiceTestOverviewUrl');
        }

        $dynamicData = [
            'practice_test_overview_url' => $this->practiceTestOverviewUrl,
        ];

        $this->setDynamicData(json_encode($dynamicData));

        return parent::create($actorId, $entityId, $recipients);
    }

    /**
     * @param NotificationEventInterface $notificationEvent
     * @param string $language
     * @param string $outputFormat
     * @return string
     * @throws Exception
     */
    public static function renderNotificationMessageText(
        NotificationEventInterface $notificationEvent,
        $language,
        $outputFormat
    ) {
        $actor = self::renderActorNameAndTitle($notificationEvent, $language, $outputFormat);
        $message = sprintf(
            "%s has submitted a practice test",
            $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>" . htmlentities($actor) . "</strong>" : htmlentities(
                $actor
            )
        );
        return $message;
    }

    public static function getViewUrl(NotificationEventInterface $notificationEvent)
    {
        $notificationEventDynamicData = json_decode($notificationEvent->getDynamicData(), true);

        return $notificationEventDynamicData['practice_test_overview_url'];
    }
}
