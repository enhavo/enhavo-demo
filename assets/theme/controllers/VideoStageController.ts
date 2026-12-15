import { Controller } from "@hotwired/stimulus";

export default class extends Controller<HTMLVideoElement> {
    connect() {
        const video = this.element;
        video.muted = true;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            video.removeAttribute('autoplay');
            video.pause();
            return;
        }
        const playing = video.play();
        if (playing && playing.catch) {
            playing.catch(() => {});
        }
    }
}
