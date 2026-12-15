document.addEventListener('DOMContentLoaded', () => {
    // 1. Elevation Drawings Library for Each Catalog Work
    const elevationDrawings = {
        pavilion: `
            <g stroke="#1C1B19" stroke-width="1" fill="none">
                <line x1="40" y1="30" x2="380" y2="30" stroke-dasharray="2,2" opacity="0.5"/>
                <line x1="40" y1="24" x2="40" y2="36"/>
                <line x1="380" y1="24" x2="380" y2="36"/>
                <text x="210" y="23" text-anchor="middle" font-family="Space Mono" font-size="8" fill="#1C1B19">4200 MM</text>
                <rect x="55" y="55" width="310" height="12" fill="#E6E1D6"/>
                <rect x="40" y="47" width="340" height="8"/>
                <line x1="85" y1="67" x2="85" y2="215" stroke-width="1.5"/>
                <line x1="335" y1="67" x2="335" y2="215" stroke-width="1.5"/>
                <line x1="175" y1="67" x2="175" y2="215"/>
                <line x1="245" y1="67" x2="245" y2="215"/>
                <rect x="95" y="78" width="70" height="125" opacity="0.7"/>
                <line x1="130" y1="78" x2="130" y2="203" opacity="0.5"/>
                <line x1="95" y1="120" x2="165" y2="120" opacity="0.5"/>
                <line x1="95" y1="162" x2="165" y2="162" opacity="0.5"/>
                <rect x="30" y="215" width="360" height="14" fill="#DCD6C8"/>
                <line x1="15" y1="229" x2="405" y2="229" stroke-width="1.5"/>
            </g>
        `,
        table: `
            <g stroke="#1C1B19" stroke-width="1" fill="none">
                <line x1="50" y1="65" x2="370" y2="65" stroke-dasharray="2,2" opacity="0.5"/>
                <text x="210" y="57" text-anchor="middle" font-family="Space Mono" font-size="8" fill="#1C1B19">2800 MM</text>
                <rect x="50" y="85" width="320" height="14" fill="#DCD6C8"/>
                <rect x="95" y="99" width="24" height="115"/>
                <rect x="301" y="99" width="24" height="115"/>
                <line x1="119" y1="145" x2="301" y2="145" stroke-width="2"/>
                <line x1="30" y1="214" x2="390" y2="214" stroke-width="1.5"/>
            </g>
        `,
        acoustic: `
            <g stroke="#1C1B19" stroke-width="1" fill="none">
                <rect x="45" y="45" width="330" height="175"/>
                <line x1="75" y1="45" x2="75" y2="220"/>
                <line x1="105" y1="45" x2="105" y2="220"/>
                <line x1="135" y1="45" x2="135" y2="220"/>
                <line x1="165" y1="45" x2="165" y2="220"/>
                <line x1="195" y1="45" x2="195" y2="220"/>
                <line x1="225" y1="45" x2="225" y2="220"/>
                <line x1="255" y1="45" x2="255" y2="220"/>
                <line x1="285" y1="45" x2="285" y2="220"/>
                <line x1="315" y1="45" x2="315" y2="220"/>
                <line x1="345" y1="45" x2="345" y2="220"/>
                <rect x="145" y="135" width="130" height="85" fill="#EBE6DC"/>
                <text x="210" y="182" text-anchor="middle" font-family="Space Mono" font-size="8" fill="#1C1B19">BAFFLE SECTION</text>
            </g>
        `,
        credenza: `
            <g stroke="#1C1B19" stroke-width="1" fill="none">
                <rect x="65" y="95" width="290" height="72" fill="#E6E1D6"/>
                <line x1="161" y1="95" x2="161" y2="167"/>
                <line x1="258" y1="95" x2="258" y2="167"/>
                <line x1="95" y1="167" x2="95" y2="215" stroke-width="2"/>
                <line x1="325" y1="167" x2="325" y2="215" stroke-width="2"/>
                <line x1="40" y1="215" x2="380" y2="215" stroke-width="1.5"/>
            </g>
        `
    };

    // 2. Project Row Selection & Inspector Update
    const rows = document.querySelectorAll('.catalog-row');
    const inspDims = document.getElementById('insp-dims');
    const inspNotes = document.getElementById('insp-notes');
    const activeBlueprint = document.getElementById('active-blueprint');
    const plateTitle = document.getElementById('plate-title');
    const plateCode = document.getElementById('plate-code');

    function selectProject(row) {
        rows.forEach(r => r.classList.remove('is-active'));
        row.classList.add('is-active');

        const { id, title, dims, notes, svg } = row.dataset;
        inspDims.textContent = dims;
        inspNotes.textContent = notes;
        plateTitle.textContent = `${title} — Elevation Study`;
        plateCode.textContent = `DWG-2025-${id}`;

        if (elevationDrawings[svg]) {
            activeBlueprint.innerHTML = elevationDrawings[svg];
        }
    }

    rows.forEach(row => {
        row.addEventListener('click', () => selectProject(row));
        row.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                selectProject(row);
            }
        });
    });

    // 3. Material Swatch Selector
    const swatches = document.querySelectorAll('.swatch-card');
    const matName = document.getElementById('mat-name');
    const matFinish = document.getElementById('mat-finish');
    const matGrain = document.getElementById('mat-grain');

    swatches.forEach(swatch => {
        swatch.addEventListener('click', () => {
            swatches.forEach(s => s.classList.remove('is-selected'));
            swatch.classList.add('is-selected');

            matName.textContent = swatch.dataset.name;
            matFinish.textContent = swatch.dataset.finish;
            matGrain.textContent = swatch.dataset.grain;
        });
    });

    // 4. Live Kyoto Studio Time
    const clockEl = document.getElementById('kyoto-clock');
    function updateKyotoClock() {
        if (!clockEl) return;
        const now = new Date();
        const formatter = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Tokyo',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        clockEl.textContent = `KYOTO JST ${formatter.format(now)}`;
    }
    updateKyotoClock();
    setInterval(updateKyotoClock, 1000);
});
