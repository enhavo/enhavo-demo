<?php

namespace App\Entity\Block;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\BlockBundle\Entity\AbstractBlock;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_image_tiles_block')]
class ImageTilesBlock extends AbstractBlock
{
    #[ORM\OneToMany(
        mappedBy: 'imageTilesBlock',
        targetEntity: ImageTilesBlockItem::class,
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

    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(ImageTilesBlockItem $item)
    {
        $this->items->add($item);
        $item->setImageTilesBlock($this);
    }

    public function removeItem(ImageTilesBlockItem $item)
    {
        $this->items->removeElement($item);
        $item->setImageTilesBlock(null);
    }
}
