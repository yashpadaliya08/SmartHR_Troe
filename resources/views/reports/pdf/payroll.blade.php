<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Payroll Summary — SmartHR</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: #f59e0b; color: white; padding: 20px 24px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 11px; opacity: 0.9; margin-top: 4px; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 12px; padding: 0 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
        thead tr { background: #fef3c7; }
        thead th { padding: 8px 6px; font-weight: bold; color: #78350f; border-bottom: 2px solid #f59e0b; }
        thead th:nth-child(n+4) { text-align: right; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tbody td:nth-child(n+4) { text-align: right; }
        tfoot tr { background: #fff7ed; font-weight: bold; }
        tfoot td { padding: 9px 6px; border-top: 2px solid #f59e0b; }
        tfoot td:nth-child(n+4) { text-align: right; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 8.5px; font-weight: bold; background: #d1fae5; color: #065f46; }
        .footer { margin-top: 16px; font-size: 9px; color: #94a3b8; text-align: right; padding: 0 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SmartHR — Payroll Summary Report</h1>
        <p>Generated: {{ now()->format('d F Y, H:i') }}</p>
    </div>
    <div class="meta">Total Periods: {{ count($summary) }}</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Period</th>
                <th>Status</th>
                <th>Employees</th>
                <th>Gross (Rs.)</th>
                <th>Deductions (Rs.)</th>
                <th>Net Pay (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $row['payroll']->period }}</strong></td>
                <td><span class="badge">{{ $row['payroll']->status?->label() ?? 'N/A' }}</span></td>
                <td>{{ $row['employee_count'] }}</td>
                <td>{{ number_format($row['total_gross'], 2) }}</td>
                <td style="color:#991b1b">{{ number_format($row['total_deductions'], 2) }}</td>
                <td style="color:#065f46;font-weight:bold">{{ number_format($row['total_net'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Grand Total</td>
                <td>{{ number_format(collect($summary)->sum('total_gross'), 2) }}</td>
                <td>{{ number_format(collect($summary)->sum('total_deductions'), 2) }}</td>
                <td>{{ number_format(collect($summary)->sum('total_net'), 2) }}</td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">SmartHR &bull; Confidential</div>
</body>
</html>
