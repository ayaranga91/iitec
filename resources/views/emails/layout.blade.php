<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $subject }}</title>
    </head>
    <body style="margin:0;padding:0;background:#f5f5f4;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f5f5f4;padding:24px 0;">
            <tr>
                <td align="center">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px;background:#ffffff;border-radius:24px;overflow:hidden;">
                        <tr>
                            <td style="background:linear-gradient(135deg,#f97316,#fb923c);padding:28px 32px;color:#fff;">
                                @if (! empty($company['logo_main_url']))
                                    <img src="{{ $company['logo_main_url'] }}" alt="{{ $company['trade_name'] }}" style="max-height:48px;display:block;margin-bottom:18px;">
                                @endif
                                <p style="margin:0;font-size:12px;letter-spacing:0.22em;text-transform:uppercase;font-weight:700;opacity:0.92;">{{ $kicker }}</p>
                                <h1 style="margin:14px 0 0;font-size:28px;line-height:1.25;">{{ $heading }}</h1>
                                <p style="margin:12px 0 0;font-size:15px;line-height:1.7;max-width:560px;opacity:0.96;">{{ $summary }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:32px;">
                                @include('emails.partials.order-card', ['order' => $order, 'company' => $company])

                                @isset($bodyLines)
                                    @foreach ($bodyLines as $line)
                                        <p style="margin:18px 0 0;font-size:14px;line-height:1.8;color:#475569;">{{ $line }}</p>
                                    @endforeach
                                @endisset

                                @if (! empty($buttonUrl))
                                    <div style="margin-top:28px;">
                                        <a href="{{ $buttonUrl }}" style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;padding:14px 22px;border-radius:14px;font-size:14px;font-weight:700;">
                                            {{ $buttonLabel }}
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="border-top:1px solid #e7e5e4;padding:24px 32px;background:#fafaf9;">
                                <p style="margin:0 0 10px;font-size:14px;font-weight:700;color:#0f172a;">{{ $company['trade_name'] }}</p>
                                <p style="margin:0;font-size:13px;line-height:1.7;color:#64748b;">
                                    {{ $company['full_address'] ?: $company['address'] }}<br>
                                    Tel: {{ $company['phone'] }} | Email: {{ $company['main_email'] }}<br>
                                    Soporte: {{ $company['support_email'] }} | Ventas: {{ $company['sales_email'] }}
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
