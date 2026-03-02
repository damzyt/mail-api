<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\BlacklistedIp;
use App\Models\EmailLog;

class ApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-Client-Token');
        
        // 1. Walidacja Tokenu
        $clientId = null;
        $clientConfig = null;

        foreach (config('clients') as $key => $config) {
            if (($config['token'] ?? '') === $token) {
                $clientId = $key;
                $clientConfig = $config;
                break;
            }
        }

        if (!$clientId) {
            return response()->json(['error' => 'Unauthorized or Invalid Token'], 401);
        }

        // Przekazujemy ID klienta dalej
        $request->merge(['client_id' => $clientId]);

        // 2. Konfiguracja Security
        $security = $clientConfig['security'] ?? [];
        $isDevMode = $security['dev_mode'] ?? false;

        // Jeśli NIE jesteśmy w trybie dev, sprawdzamy IP serwera
        if (!$isDevMode) {
            $requestIp = $request->ip();
            $allowedIps = $security['allowed_ips'] ?? [];
            if (!in_array($requestIp, $allowedIps) && !empty($allowedIps)) {
                return response()->json(['error' => 'Unauthorized Server IP'], 403);
            }
        }

        // 3. Sprawdzanie User IP (Rate Limit & Blacklist)
        // Pobieramy IP usera z body requestu (nie z nagłówków połączenia!)
        $userIp = $request->input('user_ip');

        if ($userIp && !$isDevMode) {
            // B. Rate Limit
            $limitCount = $security['rate_limit_count'] ?? 5;
            $limitMinutes = $security['rate_limit_minutes'] ?? 15;

            $count = EmailLog::where('user_ip', $userIp)
                ->where('created_at', '>=', now()->subMinutes($limitMinutes))
                ->whereIn('status', ['queued', 'sent'])
                ->count();

            if ($count >= $limitCount) {
                // Tutaj można by dodać logowanie próby spamu
                return response()->json(['error' => 'Rate limit exceeded'], 429);
            }
        }

        return $next($request);
    }
}