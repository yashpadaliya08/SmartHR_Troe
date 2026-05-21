<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Attendance Summary — SmartHR</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: #10b981; color: white; padding: 20px 24px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 11px; opacity: 0.85; margin-top: 4px; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 12px; padding: 0 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
        thead tr { background: #d1fae5; }
        thead th { padding: 8px 6px; text-align: center; font-weight: bold; color: #065f46; border-bottom: 2px solid #10b981; }
        thead th:first-child, thead th:nth-child(2) { text-align: left; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; text-align: center; }
        tbody td:first-child, tbody td:nth-child(2) { text-align: left; }
        .num-present { color: #065f46; font-weight: bold; }
        .num-absent  { color: #991b1b; font-weight: bold; }
        .num-late    { color: #92400e; font-weight: bold; }
        .footer { margin-top: 16px; font-size: 9px; color: #94a3b8; text-align: right; padding: 0 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SmartHR — Attendance Summary Report</h1>
        <p>Period: {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }} &bull; Generated: {{ now()->format('d F Y, H:i') }}</p>
    </div>
    <div class="meta">Total Employees: {{ count($summary) }}</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Department</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Late</th>
                <th>Half-Day</th>
                <th>On Leave</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="text-align:left"><strong>{{ $row['employee']->full_name }}</strong><br><span style="color:#64748b;font-size:8px">{{ $row['employee']->employee_code }}</span></td>
                <td style="text-align:left">{{ $row['employee']->department?->name ?? '—' }}</td>
                <td class="num-present">{{ $row['present'] }}</td>
                <td class="num-absent">{{ $row['absent'] }}</td>
                <td class="num-late">{{ $row['late'] }}</td>
                <td>{{ $row['half_day'] }}</td>
                <td>{{ $row['on_leave'] }}</td>
                <td><strong>{{ $row['total_days'] }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">SmartHR &bull; Confidential</div>
</body>
</html>
