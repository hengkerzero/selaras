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
    ) {}

    /**
     * Render template resources/views/layouts/selaras.blade.php.
     */
    public function render(): View
    {
        return view('layouts.selaras');
    }
}
