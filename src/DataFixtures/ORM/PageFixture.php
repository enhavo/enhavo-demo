<?php

namespace App\DataFixtures\ORM;

use App\Entity\Block\CtaBlock;
use App\Entity\Block\FaqBlock;
use App\Entity\Block\FaqBlockItem;
use App\Entity\Block\FormBlock;
use App\Entity\Block\FormBlockOffice;
use App\Entity\Block\HeroBlock;
use App\Entity\Block\HeroBlockItem;
use App\Entity\Block\HighlightsBlock;
use App\Entity\Block\HighlightsBlockItem;
use App\Entity\Block\IconListBlock;
use App\Entity\Block\IconListBlockItem;
use App\Entity\Block\ImageTilesBlock;
use App\Entity\Block\ImageTilesBlockItem;
use App\Entity\Block\AdvancedTextBlock;
use App\Entity\Block\ProjectStackBlock;
use App\Entity\Block\ProjectStackBlockItem;
use App\Entity\Block\ProjectTableBlock;
use App\Entity\Block\ProjectTableBlockItem;
use App\Entity\Block\SpacerBlock;
use App\Entity\Block\StepsBlock;
use App\Entity\Block\StepsBlockItem;
use App\Entity\Block\TeamBlock;
use App\Entity\Block\TeamBlockItem;
use App\Entity\Block\TickerBlock;
use App\Entity\Block\TickerBlockItem;
use App\Entity\Block\VideoStageBlock;
use App\Entity\Block\WidePictureBlock;
use App\Entity\TeamMember;
use App\Entity\Page;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Enhavo\Bundle\BlockBundle\Model\BlockInterface;
use Enhavo\Bundle\BlockBundle\Model\NodeInterface;
use Enhavo\Bundle\MediaBundle\Factory\FileFactory;
use Enhavo\Bundle\MediaBundle\Model\FileInterface;
use Enhavo\Bundle\PageBundle\Factory\PageFactory;
use Enhavo\Bundle\ResourceBundle\Factory\Factory;
use Enhavo\Bundle\RoutingBundle\Factory\RouteFactory;
use Enhavo\Bundle\TranslationBundle\Translation\TranslationManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Yaml\Yaml;

/**
 * Seeds demo pages (title + route) from fixtures/pages.yaml.
 *
 * A page entry may carry an optional `blocks:` list; each entry becomes a block
 * in the page's content area, stored in the DB. These behave like blocks added
 * in /admin — editors can change or delete them — and the fixtures command
 * restores them from the YAML. The node `name` must match a key in
 * config/packages/enhavo_block.yaml; the render template and view data are
 * resolved from that block type automatically.
 */
class PageFixture extends Fixture
{
    private ObjectManager $manager;

    public function __construct(
        private readonly PageFactory $pageFactory,
        // named autowiring alias -> enhavo_block.node.factory
        private readonly Factory $enhavoBlockNodeFactory,
        private readonly RouteFactory $routeFactory,
        private readonly TranslationManager $translationManager,
        #[Autowire(service: 'enhavo_media.file.factory')]
        private readonly FileFactory $fileFactory,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->manager = $manager;

        $pages = Yaml::parseFile($this->projectDir . '/fixtures/pages.yaml');

        foreach ($pages as $data) {
            /** @var Page $page */
            $page = $this->pageFactory->createNew();
            $page->setTitle($data['title']);
            $page->setSlug($data['slug']);
            $page->setPublic(true);
            $page->setText($data['text'] ?? null);
            $page->setContent($this->createContent($data['blocks'] ?? []));

            $route = $this->routeFactory->createNew();
            $route->setName($data['slug']);
            $route->setStaticPrefix($data['url']);
            $route->setContent($page);
            $page->setRoute($route);

            $manager->persist($page);
            $manager->persist($route);

            foreach ($data['translations'] ?? [] as $locale => $translation) {
                $translationRoute = $this->routeFactory->createNew();
                $translationRoute->setStaticPrefix($translation['url']);
                $manager->persist($translationRoute);

                $this->translationManager->setTranslation($page, 'title', $locale, $translation['title']);
                $this->translationManager->setTranslation($page, 'route', $locale, $translationRoute);
            }
        }

        $manager->flush();
    }

