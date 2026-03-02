<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ $locale }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ \App\Helpers\EmailContentHelper::get('contact_user.subject', $data, $locale) }}</title>
    <style type="text/css">
        #outlook a { padding: 0; }
        body { width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; margin: 0; padding: 0; }
        .ExternalClass { width: 100%; }
        .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height: 100%; }
        #backgroundTable { margin: 0; padding: 0; width: 100% !important; line-height: 100% !important; }
        img { outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
        a img { border: none; }
        .image_fix { display: block; }
        
        body { background-color: #f4f4f4; font-family: Arial, Helvetica, sans-serif; }
        table { border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; }

        @media only screen and (max-width: 480px) {
            table[class=email-container] { width: 100% !important; }
            td[class=header-td] { padding: 20px !important; }
            td[class=content-td] { padding: 20px !important; }
            td[class=footer-td] { padding: 20px !important; }
        }
        
        .social-link { text-decoration: none; color: #666666; margin-right: 10px; font-weight: bold; }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f4f4;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" id="backgroundTable"
        style="background-color: #f4f4f4;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <!-- Main Container -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
                    class="email-container"
                    style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">

                    <!-- Header with Company Name -->
                    <tr>
                        <td align="left" class="header-td"
                            style="padding: 40px 40px 20px 40px; background-color: #ffffff; font-size: 16px;">
                            {{-- Używamy nazwy z configu, fallback do danych z requestu --}}
                            <strong style="font-size: 20px; color: #333;">{{ $company['name'] ?? $data['website_name'] ?? '' }}</strong>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td align="left" class="content-td"
                            style="padding: 20px 40px; font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #333333;">
                            
                            <p>
                                {{ \App\Helpers\EmailContentHelper::get('contact_user.greeting', $data, $locale) }} 
                                <strong>{{ $data['first_name'] ?? '' }}</strong>,
                            </p>
                            
                            <p>{{ \App\Helpers\EmailContentHelper::get('contact_user.intro', $data, $locale) }}</p>

                            <p><strong>{{ \App\Helpers\EmailContentHelper::get('contact_user.received_message_label', $data, $locale) }}</strong></p>
                            
                            <blockquote style="border-left: 4px solid #eee; padding-left: 15px; margin-left: 0; color: #555;">
                                <em>{{ $data['message'] ?? '' }}</em>
                            </blockquote>
                        </td>
                    </tr>

                    <!-- Separator -->
                    <tr>
                        <td style="padding: 0 40px;">
                            <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 16px 0;" />
                        </td>
                    </tr>

                    <!-- Footer Contact Info -->
                    <tr>
                        <td align="left" class="footer-td"
                            style="padding: 20px 40px 40px 40px; font-family: Arial, Helvetica, sans-serif; font-size: 12px; line-height: 1.5; color: #666666;">
                            <p>
                                <strong>{{ $company['name'] ?? '' }}</strong><br>
                                {{ \App\Helpers\EmailContentHelper::get('contact_user.footer_text', $data, $locale) }}
                            </p>
                            
                            {{-- Wyświetlanie adresu --}}
                            @if(isset($company['address']))
                                <p style="margin-top: 10px;">
                                    {{ $company['address']['street'] ?? '' }}<br>
                                    {{ $company['address']['zip'] ?? '' }} {{ $company['address']['city'] ?? '' }}
                                </p>
                            @endif

                            {{-- Kontakt --}}
                            <p style="margin-top: 10px;">
                                @if(!empty($company['email']))
                                    Email: <a href="mailto:{{ $company['email'] }}" style="color: #666;">{{ $company['email'] }}</a><br>
                                @endif
                                @if(!empty($company['phone']))
                                    Tel: <a href="tel:{{ $company['phone'] }}" style="color: #666;">{{ $company['phone'] }}</a>
                                @endif
                            </p>

                            {{-- Social Media (opcjonalnie) --}}
                            @if(!empty($company['socials']))
                                <p style="margin-top: 15px;">
                                    @foreach($company['socials'] as $network => $link)
                                        <a href="{{ $link }}" class="social-link">{{ ucfirst($network) }}</a>
                                    @endforeach
                                </p>
                            @endif
                        </td>
                    </tr>

                </table>
                <!-- End Main Container -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td height="40" style="font-size: 0; line-height: 0;">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>