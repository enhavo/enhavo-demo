import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    private animations = new WeakMap<HTMLDetailsElement, Animation>();

    public toggle(event: Event)
    {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        event.preventDefault();

        const summary = event.currentTarget as HTMLElement;
        const item = summary.parentElement as HTMLDetailsElement;
        const closing = item.open && !item.classList.contains('is-closing');
        const start = item.offsetHeight;
        const border = item.offsetHeight - item.clientHeight;

        this.animations.get(item)?.cancel();

        if (closing) {
            item.classList.add('is-closing');
            this.animate(item, start, summary.offsetHeight + border, () => {
                item.open = false;
                item.classList.remove('is-closing');
            });
            return;
        }

        item.classList.remove('is-closing');
        item.open = true;
        this.animate(item, start, item.offsetHeight, () => {});
    }

    private animate(item: HTMLDetailsElement, from: number, to: number, done: () => void)
    {
        item.style.overflow = 'hidden';
        const animation = item.animate(
            { height: [`${from}px`, `${to}px`] },
            { duration: 380, easing: 'cubic-bezier(.65, 0, .35, 1)' },
        );
        this.animations.set(item, animation);

        animation.onfinish = () => {
            item.style.overflow = '';
            this.animations.delete(item);
            done();
        };
        animation.oncancel = () => {
            item.style.overflow = '';
        };
    }
}
