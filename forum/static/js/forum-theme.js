/**
 * Forum module – automatic dark/light theme detection.
 * Walks up the DOM from the script tag to find the first
 * element with an actual (non-transparent) background color.
 * Sets [data-forum-dark] on <html> when the nearest container
 * is dark. Falls back to document.body if nothing is found.
 * No layout changes required – works with any Ilch theme.
 */
(function () {
    function parseBg(el) {
        var raw = getComputedStyle(el).backgroundColor.match(/[\d.]+/g);
        if (!raw || raw.length < 3) return null;
        var alpha = raw.length >= 4 ? parseFloat(raw[3]) : 1;
        if (alpha === 0) return null; // transparent – skip
        return raw;
    }

    // Walk up from the script tag to find the first opaque container
    var start = (document.currentScript && document.currentScript.parentElement)
                || document.body;
    var el = start;
    var rgba = null;
    while (el && el !== document.documentElement) {
        rgba = parseBg(el);
        if (rgba) break;
        el = el.parentElement;
    }

    // Nothing opaque found – treat as light (browser default white)
    if (!rgba) return;

    var luminance = (0.299 * rgba[0] + 0.587 * rgba[1] + 0.114 * rgba[2]) / 255;
    if (luminance < 0.5) {
        document.documentElement.setAttribute('data-forum-dark', '');
    } else {
        document.documentElement.removeAttribute('data-forum-dark');
    }
}());
