<x-error-page
    code="419"
    badge="Keamanan Sesi Formulir"
    title="Sesi Formulir Kedaluwarsa"
    description="Token keamanan formulir telah habis masa berlakunya karena halaman terlalu lama tidak aktif."
    hint="Silakan muat ulang halaman atau masuk kembali ke portal SELARAS sebelum mengirimkan formulir."
    primary-label="Muat Ulang Halaman Masuk"
    :primary-href="url('/login')"
    secondary-label="Kembali ke Beranda"
    :secondary-href="url('/')"
/>
