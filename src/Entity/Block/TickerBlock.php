<?php

namespace App\Entity\Block;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\BlockBundle\Entity\AbstractBlock;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_ticker_block')]
class TickerBlock extends AbstractBlock
{
    #[ORM\OneToMany(
        mappedBy: 'tickerBlock',
        targetEntity: TickerBlockItem::class,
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

    public function addItem(TickerBlockItem $item)
    {
        $this->items->add($item);
        $item->setTickerBlock($this);
    }

    public function removeItem(TickerBlockItem $item)
    {
        $this->items->removeElement($item);
        $item->setTickerBlock(null);
    }
}
