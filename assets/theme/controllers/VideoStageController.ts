import { Controller } from "@hotwired/stimulus";
import { setPauseButton } from "../util/pauseButton";

export default class extends Controller<HTMLElement> {
    static targets = ['video', 'pause'];

    declare readonly videoTarget: HTMLVideoElement;
    declare readonly pauseTarget: HTMLButtonElement;

    connect() {
        this.videoTarget.muted = true;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.videoTarget.removeAttribute('autoplay');
            this.videoTarget.pause();
            setPauseButton(this.pauseTarget, true);
            return;
        }
        this.play();
    }

    togglePause() {
        if (this.videoTarget.paused) {
            this.play();
            return;
        }
        this.videoTarget.pause();
        setPauseButton(this.pauseTarget, true);
    }

    private play() {
        setPauseButton(this.pauseTarget, false);
        this.videoTarget.play().catch(() => setPauseButton(this.pauseTarget, this.videoTarget.paused));
    }
}
