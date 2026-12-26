<?php

namespace App\Console\Commands;

use App\Support\DemoContent;
use DomainException;
use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;

class RemoveDemoCommand extends Command
{
    use ConfirmableTrait;

    protected $signature = 'demo:remove {--force : Jalankan tanpa konfirmasi di server produksi}';

    protected $description = 'Hapus semua data contoh yang dipasang oleh demo:install';

    public function handle(DemoContent $demo): int
    {
        if (! $this->confirmToProceed()) {
            return self::FAILURE;
        }

        try {
            $result = $demo->remove();
        } catch (DomainException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info($result['deleted'].' data contoh dihapus.');
        foreach ($result['kept'] as $title) {
            $this->line('Dipertahankan karena sudah Anda ubah: '.$title);
        }

        return self::SUCCESS;
    }
}
