<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature   = 'backup:run';
    protected $description = 'Backup database ke file SQL (dijadwalkan tiap 24 jam)';

    public function handle(): int
    {
        $dbHost = config('database.connections.mysql.host', '127.0.0.1');
        $dbPort = config('database.connections.mysql.port', '3306');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');

        $filename  = 'backup_' . now()->format('Y-m-d_His') . '.sql';
        $backupDir = storage_path('app/backups');

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filepath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $cmd = sprintf(
            'mysqldump --host=%s --port=%s --user=%s --password=%s %s > %s 2>&1',
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($filepath)
        );

        exec($cmd, $output, $returnCode);

        if ($returnCode === 0) {
            $this->info("✅ Backup berhasil: {$filename}");
            // Hapus backup > 7 hari
            foreach (glob($backupDir . '/backup_*.sql') as $file) {
                if (filemtime($file) < strtotime('-7 days')) {
                    unlink($file);
                    $this->line("🗑  Dihapus: " . basename($file));
                }
            }
        } else {
            $this->error('❌ Backup gagal: ' . implode("\n", $output));
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
