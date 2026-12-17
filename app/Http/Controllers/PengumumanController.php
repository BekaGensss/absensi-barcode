<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\AnnouncementNotification;
use Illuminate\Support\Facades\Notification;

class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar pengumuman.
     */
    public function index()
    {
        $pengumuman = Pengumuman::all();
        $validUserEmails = User::whereIn('role', ['admin', 'guru', 'wali_kelas'])
            ->where('email', 'not like', '%.test')
            ->pluck('email')
            ->values();
        return view('pengumuman.index', compact('pengumuman', 'validUserEmails'));
    }

    /**
     * Menampilkan form untuk membuat pengumuman baru.
     */
    public function create()
    {
        return view('pengumuman.create');
    }

    /**
     * Menyimpan pengumuman baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ]);
        
        $pengumuman = Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengumuman (tidak digunakan).
     */
    public function show(Pengumuman $pengumuman)
    {
        // Metode ini tidak digunakan karena pengumuman langsung ditampilkan di halaman index
    }

    /**
     * Menampilkan form untuk mengedit pengumuman.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Memperbarui pengumuman.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ]);

        $pengumuman->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Menghapus pengumuman.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
    
    /**
     * Mengirim semua pengumuman aktif ke semua user dengan peran 'admin' dan 'guru'.
     */
    public function sendAll()
    {
        $active_announcements = Pengumuman::where('is_active', true)->get();
        $recipients = User::whereIn('role', ['admin', 'guru', 'wali_kelas'])
            ->where('email', 'not like', '%.test')
            ->get();

        if ($active_announcements->isEmpty() || $recipients->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada pengumuman aktif atau penerima email yang valid.');
        }

        $sentCount = 0;
        $failedCount = 0;

        foreach ($active_announcements as $announcement) {
            foreach ($recipients as $recipient) {
                try {
                    Notification::send($recipient, new AnnouncementNotification($announcement));
                    $sentCount++;
                } catch (\Throwable $e) {
                    $failedCount++;
                }
            }
        }

        if ($sentCount === 0) {
            return redirect()->back()->with('error', 'Gagal mengirim email. Periksa konfigurasi SMTP di .env.');
        }

        $msg = "Berhasil mengirim {$sentCount} email pengumuman.";
        if ($failedCount > 0) {
            $msg .= " ({$failedCount} gagal terkirim.)";
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Mengirim pengumuman ke alamat email yang spesifik.
     */
    public function sendManual(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'email_tujuan' => 'required|email',
        ]);

        try {
            Notification::route('mail', $request->email_tujuan)->notify(new AnnouncementNotification($pengumuman));
            return redirect()->back()->with('success', 'Pengumuman berhasil dikirim ke ' . $request->email_tujuan);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengirim email ke ' . $request->email_tujuan . '. Periksa App Password SMTP di .env.');
        }
    }

    /**
     * Mengirim pengumuman ke beberapa alamat email.
     */
    public function sendToMultiple(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'emails' => 'required|string',
        ]);

        $emails = array_filter(array_map('trim', explode(',', $request->emails)), function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        });

        if (empty($emails)) {
            return redirect()->back()->with('error', 'Tidak ada alamat email yang valid.');
        }

        $sentCount = 0;
        $failedCount = 0;

        foreach ($emails as $email) {
            try {
                Notification::route('mail', $email)->notify(new AnnouncementNotification($pengumuman));
                $sentCount++;
            } catch (\Throwable $e) {
                $failedCount++;
            }
        }

        if ($sentCount === 0) {
            return redirect()->back()->with('error', 'Gagal mengirim email. Periksa konfigurasi App Password SMTP di .env.');
        }

        $msg = "Pengumuman berhasil dikirim ke {$sentCount} email.";
        if ($failedCount > 0) {
            $msg .= " ({$failedCount} gagal terkirim.)";
        }

        return redirect()->back()->with('success', $msg);
    }
}
