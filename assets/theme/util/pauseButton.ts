export function setPauseButton(button: HTMLButtonElement, paused: boolean): void {
    button.classList.toggle('is-paused', paused);
    button.setAttribute('aria-label', (paused ? button.dataset.labelPlay : button.dataset.labelPause) || '');
}
