<?php

namespace App\Entity\Block;

use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\BlockBundle\Entity\AbstractBlock;
use Enhavo\Bundle\MediaBundle\Model\FileInterface;
use Enhavo\Bundle\ResourceBundle\Attribute\Duplicate;
use Enhavo\Bundle\TranslationBundle\Attribute\Translate;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_video_stage_block')]
class VideoStageBlock extends AbstractBlock
{
    #[ORM\ManyToOne(
        targetEntity: FileInterface::class,
    )]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Groups(['endpoint.block'])]
    private ?FileInterface $videoDesktop = null;

    #[ORM\ManyToOne(
        targetEntity: FileInterface::class,
    )]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Groups(['endpoint.block'])]
    private ?FileInterface $videoMobile = null;

    #[ORM\ManyToOne(
        targetEntity: FileInterface::class,
    )]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Groups(['endpoint.block'])]
    private ?FileInterface $poster = null;

    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $description = null;

    public function getVideoDesktop(): ?FileInterface
    {
        return $this->videoDesktop;
    }

    public function setVideoDesktop(?FileInterface $videoDesktop): void
    {
        $this->videoDesktop = $videoDesktop;
    }

    public function getVideoMobile(): ?FileInterface
    {
        return $this->videoMobile;
    }

    public function setVideoMobile(?FileInterface $videoMobile): void
    {
        $this->videoMobile = $videoMobile;
    }

    public function getPoster(): ?FileInterface
    {
        return $this->poster;
    }

    public function setPoster(?FileInterface $poster): void
    {
        $this->poster = $poster;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}
