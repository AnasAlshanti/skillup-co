<script>
    // Renders a .cert element to a PNG data URL at print resolution.
    //
    // The card is normally CSS-scaled to fit the viewport; html-to-image would
    // capture that scaled state, so the transform is lifted for the shot and
    // restored afterwards. Fonts are awaited because a capture taken before
    // they load falls back to system faces and the layout shifts.
    async function certToPng(el, pixelRatio) {
        if (document.fonts && document.fonts.ready) {
            await document.fonts.ready;
        }

        const previousTransform = el.style.transform;
        el.style.transform = 'none';

        try {
            return await htmlToImage.toPng(el, {
                pixelRatio: pixelRatio || 2,
                backgroundColor: '#fdfdfb',
                width: 1123,
                height: 794,
                cacheBust: true,
            });
        } finally {
            el.style.transform = previousTransform;
        }
    }
</script>
