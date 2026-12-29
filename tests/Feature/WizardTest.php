<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Alur penuh wizard dijalankan lewat peramban pada salinan terpisah; di sini hanya pagarnya. */
class WizardTest extends TestCase
{
    public function test_semua_alamat_diarahkan_ke_wizard_sebelum_terpasang(): void
    {
        config(['smartvillage.uji_wizard' => true]);
        $this->get('/')->assertRedirect(url('install'));
        $this->get('/sistem/pengguna')->assertRedirect(url('install'));
        $this->get('/install/7')->assertRedirect(route('install', 1));
        $this->post('/install/7', [])->assertNotFound();
    }

    public function test_wizard_terkunci_setelah_terpasang(): void
    {
        $this->get('/install')->assertNotFound();
        $this->post('/install/1')->assertNotFound();
    }
}
