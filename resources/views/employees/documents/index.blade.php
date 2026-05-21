@extends('layouts.app')

@section('title', $employee->full_name . ' — Document Vault')

@push('styles')
<style>
    .doc-card {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    .doc-card:hover {
        box-shadow: var(--smarthr-shadow-hover);
        transform: translateY(-3px);
    }
    .doc-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .doc-icon.pdf    { background: #fee2e2; color: #dc2626; }
    .doc-icon.image  { background: #dbeafe; color: #2563eb; }
    .doc-icon.word   { background: #dbeafe; color: #1d4ed8; }
    .doc-icon.other  { background: #f1f5f9; color: #64748b; }
    .verified-badge {
        background: #d1fae5;
        color: #065f46;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .unverified-badge {
        background: #fef3c7;
        color: #92400e;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .expiry-warn {
        background: #fee2e2;
        color: #991b1b;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
    }
    .upload-zone {
        border: 2px dashed var(--smarthr-border);
        border-radius: var(--smarthr-radius-md);
        padding: 32px;
        text-align: center;
        cursor: pointer;
        transition: var(--smarthr-transition);
        background: #f8fafc;
    }
    .upload-zone:hover, .upload-zone.drag-over {
        border-color: var(--smarthr-primary);
        background: rgba(79, 70, 229, 0.03);
    }
    .required-pill {
        background: #fee2e2;
        color: #991b1b;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    {{-- Header --}}
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Document Vault</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('employees.index') }}">Employees</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('employees.show', $employee->uuid) }}">{{ $employee->full_name }}</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Documents</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            @can('upload-documents')
            <button class="btn btn-smarthr shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                <i class="bi bi-cloud-arrow-up-fill"></i> Upload Document
            </button>
            @endcan
            <a href="{{ route('employees.show', $employee->uuid) }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Back to Profile
            </a>
        </div>
    </div>

    {{-- Employee Summary Bar --}}
    <div class="smarthr-card shadow-sm mb-4 p-3">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->full_name }}"
                 class="rounded-circle border" width="48" height="48" style="object-fit: cover;">
            <div>
                <div class="fw-bold text-dark" style="font-size: 15px;">{{ $employee->full_name }}</div>
                <div class="text-muted" style="font-size: 12px;">
                    {{ $employee->employee_code }} &bull; {{ $employee->designation?->name ?? 'N/A' }} &bull; {{ $employee->department?->name ?? 'N/A' }}
                </div>
            </div>
            <div class="ms-auto d-flex gap-3 text-center d-none d-md-flex">
                <div>
                    <div class="text-muted" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Total Docs</div>
                    <div class="fw-bold text-dark" style="font-size: 18px;">{{ $documents->count() }}</div>
                </div>
                <div class="border-start ps-3">
                    <div class="text-muted" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Verified</div>
                    <div class="fw-bold text-success" style="font-size: 18px;">{{ $documents->where('is_verified', true)->count() }}</div>
                </div>
                <div class="border-start ps-3">
                    <div class="text-muted" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Expiring</div>
                    <div class="fw-bold text-warning" style="font-size: 18px;">
                        {{ $documents->filter(fn($d) => $d->expiry_date && $d->expiry_date->isFuture() && $d->expiry_date->diffInDays(now()) < 30)->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Document Grid --}}
    @if($documents->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-folder2-open"></i>
            </div>
            <h5>No Documents Uploaded</h5>
            <p>This employee's document vault is empty. Upload Aadhaar, PAN, contracts, and other important documents to keep a complete record.</p>
            @can('upload-documents')
            <button class="btn btn-smarthr" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                <i class="bi bi-cloud-arrow-up-fill"></i> Upload First Document
            </button>
            @endcan
        </div>
    @else
        <div class="row g-3">
            @foreach($documents as $doc)
                @php
                    $ext = strtolower(pathinfo($doc->file_name, PATHINFO_EXTENSION));
                    $iconClass = match(true) {
                        in_array($ext, ['pdf'])              => 'pdf',
                        in_array($ext, ['jpg','jpeg','png']) => 'image',
                        in_array($ext, ['doc','docx'])       => 'word',
                        default                              => 'other',
                    };
                    $iconName = match($iconClass) {
                        'pdf'   => 'bi-file-earmark-pdf-fill',
                        'image' => 'bi-file-earmark-image-fill',
                        'word'  => 'bi-file-earmark-word-fill',
                        default => 'bi-file-earmark-fill',
                    };
                    $isExpired  = $doc->is_expired;
                    $expiringSoon = $doc->expiry_date && !$isExpired && $doc->expiry_date->diffInDays(now()) < 30;
                @endphp
                <div class="col-sm-6 col-lg-4" id="doc-card-{{ $doc->uuid }}">
                    <div class="doc-card p-3 h-100">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="doc-icon {{ $iconClass }}">
                                <i class="bi {{ $iconName }}"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;" title="{{ $doc->title }}">
                                    {{ $doc->title }}
                                </div>
                                <div class="text-muted" style="font-size: 11.5px;">
                                    {{ $doc->category?->name ?? 'Uncategorized' }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">{{ $doc->file_size_formatted }}</div>
                            </div>
                        </div>

                        {{-- Status Badges --}}
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @if($doc->is_verified)
                                <span class="verified-badge"><i class="bi bi-shield-check"></i> Verified</span>
                            @else
                                <span class="unverified-badge"><i class="bi bi-clock"></i> Pending</span>
                            @endif

                            @if($isExpired)
                                <span class="expiry-warn"><i class="bi bi-exclamation-triangle-fill"></i> Expired</span>
                            @elseif($expiringSoon)
                                <span class="expiry-warn"><i class="bi bi-exclamation-circle"></i> Expiring Soon</span>
                            @endif
                        </div>

                        {{-- Meta info --}}
                        <div class="border-top pt-2 mb-3" style="font-size: 11.5px; color: var(--smarthr-text-muted);">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-person"></i>
                                <span>Uploaded by {{ $doc->uploadedByUser?->name ?? 'System' }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-calendar3"></i>
                                <span>{{ $doc->created_at->format('d M Y') }}</span>
                            </div>
                            @if($doc->expiry_date)
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar-x {{ $isExpired ? 'text-danger' : ($expiringSoon ? 'text-warning' : '') }}"></i>
                                    <span class="{{ $isExpired ? 'text-danger fw-bold' : ($expiringSoon ? 'text-warning fw-semibold' : '') }}">
                                        Expires {{ $doc->expiry_date->format('d M Y') }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex gap-2 border-top pt-2">
                            <a href="{{ route('documents.download', $doc->uuid) }}"
                               class="btn btn-sm btn-light border flex-grow-1" style="font-size: 12px; font-weight: 600;">
                                <i class="bi bi-download"></i> Download
                            </a>
                            @can('manage-documents')
                                @unless($doc->is_verified)
                                <button class="btn btn-sm btn-light border text-success btn-verify-doc"
                                        data-uuid="{{ $doc->uuid }}" title="Verify Document" style="width: 34px;">
                                    <i class="bi bi-shield-check"></i>
                                </button>
                                @endunless
                                <button class="btn btn-sm btn-light border text-danger btn-delete-doc"
                                        data-uuid="{{ $doc->uuid }}" title="Delete Document" style="width: 34px;">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            @endcan
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Upload Document Modal --}}
@can('upload-documents')
<div class="modal fade" id="uploadDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title display-font"><i class="bi bi-cloud-arrow-up-fill me-2 text-indigo"></i>Upload Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('employees.documents.store', $employee->uuid) }}" method="POST" enctype="multipart/form-data" id="uploadDocForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Document Category <span class="text-danger">*</span></label>
                        <select name="document_category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">
                                    {{ $cat->name }}
                                    @if($cat->is_required) (Required) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Document Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Aadhaar Card — John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File <span class="text-danger">*</span></label>
                        <div class="upload-zone" id="uploadZone" onclick="document.getElementById('docFileInput').click()">
                            <i class="bi bi-cloud-arrow-up text-muted" style="font-size: 32px;"></i>
                            <div class="fw-bold text-dark mt-2" id="uploadZoneLabel">Click to browse or drag & drop</div>
                            <div class="text-muted" style="font-size: 12px;">PDF, JPG, PNG, DOCX — Max 10MB</div>
                        </div>
                        <input type="file" name="file" id="docFileInput" class="d-none"
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Expiry Date <span class="text-muted">(optional)</span></label>
                            <input type="date" name="expiry_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notes <span class="text-muted">(optional)</span></label>
                            <input type="text" name="notes" class="form-control" placeholder="Any notes...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-smarthr" id="uploadSubmitBtn">
                        <i class="bi bi-cloud-arrow-up-fill"></i> Upload Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // File input label update + drag-drop
    const fileInput = document.getElementById('docFileInput');
    const uploadZone = document.getElementById('uploadZone');
    const uploadLabel = document.getElementById('uploadZoneLabel');

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files[0]) {
                uploadLabel.textContent = this.files[0].name;
                uploadZone.style.borderColor = '#4f46e5';
            }
        });
    }
    if (uploadZone) {
        uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); uploadZone.classList.add('drag-over'); });
        uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('drag-over'));
        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('drag-over');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                uploadLabel.textContent = e.dataTransfer.files[0].name;
                uploadZone.style.borderColor = '#4f46e5';
            }
        });
    }

    // Verify Document (AJAX)
    $(document).on('click', '.btn-verify-doc', function() {
        const btn     = $(this);
        const docUuid = btn.data('uuid');

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
        $.ajax({
            url:  `/documents/${docUuid}/verify`,
            type: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(res) {
                if (res.success) {
                    btn.closest('.doc-card').find('.unverified-badge')
                       .replaceWith(`<span class="verified-badge"><i class="bi bi-shield-check"></i> Verified</span>`);
                    btn.remove();
                    showPremiumToast(res.message, 'success');
                }
            },
            error: function(xhr) {
                showPremiumToast(xhr.responseJSON?.message || 'Verification failed', 'danger');
                btn.prop('disabled', false).html('<i class="bi bi-shield-check"></i>');
            }
        });
    });

    // Delete Document (AJAX with confirm modal)
    $(document).on('click', '.btn-delete-doc', function() {
        const btn     = $(this);
        const docUuid = btn.data('uuid');
        const cardId  = `doc-card-${docUuid}`;

        const modal = $(`
            <div class="modal fade" id="deleteDocModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                    <div class="modal-content shadow-lg border-0" style="border-radius: 16px;">
                        <div class="modal-body text-center p-4">
                            <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;color:#dc2626;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;font-size:24px;">
                                <i class="bi bi-trash3-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-2 display-font">Delete Document?</h5>
                            <p class="text-muted mb-4" style="font-size: 13px;">This document will be permanently removed from the vault. This action cannot be undone.</p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-secondary flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger flex-grow-1" id="confirmDeleteDocBtn">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `);
        $('body').append(modal);
        const modalObj = new bootstrap.Modal(document.getElementById('deleteDocModal'));
        modalObj.show();

        $('#confirmDeleteDocBtn').on('click', function() {
            $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url:  `/documents/${docUuid}`,
                type: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content'), _method: 'DELETE' },
                success: function(res) {
                    if (res.success) {
                        modalObj.hide();
                        $(`#${cardId}`).fadeOut(300, function() { $(this).remove(); });
                        showPremiumToast(res.message, 'success');
                    }
                },
                error: function(xhr) {
                    showPremiumToast(xhr.responseJSON?.message || 'Delete failed', 'danger');
                }
            });
        });
        document.getElementById('deleteDocModal').addEventListener('hidden.bs.modal', function() {
            $(this).remove();
        });
    });
});
</script>
@endpush
