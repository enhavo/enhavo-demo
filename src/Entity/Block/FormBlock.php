<?php

namespace App\Entity\Block;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\BlockBundle\Entity\AbstractBlock;
use Enhavo\Bundle\ResourceBundle\Attribute\Duplicate;
use Enhavo\Bundle\TranslationBundle\Attribute\Translate;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_form_block')]
class FormBlock extends AbstractBlock
{
    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $overline = null;

    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $headline = null;

    #[ORM\Column(
        type: Types::TEXT,
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $text = null;

    #[ORM\Column(
        type: Types::TEXT,
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $disclaimerMessage = null;

    #[ORM\OneToMany(
        mappedBy: 'formBlock',
        targetEntity: FormBlockOffice::class,
        cascade: ['persist', 'refresh', 'remove'],
        orphanRemoval: true,
    )]
    #[ORM\OrderBy([
        'position' => 'asc',
    ])]
    #[Groups(['endpoint.block'])]
    private Collection $offices;

    public function __construct()
    {
        $this->offices = new ArrayCollection();
    }

    public function getOverline(): ?string
    {
        return $this->overline;
    }

    public function setOverline(?string $overline): void
    {
        $this->overline = $overline;
    }

    public function getHeadline(): ?string
    {
        return $this->headline;
    }

    public function setHeadline(?string $headline): void
    {
        $this->headline = $headline;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): void
    {
        $this->text = $text;
    }

    public function getDisclaimerMessage(): ?string
    {
        return $this->disclaimerMessage;
    }

    public function setDisclaimerMessage(?string $disclaimerMessage): void
    {
        $this->disclaimerMessage = $disclaimerMessage;
    }

    public function getOffices(): Collection
    {
        return $this->offices;
    }

    public function addOffice(FormBlockOffice $office): void
    {
        $this->offices->add($office);
        $office->setFormBlock($this);
    }

    public function removeOffice(FormBlockOffice $office): void
    {
        $this->offices->removeElement($office);
        $office->setFormBlock(null);
    }
}
