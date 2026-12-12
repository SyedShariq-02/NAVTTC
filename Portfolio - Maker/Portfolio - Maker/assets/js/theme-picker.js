// Theme Picker — Color wheel ↔ hex sync + presets + live preview
document.addEventListener('DOMContentLoaded', () => {
    const pw = document.getElementById('primaryWheel');
    const ph = document.getElementById('primaryHex');
    const sw = document.getElementById('secondaryWheel');
    const sh = document.getElementById('secondaryHex');

    function updatePreview() {
        const p = ph.value;
        const s = sh.value;
        // Navbar
        const brand = document.getElementById('prevBrand');
        const active = document.getElementById('prevActive');
        if (brand) brand.style.color = p;
        if (active) active.style.color = p;
        // Buttons
        const btnFill = document.getElementById('prevBtnFill');
        const btnOutline = document.getElementById('prevBtnOutline');
        if (btnFill) { btnFill.style.background = p; }
        if (btnOutline) { btnOutline.style.borderColor = p; btnOutline.style.color = p; }
        // Card
        const icon = document.getElementById('prevIcon');
        if (icon) { icon.style.background = p + '20'; icon.style.color = p; }
        const bar = document.querySelector('#prevCard div[style*="height:3px"]');
        if (bar) bar.style.background = p;
        // Rings
        const ring1 = document.getElementById('prevRing');
        const ring2 = document.getElementById('prevRing2');
        if (ring1) ring1.setAttribute('stroke', p);
        if (ring2) ring2.setAttribute('stroke', s);
    }

    // Sync wheel → hex
    pw.addEventListener('input', () => { ph.value = pw.value; updatePreview(); });
    sw.addEventListener('input', () => { sh.value = sw.value; updatePreview(); });

    // Sync hex → wheel
    ph.addEventListener('input', () => {
        if (/^#[0-9A-Fa-f]{6}$/.test(ph.value)) { pw.value = ph.value; updatePreview(); }
    });
    sh.addEventListener('input', () => {
        if (/^#[0-9A-Fa-f]{6}$/.test(sh.value)) { sw.value = sh.value; updatePreview(); }
    });

    // Preset buttons
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const p = btn.dataset.p;
            const s = btn.dataset.s;
            pw.value = p; ph.value = p;
            sw.value = s; sh.value = s;
            updatePreview();
        });
    });
});
