@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">
            <span id="dashboardGreeting">Hello</span>, {{ auth()->user()->name }}!
        </h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <span class="text-muted">Overview Dashboard</span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 bg-white px-3 py-2 border rounded-4 shadow-sm">
        <div class="stat-icon primary d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px; border-radius: 8px;">
            <i class="bi bi-calendar3"></i>
        </div>
        <div>
            <div class="text-muted" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Today's Date</div>
            <div class="fw-bold" style="font-size: 13.5px; color: var(--smarthr-dark);">{{ now()->format('l, d M Y') }}</div>
        </div>
    </div>
</div>

<!-- Quick Action Panel -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="smarthr-card p-3 border-light shadow-sm" style="background: linear-gradient(90deg, #eef2ff 0%, #e0e7ff 100%);">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon primary bg-white" style="width: 48px; height: 48px; border-radius: 12px; font-size: 20px;">
                        <i class="bi bi-rocket-takeoff"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--smarthr-dark);">Quick Launcher Portal</h6>
                        <p class="text-muted mb-0" style="font-size: 12.5px;">Execute critical operational workflows immediately from here.</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-white bg-white border border-light text-dark shadow-sm" style="font-size: 12.5px; padding: 8px 16px;">
                        <i class="bi bi-people me-1"></i> Employees
                    </a>
                    <a href="{{ route('attendance.qr-scanner') }}" class="btn btn-sm btn-smarthr" style="font-size: 12.5px; padding: 8px 16px;">
                        <i class="bi bi-qr-code-scan me-1"></i> Scanner Station
                    </a>
                    <a href="{{ route('leaves.create') }}" class="btn btn-sm btn-white bg-white border border-light text-dark shadow-sm" style="font-size: 12.5px; padding: 8px 16px;">
                        <i class="bi bi-calendar-plus me-1"></i> Apply Leave
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Counter Grid -->
<div class="row g-3 mb-4 fade-in">
    <div class="col-sm-6 col-xl-3">
        <div class="smarthr-card stat-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Total Active Staff</div>
                    <div class="stat-value text-indigo" id="countEmployees" data-target="{{ $totalEmployees }}">0</div>
                    <div class="mt-2" style="font-size: 11.5px; color: var(--smarthr-text-muted);">
                        <span class="badge bg-success-subtle text-success me-1">
                            <i class="bi bi-arrow-up"></i> Active
                        </span> Registered Directory
                    </div>
                </div>
                <div class="stat-icon primary"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="smarthr-card stat-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Present Today</div>
                    <div class="stat-value text-success" id="countPresent" data-target="{{ $attendanceToday['present'] ?? 0 }}">0</div>
                    <div class="mt-2" style="font-size: 11.5px; color: var(--smarthr-text-muted);">
                        <span class="badge bg-indigo-subtle text-indigo me-1">
                            <i class="bi bi-person-check"></i> Checked-in
                        </span> Daily Staff Roster
                    </div>
                </div>
                <div class="stat-icon success"><i class="bi bi-check-circle-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="smarthr-card stat-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">On Leave Today</div>
                    <div class="stat-value text-warning" id="countLeave" data-target="{{ $attendanceToday['on_leave'] ?? 0 }}">0</div>
                    <div class="mt-2" style="font-size: 11.5px; color: var(--smarthr-text-muted);">
                        <span class="badge bg-warning-subtle text-warning me-1">
                            <i class="bi bi-calendar2-range"></i> Out of Office
                        </span> Approved Time-off
                    </div>
                </div>
                <div class="stat-icon warning"><i class="bi bi-calendar-x-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="smarthr-card stat-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Pending Approvals</div>
                    <div class="stat-value text-danger" id="countPending" data-target="{{ $pendingLeaves }}">0</div>
                    <div class="mt-2" style="font-size: 11.5px; color: var(--smarthr-text-muted);">
                        <span class="badge bg-danger-subtle text-danger me-1">
                            <i class="bi bi-hourglass-split"></i> Awaiting Action
                        </span> Leave Requests
                    </div>
                </div>
                <div class="stat-icon danger"><i class="bi bi-clock-fill"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Workspace Layer -->
