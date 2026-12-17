<?php

namespace App\Notifications;

use App\Models\Pengumuman;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AnnouncementNotification extends Notification
{
    use Queueable;

    protected $pengumuman;

    public function __construct(Pengumuman $pengumuman)
    {
        $this->pengumuman = $pengumuman;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $namaSekolah = Setting::where('key', 'nama_sekolah')->value('value') ?: config('app.name', 'Sistem Absensi Sekolah');
        $tanggal = $this->pengumuman->created_at
            ? Carbon::parse($this->pengumuman->created_at)->translatedFormat('l, d F Y')
            : Carbon::now()->translatedFormat('l, d F Y');

        $sapaan = !empty($notifiable->name)
            ? 'Halo, ' . $notifiable->name . '!'
            : 'Halo, Bapak/Ibu & Warga Sekolah!';

        return (new MailMessage)
            ->subject('Pengumuman Sekolah: ' . $this->pengumuman->judul)
            ->greeting($sapaan)
            ->line("Berikut kami sampaikan pengumuman terbaru dari **{$namaSekolah}** pada tanggal {$tanggal}:")
            ->line('**Judul:** ' . $this->pengumuman->judul)
            ->line($this->pengumuman->isi)
            ->action('Buka Portal Sekolah', url('/'))
            ->line('Terima kasih atas perhatian dan kerja samanya.')
            ->salutation("Hormat kami,\n{$namaSekolah}");
    }
}
