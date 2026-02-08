@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Billets - Festival Cale Son</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #E5E7EB;
            background-color: #0E1016;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #2C3142;
        }

        .header-title {
            font-size: 22px;
            font-weight: 700;
            color: #F9FAFB;
            margin-bottom: 6px;
        }

        .header-subtitle {
            font-size: 12px;
            color: #9CA3AF;
        }

        .ticket-wrapper {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .ticket {
            display: table;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #2C3142;
            background: #1B1F2A;
        }

        .ticket-accent {
            display: table-cell;
            width: 10px;
            background: linear-gradient(180deg, #008DD5 0%, #F56476 100%);
        }

        .ticket-content {
            display: table-cell;
            padding: 16px 18px;
            vertical-align: top;
        }

        .ticket-header {
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #2C3142;
        }

        .ticket-event-name {
            font-size: 15px;
            font-weight: 700;
            color: #F9FAFB;
            margin-bottom: 4px;
        }

        .ticket-ids {
            font-size: 9px;
            color: #6B7280;
        }

        .ticket-body {
            display: table;
            width: 100%;
        }

        .ticket-info {
            display: table-cell;
            vertical-align: top;
            width: 60%;
        }

        .ticket-qr {
            display: table-cell;
            vertical-align: top;
            text-align: right;
            width: 40%;
        }

        .info-row {
            margin-bottom: 6px;
            font-size: 11px;
            color: #D1D5DB;
        }

        .info-label {
            font-weight: 600;
            color: #9CA3AF;
            display: inline-block;
            width: 80px;
        }

        .info-value {
            color: #F9FAFB;
        }

        .qr-code {
            width: 100px;
            height: 100px;
            margin-bottom: 6px;
        }

        .qr-caption {
            font-size: 8px;
            color: #6B7280;
            text-align: center;
        }

        .footer {
            margin-top: 28px;
            padding-top: 12px;
            border-top: 1px solid #2C3142;
            font-size: 8px;
            color: #6B7280;
            text-align: center;
            line-height: 1.5;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
<div class="header">
    <div class="header-title">Festival Cale Son</div>
    <div class="header-subtitle">
        Billets au nom de {{ $user->first_name }} {{ $user->last_name }}
    </div>
</div>

@foreach($billets as $index => $billet)
    @php
        $reservation = $billet->reservation;
        $manif = $reservation->manifestation;
        $qrcodeSvg = base64_encode(
            QrCode::format('svg')
                ->size(200)
                ->errorCorrection('H')
                ->generate($billet->qrcode)
        );
    @endphp

    <div class="ticket-wrapper {{ ($index + 1) % 3 === 0 ? 'page-break' : '' }}">
        <div class="ticket">
            <div class="ticket-accent"></div>

            <div class="ticket-content">
                <div class="ticket-header">
                    <div class="ticket-event-name">
                        {{ $manif->nom }}
                    </div>
                    <div class="ticket-ids">
                        Billet #{{ $billet->idbillet }} | Reservation #{{ $reservation->idreservation }}
                    </div>
                </div>

                <div class="ticket-body">
                    <div class="ticket-info">
                        <div class="info-row">
                            <span class="info-label">Date :</span>
                            <span class="info-value">
                                    {{ optional($manif->datedebut)->format('d/m/Y H:i') }}
                                </span>
                        </div>

                        @if(!empty($manif->lieux?->nom))
                            <div class="info-row">
                                <span class="info-label">Lieu :</span>
                                <span class="info-value">{{ $manif->lieux->nom }}</span>
                            </div>
                        @endif

                        <div class="info-row">
                            <span class="info-label">Titulaire :</span>
                            <span class="info-value">
                                    {{ $user->first_name }} {{ $user->last_name }}
                                </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Etat :</span>
                            <span class="info-value">{{ $billet->etatbillet->libelleetat ?? 'Valide' }}</span>
                        </div>
                    </div>

                    <div class="ticket-qr">
                        <img src="data:image/svg+xml;base64,{{ $qrcodeSvg }}"
                             alt="QR Code"
                             class="qr-code">
                        <div class="qr-caption">
                            Presentez ce code a l'entree
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

<div class="footer">
    Ce billet est personnel et non remboursable.<br>
    La duplication ou la falsification est strictement interdite.<br>
    &copy; {{ date('Y') }} Festival Cale Son. Tous droits reserves.
</div>
</body>
</html>
