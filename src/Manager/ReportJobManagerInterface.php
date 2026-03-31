<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Contracts\Entity\Platform\ReportJobInterface;

interface ReportJobManagerInterface
{
    public function create(array $input);

    public function update(ReportJobInterface $reportJob, $context = []);

    public function delete(ReportJobInterface $reportJob, $context = []);
}
