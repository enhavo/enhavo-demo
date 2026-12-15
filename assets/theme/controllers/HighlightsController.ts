import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ['image', 'card', 'button'];
    static values = { interval: { type: Number, default: 6000 } };

    declare readonly imageTargets: HTMLElement[];
    declare readonly cardTargets: HTMLElement[];
    declare readonly buttonTargets: HTMLButtonElement[];
    declare readonly intervalValue: number;

    private index: number = 0;
    private timer: number | null = null;
    private reducedMotion: boolean = false;

    connect() {
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.element.style.setProperty('--highlights-interval', this.intervalValue + 'ms');
        this.show(0);
    }

    disconnect() {
        this.stop();
    }

    select(event: Event) {
        const index = this.buttonTargets.indexOf(event.currentTarget as HTMLButtonElement);
        if (index >= 0) {
            this.show(index);
        }
    }

    private show(index: number) {
        this.index = index;
        this.imageTargets.forEach((image, i) => image.classList.toggle('is-active', i === index));
        this.cardTargets.forEach((card, i) => card.hidden = i !== index);
        this.buttonTargets.forEach((button, i) => {
            const active = i === index;
            button.classList.remove('is-active');
            button.setAttribute('aria-pressed', String(active));
            if (active) {
                void button.offsetWidth;
                button.classList.add('is-active');
            }
        });
        this.start();
    }

    private start() {
        this.stop();
        if (this.reducedMotion || this.buttonTargets.length < 2) {
            return;
        }
        this.timer = window.setTimeout(() => this.show((this.index + 1) % this.buttonTargets.length), this.intervalValue);
    }

    private stop() {
        if (this.timer !== null) {
            window.clearTimeout(this.timer);
            this.timer = null;
        }
    }
}
