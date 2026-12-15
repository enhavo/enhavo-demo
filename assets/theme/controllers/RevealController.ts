import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    private observer: IntersectionObserver;

    public connect()
    {
        this.observer = new IntersectionObserver((entries) => {
            const visible = entries
                .filter(entry => entry.isIntersecting)
                .sort((a, b) => (a.boundingClientRect.top - b.boundingClientRect.top) || (a.boundingClientRect.left - b.boundingClientRect.left));

            visible.forEach((entry, index) => {
                const target = entry.target as HTMLElement;
                target.style.setProperty('--reveal-delay', `${Math.min(index, 6) * .15}s`);
                target.classList.add('reveal--visible');
                this.observer.unobserve(target);
            });
        }, { rootMargin: '0px 0px -10% 0px' });

        for (const block of this.collectBlocks(this.element)) {
            if (this.isRevealable(block) && block.getBoundingClientRect().top >= window.innerHeight) {
                block.classList.add('reveal');
                this.observer.observe(block);
            }
        }
    }

    public disconnect()
    {
        this.observer?.disconnect();
    }

    private isRevealable(block: HTMLElement): boolean
    {
        return !block.hidden && block.childElementCount > 0 && !('revealSkip' in block.dataset);
    }

    private collectBlocks(container: Element): HTMLElement[]
    {
        const blocks: HTMLElement[] = [];
        for (const block of Array.from(container.children) as HTMLElement[]) {
            if (block.matches('[data-reveal-children]')) {
                blocks.push(...this.collectBlocks(block));
                continue;
            }
            blocks.push(block);
        }
        return blocks;
    }
}