    /**
     * @param array<int, array<string, mixed>> $blocks
     */
    private function createContent(array $blocks): NodeInterface
    {
        /** @var NodeInterface $root */
        $root = $this->enhavoBlockNodeFactory->createNew();
        $root->setType(NodeInterface::TYPE_ROOT);

        $position = 0;
        foreach ($blocks as $blockData) {
            $node = $this->enhavoBlockNodeFactory->createNew();
            $node->setName($blockData['type']);
            $node->setPosition($position++);
            $node->setEnable(true);
            // setBlock() marks the node as TYPE_BLOCK and links block <-> node.
            // The block reference cascade-persists via the ReferenceSubscriber.
            $node->setBlock($this->createBlock($blockData));
            $node->setParent($root);
            $root->addChild($node);
        }

        return $root;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createBlock(array $data): BlockInterface
    {
        $block = match ($data['type']) {
            'hero' => $this->createHeroBlock($data),
            'video_stage' => $this->createVideoStageBlock($data),
            'ticker' => $this->createTickerBlock($data),
            'advanced_text' => $this->createAdvancedTextBlock($data),
            'project_stack' => $this->createProjectStackBlock($data),
            'project_table' => $this->createProjectTableBlock($data),
            'steps' => $this->createStepsBlock($data),
            'cta' => $this->createCtaBlock($data),
            'image_tiles' => $this->createImageTilesBlock($data),
            'highlights' => $this->createHighlightsBlock($data),
            'icon_list' => $this->createIconListBlock($data),
            'team' => $this->createTeamBlock($data),
            'faq' => $this->createFaqBlock($data),
            'wide_picture' => $this->createWidePictureBlock($data),
            'form' => $this->createFormBlock($data),
            'spacer' => $this->createSpacerBlock($data),
            default => throw new \InvalidArgumentException(sprintf('Unsupported block type "%s" in fixtures/pages.yaml', $data['type'])),
        };

        $this->translate($block, $data);

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createHeroBlock(array $data): HeroBlock
    {
        $block = new HeroBlock();
        $block->setLayout($data['layout'] ?? 'center');
        $block->setOverline($data['overline'] ?? null);
        $block->setHeadline($data['headline'] ?? null);
        $block->setText($data['text'] ?? null);

        $position = 0;
        foreach ($data['items'] ?? [] as $itemData) {
            $item = new HeroBlockItem();
            $item->setPosition($position++);
            $item->setLabel($itemData['label'] ?? null);
            $item->setLink($itemData['link'] ?? null);
            $item->setLook($itemData['look'] ?? 'primary');
            $item->setTarget($itemData['target'] ?? '_self');
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createVideoStageBlock(array $data): VideoStageBlock
    {
        $block = new VideoStageBlock();
        $block->setVideoDesktop($this->createFile($data['videoDesktop'] ?? null));
        $block->setVideoMobile($this->createFile($data['videoMobile'] ?? null));
        $block->setPoster($this->createFile($data['poster'] ?? null, $data['posterParameters'] ?? []));
        $block->setDescription($data['description'] ?? null);

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createTickerBlock(array $data): TickerBlock
    {
        $block = new TickerBlock();

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new TickerBlockItem();
            $item->setPosition($position);
            $item->setText($itemData['text'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createAdvancedTextBlock(array $data): AdvancedTextBlock
    {
        $block = new AdvancedTextBlock();
        $block->setText($data['text'] ?? 'big');
        $block->setColumns($data['columns'] ?? null);
        $block->setOverline($data['overline'] ?? null);
        $block->setHeadline($data['headline'] ?? null);
        $block->setCopy($data['copy'] ?? null);

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createProjectStackBlock(array $data): ProjectStackBlock
    {
        $block = new ProjectStackBlock();
        $block->setHeadline($data['headline'] ?? null);
        $block->setLinkLabel($data['linkLabel'] ?? null);
        $block->setLinkUrl($data['linkUrl'] ?? null);

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new ProjectStackBlockItem();
            $item->setPosition($position);
            $item->setPicture($this->createFile($itemData['picture'] ?? null, $itemData['pictureParameters'] ?? []));
            $item->setTitle($itemData['title'] ?? null);
            $item->setMeta($itemData['meta'] ?? null);
            $item->setLink($itemData['link'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createProjectTableBlock(array $data): ProjectTableBlock
    {
        $block = new ProjectTableBlock();
        $block->setHeadline($data['headline'] ?? null);

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new ProjectTableBlockItem();
            $item->setPosition($position);
            $item->setProject($itemData['project'] ?? null);
            $item->setCity($itemData['city'] ?? null);
            $item->setType($itemData['type'] ?? null);
            $item->setArea($itemData['area'] ?? null);
            $item->setStatus($itemData['status'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createStepsBlock(array $data): StepsBlock
    {
        $block = new StepsBlock();
        $block->setHeadline($data['headline'] ?? null);

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new StepsBlockItem();
            $item->setPosition($position);
            $item->setTitle($itemData['title'] ?? null);
            $item->setText($itemData['text'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createCtaBlock(array $data): CtaBlock
    {
        $block = new CtaBlock();
        $block->setLook($data['look'] ?? 'dark');
        $block->setOverline($data['overline'] ?? null);
        $block->setText($data['text'] ?? null);
        $block->setButtonLabel($data['buttonLabel'] ?? null);
        $block->setButtonUrl($data['buttonUrl'] ?? null);
        $block->setButtonTarget($data['buttonTarget'] ?? '_self');

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createImageTilesBlock(array $data): ImageTilesBlock
    {
        $block = new ImageTilesBlock();

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new ImageTilesBlockItem();
            $item->setPosition($position);
            $item->setPicture($this->createFile($itemData['picture'] ?? null, $itemData['pictureParameters'] ?? []));
            $item->setTitle($itemData['title'] ?? null);
            $item->setText($itemData['text'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createHighlightsBlock(array $data): HighlightsBlock
    {
        $block = new HighlightsBlock();
        $block->setHeadline($data['headline'] ?? null);
        $block->setLinkLabel($data['linkLabel'] ?? null);
        $block->setLinkUrl($data['linkUrl'] ?? null);

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new HighlightsBlockItem();
            $item->setPosition($position);
            $item->setPicture($this->createFile($itemData['picture'] ?? null, $itemData['pictureParameters'] ?? []));
            $item->setMeta($itemData['meta'] ?? null);
            $item->setTitle($itemData['title'] ?? null);
            $item->setText($itemData['text'] ?? null);
            $item->setButtonLabel($itemData['buttonLabel'] ?? null);
            $item->setButtonUrl($itemData['buttonUrl'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createIconListBlock(array $data): IconListBlock
    {
        $block = new IconListBlock();
        $block->setHeadline($data['headline'] ?? null);

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new IconListBlockItem();
            $item->setPosition($position);
            $item->setIcon($itemData['icon'] ?? null);
            $item->setTitle($itemData['title'] ?? null);
            $item->setText($itemData['text'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createTeamBlock(array $data): TeamBlock
    {
        $block = new TeamBlock();
        $block->setOverline($data['overline'] ?? null);
        $block->setHeadline($data['headline'] ?? null);

        $position = 0;
        foreach ($data['items'] ?? [] as $itemData) {
            $member = new TeamMember();
            $member->setPosition($position);
            $member->setFirstName($itemData['firstName'] ?? null);
            $member->setLastName($itemData['lastName'] ?? null);
            $member->setRole($itemData['role'] ?? null);
            $member->setEmail($itemData['email'] ?? null);
            $member->setPhone($itemData['phone'] ?? null);
            $member->setPicture($this->createFile($itemData['picture'] ?? null, $itemData['pictureParameters'] ?? []));
            $this->translate($member, $itemData);
            $this->manager->persist($member);

            $item = new TeamBlockItem();
            $item->setPosition($position++);
            $item->setTeamMember($member);
            $item->setTeamBlock($block);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createFaqBlock(array $data): FaqBlock
    {
        $block = new FaqBlock();
        $block->setHeadline($data['headline'] ?? null);

        foreach ($data['items'] ?? [] as $position => $itemData) {
            $item = new FaqBlockItem();
            $item->setPosition($position);
            $item->setQuestion($itemData['question'] ?? null);
            $item->setAnswer($itemData['answer'] ?? null);
            $this->translate($item, $itemData);
            $block->addItem($item);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createWidePictureBlock(array $data): WidePictureBlock
    {
        $block = new WidePictureBlock();
        $block->setPicture($this->createFile($data['picture'] ?? null, $data['pictureParameters'] ?? []));

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createFormBlock(array $data): FormBlock
    {
        $block = new FormBlock();
        $block->setOverline($data['overline'] ?? null);
        $block->setHeadline($data['headline'] ?? null);
        $block->setText($data['text'] ?? null);
        $block->setDisclaimerMessage($data['disclaimerMessage'] ?? null);

        foreach ($data['offices'] ?? [] as $position => $officeData) {
            $office = new FormBlockOffice();
            $office->setPosition($position);
            $office->setCity($officeData['city'] ?? null);
            $office->setAddress($officeData['address'] ?? null);
            $office->setPhone($officeData['phone'] ?? null);
            $office->setEmail($officeData['email'] ?? null);
            $this->translate($office, $officeData);
            $block->addOffice($office);
        }

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createSpacerBlock(array $data): SpacerBlock
    {
        $block = new SpacerBlock();
        $block->setDesktop($data['desktop'] ?? null);
        $block->setTablet($data['tablet'] ?? null);
        $block->setMobile($data['mobile'] ?? null);

        return $block;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function translate(object $entity, array $data): void
    {
        foreach ($data['translations'] ?? [] as $locale => $values) {
            foreach ($values as $property => $value) {
                $this->translationManager->setTranslation($entity, $property, $locale, $value);
            }
        }
    }

    /**
     * Create a media File entity from a file under fixtures/images/, or null if it does not exist yet.
     */
    private function createFile(?string $relativePath, array $parameters = []): ?FileInterface
    {
        if (null === $relativePath) {
            return null;
        }

        $path = $this->projectDir . '/fixtures/images/' . $relativePath;
        if (!is_file($path)) {
            return null;
        }

        $file = $this->fileFactory->createFromPath($path);
        $file->setParameters($parameters);
        $this->manager->persist($file);

        return $file;
    }
}
