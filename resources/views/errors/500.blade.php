<x-error-page
    code="500"
    badge="Gangguan Layanan"
    title="Terjadi Gangguan Sistem Sementara"
    description="Permintaan Anda belum dapat diproses saat ini karena kendala teknis internal di server."
    hint="Tidak ada data transaksi yang diubah secara parsial. Silakan coba kembali beberapa saat lagi atau kembali ke halaman utama."
    primary-label="Kembali ke Beranda"
    :primary-href="url('/')"
/>
