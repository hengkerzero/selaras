<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Komponen layout utama SELARAS (<x-selaras-layout>) untuk halaman publik, pemohon, dan petugas.
 */
class SelarasLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public bool $minimal = false,
        public ?string $backHref = null,
        public string $backLabel = 'Kembali ke Beranda',
    ) {}

    /**
     * Render template resources/views/layouts/selaras.blade.php.
     */
    public function render(): View
    {
        return view('layouts.selaras');
    }
}
