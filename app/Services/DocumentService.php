<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    /**
     * Get all documents for an employee (with category and uploader).
     */
    public function getForEmployee(Employee $employee)
    {
        return $employee->documents()
            ->with(['category', 'uploadedByUser', 'verifiedByUser'])
            ->latest()
            ->get();
    }

    /**
     * Upload a new document for an employee.
     */
    public function upload(Employee $employee, array $data, UploadedFile $file): Document
    {
        $folderPath = 'documents/' . $employee->employee_code;
        $fileName   = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filePath   = $file->storeAs($folderPath, $fileName, 'public');

        return $employee->documents()->create([
            'document_category_id' => $data['document_category_id'],
            'title'                => $data['title'],
            'file_path'            => $filePath,
            'file_name'            => $file->getClientOriginalName(),
            'file_size'            => $file->getSize(),
            'mime_type'            => $file->getMimeType(),
            'expiry_date'          => $data['expiry_date'] ?? null,
            'notes'                => $data['notes'] ?? null,
            'uploaded_by'          => auth()->id(),
            'version'              => 1,
        ]);
    }

    /**
     * Update document metadata (no file replacement).
     */
    public function update(Document $document, array $data): Document
    {
        $document->update([
            'title'                => $data['title'] ?? $document->title,
            'document_category_id' => $data['document_category_id'] ?? $document->document_category_id,
            'expiry_date'          => $data['expiry_date'] ?? $document->expiry_date,
            'notes'                => $data['notes'] ?? $document->notes,
        ]);

        return $document->fresh();
    }

    /**
     * Verify a document as an HR/Admin user.
     */
    public function verify(Document $document, User $verifier): Document
    {
        $document->update([
            'is_verified'  => true,
            'verified_by'  => $verifier->id,
            'verified_at'  => now(),
        ]);

        return $document->fresh();
    }

    /**
     * Soft-delete a document and remove from storage.
     */
    public function delete(Document $document): void
    {
        // Remove physical file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();
    }

    /**
     * Get all active document categories.
     */
    public function getCategories()
    {
        return DocumentCategory::active()->orderBy('name')->get();
    }

    /**
     * Get document by UUID.
     */
    public function findByUuid(string $uuid): ?Document
    {
        return Document::with(['category', 'uploadedByUser', 'verifiedByUser', 'documentable'])
            ->where('uuid', $uuid)
            ->firstOrFail();
    }
}
