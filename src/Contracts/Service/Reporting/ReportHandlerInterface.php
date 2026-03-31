<?php

namespace EssentialEd\Core\Contracts\Service\Reporting;

interface ReportHandlerInterface
{
    /**
     * @return string[]
     */
    function getHeaders();
    
}