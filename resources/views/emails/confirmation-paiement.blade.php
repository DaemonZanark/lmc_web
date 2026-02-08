<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de paiement - Festival Cale Son</title>
</head>
<body style="margin:0;padding:0;background-color:#0E1016;font-family:system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#0E1016;padding:24px 0;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:800px;background-color:#151824;border-radius:16px;overflow:hidden;border:1px solid #262A3A;">
                <!-- Header -->
                <tr>
                    <td style="padding:20px 24px;border-bottom:1px solid #262A3A;background:linear-gradient(135deg,#008DD5 0%,#5E60CE 50%,#0E1016 100%);">
                        <table width="100%">
                            <tr>
                                <td align="left">
                                    <div style="color:#F9FAFB;font-size:18px;font-weight:600;">
                                        🎟️ Festival Cale Son 2026
                                    </div>
                                    <div style="color:#E5E7EB;font-size:12px;margin-top:4px;">
                                        Confirmation de votre commande
                                    </div>
                                </td>
                                <td align="right" style="color:#E5E7EB;font-size:12px;">
                                    {{ now()->format('d/m/Y') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:24px 24px 8px 24px;color:#F9FAFB;font-size:14px;">
                        <p style="margin:0 0 12px 0;">Bonjour {{ $user->first_name }},</p>

                        <p style="margin:0 0 12px 0;">
                            ✅ Votre paiement a bien été <strong style="font-weight:600;">confirmé</strong>.
                        </p>

                        <p style="margin:0 0 16px 0;color:#D1D5DB;font-size:13px;">
                            Vous trouverez en pièce jointe vos billets au format PDF, avec un QR code par billet.
                            Conservez ce document et présentez-le à l'entrée du festival.
                        </p>

                        <!-- Récapitulatif -->
                        <div style="margin-top:12px;margin-bottom:16px;padding:12px 14px;background-color:#111827;border-radius:8px;border:1px solid #1F2937;">
                            <div style="font-size:13px;color:#9CA3AF;margin-bottom:8px;">
                                Résumé de votre commande :
                            </div>

                            @foreach($reservations as $reservation)
                                <div style="padding:8px 0;border-bottom:1px solid #1F2937;">
                                    <div style="font-size:14px;font-weight:600;color:#F9FAFB;">
                                        🎵 {{ $reservation->manifestation->nom }}
                                    </div>
                                    <div style="font-size:12px;color:#9CA3AF;margin-top:2px;">
                                        📅 {{ optional($reservation->manifestation->datedebut)->format('d/m/Y H:i') }}
                                    </div>
                                    <div style="font-size:12px;color:#9CA3AF;margin-top:2px;">
                                        👥 {{ $reservation->nbplacesreservees }} place(s)
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <p style="margin:0 0 6px 0;font-size:13px;color:#9CA3AF;">
                            ℹ️ Vous pouvez retrouver vos réservations à tout moment dans votre espace
                            <span style="color:#FBBF24;">« Mon compte »</span> sur le site du festival.
                        </p>

                        <p style="margin:12px 0 0 0;font-size:13px;color:#9CA3AF;">
                            Merci pour votre confiance et à très bientôt à la Ligue Marc Cavy ! 🎧
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding:16px 24px 20px 24px;border-top:1px solid #262A3A;color:#6B7280;font-size:11px;text-align:center;">
                        Ceci est un email automatique, merci de ne pas y répondre.<br>
                        &copy; {{ date('Y') }} Ligue Marc Cavy. Tous droits réservés.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
