<?php

namespace App\Entity\Block;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Enhavo\Bundle\ResourceBundle\Attribute\Duplicate;
use Enhavo\Bundle\TranslationBundle\Attribute\Translate;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'app_faq_block_item')]
class FaqBlockItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(
        type: Types::INTEGER,
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    private ?int $id = null;

    #[ORM\ManyToOne(
        targetEntity: FaqBlock::class,
        inversedBy: 'items',
    )]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?FaqBlock $faqBlock = null;

    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    private ?int $position = null;

    #[ORM\Column(
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $question = null;

    #[ORM\Column(
        type: Types::TEXT,
        nullable: true,
    )]
    #[Groups(['endpoint.block'])]
    #[Duplicate('property', ['groups' => ['duplicate', 'revision', 'restore']])]
    #[Translate('text', ['allow_fallback' => true])]
    private ?string $answer = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFaqBlock(): ?FaqBlock
    {
        return $this->faqBlock;
    }

    public function setFaqBlock(?FaqBlock $faqBlock): void
    {
        $this->faqBlock = $faqBlock;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): void
    {
        $this->position = $position;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(?string $question): void
    {
        $this->question = $question;
    }

    public function getAnswer(): ?string
    {
        return $this->answer;
    }

    public function setAnswer(?string $answer): void
    {
        $this->answer = $answer;
    }
}
