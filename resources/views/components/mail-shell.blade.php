@props([
    'titre' => '',
    'surtitre' => null,
])

{{--
    Coquille commune aux emails transactionnels.

    Tout est en tableaux et en styles en ligne : les clients de messagerie
    (Outlook en tête) ignorent les feuilles de style, les classes et la plupart
    des propriétés modernes. Les polices de la marque ne sont pas chargeables
    non plus, d'où la pile système.
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $titre }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f8f0e3; -webkit-text-size-adjust:100%;">

    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">{{ $apercu ?? $titre }}</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8f0e3;">
        <tr>
            <td align="center" style="padding:28px 14px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:560px; background-color:#ffffff; border-radius:16px; overflow:hidden;">

                    <tr>
                        <td style="background-color:#000814; padding:26px 30px;">
                            @if ($surtitre)
                                <p style="margin:0 0 6px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#ffd60a;">{{ $surtitre }}</p>
                            @endif
                            <p style="margin:0; font-family:Georgia,'Times New Roman',serif; font-size:21px; color:#fdfbf7;">Sunset&nbsp;Tour</p>
                            <p style="margin:4px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:12px; color:rgba(253,251,247,0.6);">Croisières lagunaires · Abidjan</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px;">
                            {{ $slot }}
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color:#fdfbf7; border-top:1px solid #efe2cc; padding:20px 30px;">
                            <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:12px; line-height:19px; color:#4a5a66;">
                                GOOD FOR YOU SARL · Riviera Triangle, Cocody, Abidjan<br>
                                +225 27 35 95 75 72 · <a href="mailto:{{ config('mail.from.address') }}" style="color:#8a5f00; text-decoration:none;">{{ config('mail.from.address') }}</a><br>
                                <a href="{{ config('app.url') }}" style="color:#8a5f00; text-decoration:none;">sunset-tour.com</a>
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
