@php $dv = app(\App\Services\AuditHealth::class)->status(); @endphp

<div class="fim-targets-card" style="border-left: 4px solid {{ $dv['on'] && $dv['healthy'] ? '#16a34a' : ($dv['on'] ? '#dc2626' : '#94a3b8') }};">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.85rem;">
        <div>
            <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                <span class="fim-targets-kpi-label" style="color:#0f172a;">Dual Identity Verification</span>
                <span style="display:inline-block; padding:0.12rem 0.65rem; border-radius:999px; font-size:0.72rem; font-weight:700; border:1px solid {{ $dv['on'] ? '#a7f3d0; background:#ecfdf5; color:#047857;' : '#e2e8f0; background:#f1f5f9; color:#475569;' }}">
                    {{ $dv['on'] ? 'ON' : 'OFF (legacy mode)' }}
                </span>
                <span style="display:inline-block; padding:0.12rem 0.65rem; border-radius:999px; font-size:0.72rem; font-weight:700; border:1px solid {{ $dv['healthy'] ? '#a7f3d0; background:#ecfdf5; color:#047857;' : '#fecdd3; background:#fff1f2; color:#be123c;' }}">
                    Audit Health: {{ $dv['healthy'] ? 'Healthy' : 'Not healthy' }}
                </span>
            </div>
            <div class="text-xs text-slate-600 mt-1.5">
                @if(!$dv['healthy'])
                    <span style="color:#be123c; font-weight:600;">{{ $dv['problem'] }}</span>
                @elseif($dv['on'])
                    Windows account and dashboard login must match before a change is accepted.
                @else
                    Changes are judged by the last dashboard login only.
                @endif
            </div>
            @if(session('dv_error'))
                <div style="color:#be123c; font-size:0.75rem; font-weight:600; margin-top:0.35rem;">{{ session('dv_error') }}</div>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.dual.update') }}"
              onsubmit="return confirm('{{ $dv['on'] ? 'Switch OFF dual verification? The system will use legacy mode.' : 'Switch ON dual verification?' }}');">
            @csrf
            <input type="hidden" name="mode" value="{{ $dv['on'] ? 'off' : 'on' }}">
            <button type="submit" class="fim-action-btn {{ $dv['on'] ? 'fim-btn-stop' : 'fim-btn-start' }}" style="padding:0.5rem 0.95rem; font-size:0.8rem;">
                {{ $dv['on'] ? 'Switch Off' : 'Switch On' }}
            </button>
        </form>
    </div>
</div>