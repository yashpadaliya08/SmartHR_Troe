<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Leave Balances — SmartHR</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: #ef4444; color: white; padding: 20px 24px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 11px; opacity: 0.9; margin-top: 4px; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 12px; padding: 0 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
        thead tr { background: #fee2e2; }
        thead th { padding: 8px 6px; font-weight: bold; color: #991b1b; border-bottom: 2px solid #ef4444; text-align: center; }
        thead th:first-child, thead th:nth-child(2) { text-align: left; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #f1f5f9; text-align: center; vertical-align: middle; }
        tbody td:first-child, tbody td:nth-child(2) { text-align: left; }
        .remaining { color: #065f46; font-weight: bold; font-size: 11px; }
        .entitled  { color: #64748b; }
        .footer { margin-top: 16px; font-size: 9px; color: #94a3b8; text-align: right; padding: 0 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SmartHR — Leave Balance Report</h1>
        <p>Generated: {{ now()->format('d F Y, H:i') }}</p>
    </div>
    <div class="meta">Total Employees: {{ $employees->count() }}</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Department</th>
                @foreach($employees->first()?->leaveBalances ?? [] as $bal)
                    <th>{{ $bal->leaveType?->name ?? 'Leave' }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $i => $emp)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $emp->full_name }}</strong><br><span style="color:#64748b;font-size:8px">{{ $emp->employee_code }}</span></td>
                <td>{{ $emp->department?->name ?? '—' }}</td>
                @foreach($emp->leaveBalances as $bal)
                    <td>
                        <span class="remaining">{{ number_format($bal->balance, 0) }}</span>
                        <span class="entitled"> / {{ number_format($bal->entitled, 0) }}</span>
                    </td>
                @endforeach
                @if($emp->leaveBalances->isEmpty())
                    <td colspan="10" style="color:#94a3b8">No balances</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">SmartHR &bull; Confidential &bull; Remaining / Entitled days shown</div>
</body>
</html>
