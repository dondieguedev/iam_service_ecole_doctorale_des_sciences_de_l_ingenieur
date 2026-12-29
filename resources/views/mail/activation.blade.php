<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activation de votre compte</title>
</head>
<body style="margin:0;padding:0;background:#f4f7f2;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f4f7f2;">
    <tr><td align="center" style="padding:32px 12px;">
        <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #dfe8dc;border-radius:8px;overflow:hidden;">
            <tr>
                <td style="padding:22px 30px;background:#2E8B22;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                            <td width="60" valign="middle">
                                <img src="{{ rtrim(config('app.url'), '/') }}/logo-edsi.png" alt="ED-SDI" width="52" height="52"
                                     style="display:block;border-radius:6px;background:#fff;padding:4px;">
                            </td>
                            <td valign="middle" style="padding-left:14px;color:#fff;">
                                <div style="font-size:11px;font-weight:bold;text-transform:uppercase;opacity:.8;margin-bottom:3px;">Universite d'Abomey-Calavi</div>
                                <div style="font-size:14px;font-weight:bold;">Ecole Doctorale des Sciences de l'Ingenieur</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="padding:30px 30px 26px;">
                    <p style="margin:0 0 6px;color:#388E24;font-size:12px;font-weight:bold;text-transform:uppercase;letter-spacing:1px;">Attestation Service</p>
                    <h1 style="margin:0 0 18px;color:#111827;font-size:21px;font-weight:bold;">Activation de votre compte</h1>
                    <p style="margin:0 0 14px;font-size:15px;line-height:24px;">Bonjour <strong>{{ $name }}</strong>,</p>
                    <p style="margin:0 0 20px;font-size:15px;line-height:24px;">
                        Un administrateur vous a attribue le role <strong>{{ $role }}</strong> sur la plateforme ED-SDI.
                    </p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                           style="margin:20px 0;background:#f4f7f2;border:1px solid #dfe8dc;border-radius:6px;">
                        <tr>
                            <td align="center" style="padding:20px 16px;">
                                <div style="margin-bottom:8px;color:#4b5563;font-size:13px;font-weight:bold;">Votre code d'activation</div>
                                <div style="color:#2E8B22;font-size:26px;font-weight:bold;letter-spacing:4px;">{{ $code }}</div>
                            </td>
                        </tr>
                    </table>
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 auto 18px;">
                        <tr>
                            <td style="border-radius:6px;background:#388E24;">
                                <a href="{{ $activationUrl }}" style="display:inline-block;padding:13px 26px;color:#fff;font-size:14px;font-weight:bold;text-decoration:none;">
                                    Activer mon compte
                                </a>
                            </td>
                        </tr>
                    </table>
                    <p style="margin:0;color:#6b7280;font-size:13px;line-height:20px;">
                        Ce code expire dans <strong>48 heures</strong>.<br>
                        Si vous n'avez pas demande cette activation, ignorez ce message.
                    </p>
                </td>
            </tr>
            <tr>
                <td style="padding:14px 30px;background:#f9fbf8;border-top:1px solid #edf1eb;">
                    <p style="margin:0;color:#9ca3af;font-size:11px;line-height:17px;">
                        Universite d'Abomey-Calavi - Ecole Doctorale des Sciences de l'Ingenieur<br>
                        <a href="{{ rtrim(config('app.url'), '/') }}" style="color:#9ca3af;">{{ config('app.url') }}</a>
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin:14px 0 0;color:#9ca3af;font-size:11px;text-align:center;">
            Vous recevez cet email car votre adresse a ete enregistree sur la plateforme ED-SDI.
        </p>
    </td></tr>
</table>
</body>
</html>
