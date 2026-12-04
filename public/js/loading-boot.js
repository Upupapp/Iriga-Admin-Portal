/*
 * Loading screen (x-ui.loading-screen), run in <head> before the page paints:
 * after the first page of a browser session, mark the page booted so it shows
 * only the thin bar along the top, not the full splash. A file rather than an
 * inline script: the pages carry no inline scripts.
 */
try {
    // A reload plays the full opening again (owner, 2026-12-05: "it will show
    // every refresh"); moving to another screen shows only the thin bar. The
    // sign-in page's opening plays on every load.
    var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
    var reloaded = nav ? nav.type === 'reload' : (performance.navigation && performance.navigation.type === 1);
    if (sessionStorage.getItem('irg_booted') && !reloaded) document.documentElement.classList.add('irg-booted');
} catch (e) { /* storage blocked: the splash shows, then lifts as usual */ }

// A cap: the splash never stays up longer than this, however slowly the page's
// scripts come. With the 4-second minimum in resources/js/app.js the splash
// shows for about 4 seconds (owner, 2026-12-05: "the loading screen should be
// 4 seconds").
//
// Both count from the page's first paint, which is the splash (the first thing
// on the page; the stylesheet blocks any paint before it), not from the click
// (owner, 2026-12-05: "the loading screen is too fast"). Counted from the click,
// a server that took 3 seconds to answer, or a stylesheet slow to arrive, left
// the splash up for a second or less. Without the Paint Timing API the cap
// counts from here.
(function () {
    var CAP_MS = 5000;
    function lift() {
        var el = document.getElementById('irg-splash');
        if (el && !el.classList.contains('is-shown')) el.classList.add('is-done');
    }
    var timer = setTimeout(lift, CAP_MS);
    try {
        new PerformanceObserver(function (list, observer) {
            var paint = list.getEntriesByName('first-contentful-paint')[0];
            if (!paint) return;
            observer.disconnect();
            clearTimeout(timer);
            timer = setTimeout(lift, Math.max(0, CAP_MS - (performance.now() - paint.startTime)));
        }).observe({ type: 'paint', buffered: true });
    } catch (e) { /* no Paint Timing: the cap counts from here */ }
})();
