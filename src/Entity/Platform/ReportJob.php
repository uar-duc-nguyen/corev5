<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\ReportJobInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;
use EssentialEd\Core\Entity\Traits\Timestampable;
use EssentialEd\Core\Repository\Platform\ReportJobRepository;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * @ORM\Table("report_job")
 * @ORM\Entity(repositoryClass=ReportJobRepository::class)
 * @Gedmo\SoftDeleteable(fieldName="deletedAt")
 */
class ReportJob implements ReportJobInterface
{
    use IdAware;
    use Timestampable;
    use Softdeleteable;

    const REPORT_COMPLETE_STATUS = 'complete';
    const REPORT_QUEUED_STATUS = 'queued';
    const REPORT_RUNNING_STATUS = 'running';
    const REPORT_ERROR_STATUS = 'error';

    const CORPORATE_BILLING_REPORT_TYPE = 'corporate_billing_report';
    const DISTRICT_STUDY_TIME_REPORT_TYPE = 'district_study_time_report';
    const GENERATE_BULK_CERTIFICATE_TYPE = 'generate_bulk_certificate';
    const ACTIVE_INDIE_STUDENT_BY_BUNDLE_REPORT_TYPE = 'active_indie_student_by_bundle_report';

    /**
     * @var int
     *
     * @ORM\Column(name="owner_user_id", type="integer", options={"unsigned"=true})
     */
    protected $ownerUserId;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="email_notification_sent_at", type="datetime")
     */
    protected $emailNotificationSentAt;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string")
     */
    protected $type;

    /**
     * @var string
     *
     * @ORM\Column(name="status", type="string")
     */
    protected $status;

    /**
     * @var string
     *
     * @ORM\Column(name="output_filename", type="string")
     */
    protected $outputFilename;

    /**
     * @var string
     *
     * @ORM\Column(name="error_message", type="string")
     */
    protected $errorMessage;

    /**
     * @var string
     *
     * @ORM\Column(name="parameters", type="string")
     */
    protected $parameters;

    /**
     * @return integer
     */
    public function getOwnerUserId()
    {
        return $this->ownerUserId;
    }

    /**
     * @param int $ownerUserId
     * @return ReportJob
     */
    public function setOwnerUserId($ownerUserId)
    {
        Assert::thatNullOr($ownerUserId)->integer()->greaterThan(0);

        $this->ownerUserId = $ownerUserId;
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getEmailNotificationSentAt()
    {
        return $this->emailNotificationSentAt;
    }

    /**
     * @param DateTime|null $date
     * @return ReportJob
     */
    public function setEmailNotificationSentAt($date)
    {
        $this->emailNotificationSentAt = $date;
        return $this;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return ReportJob
     */
    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return string
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param string $status
     * @return ReportJob
     */
    public function setStatus($status)
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return string
     */
    public function getParameters()
    {
        return $this->parameters;
    }

    /**
     * @param string $parameters
     * @return ReportJob
     */
    public function setParameters($parameters)
    {
        $this->parameters = $parameters;
        return $this;
    }

    /**
     * @return string
     */
    public function getErrorMessage()
    {
        return $this->errorMessage;
    }

    /**
     * @param $message
     * @return ReportJob
     */
    public function setErrorMessage($message)
    {
        $this->errorMessage = $message;
        return $this;
    }

    /**
     * @return string
     */
    public function getOutputFilename()
    {
        return $this->outputFilename;
    }

    /**
     * @param $filename
     * @return ReportJob
     */
    public function setOutputFilename($filename)
    {
        $this->outputFilename = $filename;
        return $this;
    }

    public function isComplete()
    {
        return $this->status == self::REPORT_COMPLETE_STATUS;
    }

    public function isQueued()
    {
        return $this->status == self::REPORT_QUEUED_STATUS;
    }

    public function isRunning()
    {
        return $this->status == self::REPORT_RUNNING_STATUS;
    }

    public function isError()
    {
        return $this->status == self::REPORT_ERROR_STATUS;
    }
}
