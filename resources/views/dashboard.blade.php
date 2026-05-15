<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-[#4c51bf] text-xl font-semibold mb-4">Recent Security Events</h2>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left" style="border-collapse: collapse; width: 100%;">
                        <thead style="background-color: #1e293b; color: white; text-transform: uppercase; font-size: 11px;">
                            <tr>
                                <th style="padding: 16px;"><a href="{{ route('dashboard', ['sort' => 'file_path', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}">FILE PATH</a></th>
                                <th style="padding: 16px;"><a href="{{ route('dashboard', ['sort' => 'access_type', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}">ACCESS TYPE</a></th>
                                <th style="padding: 16px;"><a href="{{ route('dashboard', ['sort' => 'status', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}">STATUS</a></th>
                                <th style="padding: 16px;"><a href="{{ route('dashboard', ['sort' => 'timestamp', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}">TIMESTAMP</a></th>
                                <th style="padding: 16px;">USER</th>
                                <th style="padding: 16px;">DETAILS</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: white;">
                            @forelse($logs as $log)
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 12px 16px; font-family: monospace;">{{ $log->file_path }}</td>
                                    <td style="padding: 12px 16px; font-weight: bold;">{{ $log->access_type }}</td>
                                    <td style="padding: 12px 16px; font-weight: bold;">
                                        @php
                                            // Check if it's the critical Private Monitor folder
                                            $isPrivate = str_contains(strtolower($log->file_path), 'private monitor');
                                            $isAdmin = ($log->user_name === 'arifq');
                                        @endphp

                                        @if($isAdmin && $isPrivate)
                                            <span style="color: #d4af37;">AUTHORIZED CHANGE (GOLD)</span>
                                        @elseif($isAdmin && !$isPrivate)
                                            <span style="color: #16a34a;">AUTHORIZED</span>
                                        @elseif(str_contains($log->status, 'CRITICAL') || str_contains($log->status, 'UNAUTHORIZED'))
                                            <span style="color: #dc2626;">{{ $log->status }}</span>
                                        @else
                                            <span style="color: #16a34a;">{{ $log->status }}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 12px 16px;">{{ \Carbon\Carbon::parse($log->timestamp)->format('d-m-Y H:i:s') }}</td>
                                    <td style="padding: 12px 16px;">
                                        <div style="font-weight: bold;">{{ $log->user_name }}</div>
                                        <div style="font-size: 10px; color: #9ca3af;">({{ $log->ip_address }})</div>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        @if($log->details)
                                            <a href="{{ asset('reports/' . $log->details) }}" target="_blank" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold">VIEW REPORT</a>
                                        @else
                                            <span class="text-gray-300">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-8 text-center text-gray-500">No security events found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time 24/7 Monitoring Auto-Refresh
        setTimeout(function(){
            window.location.reload();
        }, 15000);
    </script>
</x-app-layout>