<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="smarthr-card">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 16px;">Staff Distribution by Department</h5>
                    <p class="text-muted mb-0" style="font-size: 12.5px;">Real-time resource allocation density analysis.</p>
                </div>
                <div class="stat-icon primary" style="width: 38px; height: 38px; font-size: 16px; border-radius: 8px;">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
            </div>
            <div id="deptChart" style="height: 320px;"></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="smarthr-card">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 16px;">Attendance Breakdown</h5>
                    <p class="text-muted mb-0" style="font-size: 12.5px;">Ratio assessment of today's logs.</p>
                </div>
                <div class="stat-icon success" style="width: 38px; height: 38px; font-size: 16px; border-radius: 8px;">
                    <i class="bi bi-pie-chart"></i>
                </div>
            </div>
            <div id="attendanceChart" style="height: 320px;"></div>
        </div>
    </div>
</div>

@if(isset($myAttendance) && auth()->user()->employee)
@php $emp = auth()->user()->employee; @endphp
{{-- ══════════════════════════════════════════════════════════
     EMPLOYEE SELF-SERVICE PORTAL
══════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4 mt-1">
    <div class="col-12">
        <div class="smarthr-card p-0 overflow-hidden shadow-sm" style="border: 1.5px solid #e0e7ff;">
            {{-- ESS Header --}}
            <div style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 18px 24px;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->full_name }}"
                             class="rounded-circle border border-3 border-white shadow-sm"
                             width="52" height="52" style="object-fit:cover; flex-shrink:0;">
                        <div>
                            <div class="fw-bold text-white" style="font-size: 16px;">{{ $emp->full_name }}</div>
                            <div style="font-size: 12px; color: rgba(255,255,255,0.8);">
                                {{ $emp->designation?->name ?? 'Employee' }} &bull;
                                <span class="font-monospace">{{ $emp->employee_code }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('leaves.create') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);font-size:12px;font-weight:600;">
                            <i class="bi bi-calendar-plus me-1"></i> Apply Leave
                        </a>
                        <a href="{{ route('password.change') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);font-size:12px;font-weight:600;">
                            <i class="bi bi-shield-lock me-1"></i> Change Password
                        </a>
                        @if($emp->user)
                        <a href="{{ route('employees.documents.index', $emp->uuid) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);font-size:12px;font-weight:600;">
                            <i class="bi bi-folder2-open me-1"></i> My Documents
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ESS Body --}}
            <div class="p-4">
                <div class="row g-4">

                    {{-- Column 1: Monthly Attendance Stats --}}
                    <div class="col-md-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="stat-icon success" style="width:32px;height:32px;font-size:14px;border-radius:8px;">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 13.5px;">My Attendance This Month</div>
                                <div class="text-muted" style="font-size: 11px;">{{ now()->format('F Y') }}</div>
                            </div>
                        </div>
                        <div class="row g-2">
                            @php
                                $att = $myAttendance;
                                $attCards = [
                                    ['label'=>'Present',  'val'=>$att['present']  ?? 0, 'color'=>'#10b981','bg'=>'#d1fae5','icon'=>'bi-check-circle-fill'],
                                    ['label'=>'Absent',   'val'=>$att['absent']   ?? 0, 'color'=>'#ef4444','bg'=>'#fee2e2','icon'=>'bi-x-circle-fill'],
                                    ['label'=>'Late',     'val'=>$att['late']     ?? 0, 'color'=>'#f59e0b','bg'=>'#fef3c7','icon'=>'bi-clock-fill'],
                                    ['label'=>'On Leave', 'val'=>$att['on_leave'] ?? 0, 'color'=>'#6366f1','bg'=>'#e0e7ff','icon'=>'bi-calendar2-x-fill'],
                                ];
                            @endphp
                            @foreach($attCards as $card)
                            <div class="col-6">
                                <div class="rounded-3 p-2 d-flex align-items-center gap-2" style="background:{{ $card['bg'] }};">
                                    <i class="bi {{ $card['icon'] }}" style="color:{{ $card['color'] }};font-size:18px;flex-shrink:0;"></i>
                                    <div>
                                        <div class="fw-bold" style="font-size:18px;color:{{ $card['color'] }};line-height:1;">{{ $card['val'] }}</div>
                                        <div style="font-size:10px;font-weight:700;color:{{ $card['color'] }};text-transform:uppercase;letter-spacing:0.3px;">{{ $card['label'] }}</div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if(($att['total_hours'] ?? 0) > 0)
                        <div class="mt-3 p-2 rounded-3 bg-light border d-flex align-items-center gap-2">
                            <i class="bi bi-hourglass-split text-indigo" style="font-size:16px;"></i>
                            <div style="font-size:12.5px;">
                                <span class="fw-bold text-dark">{{ number_format($att['total_hours'], 1) }}h</span>
                                <span class="text-muted"> worked &bull;</span>
                                <span class="fw-semibold text-success"> {{ number_format($att['overtime_hours'] ?? 0, 1) }}h OT</span>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Divider --}}
                    <div class="col-md-1 d-none d-md-flex justify-content-center">
                        <div style="width:1px;background:var(--smarthr-border);"></div>
                    </div>

                    {{-- Column 2: Leave Balances --}}
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="stat-icon warning" style="width:32px;height:32px;font-size:14px;border-radius:8px;">
                                <i class="bi bi-calendar-x"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 13.5px;">My Leave Balances</div>
                                <div class="text-muted" style="font-size: 11px;">Current fiscal year entitlements</div>
                            </div>
                        </div>
                        @if(isset($myLeaveBalances) && $myLeaveBalances->count() > 0)
                            <div class="d-flex flex-column gap-2">
                                @foreach($myLeaveBalances as $bal)
                                @php
                                    $entitled = (float)($bal->entitled ?? 0);
                                    $balance  = (float)($bal->balance  ?? 0);
                                    $taken    = (float)($bal->taken    ?? 0);
                                    $pct      = $entitled > 0 ? min(100, round(($balance / $entitled) * 100)) : 0;
                                    $barColor = $pct >= 60 ? '#10b981' : ($pct >= 30 ? '#f59e0b' : '#ef4444');
                                @endphp
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-semibold text-dark" style="font-size:12.5px;">{{ $bal->leaveType?->name ?? 'Leave' }}</span>
                                        <div style="font-size:12px;">
                                            <span class="fw-bold" style="color:{{ $barColor }};">{{ $balance }}</span>
                                            <span class="text-muted"> / {{ $entitled }} days</span>
                                        </div>
                                    </div>
                                    <div style="height:5px;border-radius:4px;background:#f1f5f9;overflow:hidden;">
                                        <div style="height:100%;width:{{ $pct }}%;background:{{ $barColor }};border-radius:4px;transition:width 1s ease;"></div>
                                    </div>
                                    @if($taken > 0)
                                        <div class="text-muted" style="font-size:10px;margin-top:2px;">{{ $taken }} day(s) used</div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-calendar-x text-muted" style="font-size:32px;"></i>
                                <div class="text-muted mt-2" style="font-size:13px;">No leave balances assigned yet.</div>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            {{-- ESS Footer: Today's Status + Recent Leaves --}}
            <div class="border-top px-4 py-3" style="background:#f8fafc;">
                <div class="row g-3 align-items-center">
                    {{-- Today Attendance Status --}}
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;">Today's Status</div>
                            @isset($myTodayAttendance)
                                @if($myTodayAttendance->check_in && $myTodayAttendance->check_out)
                                    <span class="badge" style="background:#d1fae5;color:#065f46;font-size:11px;padding:4px 10px;">
                                        <i class="bi bi-check2-circle me-1"></i>
                                        Checked Out {{ \Carbon\Carbon::parse($myTodayAttendance->check_out)->format('h:i A') }}
                                    </span>
                                @elseif($myTodayAttendance->check_in)
                                    <span class="badge" style="background:#e0e7ff;color:#3730a3;font-size:11px;padding:4px 10px;">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>
                                        Checked In {{ \Carbon\Carbon::parse($myTodayAttendance->check_in)->format('h:i A') }}
                                    </span>
                                @endif
                            @else
                                <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:11px;padding:4px 10px;">
                                    <i class="bi bi-dash-circle me-1"></i> Not Checked In Yet
                                </span>
                            @endisset
                        </div>
                    </div>
                    {{-- Recent Leave Requests --}}
                    <div class="col-md-6">
                        @isset($myRecentLeaves)
                        @if($myRecentLeaves->count() > 0)
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;">Recent Leaves:</span>
                            @foreach($myRecentLeaves as $lr)
                            @php
                                $statusColors = ['pending'=>['#fef3c7','#92400e'], 'approved'=>['#d1fae5','#065f46'], 'rejected'=>['#fee2e2','#991b1b'], 'cancelled'=>['#f1f5f9','#64748b']];
                                $sc = $statusColors[$lr->status->value] ?? ['#f1f5f9','#64748b'];
                            @endphp
                            <span class="badge" style="background:{{ $sc[0] }};color:{{ $sc[1] }};font-size:10.5px;padding:3px 8px;">
                                {{ $lr->leaveType?->name ?? 'Leave' }} &bull; {{ $lr->status->label() }}
                            </span>
                            @endforeach
                        </div>
                        @else
                            <span class="text-muted" style="font-size:12px;">No recent leave requests.</span>
                        @endif
                        @endisset
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endif

<!-- Activity Log and Holiday Grid -->
<div class="row g-3">
    <!-- Audit Timeline -->
    <div class="col-xl-6">
        <div class="smarthr-card">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 16px;"><i class="bi bi-clock-history me-2 text-indigo"></i>Recent Audit Trails</h5>
                    <p class="text-muted mb-0" style="font-size: 12.5px;">System activity tracking and operation logs.</p>
                </div>
            </div>
            
            <div class="list-group list-group-flush" style="max-height: 360px; overflow-y: auto; padding-right: 4px;">
                @forelse($recentActivities as $activity)
                    @php
                        $action = strtolower($activity->action);
                        $badgeClass = 'bg-primary-subtle text-primary';
                        $iconClass = 'bi-plus-circle';
                        if ($action === 'create' || $action === 'store') {
                            $badgeClass = 'badge-success-subtle';
                            $iconClass = 'bi-plus-lg';
                        } elseif ($action === 'update' || $action === 'edit') {
                            $badgeClass = 'badge-warning-subtle';
                            $iconClass = 'bi-pencil-fill';
                        } elseif ($action === 'delete' || $action === 'destroy') {
                            $badgeClass = 'badge-danger-subtle';
                            $iconClass = 'bi-trash-fill';
                        }
                    @endphp
                    <div class="list-group-item border-0 px-0 py-3 border-bottom border-light">
                        <div class="d-flex align-items-start gap-3">
                            <div class="stat-icon d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-size: 14px; border-radius: 8px; flex-shrink: 0; background-color: #f1f5f9; color: var(--smarthr-text);">
                                <i class="bi {{ $iconClass }}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="fw-semibold" style="font-size: 13.5px; color: var(--smarthr-dark);">
                                        {{ $activity->user?->name ?? 'System Admin' }}
                                    </div>
                                    <span class="badge {{ $badgeClass }} uppercase font-monospace" style="font-size: 10px;">
                                        {{ $action }}
                                    </span>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 12px;">
                                    Performed operation on <span class="fw-bold" style="color: var(--smarthr-text);">{{ class_basename($activity->auditable_type ?? 'Entity') }}</span>
                                </div>
                                <div class="text-muted d-flex align-items-center gap-1 mt-1" style="font-size: 11px;">
                                    <i class="bi bi-clock"></i> {{ $activity->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-clock-history"></i></div>
                        <h5>No recent audit logs</h5>
                        <p>All database logs are clean and up to date.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Corporate Holidays -->
    <div class="col-xl-6">
        <div class="smarthr-card">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="font-size: 16px;"><i class="bi bi-calendar-event me-2 text-success"></i>Upcoming Holidays</h5>
                    <p class="text-muted mb-0" style="font-size: 12.5px;">Official company off-days and corporate calendar.</p>
                </div>
            </div>

            <div class="list-group list-group-flush">
                @forelse($upcomingHolidays as $holiday)
                    <div class="list-group-item border-0 px-0 py-3 border-bottom border-light d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="text-center bg-light rounded-3 p-2 d-flex flex-column justify-content-center align-items-center" style="width: 48px; height: 48px; border: 1px solid var(--smarthr-border);">
                                <div class="fw-bold text-indigo" style="font-size: 18px; line-height: 1; font-family: 'Outfit', sans-serif;">
                                    {{ $holiday->date->format('d') }}
                                </div>
                                <div style="font-size: 9px; font-weight: 700; color: var(--smarthr-text-muted); text-transform: uppercase;">
                                    {{ $holiday->date->format('M') }}
                                </div>
                            </div>
                            <div>
                                <div class="fw-bold mb-1" style="font-size: 13.5px; color: var(--smarthr-dark);">{{ $holiday->name }}</div>
                                <div class="text-muted d-flex align-items-center gap-1" style="font-size: 11.5px;">
                                    <i class="bi bi-calendar-week"></i> {{ $holiday->date->format('l') }}
                                </div>
                            </div>
                        </div>
                        <span class="badge bg-{{ $holiday->type === 'public' ? 'primary' : 'secondary' }}-subtle text-{{ $holiday->type === 'public' ? 'primary' : 'secondary' }}" style="border-radius: 6px; padding: 6px 12px;">
                            {{ ucfirst($holiday->type) }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-calendar-event"></i></div>
                        <h5>No upcoming off-days</h5>
                        <p>No corporate holidays declared in the system currently.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Smooth Greeting based on local time
    document.addEventListener('DOMContentLoaded', () => {
        const hour = new Date().getHours();
        let greet = 'Good morning';
        if (hour >= 12 && hour < 17) greet = 'Good afternoon';
        else if (hour >= 17) greet = 'Good evening';
        document.getElementById('dashboardGreeting').innerText = greet;

        // Animate counter values
        function animateCounter(id) {
            const el = document.getElementById(id);
            if (!el) return;
            const target = parseInt(el.getAttribute('data-target') || '0', 10);
            if (target === 0) {
                el.innerText = '0';
                return;
            }
            let current = 0;
            const duration = 800; // ms
            const stepTime = Math.max(Math.floor(duration / target), 15);
            const timer = setInterval(() => {
                current += Math.ceil(target / 15);
                if (current >= target) {
                    el.innerText = target;
                    clearInterval(timer);
                } else {
                    el.innerText = current;
                }
            }, stepTime);
        }

        animateCounter('countEmployees');
        animateCounter('countPresent');
        animateCounter('countLeave');
        animateCounter('countPending');
    });

    // Polished ApexCharts: Department Bar Chart
    const deptData = @json($employeesByDepartment);
    const deptNames = Object.keys(deptData);
    const deptValues = Object.values(deptData);

    if (deptNames.length > 0) {
        const deptChart = new ApexCharts(document.querySelector('#deptChart'), {
            chart: {
                type: 'bar',
                height: 320,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false }
            },
            series: [{ name: 'Employees Count', data: deptValues }],
            xaxis: {
                categories: deptNames,
                labels: { style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 } }
            },
            yaxis: {
                labels: { style: { colors: '#64748b', fontSize: '11px' } }
            },
            colors: ['#4f46e5'],
            states: {
                hover: { filter: { type: 'darken', value: 0.95 } }
            },
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '35%',
                    distributed: false,
                    dataLabels: { position: 'top' }
                }
            },
            dataLabels: {
                enabled: true,
                offsetY: -20,
                style: { fontSize: '11px', colors: ['#475569'], fontWeight: 700 }
            },
            grid: {
                borderColor: '#e2e8f0',
                strokeDashArray: 4,
                padding: { top: 10, bottom: 0 }
            },
            tooltip: {
                theme: 'light',
                y: {
                    formatter: function (val) { return val + " Employee(s)" }
                }
            }
        });
        deptChart.render();
    } else {
        document.querySelector('#deptChart').innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-bar-chart"></i></div>
                <h5>No Department Data</h5>
                <p>Register employees inside departments to populate statistics.</p>
            </div>
        `;
    }

    // Polished ApexCharts: Attendance Donut Chart
    const attData = @json($attendanceToday);
    const hasAttData = (attData.present || attData.absent || attData.on_leave || attData.late);

    if (hasAttData) {
        const attChart = new ApexCharts(document.querySelector('#attendanceChart'), {
            chart: {
                type: 'donut',
                height: 320,
                fontFamily: 'Inter, sans-serif'
            },
            series: [attData.present || 0, attData.absent || 0, attData.on_leave || 0, attData.late || 0],
            labels: ['Present', 'Absent', 'On Leave', 'Late Arrival'],
            colors: ['#10b981', '#ef4444', '#f59e0b', '#0ea5e9'],
            legend: {
                position: 'bottom',
                fontSize: '12px',
                fontWeight: 500,
                labels: { colors: '#334155' },
                itemMargin: { horizontal: 8, vertical: 4 }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            name: { fontSize: '12px', fontWeight: 600, color: '#64748b', offsetY: -5 },
                            value: { fontSize: '20px', fontWeight: 800, color: '#0f172a', offsetY: 5 },
                            total: {
                                show: true,
                                label: 'Total Staff',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            tooltip: {
                theme: 'light'
            }
        });
        attChart.render();
    } else {
        document.querySelector('#attendanceChart').innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-pie-chart"></i></div>
                <h5>No Attendance Logs</h5>
                <p>Register daily checks to see statistics here.</p>
            </div>
        `;
    }
</script>
@endpush
