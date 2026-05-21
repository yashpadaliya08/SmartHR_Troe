<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip — {{ $employee->full_name }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 13px;
            color: #333333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 20px;
            position: relative;
        }
        .watermark {
            position: absolute;
            top: 45%;
            left: 20%;
            width: 60%;
            text-align: center;
            transform: rotate(-30deg);
            font-size: 100px;
            font-weight: bold;
            color: rgba(16, 185, 129, 0.08);
            border: 8px solid rgba(16, 185, 129, 0.08);
            padding: 10px;
            border-radius: 15px;
            text-transform: uppercase;
            letter-spacing: 10px;
            z-index: -100;
        }
        .header {
            border-bottom: 2px solid #eeeff2;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header table {
            width: 100%;
        }
        .logo-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: #4f46e5;
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            line-height: 50px;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
        }
        .company-sub {
            font-size: 11px;
            color: #64748b;
        }
        .statement-title {
            text-align: right;
        }
        .statement-title h2 {
            font-size: 16px;
            color: #4f46e5;
            text-transform: uppercase;
            margin: 0 0 5px 0;
            letter-spacing: 1px;
        }
        .statement-title p {
            margin: 0;
            font-size: 11px;
            color: #64748b;
        }
        .details-section {
            margin-bottom: 20px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        .details-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .details-table td.label {
            color: #64748b;
            width: 30%;
        }
        .details-table td.value {
            color: #0f172a;
            font-weight: bold;
        }
        .attendance-bar {
            background-color: #f8fafc;
            border: 1px solid #eeeff2;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .attendance-bar table {
            width: 100%;
        }
        .attendance-bar th {
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            padding-bottom: 4px;
            font-weight: normal;
        }
        .attendance-bar td {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
        }
        .ledger-section {
            margin-bottom: 20px;
        }
        .ledger-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ledger-table th {
            background-color: #f8fafc;
            color: #4f46e5;
            text-align: left;
            padding: 8px 12px;
            font-size: 12px;
            border-bottom: 1px solid #eeeff2;
        }
        .ledger-table th.deductions-header {
            color: #ef4444;
        }
        .ledger-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .ledger-table td.amount {
            text-align: right;
            font-family: Courier, monospace;
            font-weight: bold;
        }
        .summary-bar {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #eeeff2;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .summary-bar td {
            padding: 12px;
            text-align: center;
            background-color: #f8fafc;
            border-right: 1px solid #eeeff2;
        }
        .summary-bar td.net-pay {
            background-color: #ecfdf5;
            color: #10b981;
            border-right: none;
        }
        .summary-title {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            font-family: Courier, monospace;
        }
        .summary-bar td.net-pay .summary-value {
            color: #10b981;
            font-size: 18px;
        }
        .spellout {
            text-align: center;
            color: #64748b;
            font-size: 11px;
            margin-bottom: 40px;
        }
        .footer-signatures {
            margin-top: 50px;
        }
        .footer-signatures table {
            width: 100%;
        }
        .footer-signatures td {
            width: 50%;
            text-align: center;
        }
        .sig-line {
            width: 180px;
            border-bottom: 1px solid #64748b;
            margin: 0 auto 5px auto;
            height: 30px;
        }
        .sig-label {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }
        .sig-sub {
            font-size: 10px;
            color: #64748b;
        }
        .system-note {
            border-top: 1px solid #eeeff2;
            padding-top: 15px;
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Watermark "PAID" for disbursed payroll status -->
        @if($payrollItem->status === 'disbursed' || $payroll->status === 'disbursed')
            <div class="watermark">PAID</div>
        @endif

        <!-- Corporate Letterhead -->
        <div class="header">
            <table>
                <tr>
                    <td style="width: 60px;">
                        <div class="logo-placeholder">S</div>
                    </td>
                    <td>
                        <span class="company-name">{{ config('app.name', 'Troe System') }}</span><br>
                        <span class="company-sub">Corporate Headquarters • India</span>
                    </td>
                    <td class="statement-title">
                        <h2>Salary Statement</h2>
                        <p>Period: <strong>{{ $payroll->period }}</strong></p>
                        <p>Run ID: <strong>{{ substr($payrollItem->uuid, 0, 8) }}</strong></p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Details Column Grid -->
        <div class="details-section">
            <table style="width: 100%;">
                <tr>
                    <!-- Left: Employee Details -->
                    <td style="width: 50%; padding-right: 20px; border-right: 1px solid #eeeff2; vertical-align: top;">
                        <span style="font-size: 10px; font-weight: bold; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 8px;">Employee Profile</span>
                        <table class="details-table">
                            <tr>
                                <td class="label">Name:</td>
                                <td class="value">{{ $employee->full_name }}</td>
                            </tr>
                            <tr>
                                <td class="label">Code:</td>
                                <td class="value" style="font-family: Courier, monospace;">{{ $employee->employee_code }}</td>
                            </tr>
                            <tr>
                                <td class="label">Department:</td>
                                <td class="value">{{ $employee->department?->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Designation:</td>
                                <td class="value">{{ $employee->designation?->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Bank Account:</td>
                                <td class="value">
                                    @php 
                                        $bank = $employee->primaryBankDetail;
                                    @endphp
                                    @if($bank)
                                        {{ $bank->bank_name }} (•••• {{ substr($bank->account_number, -4) }})
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>

                    <!-- Right: Pay Period Details -->
                    <td style="width: 50%; padding-left: 20px; vertical-align: top;">
                        <span style="font-size: 10px; font-weight: bold; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 8px;">Pay Run Details</span>
                        <table class="details-table">
                            <tr>
                                <td class="label">Statement Month:</td>
                                <td class="value">{{ $payroll->period }}</td>
                            </tr>
                            <tr>
                                <td class="label">Payroll Status:</td>
                                <td class="value text-capitalize">{{ $payroll->status }}</td>
                            </tr>
                            <tr>
                                <td class="label">Payment Date:</td>
                                <td class="value" style="font-family: Courier, monospace;">{{ $payrollItem->updated_at->format('d-M-Y') }}</td>
                            </tr>
                            <tr>
                                <td class="label">Payment Mode:</td>
                                <td class="value">Bank Transfer</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Attendance Summary Row -->
        <div class="attendance-bar">
            <table>
                <tr>
                    <th>Days Worked</th>
                    <th style="border-left: 1px solid #eeeff2; border-right: 1px solid #eeeff2;">LOP Days</th>
                    <th>Paid Days</th>
                </tr>
                <tr>
                    <td>{{ number_format($daysWorked, 1) }}</td>
                    <td style="border-left: 1px solid #eeeff2; border-right: 1px solid #eeeff2; color: #ef4444;">{{ number_format($lopDays, 1) }}</td>
                    <td style="color: #10b981;">{{ number_format($paidDays, 1) }}</td>
                </tr>
            </table>
        </div>

        <!-- Ledger Tables -->
        <div class="ledger-section">
            <table style="width: 100%; border-spacing: 20px 0; margin: 0 -20px;">
                <tr>
                    <!-- Earnings Ledger -->
                    <td style="width: 50%; vertical-align: top; padding: 0 10px;">
                        <table class="ledger-table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th colspan="2">Earnings Component</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($earnings as $item)
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td class="amount">₹{{ number_format($item['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>

                    <!-- Deductions Ledger -->
                    <td style="width: 50%; vertical-align: top; padding: 0 10px;">
                        <table class="ledger-table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="deductions-header" colspan="2">Deductions Component</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deductions as $item)
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td class="amount" style="color: #ef4444;">₹{{ number_format($item['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Summary Footer Bar -->
        <table class="summary-bar" style="width: 100%;">
            <tr>
                <td style="width: 33.33%;">
                    <span class="summary-title">Gross Earnings</span>
                    <span class="summary-value">₹{{ number_format($grossPay, 2) }}</span>
                </td>
                <td style="width: 33.33%;">
                    <span class="summary-title">Total Deductions</span>
                    <span class="summary-value" style="color: #ef4444;">₹{{ number_format($totalDeductions, 2) }}</span>
                </td>
                <td class="net-pay" style="width: 33.33%;">
                    <span class="summary-title" style="color: #10b981;">Net Pay</span>
                    <span class="summary-value">₹{{ number_format($netPay, 2) }}</span>
                </td>
            </tr>
        </table>

        <!-- Net Salary Spellout -->
        <div class="spellout">
            In Words: <strong style="color: #333333; text-transform: capitalize; font-family: Courier, monospace;">{{ Number::spell((int)$netPay) }} rupees only</strong>
        </div>

        <!-- Signature Footer Grid -->
        <div class="footer-signatures">
            <table>
                <tr>
                    <td>
                        <div class="sig-line"></div>
                        <span class="sig-label">Employee Signature</span><br>
                        <span class="sig-sub">Date: _________________</span>
                    </td>
                    <td>
                        <div class="sig-line" style="font-family: Georgia, serif; font-style: italic; color: #4f46e5; line-height: 40px; border-bottom: 1px solid #64748b; font-weight: bold; font-size: 13px;">
                            SmartHR Officer
                        </div>
                        <span class="sig-label">Authorized Signatory</span><br>
                        <span class="sig-sub">Corporate HR Seal</span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="system-note">
            This is a system-generated statement authenticated under active service contracts. No physical signature is mandatory.
        </div>
    </div>
</body>
</html>
