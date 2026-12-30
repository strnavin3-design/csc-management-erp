<?php

namespace App\Livewire\Backups;

use App\Models\Backup;
use App\Services\AuditService;
use App\Services\BackupService;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Database Backups')]
class BackupManager extends Component
{
    public string $notes = '';

    public function createBackup(): void
    {
        abort_unless(auth()->user()->can('backups.manage'), 403);
        try {
            $b = BackupService::createDatabaseBackup($this->notes ?: 'Manual backup from ERP panel');
            $this->notes = '';
            session()->flash('toast_success', "Backup {$b->filename} created ({$b->human_size}).");
        } catch (\Throwable $e) {
            session()->flash('toast_error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function deleteBackup(int $id): void
    {
        abort_unless(auth()->user()->can('backups.manage'), 403);
        $b = Backup::query()->findOrFail($id);
        Storage::disk($b->disk)->delete($b->path);
        $name = $b->filename;
        $b->delete();
        AuditService::log('updated', 'backups', "Deleted backup file {$name}", null, $name);
        session()->flash('toast_success', "Backup {$name} deleted.");
    }

    public function render()
    {
        return view('livewire.backups.backup-manager', [
            'backups' => Backup::query()->with('creator')->orderByDesc('id')->get(),
        ]);
    }
}
