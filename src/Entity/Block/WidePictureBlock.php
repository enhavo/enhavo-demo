<?php

namespace App\Entity\Block;

use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\BlockBundle\Entity\AbstractBlock;
use Enhavo\Bundle\MediaBundle\Model\FileInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_wide_picture_block')]
class WidePictureBlock extends AbstractBlock
{
    #[ORM\ManyToOne(
        targetEntity: FileInterface::class,
    )]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Groups(['endpoint.block'])]
    private ?FileInterface $picture = null;

    public function getPicture(): ?FileInterface
    {
        return $this->picture;
    }

    public function setPicture(?FileInterface $picture): void
    {
        $this->picture = $picture;
    }
}
