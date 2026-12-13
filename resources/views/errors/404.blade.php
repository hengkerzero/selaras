<x-error-page
    code="404"
    badge="Rute Tidak Ditemukan"
    title="Halaman Tidak Ditemukan"
    description="Tautan atau sumber daya yang Anda cari tidak tersedia, sudah dipindahkan, atau kode pengajuan tidak terdaftar."
    hint="Untuk memeriksa keabsahan Surat Jalan Sementara atau e-Fiskal tanpa login, gunakan fitur Verifikasi Publik dengan kode format MUT-YYYY-XXXXX."
    primary-label="Kembali ke Beranda"
    :primary-href="url('/')"
    secondary-label="Cek Verifikasi Publik"
    :secondary-href="url('/#verifikasi-publik')"
/>
