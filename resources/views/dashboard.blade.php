<x-app-layout>
    <style>
        .fim-dash-wrap { max-width: 82rem; margin: 0 auto; padding: 1.7rem 1.05rem 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; font-size: 0.85rem; line-height: 1.45; color: #0f172a; zoom: 0.95; }
        .fim-dash-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.85rem; }
        .fim-dash-h1 { font-size: clamp(1.5rem, 2vw, 1.75rem); font-weight: 700; line-height: 1.2; color: #0f172a; margin: 0; }
        .fim-dash-meta { font-size: 0.8rem; color: #64748b; }
        .fim-dash-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.85rem; }
        .fim-dash-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.65rem; padding: 1.05rem 1.15rem; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); }
        .fim-dash-kpi-label { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.04em; text-transform: uppercase; color: #475569; }
        .fim-dash-kpi-val { font-size: 1.85rem; font-weight: 700; line-height: 1.15; margin-top: 0.35rem; color: #0f172a; }
        .fim-dash-kpi-foot { font-size: 0.78rem; color: #64748b; margin-top: 0.4rem; }
        .fim-dash-filter-bar { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.65rem; padding: 0.85rem 1.05rem; display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); }
        .fim-dash-input, .fim-dash-select { min-height: 2.3rem; border: 1px solid #cbd5e1; border-radius: 0.45rem; padding: 0.42rem 0.65rem; font-size: 0.85rem; color: #0f172a; background: #ffffff; }
        .fim-dash-filter-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 2.3rem; padding: 0.45rem 1rem; border-radius: 0.45rem; background-color: #4f46e5; color: #ffffff; font-size: 0.85rem; font-weight: 600; border: 1px solid #4f46e5; cursor: pointer; white-space: nowrap; }
        .fim-dash-filter-btn:hover { background-color: #4338ca; border-color: #4338ca; }
        .fim-dash-reset-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 2.3rem; padding: 0.45rem 0.95rem; border-radius: 0.45rem; background-color: #f1f5f9; color: #1e293b; font-size: 0.85rem; font-weight: 600; border: 1px solid #cbd5e1; text-decoration: none; white-space: nowrap; }
        .fim-dash-reset-btn:hover { background-color: #e2e8f0; }
        .fim-dash-events-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.65rem; padding: 0.95rem 1.15rem; border-bottom: 1px solid #e2e8f0; background: #ffffff; border-top-left-radius: 0.65rem; border-top-right-radius: 0.65rem; }
        .fim-dash-events-title { font-size: 1rem; font-weight: 700; color: #4c51bf; margin: 0; }
        .fim-dash-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; line-height: 1.4; text-align: left; }
        .fim-dash-table thead { background: #1e293b; color: #ffffff; font-size: 0.72rem; letter-spacing: 0.04em; text-transform: uppercase; }
        .fim-dash-table th, .fim-dash-table td { padding: 0.72rem 0.95rem; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .fim-outside-footer { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 0.85rem; margin-top: -0.2rem; }
        .fim-outside-spacer { visibility: hidden; }
        .fim-outside-right { justify-self: end; text-align: right; }
        .fim-pagination-pill { grid-column: 2; justify-self: center; display: inline-flex; flex-wrap: wrap; align-items: center; gap: 0.2rem; padding: 0.4rem 0.6rem; border-radius: 9999px; background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06); }
        .fim-page-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 2rem; height: 2rem; padding: 0 0.55rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 600; color: #334155; text-decoration: none; transition: background-color 0.15s ease, color 0.15s ease; }
        .fim-page-btn:hover:not(.is-disabled):not(.is-active) { background: #f1f5f9; color: #0f172a; }
        .fim-page-btn.is-active { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
        .fim-page-btn.is-disabled { color: #cbd5e1; pointer-events: none; }
        .fim-page-ellipsis { display: inline-flex; align-items: center; justify-content: center; min-width: 1.75rem; height: 2rem; font-size: 0.8rem; color: #94a3b8; user-select: none; }
        .fim-perpage-wrap { position: relative; display: inline-flex; align-items: center; margin-left: 0.35rem; }
        .fim-perpage-select {
            appearance: none;
            -webkit-appearance: none;
            height: 2.05rem;
            padding: 0 2rem 0 0.9rem;
            border-radius: 9999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            line-height: 1;
        }
        .fim-perpage-select:hover { border-color: #94a3b8; background: #f8fafc; }
        .fim-perpage-select:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12); }
        .fim-perpage-chevron {
            pointer-events: none;
            position: absolute;
            right: 0.7rem;
            width: 0.82rem;
            height: 0.82rem;
            color: #0f172a;
        }
        @media (max-width: 1024px) {
            .fim-dash-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .fim-outside-footer { grid-template-columns: 1fr; justify-items: center; }
            .fim-outside-right { justify-self: center; }
            .fim-outside-spacer { display: none; }
        }
        @media (max-width: 640px) { .fim-dash-kpi-grid { grid-template-columns: 1fr; } }
    </style>

    @php
        $user = Auth::user();
        $isAdminView = isset($isAdmin) ? (bool) $isAdmin : ($user && method_exists($user, 'isAdmin') && $user->isAdmin());
        $kpiData = $kpi ?? [
            'total_targets' => $totalTargets ?? 0,
            'monitored_files' => $fileTargetsCount ?? 0,
            'monitored_folders' => $folderTargetsCount ?? 0,
            'secure_files' => $secureTargets ?? 0,
            'security_violations' => $violatedTargets ?? 0,
            'restored_files' => $restoredTargets ?? 0,
        ];
        $updatedLabel = $lastUpdated ?? now()->format('d M Y, h:i A');
        $allowedPerPage = [10, 20, 50];
        $reqPerPage = (int) request('per_page', (method_exists($logs, 'perPage') ? $logs->perPage() : 10));
        $currentPerPage = in_array($reqPerPage, $allowedPerPage, true) ? $reqPerPage : 10;
        $logItems = is_object($logs) && method_exists($logs, 'items') ? $logs->items() : (is_iterable($logs) ? $logs : []);
    @endphp

    <div class="bg-slate-50 min-h-screen">
        <div class="fim-dash-wrap">

            <div class="fim-dash-head">
                <h1 class="fim-dash-h1">FIM Operational Dashboard</h1>
            </div>

            <div class="fim-dash-kpi-grid">
                <div class="fim-dash-card">
                    <div class="fim-dash-kpi-label">Total Monitored Targets</div>
                    <div class="fim-dash-kpi-val">{{ $kpiData['total_targets'] }}</div>
                    <div class="fim-dash-kpi-foot">
                        <strong>{{ $kpiData['monitored_files'] }}</strong> Files &nbsp;&nbsp;&nbsp; <strong>{{ $kpiData['monitored_folders'] }}</strong> Folders
                    </div>
                </div>

                <div class="fim-dash-card">
                    <div class="fim-dash-kpi-label">Secure Targets</div>
                    <div class="fim-dash-kpi-val">{{ $kpiData['secure_files'] }}</div>
                    <div class="fim-dash-kpi-foot">Matches SHA3-256 baseline</div>
                </div>

                <div class="fim-dash-card" style="border-left: 4px solid #f43f5e;">
                    <div class="fim-dash-kpi-label">Violated (Unresolved)</div>
                    <div class="fim-dash-kpi-val">{{ $kpiData['security_violations'] }}</div>
                    <div class="fim-dash-kpi-foot">Unauthorized change pending review</div>
                </div>

                <div class="fim-dash-card" style="border-left: 4px solid #f59e0b;">
                    <div class="fim-dash-kpi-label">Restored (Pending Check)</div>
                    <div class="fim-dash-kpi-val">{{ $kpiData['restored_files'] }}</div>
                    <div class="fim-dash-kpi-foot">Verified restores count as Secure</div>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="fim-dash-filter-bar">
                <input type="hidden" name="per_page" value="{{ $currentPerPage }}">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search', request('path')) }}"
                    placeholder="Search file path..."
                    class="fim-dash-input flex-1 min-w-[180px]"
                >

                <select name="access_type" class="fim-dash-select">
                    <option value="">All Access Types</option>
                    @foreach(['CREATE', 'EDIT', 'DELETE', 'MOVE', 'RENAME'] as $type)
                        <option value="{{ $type }}" @selected(request('access_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>

                <select name="status_filter" class="fim-dash-select">
                    <option value="">All Statuses</option>
                    <option value="authorized" @selected(request('status_filter') === 'authorized')>Authorized</option>
                    <option value="violation" @selected(request('status_filter') === 'violation')>Violation / Unauthorized</option>
                </select>

                <select name="severity" class="fim-dash-select">
                    <option value="">All Severities</option>
                    @foreach(['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'] as $sev)
                        <option value="{{ $sev }}" @selected(strtoupper((string) request('severity')) === $sev)>{{ $sev }}</option>
                    @endforeach
                </select>

                @if($isAdminView)
                    <input
                        type="text"
                        name="user_name"
                        value="{{ request('user_name', request('user')) }}"
                        placeholder="Filter by user..."
                        class="fim-dash-input min-w-[160px]"
                    >
                @else
                    <div class="fim-dash-input" style="background:#f8fafc; color:#64748b; font-size:0.8rem; display:flex; align-items:center;">
                        User filter restricted to Admin
                    </div>
                @endif

                <button type="submit" class="fim-dash-filter-btn">
                    Filter
                </button>

                <a href="{{ route('dashboard') }}" class="fim-dash-reset-btn">
                    Reset
                </a>
            </form>

            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="fim-dash-events-head">
                    <h2 class="fim-dash-events-title">Recent Security Events</h2>
                </div>

                <div class="overflow-x-auto">
                    @php
                        // Clickable column titles: click once to sort, click again to reverse
                        $sortNow = request('sort', 'timestamp');
                        $orderNow = strtolower((string) request('order', 'desc')) === 'asc' ? 'asc' : 'desc';
                        $sortLink = function (string $column, string $label) use ($sortNow, $orderNow) {
                            $active = $sortNow === $column;
                            $next = $active && $orderNow === 'asc' ? 'desc' : 'asc';
                            $arrow = $active ? ($orderNow === 'asc' ? '&#9650;' : '&#9660;') : '&#8597;';
                            $url = request()->fullUrlWithQuery(['sort' => $column, 'order' => $next, 'page' => 1]);

                            return '<a href="' . e($url) . '" title="Sort by ' . e($label) . '" style="color:inherit;text-decoration:none;white-space:nowrap;">'
                                . e($label) . ' <span style="opacity:' . ($active ? '1' : '0.45') . ';">' . $arrow . '</span></a>';
                        };
                    @endphp
                    <table class="fim-dash-table">
                        <thead>
                            <tr>
                                <th>@php echo $sortLink('file_path', 'File Path'); @endphp</th>
                                <th>@php echo $sortLink('access_type', 'Access Type'); @endphp</th>
                                <th>@php echo $sortLink('status', 'Status'); @endphp</th>
                                <th>@php echo $sortLink('severity', 'Severity'); @endphp</th>
                                <th>@php echo $sortLink('timestamp', 'Timestamp'); @endphp</th>
                                <th>@php echo $sortLink('user_name', 'User / Identity'); @endphp</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($logItems) > 0)
                                @foreach($logItems as $log)
                                    @php
                                        $st = strtoupper((string) ($log->status ?? ''));
                                        $sev = strtoupper((string) ($log->severity ?? 'LOW'));
                                        $isCritical = $sev === 'CRITICAL';
                                        $isLimitedForStaff = ! $isAdminView && ($isCritical || !empty($log->forensic_limited));
                                        $rawTs = $log->timestamp ?? $log->created_at ?? null;
                                        $formattedTs = !empty($rawTs) ? \Carbon\Carbon::parse($rawTs)->format('d-m-Y H:i:s') : '-';
                                        $statusClass = in_array($st, ['APPROVED', 'SECURE', 'VERIFIED', 'RESTORED'], true)
                                            ? 'text-emerald-600'
                                            : (in_array($st, ['VIOLATION', 'UNAUTHORIZED', 'FAILED', 'REJECTED', 'SUSPENDED'], true) ? 'text-rose-600' : 'text-amber-600');
                                        $sevStyle = [
                                            'LOW' => 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;',
                                            'MEDIUM' => 'background:#fefce8;color:#a16207;border:1px solid #fde047;',
                                            'HIGH' => 'background:#fff7ed;color:#c2410c;border:1px solid #fdba74;',
                                            'CRITICAL' => 'background:#dc2626;color:#ffffff;border:1px solid #dc2626;',
                                        ][$sev] ?? 'background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;';
                                    @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="font-mono text-xs break-all text-slate-800 max-w-[180px]">
                                            <div class="font-semibold">{{ basename(str_replace('\\', '/', (string) ($log->file_path ?? '-'))) }}</div>
                                            <div class="text-slate-500">{{ $log->file_path ?? '-' }}</div>
                                        </td>
                                        <td class="font-semibold text-xs uppercase text-slate-900 whitespace-nowrap">
                                            {{ $log->access_type ?? '-' }}
                                        </td>
                                        <td class="text-xs font-bold whitespace-nowrap {{ $statusClass }}">
                                            {{ $st ?: '-' }}
                                        </td>
                                        <td class="text-xs font-bold whitespace-nowrap">
                                            <span style="display:inline-block;padding:0.15rem 0.55rem;border-radius:9999px;{{ $sevStyle }}">{{ $sev ?: '-' }}</span>
                                        </td>
                                        <td class="text-xs text-slate-700 whitespace-nowrap">
                                            {{ $formattedTs }}
                                        </td>
                                        <td class="text-xs text-slate-800">
                                            @if($isLimitedForStaff)
                                                <span class="inline-block px-2 py-0.5 rounded font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                    Restricted (Staff View)
                                                </span>
                                            @else
                                                <div class="font-semibold">{{ $log->user_name ?? 'system' }}@if(!empty($log->dashboard_role)) ({{ ucfirst(strtolower($log->dashboard_role)) }})@endif</div>
                                                @if(!empty($log->windows_account))
                                                    <div class="text-slate-500" @if($isAdminView && !empty($log->actor_process)) title="{{ $log->actor_process }} | Logon ID {{ $log->logon_id ?? '-' }}" @endif>Windows: {{ $log->windows_account }}</div>
                                                @endif
                                                @if(!empty($log->ip_address))
                                                    <div class="text-slate-500">({{ $log->ip_address }})</div>
                                                @endif
                                            @endif
                                            {{-- Dual Identity Verification result (empty for rows without a check) --}}
                                            @if(!empty($log->identity_status))
                                                @php
                                                    $badge = 'display:inline-block;margin-top:0.25rem;padding:0.05rem 0.5rem;border-radius:9999px;font-size:0.68rem;font-weight:700;white-space:nowrap;';
                                                    $green = 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;';
                                                    $red = 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;';
                                                    $amber = 'background:#fffbeb;color:#b45309;border:1px solid #fde68a;';
                                                    $identityStyle = ['Verified' => $green, 'Identity Mismatch' => $red][$log->identity_status] ?? $amber;
                                                @endphp
                                                <div><span style="{{ $badge . $identityStyle }}">{{ $log->identity_status }}</span></div>
                                                @if(!empty($log->authorization_status))
                                                    <div><span style="{{ $badge . ($log->authorization_status === 'Authorized' ? $green : $red) }}">{{ $log->authorization_status }}</span></div>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="font-mono text-xs break-all text-slate-700 max-w-[260px]">
                                            @if($isLimitedForStaff)
                                                <span class="text-amber-900">{{ $log->details ?? 'Security violation alert on assigned file.' }}</span>
                                            @else
                                                {{ is_array($log->details ?? null) ? json_encode($log->details) : ($log->details ?? '-') }}
                                                @foreach(['Old' => $log->hash_prev ?? null, 'New' => $log->hash_new ?? null] as $hashLabel => $hashValue)
                                                    @if(!empty($hashValue))
                                                        <div class="text-slate-500" title="{{ $hashValue }}">{{ $hashLabel }} SHA3-256: {{ \Illuminate\Support\Str::limit($hashValue, 16) }}</div>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-slate-500">No security events found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="fim-outside-footer">
                <div class="fim-outside-spacer"></div>

                @if(method_exists($logs, 'lastPage') && $logs->lastPage() >= 1)
                    @php
                        $currentPage = $logs->currentPage();
                        $lastPage = $logs->lastPage();
                        $queryBase = array_merge(request()->except('page'), ['per_page' => $currentPerPage]);
                    @endphp
                    <div class="fim-pagination-pill" role="navigation" aria-label="Pagination">
                        <a
                            href="{{ $logs->onFirstPage() ? '#' : $logs->appends($queryBase)->previousPageUrl() }}"
                            class="fim-page-btn {{ $logs->onFirstPage() ? 'is-disabled' : '' }}"
                            aria-label="Previous"
                        >&lsaquo;</a>

                        @php
                            $pages = [];
                            if ($lastPage <= 7) {
                                $pages = range(1, $lastPage);
                            } else {
                                $pages = [1, 2, 3, 4, 5];
                                if ($currentPage > 5 && $currentPage < $lastPage) {
                                    $pages[] = '...';
                                    $pages[] = $currentPage;
                                }
                                if ($lastPage > 6) {
                                    $pages[] = '...';
                                }
                                $pages[] = $lastPage;
                            }
                        @endphp

                        @foreach($pages as $p)
                            @if($p === '...')
                                <span class="fim-page-ellipsis">&hellip;</span>
                            @else
                                <a
                                    href="{{ $logs->appends($queryBase)->url($p) }}"
                                    class="fim-page-btn {{ $p === $currentPage ? 'is-active' : '' }}"
                                >{{ $p }}</a>
                            @endif
                        @endforeach

                        <a
                            href="{{ $logs->hasMorePages() ? $logs->appends($queryBase)->nextPageUrl() : '#' }}"
                            class="fim-page-btn {{ $logs->hasMorePages() ? '' : 'is-disabled' }}"
                            aria-label="Next"
                        >&rsaquo;</a>

                        <div class="fim-perpage-wrap">
                            <select
                                id="fimPerPageSelect"
                                class="fim-perpage-select"
                                aria-label="Rows per page"
                            >
                                @foreach($allowedPerPage as $size)
                                    <option value="{{ $size }}" @selected($currentPerPage === $size)>{{ $size }} / page</option>
                                @endforeach
                            </select>
                            <svg class="fim-perpage-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 8l4 4 4-4" />
                            </svg>
                        </div>
                    </div>
                @endif

                <span class="fim-dash-meta fim-outside-right">Last updated: {{ $updatedLabel }}</span>
            </div>

        </div>
    </div>

    <script>
        (function () {
            const perPageSelect = document.getElementById('fimPerPageSelect');
            if (perPageSelect) {
                perPageSelect.addEventListener('change', function () {
                    const url = new URL(window.location.href);
                    url.searchParams.set('per_page', String(this.value));
                    url.searchParams.set('page', '1');
                    window.location.assign(url.toString());
                });
            }

            setTimeout(function () {
                window.location.reload();
            }, 30000);
        })();
    </script>
</x-app-layout>