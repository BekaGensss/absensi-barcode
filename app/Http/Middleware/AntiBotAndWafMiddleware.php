<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AntiBotAndWafMiddleware
{
    /**
     * User-Agent scanner/bot berbahaya yang langsung diblokir.
     */
    private const BLOCKED_BOT_AGENTS = [
        'sqlmap',
        'nikto',
        'nessus',
        'acunetix',
        'wpscan',
        'dirbuster',
        'gobuster',
        'masscan',
        'zgrab',
        'nuclei',
        'havij',
        'arachni',
        'wfuzz',
        'ffuf',
        'hydra',
        'netsparker',
        'openvas',
    ];

    /**
     * Pola serangan umum (SQLi, XSS, Path Traversal, Null Byte).
     */
    private const ATTACK_PATTERNS = [
        '/\x00/',
        '/\.\.[\/\\\\]\.\.[\/\\\\]/',
        '/<\s*script\b[^>]*>/i',
        '/javascript\s*:/i',
        '/\bon(error|load|mouseover|focus|click)\s*=\s*[\'"]/i',
        '/\bunion\s+(all\s+)?select\b/i',
        '/\b(information_schema|into\s+outfile|load_file\s*\()\b/i',
        '/\b(sleep|benchmark)\s*\(\s*\d+/i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $ua = strtolower((string) $request->userAgent());

        // 1. Blokir User-Agent scanner keamanan / bot jahat
        foreach (self::BLOCKED_BOT_AGENTS as $bot) {
            if ($ua !== '' && str_contains($ua, $bot)) {
                Log::warning('Blocked malicious bot/scanner request', [
                    'ip' => $request->ip(),
                    'ua' => $request->userAgent(),
                    'url' => $request->fullUrl(),
                ]);
                abort(403, 'Akses ditolak oleh sistem keamanan.');
            }
        }

        // 2. Proteksi Honeypot anti-bot pada form POST
        if ($request->isMethod('POST') && $request->filled('website_url')) {
            Log::warning('Bot honeypot triggered', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Permintaan terdeteksi sebagai bot otomatis.');
        }

        // 3. Inspeksi payload query & input non-password terhadap pola SQLi / XSS / Traversal
        $inputsToCheck = $request->except([
            'password',
            'password_confirmation',
            'current_password',
            '_token',
            '_method',
        ]);

        if ($this->containsAttackPayload($inputsToCheck)) {
            Log::warning('WAF blocked suspicious payload', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Permintaan diblokir karena mengandung karakter atau pola berbahaya.');
        }

        return $next($request);
    }

    private function containsAttackPayload(mixed $data): bool
    {
        if (is_array($data)) {
            foreach ($data as $value) {
                if ($this->containsAttackPayload($value)) {
                    return true;
                }
            }
            return false;
        }

        if (!is_string($data) || $data === '') {
            return false;
        }

        foreach (self::ATTACK_PATTERNS as $pattern) {
            if (preg_match($pattern, $data)) {
                return true;
            }
        }

        return false;
    }
}
