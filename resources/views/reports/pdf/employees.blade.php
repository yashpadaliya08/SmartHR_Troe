<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Employee Directory — SmartHR</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: #4f46e5; color: white; padding: 20px 24px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 11px; opacity: 0.85; margin-top: 4px; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 12px; padding: 0 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
        thead tr { background: #e0e7ff; }
        thead th { padding: 8px 6px; text-align: left; font-weight: bold; color: #3730a3; border-bottom: 2px solid #4f46e5; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 8.5px; font-weight: bold; }
        .badge-active   { background: #d1fae5; color: #065f46; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 16px; font-size: 9px; color: #94a3b8; text-align: right; padding: 0 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SmartHR — Employee Directory Report</h1>
        <p>Generated on {{ now()->format('d F Y, H:i') }}</p>
    </div>
    <div class="meta">Total Records: {{ count($employees) }}</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Email</th>
                <th>Status</th>
                <th>Joining Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $i => $emp)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $emp->employee_code }}</td>
                <td><strong>{{ $emp->full_name }}</strong></td>
                <td>{{ $emp->department?->name ?? '—' }}</td>
                <td>{{ $emp->designation?->name ?? '—' }}</td>
                <td>{{ $emp->email }}</td>
                <td>
                    <span class="badge {{ $emp->employment_status?->value === 'active' ? 'badge-active' : 'badge-inactive' }}">
                        {{ $emp->employment_status?->label() ?? '—' }}
                    </span>
                </td>
                <td>{{ $emp->joining_date?->format('d M Y') ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">SmartHR &bull; Confidential</div>
</body>
</html>
