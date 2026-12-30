<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Models\CustomerDocument;
use App\Services\AuditService;
use App\Support\BranchContext;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    public function downloadBackup(Backup $backup): StreamedResponse
    {
        if (! Storage::disk($backup->disk)->exists($backup->path)) {
            abort(404, 'Backup file not found on disk.');
        }

        AuditService::log('exported', 'backups', "Downloaded database backup {$backup->filename}", $backup, $backup->filename);

        return Storage::disk($backup->disk)->download($backup->path, $backup->filename);
    }

    public function downloadCustomerDocument(CustomerDocument $document): StreamedResponse
    {
        $document->load('customer');
        BranchContext::authorizeBranchAccess($document->customer->branch_id);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
