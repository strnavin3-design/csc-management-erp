<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDO;

class BackupService
{
    public static function createDatabaseBackup(?string $notes = null, ?int $userId = null): Backup
    {
        $disk = config('csc.backup_disk', 'local');
        $folder = trim(config('csc.backup_path', 'backups'), '/');
        $driver = DB::getDriverName();
        $timestamp = now()->format('Ymd_His');
        $filename = "csc_erp_backup_{$driver}_{$timestamp}.sql";
        $relativePath = "{$folder}/{$filename}";

        Storage::disk($disk)->makeDirectory($folder);
        $fullPath = Storage::disk($disk)->path($relativePath);

        $pdo = DB::connection()->getPdo();
        $handle = fopen($fullPath, 'wb');
        if ($handle === false) {
            throw new \RuntimeException("Unable to open backup file for writing: {$relativePath}");
        }

        try {
            fwrite($handle, "-- CSC Management System ERP Database Backup\n");
            fwrite($handle, "-- Generated: " . now()->toDateTimeString() . "\n");
            fwrite($handle, "-- Driver: {$driver}\n");
            fwrite($handle, "-- Note: Strictly excludes any Aadhaar biometrics, PINs, or OTPs (never stored).\n\n");

            if ($driver === 'mysql') {
                fwrite($handle, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");
                $tables = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')->fetchAll(PDO::FETCH_NUM);

                foreach ($tables as $row) {
                    $table = $row[0];
                    $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
                    fwrite($handle, "-- Table: `{$table}`\n");
                    fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
                    fwrite($handle, $createRow[1] . ";\n\n");

                    $stmt = $pdo->query("SELECT * FROM `{$table}`");
                    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $cols = array_map(fn ($c) => "`{$c}`", array_keys($data));
                        $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($data));
                        fwrite($handle, "INSERT INTO `{$table}` (" . implode(', ', $cols) . ') VALUES (' . implode(', ', $vals) . ");\n");
                    }
                    fwrite($handle, "\n");
                }
                fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            } else {
                fwrite($handle, "PRAGMA foreign_keys=OFF;\nBEGIN TRANSACTION;\n\n");
                $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($tables as $t) {
                    $table = $t['name'];
                    fwrite($handle, "DROP TABLE IF EXISTS \"{$table}\";\n{$t['sql']};\n");
                    $stmt = $pdo->query("SELECT * FROM \"{$table}\"");
                    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $cols = array_map(fn ($c) => "\"{$c}\"", array_keys($data));
                        $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($data));
                        fwrite($handle, "INSERT INTO \"{$table}\" (" . implode(', ', $cols) . ') VALUES (' . implode(', ', $vals) . ");\n");
                    }
                    fwrite($handle, "\n");
                }
                fwrite($handle, "COMMIT;\nPRAGMA foreign_keys=ON;\n");
            }
        } finally {
            fclose($handle);
        }

        $sizeBytes = filesize($fullPath) ?: 0;
        $sha256 = hash_file('sha256', $fullPath) ?: null;

        $backup = Backup::query()->create([
            'filename' => $filename,
            'disk' => $disk,
            'path' => $relativePath,
            'size_bytes' => $sizeBytes,
            'sha256' => $sha256,
            'driver' => $driver,
            'status' => 'completed',
            'notes' => $notes,
            'created_by' => $userId ?? Auth::id(),
        ]);

        AuditService::log(
            action: 'backup',
            module: 'backups',
            description: "Created database backup {$filename} ({$backup->human_size})",
            auditable: $backup,
            referenceNo: $filename,
            newValues: ['size_bytes' => $sizeBytes, 'sha256' => $sha256, 'driver' => $driver],
            userId: $userId
        );

        return $backup;
    }
}
