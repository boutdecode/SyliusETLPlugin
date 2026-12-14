const DEBOUNCE_MS = 300;

// Shows, under a cron expression input, what the server makes of it in plain words.
export default function mountCronPreview(input) {
    const preview = document.createElement('div');
    preview.className = 'ui pointing basic label';
    preview.setAttribute('aria-live', 'polite');
    preview.hidden = true;
    input.after(preview);

    let timer = null;

    const show = (text) => {
        preview.textContent = text ?? '';
        preview.hidden = !text;
    };

    const refresh = async () => {
        const expression = input.value.trim();

        if (!expression) {
            show(null);

            return;
        }

        const query = new URLSearchParams({ expression });
        let description = null;

        try {
            const response = await fetch(`${input.dataset.url}?${query}`, { headers: { Accept: 'application/json' } });
            if (response.ok) {
                ({ description } = await response.json());
            }
        } catch {
            // The preview is only a help: the field stays usable without it
        }

        // A slower, older answer must not replace the one for the current value
        if (input.value.trim() === expression) {
            show(description);
        }
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(refresh, DEBOUNCE_MS);
    });

    refresh();
}
