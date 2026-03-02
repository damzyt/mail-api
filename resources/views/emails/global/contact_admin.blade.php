<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ $locale }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ \App\Helpers\EmailContentHelper::get('contact_admin.subject', $data, $locale) }}</title>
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
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f4f4;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" id="backgroundTable"
        style="background-color: #f4f4f4;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
                    class="email-container"
                    style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">

                    <!-- Header -->
                    <tr>
                        <td align="left" class="header-td"
                            style="padding: 40px 40px 20px 40px; background-color: #ffffff; font-size: 16px;">
                            <strong>{{ $company['name'] ?? '' }}</strong>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td align="left" class="content-td"
                            style="padding: 20px 40px; font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #333333;">
                            
                            <h2 style="font-size: 16px;">
                                <strong>{{ \App\Helpers\EmailContentHelper::get('fields.data_header', $data, $locale) }}</strong>
                            </h2>
                            
                            <p>
                                <strong>{{ \App\Helpers\EmailContentHelper::get('fields.first_name', $data, $locale) }}:</strong> 
                                {{ $data['first_name'] ?? '-' }}<br>
                                
                                <strong>{{ \App\Helpers\EmailContentHelper::get('fields.last_name', $data, $locale) }}:</strong> 
                                {{ $data['last_name'] ?? '-' }}<br>
                                
                                <strong>{{ \App\Helpers\EmailContentHelper::get('fields.email', $data, $locale) }}:</strong> 
                                <a href="mailto:{{ $data['user_email'] ?? '' }}" style="color: #333;">{{ $data['user_email'] ?? '-' }}</a><br>
                                
                                <strong>{{ \App\Helpers\EmailContentHelper::get('fields.phone', $data, $locale) }}:</strong> 
                                {{ $data['phone'] ?? '-' }}<br>
                            </p>

                            <h2 style="font-size: 16px;">
                                <strong>{{ \App\Helpers\EmailContentHelper::get('fields.message', $data, $locale) }}</strong>
                            </h2>
                            
                            <p style="background-color: #f9f9f9; padding: 15px; border-radius: 4px;">
                                {{ $data['message'] ?? '-' }}
                            </p>
                        </td>
                    </tr>

                    <!-- Separator -->
                    <tr>
                        <td style="padding: 0 40px;">
                            <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 16px 0;" />
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="left" class="footer-td"
                            style="padding: 20px 40px 40px 40px; font-family: Arial, Helvetica, sans-serif; font-size: 12px; line-height: 1.5; color: #666666;">
                            {{ \App\Helpers\EmailContentHelper::get('contact_admin.footer_owner', $data, $locale) }}<br><br>
                        </td>
                    </tr>

                </table>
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