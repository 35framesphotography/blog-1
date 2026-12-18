/* ============================================================
   PAGE IMAGES — 35 Frames Photography
   DB-backed image overrides for service & location pages.
   ============================================================ */

(function () {
    const pageId = document.documentElement.dataset.piPage;
    if (!pageId) return;

    fetch('/api/page_images.php?action=list&page=' + encodeURIComponent(pageId))
        .then(r => r.json())
        .then(overrides => {
            document.querySelectorAll('img[data-pi-id]').forEach(img => {
                const src = overrides[img.dataset.piId];
                if (src) img.src = src.startsWith('/') ? src : '/' + src;
            });
        })
        .catch(() => {});
})();
