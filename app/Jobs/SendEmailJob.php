<?php

namespace App\Jobs;

use App\Helpers\EmailContentHelper;
use App\Models\EmailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected int $logId,
        protected string $clientId,
        protected string $recipient,
        protected string $templateKey,
        protected array $data,
        protected string $locale
    ) {}

    public function handle(): void
    {
        $logEntry = EmailLog::find($this->logId);
        if (!$logEntry) return;

        try {
            // 1. Wybór widoku
            $viewName = "emails.global.{$this->templateKey}";
            if (view()->exists("emails.{$this->clientId}.{$this->templateKey}")) {
                $viewName = "emails.{$this->clientId}.{$this->templateKey}";
            }
            
            if (!view()->exists($viewName)) {
                 throw new \Exception("View [$viewName] not found.");
            }

            // 2. Konfiguracja Klienta
            $clientConfig = config("clients.{$this->clientId}");
            
            // Pobieramy nazwę mailera
            $mailerName = $clientConfig['mailer'] ?? 'smtp';
            
            // Pobieramy 'From Name'
            $fromName = $clientConfig['from_name'] ?? config('mail.from.name');

            // Pobieramy dane firmy (Nowość!)
            $companyData = $clientConfig['company'] ?? [];

            // --- FIX: Dynamiczny adres 'From' ---
            $smtpUsername = config("mail.mailers.{$mailerName}.username");
            
            $fromAddress = filter_var($smtpUsername, FILTER_VALIDATE_EMAIL) 
                ? $smtpUsername 
                : config('mail.from.address');
            // ----------------------------------------------------------------

            // 3. Pobranie Tematu
            $subject = EmailContentHelper::get("{$this->templateKey}.subject", $this->data, $this->locale);

            // 4. Wysyłka
            // Przekazujemy 'company' do widoku
            Mail::mailer($mailerName)->send($viewName, [
                'data' => $this->data, 
                'locale' => $this->locale,
                'company' => $companyData // <--- Przekazujemy dane firmy do Blade
            ], function ($m) use ($subject, $fromName, $fromAddress) {
                $m->to($this->recipient)
                  ->subject($subject)
                  ->from($fromAddress, $fromName);
            });

            $logEntry->update(['status' => 'sent']);

        } catch (\Exception $e) {
            $logEntry->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}