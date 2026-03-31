<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\ProductInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\ProductRepository;

/**
 * @ORM\Table("product")
 * @ORM\Entity(repositoryClass=ProductRepository::class)
 */
class Product implements ProductInterface
{
    use IdAware;
    use UuidAware;
    use Softdeleteable;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string")
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string")
     */
    protected $title;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string")
     */
    protected $description;


    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param  string  $name
     *
     * @return self
     */
    public function setName($name)
    {
        Assert::that($name)->notNull()->string();

        $this->name = $name;
        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param  string  $title
     *
     * @return self
     */
    public function setTitle($title)
    {
        Assert::that($title)->notNull()->string();

        $this->title = $title;
        return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param  string  $description
     *
     * @return self
     */
    public function setDescription($description)
    {
        Assert::that($description)->notNull()->string();

        $this->description = $description;
        return $this;
    }
}