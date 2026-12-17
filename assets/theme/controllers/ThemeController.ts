import { Controller } from "@hotwired/stimulus";

const STORAGE_KEY = 'acme-theme';

export default class extends Controller {
    static targets = ['label'];

    declare readonly labelTargets: HTMLElement[];

    connect() {
        this.render();
        document.addEventListener('acme:theme-change', this.render);
    }

    disconnect() {
        document.removeEventListener('acme:theme-change', this.render);
    }

    toggle() {
        const night = !this.isNight();
        if (night) {
            document.documentElement.setAttribute('data-theme', 'night');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        try {
            localStorage.setItem(STORAGE_KEY, night ? 'night' : 'day');
        } catch (e) {
        }
        document.dispatchEvent(new CustomEvent('acme:theme-change'));
    }

    private isNight(): boolean {
        return document.documentElement.getAttribute('data-theme') === 'night';
    }

    private render = () => {
        const night = this.isNight();
        this.element.setAttribute('aria-pressed', String(night));
        this.labelTargets.forEach((label) => {
            label.textContent = (night ? label.dataset.day : label.dataset.night) || '';
        });
    }
}
