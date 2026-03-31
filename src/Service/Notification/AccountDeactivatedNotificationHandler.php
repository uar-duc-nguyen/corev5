<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;

class AccountDeactivatedNotificationHandler extends NotificationHandler implements NotificationHandlerInterface{
    protected $notificationEventTypeId = 3;

    protected $notificationEventCategoryId = 1;
    
    public function create($actorId, $entityId, $recipients)
    {
        $user = $this->getUserRepository()->find($entityId);
        $this->setDynamicData(json_encode([
            "name" => $user->getFullName(),
            "role" => self::getUserRoleFromUserType($user->getUserTypeId()),
            "district_id" => $user->getDistrictId(),
            "school_id" => $user->getSchoolId(),
        ]));
        return parent::create($actorId, $entityId, $recipients);
    }

    public static function renderNotificationMessageText(NotificationEventInterface $notificationEvent, $language, $outputFormat)
    {
        $dynamicData = json_decode($notificationEvent->getDynamicData(), true);
        $actor = self::renderActorNameAndTitle($notificationEvent, $language, $outputFormat);
        $accountName = $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>".htmlentities($dynamicData["name"])."</strong>" : htmlentities($dynamicData["name"]);
        $message = sprintf("%s has deactivated the %s account for %s", $actor, $dynamicData["role"], $accountName);
        return $message;
    }

    public static function getViewUrl(NotificationEventInterface $notificationEvent)
    {
        $dynamicData = json_decode($notificationEvent->getDynamicData(), true);
        $linkRole = strtolower($dynamicData["role"]);
        $districtId = isset($dynamicData["district_id"]) ? $dynamicData["district_id"] : 0;
        $schoolId = isset($dynamicData["school_id"]) ? strtolower($dynamicData["school_id"]) : 0;

        if($linkRole === "student" || $linkRole === "teacher"){
            return "/lms/district/$districtId/school/$schoolId/$linkRole/".$notificationEvent->getEntityId();
        }else if($linkRole === "school admin"){
            return "/lms/district/$districtId/school/$schoolId/admin/".$notificationEvent->getEntityId();
        }else if($linkRole === "district admin"){
            return "/lms/district/$districtId/admin/".$notificationEvent->getEntityId();
        }

        return "/lms/notifications";
    }
}
