<x-app-layout>
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            .an-wrap { max-width: 82rem; margin: 0 auto; padding: 1.5rem 1.05rem 2.5rem; color: #0f172a; font-size: 0.87rem; }
            .an-wrap * { box-sizing: border-box; }
            .an-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 0.8rem; margin-bottom: 1rem; }
            .an-head h1 { margin: 0; font-size: 1.6rem; font-weight: 700; }
            .an-sub { color: #64748b; font-size: 0.8rem; }
            .an-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; }
            .an-btn { padding: 0.45rem 0.85rem; border-radius: 0.45rem; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 0.8rem; font-weight: 600; text-decoration: none; cursor: pointer; }
            .an-btn.is-active { background: #4f46e5; border-color: #4f46e5; color: #ffffff; }
            .an-btn-dark { background: #0f172a; border-color: #0f172a; color: #ffffff; }
            .an-grid { display: grid; gap: 0.85rem; margin-bottom: 0.85rem; }
            .an-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            .an-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .an-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .an-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.6rem; padding: 0.95rem 1.05rem; min-width: 0; break-inside: avoid; }
            .an-card h2 { margin: 0 0 0.6rem; font-size: 0.92rem; font-weight: 700; }
            .an-label { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.04em; text-transform: uppercase; color: #64748b; }
            .an-num { font-size: 1.7rem; font-weight: 700; line-height: 1.2; }
            .an-sev { border-top: 4px solid; }
            .an-chart { position: relative; height: 15rem; }
            .an-row { display: flex; justify-content: space-between; gap: 0.8rem; padding: 0.45rem 0; border-bottom: 1px solid #f1f5f9; }
            .an-row:last-child { border-bottom: 0; }
            .an-table { width: 100%; border-collapse: collapse; font-size: 0.78rem; }
            .an-table th { text-align: left; color: #64748b; font-size: 0.68rem; text-transform: uppercase; padding: 0.3rem 0.4rem; border-bottom: 1px solid #cbd5e1; }
            .an-table td { padding: 0.4rem; border-bottom: 1px solid #f1f5f9; word-break: break-all; vertical-align: top; }
            .an-pill { display: inline-block; padding: 0 0.45rem; border-radius: 9999px; font-size: 0.68rem; font-weight: 700; }
            .an-print { display: none; }
            @media (max-width: 900px) { .an-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .an-3, .an-2 { grid-template-columns: 1fr; } }
            @page { size: A4; margin: 12mm; }
            @media print {
                nav, .no-print { display: none !important; }
                body, .an-page { background: #ffffff !important; }
                * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .an-wrap { padding: 0; font-size: 11px; max-width: none; }
                .an-print { display: flex; justify-content: space-between; border-bottom: 3px solid #0f234b; padding-bottom: 6px; margin-bottom: 10px; font-weight: 700; color: #0f234b; }
                .an-print span:last-child { color: #961e1e; }
                .an-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
                .an-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                .an-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                .an-grid { gap: 8px; margin-bottom: 8px; }
                .an-card { padding: 8px 10px; }
                .an-num { font-size: 18px; }
                .an-chart { height: 170px; }
                .an-chart canvas { max-width: 100% !important; max-height: 170px !important; }
            }
        </style>
    @endpush

    @php
        $colors = ['CRITICAL' => '#dc2626', 'HIGH' => '#ea580c', 'MEDIUM' => '#ca8a04', 'LOW' => '#059669'];
    @endphp

    <div class="an-page bg-slate-50 min-h-screen">
        <div class="an-wrap">
            <div class="an-print"><span>FILE INTEGRITY MONITORING SYSTEM</span><span>CONFIDENTIAL</span></div>

            <div class="an-head">
                <div>
                    <h1>Security Analytics &amp; Audit</h1>
                    <div class="an-sub">{{ $rangeLabel }} &middot; {{ $lastUpdated }} &middot; Prepared by {{ $printedBy }}</div>
                </div>
                <div class="an-actions no-print">
                    @foreach(['7d' => 'Last 7 Days', '30d' => 'Last 30 Days', 'all' => 'All Time'] as $key => $text)
                        <a href="{{ route('analytics', ['range' => $key]) }}" class="an-btn {{ $range === $key ? 'is-active' : '' }}">{{ $text }}</a>
                    @endforeach
                    <button type="button" class="an-btn an-btn-dark" onclick="window.print()">Print / Save PDF</button>
                </div>
            </div>

            <div class="an-grid an-3">
                <div class="an-card"><div class="an-label">File change events</div><div class="an-num">{{ $totalEvents }}</div></div>
                <div class="an-card"><div class="an-label">Authorized</div><div class="an-num" style="color:#059669">{{ $totalAuthorized }}</div></div>
                <div class="an-card"><div class="an-label">Unauthorized</div><div class="an-num" style="color:#dc2626">{{ $totalUnauthorized }}</div></div>
            </div>

            <div class="an-grid an-4">
                @foreach($severity as $level => $count)
                    <div class="an-card an-sev" style="border-top-color: {{ $colors[$level] }}">
                        <div class="an-label">{{ $level }} severity</div>
                        <div class="an-num">{{ $count }}</div>
                    </div>
                @endforeach
            </div>

            <div class="an-grid an-2">
                <div class="an-card"><h2>Events by type</h2><div class="an-chart"><canvas id="typeChart"></canvas></div></div>
                <div class="an-card"><h2>Daily events (last 7 days)</h2><div class="an-chart"><canvas id="trendChart"></canvas></div></div>
            </div>

            <div class="an-grid an-2">
                <div class="an-card">
                    <h2>Targets right now</h2>
                    @foreach($targetState as $label => $count)
                        <div class="an-row"><span>{{ $label }}</span><strong>{{ $count }}</strong></div>
                    @endforeach
                </div>
                <div class="an-card">
                    <h2>Incident response</h2>
                    @foreach($response as $label => $count)
                        <div class="an-row"><span>{{ $label }}</span><strong>{{ $count }}</strong></div>
                    @endforeach
                </div>
            </div>

            <div class="an-grid an-2">
                <div class="an-card">
                    <h2>Most changed files</h2>
                    <table class="an-table">
                        <thead><tr><th>File</th><th>Events</th></tr></thead>
                        <tbody>
                            @forelse($topFiles as $file)
                                <tr><td>{{ $file->file_path }}</td><td><strong>{{ $file->total }}</strong></td></tr>
                            @empty
                                <tr><td colspan="2">No events in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="an-card">
                    <h2>Latest unauthorized events</h2>
                    <table class="an-table">
                        <thead><tr><th>File</th><th>Type</th><th>Severity</th><th>Time</th></tr></thead>
                        <tbody>
                            @forelse($recentAlerts as $alert)
                                @php $level = strtoupper((string) $alert->severity); @endphp
                                <tr>
                                    <td title="{{ $alert->file_path }}">{{ basename(str_replace('\\', '/', (string) $alert->file_path)) }}</td>
                                    <td>{{ $alert->access_type === 'INTEGRITY_INCIDENT' ? 'ON RESUME' : $alert->access_type }}</td>
                                    <td><span class="an-pill" style="color:#ffffff;background:{{ $colors[$level] ?? '#64748b' }}">{{ $level }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($alert->timestamp)->format('d M H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4">No unauthorized events in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const green = '#10b981', red = '#ef4444';
            const charts = [];
            function stacked(id, labels, ok, bad) {
                charts.push(new Chart(document.getElementById(id), {
                    type: 'bar',
                    data: { labels, datasets: [
                        { label: 'Authorized', data: ok, backgroundColor: green },
                        { label: 'Unauthorized', data: bad, backgroundColor: red },
                    ] },
                    options: {
                        responsive: true, maintainAspectRatio: false, animation: false,
                        plugins: { legend: { labels: { boxWidth: 12 } } },
                        scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } },
                    },
                }));
            }
            stacked('typeChart', {{ \Illuminate\Support\Js::from($typeLabels) }}, {{ \Illuminate\Support\Js::from($typeAuthorized) }}, {{ \Illuminate\Support\Js::from($typeUnauthorized) }});
            stacked('trendChart', {{ \Illuminate\Support\Js::from($trend['labels']) }}, {{ \Illuminate\Support\Js::from($trend['authorized']) }}, {{ \Illuminate\Support\Js::from($trend['unauthorized']) }});
            window.addEventListener('beforeprint', () => charts.forEach((c) => c.resize(330, 170)));
            window.addEventListener('afterprint', () => charts.forEach((c) => c.resize()));
        </script>
    @endpush
</x-app-layout>