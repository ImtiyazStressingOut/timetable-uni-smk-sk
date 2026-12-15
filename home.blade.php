<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $studio['name'] }} — Architectural Millwork & Spatial Objects</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Connects CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <!-- Subtle Paper Noise Filter -->
    <svg class="grain-overlay" aria-hidden="true">
        <filter id="paper-grain">
            <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="3" stitchTiles="stitch"/>
            <feColorMatrix type="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 0.045 0"/>
        </filter>
        <rect width="100%" height="100%" filter="url(#paper-grain)"/>
    </svg>

    <!-- Top Archival Ledger Bar -->
    <header class="site-header">
        <div class="header-cell brand">
            <span class="dot"></span>
            <a href="{{ url('/') }}">{{ $studio['name'] }}</a>
        </div>
        <div class="header-cell meta hide-mobile">{{ $studio['location'] }}</div>
        <div class="header-cell meta hide-mobile" id="kyoto-clock">{{ $studio['coords'] }}</div>
        <nav class="header-cell nav-links">
            <a href="#index">INDEX</a>
            <a href="#materials">ARCHIVE</a>
            <a href="#commission">COMMISSION</a>
        </nav>
    </header>

    <main>
        <!-- Editorial Hero -->
        <section class="hero-grid">
            <div class="hero-statement">
                <p class="eyebrow">{{ $studio['edition'] }} / EST. 2016</p>
                <h1>Timber, stone, and oxidized metal shaped for <em>quiet permanence</em>.</h1>
                <p class="lead">
                    We operate between Kyoto and Portland, fabricating site-specific architectural joinery,
                    acoustic interiors, and heirloom furniture without synthetic veneers or concealed hardware.
                </p>
                <div class="hero-actions">
                    <a href="#index" class="btn-primary">INSPECT WORKS (04)</a>
                    <span class="availability">NEXT COMMISSION SLOT: Q3 {{ $studio['year'] }}</span>
                </div>
            </div>

            <!-- Interactive CAD / Architectural Elevation Plate -->
            <figure class="hero-plate">
                <div class="plate-header">
                    <span>FIG. 01 — ELEVATION STUDY</span>
                    <span id="plate-code">DWG-2025-A</span>
                </div>
                <div class="plate-canvas" id="elevation-stage">
                    <svg viewBox="0 0 420 260" class="blueprint-svg" id="active-blueprint">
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
                    </svg>
                </div>
                <figcaption class="plate-caption">
                    <span id="plate-title">Tadao Tea Pavilion — North Elevation</span>
                    <span id="plate-scale">SCALE 1:25</span>
                </figcaption>
            </figure>
        </section>

        <!-- Selected Works Index Table -->
        <section id="index" class="catalog-section">
            <div class="section-bar">
                <h2>SELECTED WORKS INDEX</h2>
                <span>CLICK ROW TO INSPECT SPECIFICATION</span>
            </div>

            <div class="catalog-table" role="table">
                <div class="catalog-head" role="row">
                    <span>NO.</span>
                    <span>PROJECT</span>
                    <span class="hide-mobile">PRIMARY MATERIAL</span>
                    <span class="hide-mobile">LOCATION</span>
                    <span class="align-right">YEAR</span>
                </div>

                @foreach ($projects as $index => $project)
                    <article
                        class="catalog-row {{ $index === 0 ? 'is-active' : '' }}"
                        data-id="{{ $project['id'] }}"
                        data-title="{{ $project['title'] }}"
                        data-dims="{{ $project['dims'] }}"
                        data-notes="{{ $project['notes'] }}"
                        data-svg="{{ $project['svg_type'] }}"
                        tabindex="0"
                    >
                        <span class="mono-num">{{ $project['id'] }}</span>
                        <span class="project-name">{{ $project['title'] }}</span>
                        <span class="hide-mobile">{{ $project['material'] }}</span>
                        <span class="hide-mobile">{{ $project['location'] }}</span>
                        <span class="align-right mono-num">{{ $project['year'] }}</span>
                    </article>
                @endforeach
            </div>

            <!-- Live Inspector Drawer -->
            <div class="inspector-panel" id="project-inspector">
                <div class="inspector-col">
                    <span class="label">DIMENSIONS</span>
                    <p id="insp-dims">{{ $projects[0]['dims'] }}</p>
                </div>
                <div class="inspector-col wide">
                    <span class="label">FABRICATION NOTES</span>
                    <p id="insp-notes">{{ $projects[0]['notes'] }}</p>
                </div>
            </div>
        </section>

        <!-- Material Sample Archive -->
        <section id="materials" class="materials-section">
            <div class="section-bar">
                <h2>MATERIAL LIBRARY</h2>
                <span>PHYSICAL SAMPLES AVAILABLE UPON REQUEST</span>
            </div>

            <div class="swatch-grid">
                @foreach ($materials as $idx => $mat)
                    <button
                        type="button"
                        class="swatch-card {{ $idx === 0 ? 'is-selected' : '' }}"
                        data-code="{{ $mat['code'] }}"
                        data-name="{{ $mat['name'] }}"
                        data-origin="{{ $mat['origin'] }}"
                        data-finish="{{ $mat['finish'] }}"
                        data-grain="{{ $mat['grain'] }}"
                    >
                        <div class="swatch-chip" style="background-color: {{ $mat['color'] }};"></div>
                        <div class="swatch-meta">
                            <span class="swatch-code">{{ $mat['code'] }}</span>
                            <h3>{{ $mat['name'] }}</h3>
                            <p>{{ $mat['origin'] }}</p>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="swatch-readout" id="swatch-readout">
                <div>
                    <span class="label">SELECTED SPECIMEN</span>
                    <strong id="mat-name">{{ $materials[0]['name'] }}</strong>
                </div>
                <div>
                    <span class="label">SURFACE TREATMENT</span>
                    <span id="mat-finish">{{ $materials[0]['finish'] }}</span>
                </div>
                <div>
                    <span class="label">CHARACTERISTICS</span>
                    <span id="mat-grain">{{ $materials[0]['grain'] }}</span>
                </div>
            </div>
        </section>

        <!-- Commission / Inquiry Form -->
        <section id="commission" class="commission-section">
            <div class="commission-info">
                <p class="eyebrow">DIRECT COMMISSIONS</p>
                <h2>Initiate a spatial or furniture brief.</h2>
                <p>
                    We accept six architectural millwork commissions per calendar year.
                    Drawings, timber samples, and lead-time schedules are issued within five working days.
                </p>
                <div class="direct-contact">
                    <span>STUDIO DESK:</span>
                    <a href="mailto:{{ $studio['email'] }}">{{ $studio['email'] }}</a>
                </div>
            </div>

            <form method="POST" action="{{ url('/commission') }}" class="commission-form">
                @csrf

                @if (session('inquiry_sent'))
                    <div class="form-confirmation">
                        <span class="eyebrow">DISPATCH LOGGED</span>
                        <p>Thank you. Our Kyoto desk has recorded your inquiry and will reply with current timber availability.</p>
                    </div>
                @else
                    @if ($errors->any())
                        <div class="form-error">
                            <p>{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <label for="client_email">RETURN EMAIL ADDRESS</label>
                    <input type="email" id="client_email" name="client_email" value="{{ old('client_email') }}" placeholder="architect@studio.com" required>

                    <label for="project_scope">BRIEF / TIMELINE / LOCATION</label>
                    <textarea id="project_scope" name="project_scope" rows="4" placeholder="e.g., Dining table in fumed oak, 2600mm length, delivery to San Francisco..." required>{{ old('project_scope') }}</textarea>

                    <button type="submit" class="btn-primary">TRANSMIT BRIEF</button>
                @endif
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <span>© {{ $studio['year'] }} {{ $studio['name'] }}</span>
        <span>NO COOKIES / NO TRACKERS / STATIC ARCHIVE</span>
        <span>KYOTO • PORTLAND</span>
    </footer>

    
</body>
</html>
