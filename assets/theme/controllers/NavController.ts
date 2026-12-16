import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ['item', 'pill'];

    declare readonly itemTargets: HTMLElement[];
    declare readonly pillTarget: HTMLElement;

    private activeIndex: number = -1;

    connect() {
        this.activeIndex = this.findActiveIndex();
        this.itemTargets.forEach((item, index) => item.classList.toggle('is-active', index === this.activeIndex));
        this.pillTarget.classList.add('is-instant');
        this.reset();
        requestAnimationFrame(() => this.pillTarget.classList.remove('is-instant'));
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => this.measure());
        }
    }

    hover(event: Event) {
        const index = this.itemTargets.indexOf(event.currentTarget as HTMLElement);
        this.moveTo(index);
    }

    reset() {
        this.moveTo(this.activeIndex);
    }

    measure() {
        const current = this.itemTargets.findIndex((item) => item.classList.contains('is-hover'));
        this.moveTo(current >= 0 ? current : this.activeIndex);
    }

    private moveTo(index: number) {
        const item = this.itemTargets[index];
        this.itemTargets.forEach((element, i) => element.classList.toggle('is-hover', i === index));
        if (!item) {
            this.pillTarget.style.opacity = '0';
            return;
        }
        this.pillTarget.style.opacity = '1';
        this.pillTarget.style.left = item.offsetLeft + 'px';
        this.pillTarget.style.width = item.offsetWidth + 'px';
    }

    private findActiveIndex(): number {
        const marked = this.itemTargets.findIndex((item) => item.classList.contains('is-active'));
        if (marked >= 0) {
            return marked;
        }
        const path = window.location.pathname.replace(/\/$/, '');
        const home = '/' + document.documentElement.lang;
        let best = -1;
        let bestLength = -1;
        this.itemTargets.forEach((item, index) => {
            const link = item.querySelector('a');
            const href = link ? link.getAttribute('href') || '' : '';
            if (!link || href === '' || href.startsWith('#')) {
                return;
            }
            const linkPath = new URL(link.href, window.location.href).pathname.replace(/\/$/, '');
            const matches = linkPath === path || (linkPath !== '' && linkPath !== home && path.startsWith(linkPath + '/'));
            if (matches && linkPath.length > bestLength) {
                best = index;
                bestLength = linkPath.length;
            }
        });
        return best;
    }
}
