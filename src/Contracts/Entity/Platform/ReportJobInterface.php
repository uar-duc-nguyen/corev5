<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface ReportJobInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     * @return self
     */
    public function setId($id);

    /**
     * @return \DateTime|null
     */
    public function getEmailNotificationSentAt();

    /**
     * @param  \DateTime|null  $date
     * @return self
     */
    public function setEmailNotificationSentAt($date);

    /**
     * @return string
     */
    public function getType();

    /**
     * @param  string  $type
     * @return self
     */
    public function setType($type);

    /**
     * @return string
     */
    public function getStatus();

    /**
     * @param  string  $status
     * @return self
     */
    public function setStatus($status);

    /**
     * @return string
     */
    public function getOutputFilename();

    /**
     * @param  string  $filename
     * @return self
     */
    public function setOutputFilename($filename);

    /**
     * @return string
     */
    public function getErrorMessage();

    /**
     * @param  string  $message
     * @return self
     */
    public function setErrorMessage($message);
}