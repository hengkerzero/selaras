<x-error-page
    code="403"
    badge="Kebijakan Otorisasi Kantor"
    title="Akses Tidak Diizinkan"
    description="Anda tidak memiliki kewenangan untuk melihat atau memproses pengajuan maupun dokumen pada tahap kantor Samsat ini."
    hint="Kebijakan kewenangan kantor Samsat dan perlindungan berkas privat SELARAS membatasi akses hanya bagi pemilik kendaraan atau petugas Samsat pada kantor asal, bantuan, atau tujuan yang terlibat."
    primary-label="Kembali ke Beranda"
    :primary-href="url('/')"
    secondary-label="Masuk ke Portal"
    :secondary-href="url('/login')"
/>
