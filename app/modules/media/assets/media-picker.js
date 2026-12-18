(() => {
    'use strict';

    const buildChip = (root, id, name, preview) => {
        const chip = document.createElement('span');
        chip.className = 'media-picker-chip';
        chip.dataset.mediaId = id;

        if (preview !== '') {
            const thumbnail = document.createElement('img');
            thumbnail.src = preview;
            thumbnail.alt = name;
            thumbnail.className = 'media-picker-chip-thumb';
            chip.append(thumbnail);
        } else {
            const icon = document.createElement('i');
            icon.className = 'bi bi-file-earmark media-picker-chip-icon';
            chip.append(icon);
        }

        const label = document.createElement('span');
        label.className = 'media-picker-chip-name';
        label.textContent = name;
        chip.append(label);

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'media-picker-chip-remove';
        remove.dataset.mediaId = id;
        remove.setAttribute('aria-label', root.dataset.labelRemove);

        const removeIcon = document.createElement('i');
        removeIcon.className = 'bi bi-x-lg';
        remove.append(removeIcon);

        chip.append(remove);

        return chip;
    };

    const markItem = (root, id, selected) => {
        const item = root.querySelector('.media-picker-item[data-media-id="' + id + '"]');

        if (item === null) {
            return;
        }

        item.classList.toggle('selected', selected);
        item.setAttribute('aria-pressed', selected ? 'true' : 'false');

        const state = item.querySelector('.media-picker-item-state');

        if (state !== null) {
            state.textContent = selected ? item.dataset.labelSelected : item.dataset.labelSelect;
        }
    };

    const addItem = (root, id, name, preview) => {
        const chips = root.querySelector('.media-picker-chips');
        chips.append(buildChip(root, id, name, preview));

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = root.dataset.inputName;
        input.value = id;
        chips.append(input);
    };

    const ensureEmptyMarker = (root) => {
        const chips = root.querySelector('.media-picker-chips');

        chips.querySelectorAll('input[type="hidden"][value=""]').forEach((input) => input.remove());

        const input = document.createElement('input');
        input.type = 'hidden';
        input.value = '';
        input.name = root.dataset.inputName;
        chips.append(input);
    };

    const removeItem = (root, id) => {
        const chips = root.querySelector('.media-picker-chips');

        chips
            .querySelectorAll('.media-picker-chip[data-media-id="' + id + '"]')
            .forEach((chip) => chip.remove());

        chips
            .querySelectorAll('input[type="hidden"][value="' + id + '"]')
            .forEach((input) => input.remove());

        markItem(root, id, false);

        if (chips.querySelector('.media-picker-chip') === null) {
            ensureEmptyMarker(root);
        }
    };

    const clearSelection = (root) => {
        const chips = root.querySelector('.media-picker-chips');

        chips.querySelectorAll('.media-picker-chip').forEach((chip) => chip.remove());
        chips.querySelectorAll('input[type="hidden"]').forEach((input) => input.remove());

        root.querySelectorAll('.media-picker-item.selected').forEach((item) => markItem(root, item.dataset.mediaId, false));
    };

    const loadLibrary = async (root) => {
        const library = root.querySelector('.media-picker-library');

        if (library.dataset.loaded === '1') {
            return;
        }

        library.dataset.loaded = '1';

        try {
            const response = await fetch(root.dataset.pickUrl);

            if (!response.ok) {
                library.dataset.loaded = '';
                return;
            }

            library.innerHTML = await response.text();

            root.querySelectorAll('.media-picker-chip').forEach((chip) => markItem(root, chip.dataset.mediaId, true));
        } catch (error) {
            library.dataset.loaded = '';
        }
    };

    const initPicker = (root) => {
        root.querySelector('.modal').addEventListener('shown.bs.modal', () => {
            void loadLibrary(root);
        });

        root.querySelector('.media-picker-chips').addEventListener('click', (event) => {
            const remove = event.target.closest('.media-picker-chip-remove');

            if (remove === null) {
                return;
            }

            const chip = remove.closest('.media-picker-chip');

            if (chip !== null) {
                removeItem(root, chip.dataset.mediaId);
            }
        });

        const library = root.querySelector('.media-picker-library');

        library.addEventListener('click', (event) => {
            const item = event.target.closest('.media-picker-item');

            if (item === null) {
                return;
            }

            const id = item.dataset.mediaId;

            if (root.querySelector('.media-picker-chip[data-media-id="' + id + '"]') !== null) {
                return;
            }

            if (root.dataset.multiple !== '1') {
                clearSelection(root);
            }

            addItem(root, id, item.dataset.mediaName, item.dataset.mediaPreview);
            markItem(root, id, true);
        });

        library.addEventListener('input', (event) => {
            const target = event.target;

            if (!target.matches('.media-picker-filter')) {
                return;
            }

            const query = target.value.trim().toLowerCase();

            library.querySelectorAll('.media-picker-item').forEach((item) => {
                const match = query === '' || item.dataset.mediaName.toLowerCase().includes(query);
                item.classList.toggle('d-none', !match);
            });
        });
    };

    const initAll = () => {
        document.querySelectorAll('.media-picker').forEach(initPicker);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();