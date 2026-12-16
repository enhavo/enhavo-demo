<?php

namespace App\Entity\Block;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\BlockBundle\Entity\AbstractBlock;
use Enhavo\Bundle\ResourceBundle\Attribute\Duplicate;
use Enhavo\Bundle\TranslationBundle\Attribute\Translate;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_project_stack_block')]
class ProjectStackBlock extends AbstractBlock
{
    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $headline = null;

    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $linkLabel = null;

    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true, 'allow_auto_translate' => false])]
    private ?string $linkUrl = null;

    #[ORM\OneToMany(
        mappedBy: 'projectStackBlock',
        targetEntity: ProjectStackBlockItem::class,
        cascade: ['persist', 'refresh', 'remove'],
        orphanRemoval: true,
    )]
    #[ORM\OrderBy([
        'position' => 'asc',
    ])]
    #[Groups(['endpoint.block'])]
    private Collection $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function getHeadline(): ?string
    {
        return $this->headline;
    }

    public function setHeadline(?string $headline): void
    {
        $this->headline = $headline;
    }

    public function getLinkLabel(): ?string
    {
        return $this->linkLabel;
    }

    public function setLinkLabel(?string $linkLabel): void
    {
        $this->linkLabel = $linkLabel;
    }

    public function getLinkUrl(): ?string
    {
        return $this->linkUrl;
    }

    public function setLinkUrl(?string $linkUrl): void
    {
        $this->linkUrl = $linkUrl;
    }

    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(ProjectStackBlockItem $item)
    {
        $this->items->add($item);
        $item->setProjectStackBlock($this);
    }

    public function removeItem(ProjectStackBlockItem $item)
    {
        $this->items->removeElement($item);
        $item->setProjectStackBlock(null);
    }
}
