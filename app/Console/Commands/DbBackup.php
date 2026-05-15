<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DbBackup extends Command
{
    protected $signature = 'db:backup {--disk=local : Disk to store backup}';
    protected $description = 'Backup the MySQL database to a SQL file';

    public function handle()
    {
        $db = config('database.connections.mysql');
        $filename = 'backup-' . $db['database'] . '-' . now()->format('Y-m-d-H-i-s') . '.sql';
        $disk = Storage::disk($this->option('disk'));

        $command = sprintf(
            '"%s" --host=%s --port=%s --user=%s --password=%s %s > "%s"',
            trim(`where mysqldump 2>NUL`),
            $db['host'],
            $db['port'],
            $db['username'],
            $db['password'],
            $db['database'],
            storage_path('app/' . $filename)
        );

        $returnVar = null;
        $output = null;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            $this->error('Backup failed.');
            return 1;
        }

        $this->info("Database backup saved: {$filename}");
        return 0;
    }
}
