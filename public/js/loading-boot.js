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
// scripts arrive. With the 4-second minimum in resources/js/app.js the splash
// shows for about 4 seconds (owner, 2026-12-05: "the loading screen should be
// 4 seconds").
setTimeout(function () {
    var el = document.getElementById('irg-splash');
    if (el && !el.classList.contains('is-shown')) el.classList.add('is-done');
}, 5000);
