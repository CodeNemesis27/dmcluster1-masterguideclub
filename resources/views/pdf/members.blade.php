<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Members</title>
    <style>
        @page {
            margin: 30px 28px 44px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8px;
            color: #1f2937;
        }

        h1 {
            margin: 0 0 3px;
            font-size: 16px;
            color: #0b1731;
        }

        .meta {
            margin: 0 0 10px;
            font-size: 8.5px;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        th {
            padding: 5px 4px;
            background: #0b1731;
            color: #ffffff;
            text-align: left;
            font-size: 7.5px;
        }

        td {
            padding: 4px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
            word-wrap: break-word;
        }

        tr {
            page-break-inside: avoid;
        }

        tr.alt td {
            background: #f3f4f6;
        }

        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 7.5px;
            color: #9ca3af;
        }

        .footer:after {
            content: "Page " counter(page);
        }
    </style>
</head>

<body>
    <div class="footer"></div>

    <h1>Members</h1>
    <p class="meta">
        Generated {{ $generatedAt->format('F j, Y') }}
        &middot; {{ $members->count() }} {{ \Illuminate\Support\Str::plural('member', $members->count()) }}
    </p>

    <table>
        <thead>
            <tr>
                <th style="width: 3%">#</th>
                <th style="width: 15%">Name</th>
                <th style="width: 13%">Church</th>
                <th style="width: 9%">Position</th>
                <th style="width: 6%">Status</th>
                <th style="width: 5%">Gender</th>
                <th style="width: 8%">Date of birth</th>
                <th style="width: 8%">Date invested</th>
                <th style="width: 9%">Phone no.</th>
                <th style="width: 24%">Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $member)
            <tr @class(['alt'=> $loop->even])>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $member->last_name }}, {{ $member->first_name }} {{ $member->middle_name }}</td>
                <td>{{ $member->church?->name }}</td>
                <td>{{ $member->position?->getLabel() }}</td>
                <td>{{ $member->status?->getLabel() }}</td>
                <td>{{ $member->gender?->getLabel() }}</td>
                <td>{{ $member->date_of_birth?->format('M d, Y') }}</td>
                <td>{{ $member->date_invested?->format('M d, Y') }}</td>
                <td>{{ $member->phone_no }}</td>
                <td>{{ $member->address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>