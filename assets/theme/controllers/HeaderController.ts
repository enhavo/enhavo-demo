import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ['dropdown', 'menu', 'burger'];

    declare readonly dropdownTargets: HTMLElement[];
    declare readonly menuTarget: HTMLElement;
    declare readonly burgerTarget: HTMLButtonElement;
    declare readonly hasMenuTarget: boolean;

    toggle(event: Event) {
        const dropdown = (event.currentTarget as HTMLElement).closest('[data-header-target="dropdown"]') as HTMLElement;
        const open = !this.isOpen(dropdown);
        this.dropdownTargets.forEach((element) => this.setDropdown(element, element === dropdown && open));
    }

    private menuOpen = false;
    private menuAnimations: Animation[] = [];

    toggleMenu() {
        const open = !this.menuOpen;
        this.menuOpen = open;
        this.burgerTarget.setAttribute('aria-expanded', String(open));
        this.element.classList.toggle('is-menu-open', open);

        this.menuAnimations.forEach((animation) => animation.cancel());
        this.menuAnimations = [];

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (open) {
            this.menuTarget.hidden = false;
            if (reduced) {
                return;
            }
            this.menuAnimations.push(this.menuTarget.animate([
                { opacity: 0, transform: 'translateY(-12px)', clipPath: 'inset(0 0 100% 0 round 24px)' },
                { opacity: 1, transform: 'none', clipPath: 'inset(0 0 0 0 round 24px)' },
            ], { duration: 460, easing: 'cubic-bezier(.65, 0, .35, 1)' }));
            const items = this.menuTarget.querySelectorAll('.mobile-menu__link, .mobile-menu__chips, .mobile-menu__mode');
            items.forEach((item, index) => {
                this.menuAnimations.push(item.animate([
                    { opacity: 0, transform: 'translateY(10px)' },
                    { opacity: 1, transform: 'none' },
                ], { duration: 420, delay: 140 + index * 50, easing: 'cubic-bezier(.22, 1, .36, 1)', fill: 'backwards' }));
            });
            return;
        }

        if (reduced) {
            this.menuTarget.hidden = true;
            return;
        }
        const animation = this.menuTarget.animate([
            { opacity: 1, transform: 'none', clipPath: 'inset(0 0 0 0 round 24px)' },
            { opacity: 0, transform: 'translateY(-8px)', clipPath: 'inset(0 0 100% 0 round 24px)' },
        ], { duration: 300, easing: 'cubic-bezier(.65, 0, .35, 1)', fill: 'forwards' });
        this.menuAnimations.push(animation);
        animation.onfinish = () => {
            this.menuTarget.hidden = true;
            animation.cancel();
        };
    }

    closeAll() {
        this.dropdownTargets.forEach((element) => this.setDropdown(element, false));
        if (this.hasMenuTarget && this.menuOpen) {
            this.toggleMenu();
            this.burgerTarget.focus();
        }
    }

    closeOutside(event: Event) {
        const target = event.target as Node;
        this.dropdownTargets.forEach((element) => {
            if (!element.contains(target)) {
                this.setDropdown(element, false);
            }
        });
    }

    private isOpen(dropdown: HTMLElement): boolean {
        return dropdown.querySelector('button')?.getAttribute('aria-expanded') === 'true';
    }

    private setDropdown(dropdown: HTMLElement, open: boolean) {
        dropdown.querySelector('button')?.setAttribute('aria-expanded', String(open));
        const menu = dropdown.querySelector('.site-header__menu') as HTMLElement | null;
        if (menu) {
            menu.hidden = !open;
        }
    }
}
