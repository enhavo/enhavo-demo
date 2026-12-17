import { Controller } from "@hotwired/stimulus";

export default class extends Controller<HTMLButtonElement> {
    static values = { duration: { type: Number, default: 3000 } };

    declare readonly durationValue: number;

    private area: HTMLElement | null = null;
    private timer: number | null = null;

    connect() {
        this.area = this.element.parentElement;
        this.area?.addEventListener('click', this.show);
    }

    disconnect() {
        this.area?.removeEventListener('click', this.show);
        this.clear();
        this.element.classList.remove('is-visible');
    }

    private show = () => {
        this.clear();
        this.element.classList.add('is-visible');
        this.timer = window.setTimeout(() => this.element.classList.remove('is-visible'), this.durationValue);
    }

    private clear() {
        if (this.timer !== null) {
            window.clearTimeout(this.timer);
            this.timer = null;
        }
    }
}
