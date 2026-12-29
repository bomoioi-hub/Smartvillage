<?php

use App\Support\Tenancy;
use Modules\Bumdes\Models\Bumdes;
use Modules\Bumdes\Services\JurnalService;

// Bagan akun standar disiapkan otomatis saat BUMDes pertama kali didaftarkan.
Bumdes::created(fn (Bumdes $b) => app(Tenancy::class)->runAs($b->village_id, fn () => app(JurnalService::class)->siapkanBagan()));
