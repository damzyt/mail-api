<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendEmailRequest;
use App\Jobs\SendEmailJob;
use App\Models\EmailLog;
use Illuminate\Support\Str;

class EmailController extends Controller
{
    public function send(SendEmailRequest $request)
    {
        $clientId = $request->client_id;
        $validated = $request->validated();
        
        $type = $validated['type'];
        $userIp = $validated['user_ip'];
        $userLocale = $validated['locale'] ?? 'pl';
        
        // Zbieranie danych (luzem + z tablicy data)
        $explicitData = $validated['data'] ?? [];
        $allRequestData = $request->all();
        $systemFields = ['email', 'type', 'locale', 'user_ip', 'client_id', 'data'];
        $implicitData = array_diff_key($allRequestData, array_flip($systemFields));
        $payloadData = array_merge($implicitData, $explicitData);
        
        $payloadData['user_email'] = $validated['email'];
        $payloadData['user_ip'] = $userIp;
        $payloadData['mail_type'] = $type;

        $batchId = (string) Str::uuid();
        $eventConfig = config("mail_events.{$type}");

        // 1. Wysyłka do Użytkownika
        if (!empty($eventConfig['user_template'])) {
            $this->dispatchSyncEmail(
                $batchId, $clientId, 'user', $validated['email'], 
                $eventConfig['user_template'], $userLocale, $userIp, $payloadData
            );
        }

        // 2. Wysyłka do Adminów
        if (!empty($eventConfig['admin_template'])) {
            $admins = config("clients.{$clientId}.admins", []);
            $adminLocale = config("clients.{$clientId}.admin_locale", 'pl');

            foreach ($admins as $adminEmail) {
                $this->dispatchSyncEmail(
                    $batchId, $clientId, 'admin', $adminEmail, 
                    $eventConfig['admin_template'], $adminLocale, $userIp, $payloadData
                );
            }
        }

        return response()->json([
            'status' => 'success', 
            'message' => 'Emails sent successfully', 
            'batch_id' => $batchId
        ]);
    }

    private function dispatchSyncEmail($batchId, $clientId, $type, $recipient, $template, $locale, $userIp, $data)
    {
        $log = EmailLog::create([
            'batch_id' => $batchId,
            'client_id' => $clientId,
            'type' => $type,
            'recipient' => $recipient,
            'template_key' => $template,
            'locale' => $locale,
            'user_ip' => $userIp,
            'status' => 'processing',
            'payload_data' => $data,
        ]);

        // ZMIANA: dispatchSync zamiast dispatch - wysyłka natychmiastowa
        SendEmailJob::dispatchSync($log->id, $clientId, $recipient, $template, $data, $locale);
    }
}