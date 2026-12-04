// The portal is drawn at 80% on screens 1024px and wider: `html { zoom }` in
// resources/css/app.css (owner, 2026-12-05: "resize the whole system ... it
// was at 80%"). Under CSS zoom the browser answers getBoundingClientRect(),
// pointer clientX/clientY and innerWidth/innerHeight in SCREEN pixels, while
// every CSS length (style.top, a translate, a gap, offsetHeight) is in the
// page's own pixels. Divide screen pixels by pageZoom() before using them as
// CSS lengths. 1 on small screens, in print and while a PDF is captured.
export function pageZoom() {
    const html = document.documentElement;
    const zoom = html.currentCSSZoom ?? parseFloat(getComputedStyle(html).zoom);
    return zoom > 0 ? zoom : 1;
}
