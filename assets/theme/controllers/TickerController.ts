import { Controller } from "@hotwired/stimulus";
import { setPauseButton } from "../util/pauseButton";

export default class extends Controller<HTMLElement> {
    static targets = ['pause'];

    declare readonly pauseTarget: HTMLButtonElement;

    togglePause() {
        const paused = this.element.classList.toggle('is-paused');
        setPauseButton(this.pauseTarget, paused);
    }
}
