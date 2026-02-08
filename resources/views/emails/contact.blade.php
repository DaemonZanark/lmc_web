<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau message de contact - Festival Cale Son</title>
</head>
<body style="font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background:#0E1016; color:#E5E7EB; padding:24px;">
<table width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#1B1F2A;border-radius:12px;border:1px solid #2C3142;">
    <tr>
        <td style="padding:18px 22px;border-bottom:1px solid #2C3142;">
            <h1 style="margin:0;font-size:18px;color:#F9FAFB;">Nouveau message de contact</h1>
            <p style="margin:4px 0 0 0;font-size:12px;color:#9CA3AF;">Festival Cale Son</p>
        </td>
    </tr>
    <tr>
        <td style="padding:18px 22px;font-size:13px;color:#E5E7EB;">
            <p><strong>Nom :</strong> {{ $name }}</p>
            <p><strong>Email :</strong> {{ $email }}</p>
            <p><strong>Objet :</strong> {{ $subject }}</p>

            <p style="margin-top:16px;"><strong>Message :</strong></p>
            <p style="white-space:pre-line;margin-top:4px;">
                {{ $messageBody }}
            </p>
        </td>
    </tr>
</table>
</body>
</html>
