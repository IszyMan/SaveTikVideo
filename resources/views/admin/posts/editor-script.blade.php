<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
(() => {
    const form = document.getElementById('post-editor-form');

    if (!form) {
        return;
    }

    const container = form.querySelector('#post-blocks');
    const error = form.querySelector('#editor-error');

    const editors = new Map();

    const showError = (message) => {
        error.textContent = message;
        error.hidden = false;
    };

    if (typeof Quill === 'undefined') {
        showError(
            'The editor could not load. Refresh the page before saving.'
        );

        form.addEventListener('submit', (event) => {
            event.preventDefault();
        });

        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Refresh block field names
    |--------------------------------------------------------------------------
    */

    const reindex = () => {
        [...container.children].forEach((block, index) => {
            block.querySelectorAll('[data-field]').forEach((field) => {
                field.name =
                    `blocks[${index}][${field.dataset.field}]`;
            });
        });
    };

    /*
    |--------------------------------------------------------------------------
    | Read a YouTube URL or iframe
    |--------------------------------------------------------------------------
    */

    function youtubeUrl(value) {
        let source = value.trim();

        if (source.startsWith('<')) {
            source = new DOMParser()
                .parseFromString(source, 'text/html')
                .querySelector('iframe')
                ?.getAttribute('src') || '';
        }

        try {
            const url = new URL(source);

            if (url.protocol !== 'https:') {
                return null;
            }

            const host = url.hostname.toLowerCase();

            let id;

            if (host === 'youtu.be') {
                id = url.pathname.split('/')[1];
            } else if (
                [
                    'youtube.com',
                    'www.youtube.com',
                    'm.youtube.com',
                    'youtube-nocookie.com',
                    'www.youtube-nocookie.com'
                ].includes(host)
            ) {
                id = url.searchParams.get('v') ||
                    url.pathname.match(
                        /^\/(?:embed|shorts|live)\/([^/]+)/
                    )?.[1];
            }

            if (!/^[A-Za-z0-9_-]{11}$/.test(id || '')) {
                return null;
            }

            return `https://www.youtube-nocookie.com/embed/${id}`;
        } catch {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Build a YouTube iframe
    |--------------------------------------------------------------------------
    */

    function embedFrame(src) {
        const iframe = document.createElement('iframe');

        iframe.src = src;
        iframe.title = 'YouTube video';
        iframe.loading = 'lazy';

        iframe.setAttribute('allowfullscreen', '');

        iframe.setAttribute(
            'allow',
            'encrypted-media; fullscreen; picture-in-picture'
        );

        iframe.setAttribute(
            'sandbox',
            'allow-scripts allow-same-origin allow-presentation'
        );

        return iframe;
    }

    /*
    |--------------------------------------------------------------------------
    | Preview a YouTube block
    |--------------------------------------------------------------------------
    */

    function previewYoutube(block) {
        const input = block.querySelector('[data-youtube]');

        if (!input) {
            return;
        }

        const preview = block.querySelector('[data-embed-preview]');
        const url = youtubeUrl(input.value);

        preview.replaceChildren();
        preview.hidden = !url;

        if (url) {
            preview.append(embedFrame(url));
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize Quill
    |--------------------------------------------------------------------------
    */

    function initialize(block) {
        const target = block.querySelector('.st-quill');

        if (target) {
            const input = block.querySelector('[data-body]');

            const quill = new Quill(target, {
                theme: 'snow',

                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline'],
                        [
                            { list: 'ordered' },
                            { list: 'bullet' }
                        ],
                        ['blockquote'],
                        ['link', 'image'],
                        ['clean']
                    ]
                }
            });

            if (input.value.trim()) {
                quill.clipboard.dangerouslyPasteHTML(
                    input.value
                );
            }

            quill.on('text-change', () => {
                input.value = quill.getSemanticHTML();
            });

            editors.set(block, quill);
        }

        previewYoutube(block);
    }

    container.querySelectorAll('[data-block]').forEach(
        initialize
    );

    /*
    |--------------------------------------------------------------------------
    | Add blocks
    |--------------------------------------------------------------------------
    */

    form.querySelectorAll('[data-add]').forEach((button) => {
        button.addEventListener('click', () => {
            const template = document.getElementById(
                `post-template-${button.dataset.add}`
            );

            const block = template
                .content
                .firstElementChild
                .cloneNode(true);

            container.append(block);

            initialize(block);
            reindex();
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Delete and reorder blocks
    |--------------------------------------------------------------------------
    */

    container.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action]');

        if (!button) {
            return;
        }

        const block = button.closest('[data-block]');
        const action = button.dataset.action;

        if (action === 'delete') {
            editors.delete(block);
            block.remove();
        } else if (
            action === 'up' &&
            block.previousElementSibling
        ) {
            container.insertBefore(
                block,
                block.previousElementSibling
            );
        } else if (
            action === 'down' &&
            block.nextElementSibling
        ) {
            container.insertBefore(
                block.nextElementSibling,
                block
            );
        }

        reindex();
    });

    /*
    |--------------------------------------------------------------------------
    | Refresh YouTube preview while typing
    |--------------------------------------------------------------------------
    */

    let previewTimer;

    container.addEventListener('input', (event) => {
        if (!event.target.matches('[data-youtube]')) {
            return;
        }

        clearTimeout(previewTimer);

        previewTimer = setTimeout(() => {
            previewYoutube(
                event.target.closest('[data-block]')
            );
        }, 400);
    });

    /*
    |--------------------------------------------------------------------------
    | Featured and block image previews
    |--------------------------------------------------------------------------
    */

    form.addEventListener('change', (event) => {
        if (!event.target.matches('[data-image-input]')) {
            return;
        }

        const input = event.target;

        const wrapper = input.closest('[data-block]') ||
            input.closest('.st-section-body');

        const preview = wrapper.querySelector(
            '[data-image-preview]'
        );

        const file = input.files[0];

        if (!file) {
            preview.hidden = !preview.dataset.original;

            if (preview.dataset.original) {
                preview.src = preview.dataset.original;
            } else {
                preview.removeAttribute('src');
            }

            return;
        }

        const url = URL.createObjectURL(file);

        preview.onload = preview.onerror = () => {
            URL.revokeObjectURL(url);
        };

        preview.src = url;
        preview.hidden = false;
    });

    /*
    |--------------------------------------------------------------------------
    | Save editor content before submitting
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', (event) => {
        error.hidden = true;

        if (!container.children.length) {
            event.preventDefault();

            showError(
                'Add at least one content block.'
            );

            return;
        }

        editors.forEach((quill, block) => {
            block.querySelector('[data-body]').value =
                quill.getSemanticHTML();
        });

        const embeds = [];

        for (
            const input of container.querySelectorAll(
                '[data-youtube]'
            )
        ) {
            const url = youtubeUrl(input.value);

            if (!url) {
                event.preventDefault();

                showError(
                    'Enter a valid HTTPS YouTube URL or iframe ' +
                    'for every YouTube block.'
                );

                input.focus();

                return;
            }

            embeds.push([
                input,
                embedFrame(url).outerHTML
            ]);
        }

        // Your public Blade renders YouTube content as HTML.
        embeds.forEach(([input, html]) => {
            input.value = html;
        });

        reindex();
    });

    reindex();
})();
</script>