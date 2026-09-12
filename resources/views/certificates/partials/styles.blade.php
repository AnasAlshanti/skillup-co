<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        background: #e9ebee;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 24px 12px;
    }

    /* A4 landscape @96dpi = 1123 x 794 */
    .stage { width: 1123px; max-width: 100%; }
    .cert {
        position: relative;
        width: 1123px;
        height: 794px;
        background: #fdfdfb;
        font-family: Poppins, sans-serif;
        color: #0e2a4a;
        overflow: hidden;
        transform-origin: top center;
        box-shadow: 0 10px 40px rgba(14, 42, 74, .18);
        /* The card layout is LTR by design (English column left, Arabic right).
           Pinned here so an RTL host page — the export screen — cannot flip it. */
        direction: ltr;
    }
    .corner { position: absolute; pointer-events: none; }

    .btns { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
    .btns button, .btns a {
        background: #0e2a4a; color: #fff; border: 0; padding: 11px 26px;
        border-radius: 8px; font-family: Cairo, sans-serif; font-size: 15px;
        cursor: pointer; text-decoration: none; direction: rtl;
    }
    .btns .gold { background: #b08d3e; }
    .btns button:disabled { opacity: .6; cursor: wait; }

    @media print {
        body { background: #fff; padding: 0; display: block; }
        .no-print { display: none !important; }
        .cert { box-shadow: none; transform: none !important; }
        .stage { width: auto; }
        @page { size: A4 landscape; margin: 0; }
    }
</style>
