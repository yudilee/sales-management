<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }} - Sales Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #1f2937;
            line-height: 1.4;
        }

        /* Header */
        .report-header {
            background: linear-gradient(135deg, #0A665D 0%, #05c8ad 100%);
            color: white;
            padding: 20px 30px;
            margin-bottom: 20px;
            border-radius: 0 0 8px 8px;
        }
        .report-header h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }
        .report-header .subtitle {
            font-size: 11px;
            opacity: 0.85;
        }
        .report-header .logo-text {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
            opacity: 0.7;
        }

        /* Meta info */
        .meta-info {
            display: flex;
            margin-bottom: 15px;
            padding: 0 10px;
        }
        .meta-item {
            display: inline-block;
            margin-right: 30px;
            font-size: 9px;
            color: #6b7280;
        }
        .meta-item strong {
            color: #0A665D;
            font-weight: 600;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
        }
        .data-table thead th {
            background-color: #0A665D;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #058173;
        }
        .data-table tbody td {
            padding: 6px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f0fdfa;
        }
        .data-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        .data-table tbody tr:hover {
            background-color: #effefb;
        }

        /* Footer */
        .report-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 8px 30px;
            font-size: 8px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }
        .report-footer .page-number {
            float: right;
        }

        /* Summary row */
        .summary-row {
            background-color: #0A665D !important;
            color: white;
            font-weight: 600;
        }
        .summary-row td {
            border-color: #058173 !important;
        }

        /* Badge styles */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: 600;
        }
        .badge-open { background: #DBEAFE; color: #1D4ED8; }
        .badge-won { background: #D1FAE5; color: #065F46; }
        .badge-lost { background: #FEE2E2; color: #991B1B; }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="report-header">
        <div class="logo-text">Sales Management</div>
        <h1>{{ $title }}</h1>
        <div class="subtitle">
            @if($from && $to)
                Period: {{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            @else
                All Data
            @endif
        </div>
    </div>

    {{-- Meta --}}
    <div class="meta-info">
        <span class="meta-item"><strong>Exported by:</strong> {{ $exportedBy }}</span>
        <span class="meta-item"><strong>Date:</strong> {{ $exportedAt }}</span>
        <span class="meta-item"><strong>Total Records:</strong> {{ count($data) }}</span>
    </div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30px">#</th>
                @foreach($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $row)
                <tr>
                    <td style="text-align: center; color: #9ca3af;">{{ $index + 1 }}</td>
                    @foreach((array)$row as $value)
                        <td>{{ $value ?? '-' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) + 1 }}" style="text-align: center; padding: 20px; color: #9ca3af;">
                        No data found for the selected period.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if(count($data) > 0)
        <tfoot>
            <tr class="summary-row">
                <td colspan="{{ count($headings) + 1 }}" style="text-align: right; padding: 8px;">
                    Total: {{ count($data) }} record(s)
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    {{-- Footer --}}
    <div class="report-footer">
        Sales Management System &copy; {{ date('Y') }}
        <span class="page-number">Generated on {{ $exportedAt }}</span>
    </div>
</body>
</html>
