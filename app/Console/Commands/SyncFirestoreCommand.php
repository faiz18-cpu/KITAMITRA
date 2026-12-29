<?php

namespace App\Console\Commands;

use App\Services\FirestoreService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SyncFirestoreCommand extends Command
{
    protected $signature = 'firestore:sync
        {--table=* : Nama tabel yang akan disinkronkan}
        {--dry-run : Periksa tabel tanpa menulis dokumen}';

    protected $description = 'Sinkronkan tabel MySQL ke Firebase Firestore';

    public function handle(FirestoreService $firestore): int
    {
        $excluded = [
            'migrations',
            'password_reset_tokens',
            'failed_jobs',
            'personal_access_tokens',
        ];

        $tables = $this->option('table');
        if (empty($tables)) {
            $tables = collect(Schema::getTableListing())
                ->reject(fn (string $table) => in_array($table, $excluded, true))
                ->values()
                ->all();
        }

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                $this->warn("Lewati: tabel {$table} tidak ditemukan.");
                continue;
            }

            $rows = DB::table($table)->get();
            $this->line("{$table}: {$rows->count()} baris");

            if ($this->option('dry-run')) {
                continue;
            }

            if ($rows->isEmpty()) {
                try {
                    $firestore->put($table, '__table_metadata', [
                        'table' => $table,
                        'row_count' => 0,
                        'empty_table' => true,
                        'synced_at' => now()->toIso8601String(),
                    ]);
                } catch (Throwable $exception) {
                    $this->error("Gagal membuat metadata {$table}: {$exception->getMessage()}");

                    return self::FAILURE;
                }

                continue;
            }

            foreach ($rows as $row) {
                $data = (array) $row;
                $documentId = (string) ($data['id'] ?? md5(json_encode($data)));

                try {
                    $firestore->put($table, $documentId, $data);
                } catch (Throwable $exception) {
                    $this->error("Gagal sinkronisasi {$table}/{$documentId}: {$exception->getMessage()}");

                    return self::FAILURE;
                }
            }
        }

        $this->info('Sinkronisasi Firestore selesai.');

        return self::SUCCESS;
    }
}
