<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR - {{ $member->first_name }} {{ $member->last_name }}</title>
    <style>
        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            text-align: center;
            color: #111;
            background: #fff;
        }

        .card {
            width: 54mm;
            min-height: 85mm;
            margin: 0 auto 16px;
            padding: 5mm 4mm;
            box-sizing: border-box;
            border: 1px solid #999;
            border-radius: 3mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2.5mm;
            break-inside: avoid;
        }

        .church {
            font-size: 9pt;
            text-transform: uppercase;
        }

        .qr {
            width: 42mm;
            height: 42mm;
        }

        .name {
            font-size: 12pt;
            font-weight: bold;
        }

        .meta {
            font-size: 9pt;
            color: #444;
        }

        button {
            padding: 8px 24px;
            font-size: 14px;
            cursor: pointer;
        }

        @media print {
            body {
                padding: 0;
            }

            button {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="church">{{ $member->church?->church_name }}</div>
        <img class="qr" src="{{ $member->qrImage() }}" alt="Member QR code">
        <div class="name">{{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}</div>
        <div class="meta">{{ $member->position }}</div>
        <div class="meta">Scan to download profile</div>
    </div>

    <button type="button" onclick="window.print()">Print</button>
</body>

</html>