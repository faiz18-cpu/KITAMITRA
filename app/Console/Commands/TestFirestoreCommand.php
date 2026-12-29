<?php

namespace App\Console\Commands;

use App\Services\FirestoreService;
use Illuminate\Console\Command;
use Throwable;

class TestFirestoreCommand extends Command
{
    protected $signature = 'firestore:test';

    protected $description = 'Uji koneksi REST dan tulis hapus dokumen test Firestore';

    public function handle(FirestoreService $firestore): int
    {
        try {
            $firestore->testConnection();
            $this->info('Koneksi Firestore berhasil.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error('Koneksi Firestore gagal: '.$exception->getMessage());

            return self::FAILURE;
        }
    }
}
