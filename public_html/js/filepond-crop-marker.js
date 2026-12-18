/**
 * FilePond crop marker.
 *
 * The crop is applied on the server, so the preview keeps showing the original
 * file. This script marks every entry that carries a crop state with a ring and
 * a badge, so the admin can see which uploads will be cropped.
 *
 * The entry list lives in the shadow root of an inner <file-pond-entry-list>,
 * and only its exported part names are reachable with ::part(); a custom part
 * name would not style. The marker therefore toggles a data attribute on the
 * entry element and injects a <style> into the shadow root that contains it.
 */
(function () {
    'use strict';

    var MARKER_ATTR = 'data-filepond-cropped';
    var LABEL_ATTR = 'data-filepond-crop-label';
    var STYLE_ATTR = 'data-filepond-crop-marker';
    var bound = new WeakSet();

    var label = (document.documentElement.getAttribute('data-filepond-crop-label')) || 'Cropped';

    var css =
        '[part~="entry-list-item"][' + MARKER_ATTR + ']{position:relative;box-shadow:inset 0 0 0 3px var(--filepond-crop-marker-color,#d97706);}' +
        '[part~="entry-list-item"][' + MARKER_ATTR + ']::after{content:attr(' + LABEL_ATTR + ');position:absolute;left:6px;bottom:6px;z-index:2;pointer-events:none;background:var(--filepond-crop-marker-color,#d97706);color:#fff;font:600 11px/1.2 system-ui,-apple-system,"Segoe UI",sans-serif;padding:3px 7px;border-radius:4px;}';

    function hasPart(el, name) {
        return (el.getAttribute('part') || '').split(' ').indexOf(name) !== -1;
    }

    // Collect every entry element below `root`, crossing shadow boundaries.
    function collectEntries(root, out) {
        out = out || [];
        root.querySelectorAll('*').forEach(function (el) {
            if (hasPart(el, 'entry-list-item')) {
                out.push(el);
            }
            if (el.shadowRoot) {
                collectEntries(el.shadowRoot, out);
            }
        });
        return out;
    }

    function ensureStyle(root) {
        if (root.querySelector('style[' + STYLE_ATTR + ']')) {
            return;
        }
        var style = document.createElement('style');
        style.setAttribute(STYLE_ATTR, '');
        style.textContent = css;
        root.appendChild(style);
    }

    function sync(filePond) {
        var items = collectEntries(filePond.shadowRoot || filePond);
        if (items.length === 0) {
            return;
        }
        ensureStyle(items[0].getRootNode());

        var entries = filePond.currentEntries || [];
        var byId = {};
        items.forEach(function (el) {
            if (el.id) {
                byId[el.id] = el;
            }
        });

        entries.forEach(function (entry) {
            var el = byId[entry.id];
            if (!el) {
                return;
            }
            if (entry.state && entry.state.crop) {
                el.setAttribute(MARKER_ATTR, '');
                el.setAttribute(LABEL_ATTR, label);
            } else {
                el.removeAttribute(MARKER_ATTR);
            }
        });
    }

    function scheduleSync(filePond) {
        // Let the entry list re-render before reading the DOM.
        window.requestAnimationFrame(function () {
            sync(filePond);
        });
    }

    function attach(filePond) {
        if (bound.has(filePond)) {
            return;
        }
        bound.add(filePond);
        filePond.addEventListener('entrieschange', function () {
            scheduleSync(filePond);
        });
        scheduleSync(filePond);
    }

    function init(root) {
        if (root.matches && root.matches('file-pond')) {
            attach(root);
        }
        if (root.querySelectorAll) {
            root.querySelectorAll('file-pond').forEach(attach);
        }
    }

    function observe() {
        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) {
                        return;
                    }
                    init(node);
                });
            });
        });
        observer.observe(document.documentElement, { childList: true, subtree: true });
    }

    function start() {
        init(document);
        observe();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
}());
