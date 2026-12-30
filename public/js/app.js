/**
 * Abhiyan frontend helpers (plain browser JS — no bundler required).
 * Loaded with `defer` right before `public/js/alpine.min.js`.
 */
window.abCarousel = function (options = {}) {
    return {
        current: 0,
        pageCount: 1,
        canPrev: false,
        canNext: false,
        stepRatio: options.stepRatio || 0.85,

        init() {
            this.$nextTick(() => {
                this.recalc();
                window.addEventListener('resize', () => this.recalc(), { passive: true });
            });
        },

        track() {
            return this.$refs.track;
        },

        recalc() {
            const el = this.track();
            if (!el) return;
            const maxScroll = Math.max(0, el.scrollWidth - el.clientWidth);
            this.canPrev = el.scrollLeft > 4;
            this.canNext = el.scrollLeft < maxScroll - 4;
            const pages = maxScroll <= 4 ? 1 : Math.max(2, Math.ceil(el.scrollWidth / Math.max(1, el.clientWidth)));
            this.pageCount = Math.min(pages, 12);
            this.current = maxScroll <= 4 ? 0 : Math.min(this.pageCount - 1, Math.round((el.scrollLeft / maxScroll) * (this.pageCount - 1)));
        },

        prev() {
            const el = this.track();
            if (!el) return;
            el.scrollBy({ left: -Math.max(280, Math.round(el.clientWidth * this.stepRatio)), behavior: 'smooth' });
        },

        next() {
            const el = this.track();
            if (!el) return;
            el.scrollBy({ left: Math.max(280, Math.round(el.clientWidth * this.stepRatio)), behavior: 'smooth' });
        },

        goTo(index) {
            const el = this.track();
            if (!el) return;
            const maxScroll = Math.max(0, el.scrollWidth - el.clientWidth);
            if (this.pageCount <= 1 || maxScroll <= 0) return;
            const left = (index / (this.pageCount - 1)) * maxScroll;
            el.scrollTo({ left, behavior: 'smooth' });
        },
    };
};
