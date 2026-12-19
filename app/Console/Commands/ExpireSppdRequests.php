<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExpireSppdRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sppd:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengecek dan mengubah status SPPD menjadi EXPIRED jika melewati batas waktu tanpa mengunggah laporan.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Menggunakan scope 'expirable' dari model SppdRequest
        $count = \App\Models\SppdRequest::expirable()->update([
            'status' => \App\Models\SppdRequest::STATUS_EXPIRED
        ]);

        if ($count > 0) {
            $this->info("Berhasil mengubah {$count} SPPD menjadi EXPIRED.");
        } else {
            $this->info("Tidak ada SPPD yang perlu diexpire hari ini.");
        }
    }
}
