<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiComponentsTest extends TestCase
{
    use InteractsWithViews;
    use RefreshDatabase;

    public function test_status_badge_renders_all_nine_statuses_and_overdue_indicator(): void
    {
        $statuses = [
            'pending_doc_check' => 'Menunggu Verifikasi Berkas',
            'revision_needed' => 'Perlu Revisi Dokumen',
            'awaiting_helper_check' => 'Menunggu Cek Fisik Bantuan',
            'origin_clearance' => 'Proses Cabut Berkas & e-Fiskal',
            'dest_registration' => 'Registrasi Samsat Tujuan',
            'awaiting_payment' => 'Menunggu Pembayaran PNBP',
            'payment_verification' => 'Verifikasi Pembayaran',
            'completed' => 'Mutasi Selesai',
            'rejected' => 'Pengajuan Ditolak',
        ];

        foreach ($statuses as $status => $label) {
            $view = $this->blade('<x-status-badge :status="$status" />', ['status' => $status]);
            $view->assertSee($label);
            $view->assertDontSee('Melewati Batas Waktu');
        }

        $overdueView = $this->blade(
            '<x-status-badge status="pending_doc_check" :sla-deadline="$deadline" :show-sla="true" />',
            ['deadline' => Carbon::now()->subHours(2)]
        );
        $overdueView->assertSee('Menunggu Verifikasi Berkas');
        $overdueView->assertSee('Melewati Batas Waktu');
        $overdueView->assertSee('Terlambat');

        $futureView = $this->blade(
            '<x-status-badge status="pending_doc_check" :sla-deadline="$deadline" :show-sla="true" />',
            ['deadline' => Carbon::now()->addHours(4)]
        );
        $futureView->assertDontSee('Melewati Batas Waktu');
        $futureView->assertSee('Sisa');
    }

    public function test_toast_component_renders_session_flash_messages_without_browser_alert(): void
    {
        $this->session([
            'success' => 'Berkas mutasi berhasil diverifikasi.',
            'error' => 'Berkas ini baru saja diproses oleh petugas lain.',
            'warning' => 'Dokumen BPKB perlu diperiksa ulang.',
        ]);

        $view = $this->blade('<x-toast />');

        $view->assertSee('Berkas mutasi berhasil diverifikasi.');
        $view->assertSee('Berkas ini baru saja diproses oleh petugas lain.');
        $view->assertSee('Dokumen BPKB perlu diperiksa ulang.');
        $view->assertSee('Tutup notifikasi');
        $view->assertDontSee('window.alert');
    }

    public function test_empty_state_renders_title_description_and_action_link(): void
    {
        $view = $this->blade(
            '<x-empty-state title="Belum ada pengajuan mutasi" description="Silakan buat pengajuan baru untuk memulai proses." action-label="Ajukan Mutasi" action-href="/pemohon/pengajuan/baru" icon="inbox" />'
        );

        $view->assertSee('Belum ada pengajuan mutasi');
        $view->assertSee('Silakan buat pengajuan baru untuk memulai proses.');
        $view->assertSee('Ajukan Mutasi');
        $view->assertSee('/pemohon/pengajuan/baru');
    }

    public function test_selaras_layout_renders_cleanly_for_guest_and_authenticated_users(): void
    {
        $appName = config('app.name', 'SELARAS');

        $guestView = $this->blade(
            '<x-selaras-layout title="Beranda"><p>Konten Publik</p></x-selaras-layout>'
        );

        $guestView->assertSee("Beranda — {$appName}");
        $guestView->assertSee('SELARAS');
        $guestView->assertSee('Konten Publik');
        $guestView->assertSee('Kalkulator PNBP');
        $guestView->assertSee('Masuk');

        $user = User::factory()->create(['name' => 'Budi Santoso']);

        $authView = $this->actingAs($user)->blade(
            '<x-selaras-layout title="Portal Pemohon"><p>Konten Pemohon</p></x-selaras-layout>'
        );

        $authView->assertSee("Portal Pemohon — {$appName}");
        $authView->assertSee('Budi Santoso');
        $authView->assertSee('Konten Pemohon');
    }

    public function test_all_shared_web_layouts_render_unified_wave_backdrop_and_no_slop_tokens(): void
    {
        $user = User::factory()->create(['name' => 'Citra Dewi']);

        $selarasHtml = (string) $this->actingAs($user)->blade(
            '<x-selaras-layout title="Uji Gelombang"><p>Uji Selaras</p></x-selaras-layout>'
        );
        $appHtml = (string) $this->actingAs($user)->blade(
            '<x-app-layout><x-slot name="header"><h1>Profil</h1></x-slot><p>Uji App</p></x-app-layout>'
        );
        $guestHtml = (string) $this->blade(
            '<x-guest-layout><p>Uji Tamu</p></x-guest-layout>'
        );

        foreach ([$selarasHtml, $appHtml, $guestHtml] as $html) {
            $this->assertStringContainsString('viewBox="0 0 1440 320"', $html);
            $this->assertStringContainsString('viewBox="0 0 1440 180"', $html);
            $this->assertStringContainsString('bg-[#142B4F]', $html);

            foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black', 'window.alert(', 'window.confirm('] as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $html);
            }
        }
    }
}
