/*
 * Loading screen (x-ui.loading-screen), run in <head> before the page paints:
 * after the first page of a browser session, mark the page booted so it shows
 * only the thin bar along the top, not the full splash. A file rather than an
 * inline script: the pages carry no inline scripts.
 */
try {
    if (sessionStorage.getItem('cst_booted')) document.documentElement.classList.add('cst-booted');
    // The sign-in page's opening splash plays once per browser session.
    if (sessionStorage.getItem('cst_intro')) document.documentElement.classList.add('cst-intro-seen');
} catch (e) { /* storage blocked: the splash shows, then lifts as usual */ }

// A cap: the splash never stays up longer than this, however slowly the page's
// scripts arrive. With the 3-second minimum in resources/js/app.js the splash
// shows for 3 to 4 seconds (owner, 2026-12-03: "make loading screen 3-4 seconds").
setTimeout(function () {
    var el = document.getElementById('cst-splash');
    if (el && !el.classList.contains('is-shown')) el.classList.add('is-done');
}, 4000);
