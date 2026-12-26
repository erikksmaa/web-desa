<?php

namespace App\Console\Commands;

use App\Support\DemoContent;
use DomainException;
use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;

class InstallDemoCommand extends Command
{
    use ConfirmableTrait;

    protected $signature = 'demo:install {--force : Jalankan tanpa konfirmasi di server produksi}';

    protected $description = 'Isi website dengan berita, agenda, foto, dan data contoh';

    public function handle(DemoContent $demo): int
    {
        if (! $this->confirmToProceed()) {
            return self::FAILURE;
        }

        try {
            $result = $demo->install();
        } catch (DomainException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info($result['created'].' data contoh terpasang. Hapus lagi dengan: php artisan demo:remove');
        if ($result['hidden']) {
            $this->line($result['hidden'].' data bertanda (Contoh) dari seeder lama disembunyikan dan akan tampil lagi setelah demo:remove.');
        }

        return self::SUCCESS;
    }
}
