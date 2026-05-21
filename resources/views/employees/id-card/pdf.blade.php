<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee ID Card{{ $single ? '' : 's' }}</title>
    <style>
        /* ===== Base Reset ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background: #fff; color: #1e1e2f; }

        /* ===== CR-80 Card Dimensions: 85.6mm x 54mm ===== */
        .card-badge {
            width: 85.6mm;
            height: 54mm;
            border: 1px solid #d1d5db;
            border-radius: 3mm;
            overflow: hidden;
            position: relative;
            page-break-inside: avoid;
            display: inline-block;
            vertical-align: top;
        }

        /* ===== FRONT SIDE ===== */
        .card-front {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            padding: 4mm;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-front .company-header {
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            opacity: 0.9;
            border-bottom: 0.3mm solid rgba(255,255,255,0.3);
            padding-bottom: 2mm;
            margin-bottom: 2mm;
        }

        .card-front .emp-info {
            display: flex;
            align-items: center;
            gap: 3mm;
        }

        .card-front .emp-photo {
            width: 18mm;
            height: 18mm;
            border-radius: 50%;
            border: 0.5mm solid rgba(255,255,255,0.5);
            object-fit: cover;
        }

        .card-front .emp-name {
            font-size: 10pt;
            font-weight: 700;
            line-height: 1.2;
        }

        .card-front .emp-title {
            font-size: 7pt;
            opacity: 0.85;
            margin-top: 0.5mm;
        }

        .card-front .emp-dept {
            font-size: 6.5pt;
            opacity: 0.7;
        }

        .card-front .emp-code-bar {
            font-size: 7pt;
            font-weight: 600;
            background: rgba(255,255,255,0.15);
            padding: 1mm 2mm;
            border-radius: 1mm;
            text-align: center;
            letter-spacing: 1px;
        }

        /* ===== BACK SIDE ===== */
        .card-back {
            background: #fafafa;
            color: #1e1e2f;
            padding: 4mm;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-back .qr-section {
            text-align: center;
            margin-bottom: 2mm;
        }

        .card-back .qr-section img {
            width: 18mm;
            height: 18mm;
        }

        .card-back .qr-label {
            font-size: 5.5pt;
            color: #6b7280;
            margin-top: 1mm;
        }

        .card-back .detail-row {
            font-size: 6.5pt;
            display: flex;
            justify-content: space-between;
            padding: 0.5mm 0;
            border-bottom: 0.2mm solid #e5e7eb;
        }

        .card-back .detail-label {
            color: #6b7280;
            font-weight: 500;
        }

        .card-back .detail-value {
            font-weight: 600;
            color: #1e1e2f;
        }

        .card-back .corp-footer {
            font-size: 5pt;
            color: #9ca3af;
            text-align: center;
            margin-top: 2mm;
            border-top: 0.2mm solid #e5e7eb;
            padding-top: 1.5mm;
        }

        /* ===== Bulk Layout: 2-column grid ===== */
        .card-pair {
            display: flex;
            gap: 4mm;
            margin-bottom: 4mm;
            page-break-inside: avoid;
        }

        .badge-set {
            margin-bottom: 6mm;
            page-break-inside: avoid;
        }

        @media print {
            body { margin: 0; }
            .badge-set { page-break-inside: avoid; }
        }

        @page {
            margin: 10mm;
        }
    </style>
</head>
<body>
    @foreach($employees as $employee)
        @php
            $qr = $qrCodeUrls[$employee->id] ?? null;
            $emergencyContact = $employee->emergencyContacts->first();
        @endphp

        <div class="badge-set">
            <div class="card-pair">
                {{-- ===== FRONT ===== --}}
                <div class="card-badge">
                    <div class="card-front">
                        <div class="company-header">
                            SmartHR — Troe System
                        </div>

                        <div class="emp-info">
                            <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->full_name }}" class="emp-photo">
                            <div>
                                <div class="emp-name">{{ $employee->full_name }}</div>
                                <div class="emp-title">{{ $employee->designation->name ?? '—' }}</div>
                                <div class="emp-dept">{{ $employee->department->name ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="emp-code-bar">
                            {{ $employee->employee_code }}
                        </div>
                    </div>
                </div>

                {{-- ===== BACK ===== --}}
                <div class="card-badge">
                    <div class="card-back">
                        @if($qr)
                            <div class="qr-section">
                                <img src="{{ $qr }}" alt="QR Code">
                                <div class="qr-label">Scan for attendance</div>
                            </div>
                        @endif

                        <div>
                            <div class="detail-row">
                                <span class="detail-label">Joining Date</span>
                                <span class="detail-value">{{ $employee->joining_date?->format('d M Y') ?? '—' }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Blood Group</span>
                                <span class="detail-value">{{ $employee->blood_group ?? '—' }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Email</span>
                                <span class="detail-value">{{ $employee->email }}</span>
                            </div>
                            @if($emergencyContact)
                                <div class="detail-row">
                                    <span class="detail-label">Emergency</span>
                                    <span class="detail-value">{{ $emergencyContact->phone ?? '—' }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="corp-footer">
                            This card is the property of Troe System. If found, please return to the HR department.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</body>
</html>
