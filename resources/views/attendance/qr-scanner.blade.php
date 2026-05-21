@extends('layouts.app')

@section('title', 'Clock Terminal')

@section('content')
<style>
    /* Premium Scanner Animation Overlay */
    @keyframes laser-sweep {
        0% { top: 10%; opacity: 0.9; }
        50% { top: 90%; opacity: 0.9; }
        100% { top: 10%; opacity: 0.9; }
    }
    .scanner-laser {
        position: absolute;
        left: 5%;
        width: 90%;
        height: 3px;
        background: linear-gradient(90deg, transparent 0%, var(--smarthr-primary) 50%, transparent 100%);
        box-shadow: 0 0 12px var(--smarthr-primary);
        animation: laser-sweep 3s infinite linear;
        z-index: 5;
        pointer-events: none;
    }
    .terminal-clock-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        border: none;
        color: #ffffff;
    }
</style>

<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Clock Terminal</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <a href="{{ route('attendance.index') }}">Attendance</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Clock Terminal</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('attendance.index') }}" class="btn btn-secondary shadow-sm">
            <i class="bi bi-calendar3 me-1.5"></i>Attendance Logs
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Scanner Kiosk Section -->
    <div class="col-xl-7 col-lg-6">
        <!-- Terminal Clock Kiosk -->
        <div class="card smarthr-card terminal-clock-card text-center p-4 mb-4 shadow">
            <div class="py-2">
                <span class="badge bg-primary-subtle text-indigo font-monospace mb-2" style="font-size: 11px; letter-spacing: 1px; font-weight: 700; text-transform: uppercase;">
                    SmartHR Bio Kiosk
                </span>
                <h1 class="fw-bold mb-1 font-monospace" id="terminalClock" style="font-size: 38px; color: #ffffff; letter-spacing: 1px;">00:00:00 AM</h1>
                <p class="text-indigo mb-0 fw-medium" id="terminalDate" style="font-size: 14.5px;">Loading date...</p>
            </div>
        </div>

        <!-- Camera Viewport Card -->
        <div class="smarthr-card text-center border-light shadow-sm p-4">
            <h5 class="fw-bold text-dark text-start mb-3" style="font-size: 16px;">
                <i class="bi bi-camera-fill text-indigo me-2"></i>Biometric Scanner Viewport
            </h5>
            
            <div id="scanner-container" class="position-relative border border-2 border-dashed rounded-4 overflow-hidden bg-dark mx-auto d-flex align-items-center justify-content-center" style="max-width: 500px; min-height: 380px;">
                <!-- Laser Sweep Beam -->
                <div class="scanner-laser d-none" id="laserBeam"></div>
                
                <!-- Video Element -->
                <video id="qr-video" class="w-100 h-100 rounded-4" style="object-fit: cover;" autoplay playsinline></video>
                
                <!-- Target Frame Overlay -->
                <div id="scanner-overlay" class="position-absolute top-0 left-0 w-100 h-100 d-flex align-items-center justify-content-center" style="pointer-events: none; z-index: 4;">
                    <div class="border border-3 rounded-4 shadow-lg border-primary" style="width: 240px; height: 240px; background-color: rgba(79, 70, 229, 0.04); border-color: rgba(79, 70, 229, 0.6) !important;"></div>
                </div>

                <!-- Fallback Screen -->
                <div id="scannerFallback" class="position-absolute text-center text-muted p-4">
                    <div class="stat-icon primary bg-opacity-10 bg-indigo mx-auto mb-3" style="width: 56px; height: 56px; border-radius: 50%;">
                        <i class="bi bi-camera-video-off" style="font-size: 24px;"></i>
                    </div>
                    <h6>Camera Terminal Offline</h6>
                    <p style="font-size: 12px; max-width: 250px;">Initialize the scanning matrix using the start action trigger below.</p>
                </div>
            </div>
            
            <div class="mt-3.5 border-bottom pb-3.5 mb-3.5">
                <button class="btn btn-smarthr px-4" id="startBtn" onclick="startScanner()">
                    <i class="bi bi-camera-video me-1.5"></i>Start Terminal Scanner
                </button>
                <button class="btn btn-danger px-4 d-none" id="stopBtn" onclick="stopScanner()">
                    <i class="bi bi-stop-circle me-1.5"></i>Stop Terminal
                </button>
            </div>
            
            <!-- Manual Entry -->
            <div class="text-start">
                <h6 class="fw-bold mb-2" style="font-size: 13.5px;">Or Enter Badge ID Code Manually</h6>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-light-subtle"><i class="bi bi-upc-scan"></i></span>
                    <input type="text" class="form-control" id="manualQr" placeholder="Type badge QR string..." style="border-radius: 0 8px 8px 0;">
                    <button class="btn btn-smarthr ms-2 shadow-sm" onclick="submitQr()" style="border-radius: 8px;">
                        Clock In/Out
                    </button>
                </div>
                <div class="form-text" style="font-size: 11.5px; color: var(--smarthr-text-muted);">
                    Input code corresponds to the unique ID token printed on employee badges.
                </div>
            </div>
        </div>
    </div>

    <!-- Scan Results & Logs Section -->
    <div class="col-xl-5 col-lg-6">
        <!-- Scan Feedback Card -->
        <div class="smarthr-card shadow-sm border-light fade-in mb-4" id="resultCard" style="display: none; min-height: 250px;">
            <h5 class="fw-bold text-dark border-bottom pb-2 mb-3" style="font-size: 15px;">
                <i class="bi bi-shield-check text-indigo me-2"></i>Biometric Status Feedback
            </h5>
            
            <div class="text-center mb-3.5 p-3 rounded-4 bg-light">
                <div class="position-relative d-inline-block mx-auto mb-2">
                    <img id="resultPhoto" src="" alt="Photo" class="rounded-circle border border-3 border-white shadow-sm" width="80" height="80" style="object-fit: cover;">
                </div>
                <h5 class="fw-bold mb-1 text-dark" id="resultName">Employee Name</h5>
                <span class="badge uppercase mb-0 font-monospace" id="resultBadge" style="font-size: 10px; padding: 5px 10px;">CLOCK_STATUS</span>
            </div>
            
            <div id="resultMessage" class="alert py-2.5 px-3 mb-0" style="font-size: 13px; font-weight: 500; border-radius: 8px;">
                Result message context logs.
            </div>
        </div>

        <!-- Recent Logs Card -->
        <div class="smarthr-card shadow-sm border-light">
            <h5 class="fw-bold text-dark border-bottom pb-2 mb-3" style="font-size: 15px;">
                <i class="bi bi-clock-history text-indigo me-2"></i>Terminal Scan History (Real-time)
            </h5>
            <div id="recentScans">
                <div class="text-center text-muted py-4">
                    <div class="stat-icon bg-light text-muted mx-auto mb-2.5" style="width: 44px; height: 44px; border-radius: 50%; font-size: 18px;">
                        <i class="bi bi-clock"></i>
                    </div>
                    <p class="mb-0" style="font-size: 12.5px;">Kiosk idle. Scan cards to track instant sessions.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrcodeScanner = null;
    const recentScans = [];

    // Kiosk Clock ticking matrix
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
        const dateStr = now.toLocaleDateString([], { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        document.getElementById('terminalClock').textContent = timeStr;
        document.getElementById('terminalDate').textContent = dateStr;
    }
    setInterval(updateClock, 1000);
    updateClock();

    function startScanner() {
        const video = document.getElementById('qr-video');
        const fallback = document.getElementById('scannerFallback');
        const laserBeam = document.getElementById('laserBeam');
        
        fallback.classList.add('d-none');
        laserBeam.classList.remove('d-none');

        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
            .then(stream => {
                video.srcObject = stream;
                document.getElementById('startBtn').classList.add('d-none');
                document.getElementById('stopBtn').classList.remove('d-none');

                const scanner = new Html5Qrcode("scanner-container");
                html5QrcodeScanner = scanner;
                
                video.srcObject.getTracks().forEach(t => t.stop());
                video.style.display = 'none';

                scanner.start(
                    { facingMode: "environment" },
                    { fps: 15, qrbox: { width: 240, height: 240 } },
                    (decodedText) => {
                        submitQrData(decodedText);
                        scanner.pause();
                        
                        // Briefly show laser indicator on hold status
                        laserBeam.classList.add('bg-warning');
                        setTimeout(() => { 
                            try { 
                                scanner.resume(); 
                                laserBeam.classList.remove('bg-warning');
                            } catch(e) {} 
                        }, 2500);
                    }
                );
            })
            .catch(err => {
                fallback.classList.remove('d-none');
                laserBeam.classList.add('d-none');
                if (window.showToast) {
                    window.showToast("Camera access was blocked. Use manual scanner entry.", "warning");
                } else {
                    alert('Camera access denied. Use manual input.');
                }
            });
    }

    function stopScanner() {
        const laserBeam = document.getElementById('laserBeam');
        const fallback = document.getElementById('scannerFallback');
        
        laserBeam.classList.add('d-none');
        fallback.classList.remove('d-none');

        if (html5QrcodeScanner) {
            html5QrcodeScanner.stop().then(() => {
                html5QrcodeScanner = null;
                document.getElementById('startBtn').classList.remove('d-none');
                document.getElementById('stopBtn').classList.add('d-none');
            }).catch(err => {
                console.error("Failed to stop scanner", err);
            });
        }
    }

    function submitQr() {
        const qrData = document.getElementById('manualQr').value.trim();
        if (qrData) {
            submitQrData(qrData);
            document.getElementById('manualQr').value = '';
        } else {
            if (window.showToast) window.showToast("Please input a valid barcode/QR badge key", "warning");
        }
    }

    document.getElementById('manualQr').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') submitQr();
    });

    function submitQrData(qrData) {
        $.post('{{ route("attendance.qr-scan") }}', { qr_data: qrData }, function(res) {
            const card = document.getElementById('resultCard');
            card.style.display = 'block';

            if (res.success) {
                document.getElementById('resultName').textContent = res.employee.full_name;
                document.getElementById('resultPhoto').src = res.employee.profile_photo_url || '';
                
                const typeText = res.type === 'check_in' ? 'Checked In' : 'Checked Out';
                const typeColor = res.type === 'check_in' ? 'success' : 'info';
                
                const badge = document.getElementById('resultBadge');
                badge.textContent = typeText;
                badge.className = 'badge badge-' + typeColor + '-subtle';
                
                const msg = document.getElementById('resultMessage');
                msg.className = 'alert alert-success mt-2 py-2 px-3';
                msg.textContent = res.message;

                // Play standard system check sound (Success)
                new Audio('data:audio/wav;base64,UklGRiQAAABXQVZFZm10IBAAAAABAAEARKwAAIhYAQACABAAZGF0YQAAAAA=').play().catch(() => {});

                // Add to terminal session history list
                recentScans.unshift({ 
                    name: res.employee.full_name, 
                    code: res.employee.employee_code,
                    type: res.type, 
                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' }) 
                });
                updateRecentScans();
                
                if (window.showToast) {
                    window.showToast(`${res.employee.full_name} clocks ${res.type === 'check_in' ? 'IN' : 'OUT'} successfully!`, "success");
                }
            } else {
                const msg = document.getElementById('resultMessage');
                msg.className = 'alert alert-danger mt-2 py-2 px-3';
                msg.textContent = res.message;
                
                document.getElementById('resultName').textContent = 'Unauthorized Badge';
                document.getElementById('resultPhoto').src = '/assets/images/placeholder.png'; // fallback or generic
                document.getElementById('resultBadge').textContent = 'BLOCKED';
                document.getElementById('resultBadge').className = 'badge badge-danger-subtle';
                
                if (window.showToast) {
                    window.showToast("Clocking sequence rejected: " + res.message, "danger");
                }
            }
        }).fail(function(xhr) {
            document.getElementById('resultCard').style.display = 'block';
            const msg = document.getElementById('resultMessage');
            msg.className = 'alert alert-danger mt-2 py-2 px-3';
            msg.textContent = 'Server communications error. Badge authentication failure.';
            
            if (window.showToast) {
                window.showToast("kiosk connection lost. Retrying standard checks...", "danger");
            }
        });
    }

    function updateRecentScans() {
        const container = document.getElementById('recentScans');
        if (recentScans.length === 0) { 
            container.innerHTML = `
                <div class="text-center text-muted py-4">
                    <p class="mb-0" style="font-size: 12.5px;">Kiosk idle. Scan cards to track instant sessions.</p>
                </div>`; 
            return; 
        }
        
        container.innerHTML = recentScans.slice(0, 10).map(s => {
            const isCheckIn = s.type === 'check_in';
            const typeLabel = isCheckIn ? 'CLOCK IN' : 'CLOCK OUT';
            const typeColor = isCheckIn ? 'success' : 'info';
            
            return `
            <div class="d-flex justify-content-between align-items-center py-2.5 border-bottom border-light fade-in" style="font-size: 13px;">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="stat-icon ${typeColor}" style="width: 32px; height: 32px; font-size: 13px; border-radius: 8px; flex-shrink: 0;">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">${s.name}</div>
                        <div class="text-muted font-monospace" style="font-size: 10px;">${s.code}</div>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge badge-${typeColor}-subtle uppercase d-block font-monospace mb-1" style="font-size: 9px; padding: 3px 6px;">${typeLabel}</span>
                    <span class="text-muted font-monospace" style="font-size: 10.5px;">${s.time}</span>
                </div>
            </div>`;
        }).join('');
    }
</script>
@endpush

