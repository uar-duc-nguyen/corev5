<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

interface NotificationOptOutRepositoryInterface
{
    public function getByUserId($userId, $filters = []);
}
