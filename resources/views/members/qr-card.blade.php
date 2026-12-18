<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR - {{ $member->first_name }} {{ $member->last_name }}</title>

    {{-- Separate links, so one font failing doesn't break the others --}}
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@600&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0b1731;
            --gold: #e2a81b;
            --gold-dark: #956f10;
            --text: #edf1f8;
            --muted: #a3b1cc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            padding: 24px;
            font-family: 'Figtree', Arial, sans-serif;
            text-align: center;
            background: #050c1c;
        }

        .card {
            position: relative;
            width: 54mm;
            min-height: 85.6mm;
            margin: 0 auto 20px;
            padding: 4mm 4mm 4.5mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
            color: var(--text);
            background: var(--navy);
            border: 1px solid #25324f;
            border-radius: 3.5mm;
            break-inside: avoid;
        }

        .contours {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            fill: none;
            stroke: var(--gold);
            stroke-opacity: .18;
            stroke-width: 1;
        }

        .card> :not(.contours) {
            position: relative;
        }

        .club {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2mm;
            font: 600 6pt/1.5 'IBM Plex Mono', monospace;
            letter-spacing: .02em;
        }

        .club .nowrap {
            white-space: nowrap;
        }

        .dot {
            width: 1.8mm;
            height: 1.8mm;
            border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 0 1mm rgba(226, 168, 27, .15);
        }

        .name {
            margin-top: 3mm;
            font-family: 'Big Shoulders Display', 'Oswald', Impact, sans-serif;
            font-size: 22pt;
            font-weight: 900;
            line-height: .92;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .name span {
            display: block;
        }

        .name .last {
            color: var(--gold);
        }

        .name.is-long {
            font-size: 17pt;
        }

        .about {
            margin-top: 1.5mm;
            font-size: 7.5pt;
            line-height: 1.4;
            color: var(--muted);
        }

        .about strong {
            display: block;
            color: var(--text);
        }

        .qr-frame {
            margin-top: 3mm;
            padding: 1.5mm;
            background: #fff;
            border-radius: 2.5mm;
        }

        .qr {
            display: block;
            width: 34mm;
            height: 34mm;
            image-rendering: pixelated;
        }

        button {
            font-weight: 700;
            color: var(--navy);
            background: var(--gold);
            padding: 14px 30px;
            font-family: 'Figtree', Arial, sans-serif;
            font-size: 15px;
            border: 0;
            border-radius: 10px;
            box-shadow: 0 6px 0 var(--gold-dark);
            cursor: pointer;
        }

        button:active {
            transform: translateY(3px);
            box-shadow: 0 3px 0 var(--gold-dark);
        }

        button:focus-visible {
            outline: 3px solid var(--text);
            outline-offset: 3px;
        }

        /* Larger preview on screen; prints at actual size */
        @media screen {
            .card {
                zoom: 1.4;
            }
        }

        @media print {
            body {
                padding: 0;
                background: #fff;
            }

            .card {
                margin: 0 auto;
            }

            button {
                display: none;
            }
        }
    </style>
</head>

<body>
    @php
    $givenNames = collect([$member->first_name, $member->middle_name])->filter()->join(' ');
    $isLong = mb_strlen($givenNames) > 12 || mb_strlen($member->last_name) > 12;
    @endphp

    <div class="card">
        <svg class="contours" viewBox="0 0 204 323" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <path id="ring" vector-effect="non-scaling-stroke"
                    d="M0,-50 C30,-52 55,-28 48,0 C42,26 62,44 26,52 C-6,59 -24,34 -44,26 C-66,14 -54,-24 -34,-36 C-22,-44 -14,-49 0,-50Z" />
            </defs>
            @foreach ([[205, 20], [0, 310]] as [$x, $y])
            @for ($i = 1; $i
            <= 8; $i++)
                <use href="#ring" transform="translate({{ $x }} {{ $y }}) scale({{ $i * 0.38 }})" />
            @endfor
            @endforeach
        </svg>

        <div class="club">
            <span class="dot"></span>
            <div>Cluster 1 - <span class="nowrap">Davao Mission Masterguide Club</span></div>
        </div>

        <h1 @class(['name', 'is-long'=> $isLong])>
            <span>{{ $givenNames }}</span>
            <span class="last">{{ $member->last_name }}</span>
        </h1>

        <p class="about">
            @if ($member->position)
            <strong>{{ $member->position }}</strong>
            @endif
            {{ $member->church?->church_name }}
        </p>

        <div class="qr-frame">
            <img class="qr" src="{{ $member->qrImage() }}" alt="Member QR code">
        </div>
    </div>

    <button type="button" onclick="window.print()">Print card &nbsp;&rarr;</button>
</body>

</html>