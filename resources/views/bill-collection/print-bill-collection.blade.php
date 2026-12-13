<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bill Collection Receipt | PMS</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            color: #666;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
        }

        .receipt-page {
            width: 100%;
            max-width: 1240px;
            margin: 20px auto;
            padding: 30px 36px;
            background: #fff;
            border: 1px solid #ddd;
        }

        .receipt-header {
            border-bottom: 1px solid #000;
            padding-bottom: 8px;
        }

        .receipt-logo {
            width: 165px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        .receipt-company h2 {
            color: #111;
            font-size: 36px;
            font-weight: 400;
            margin: 0 0 10px;
        }

        .receipt-company p {
            color: #777;
            font-size: 23px;
            line-height: 1.35;
            margin: 0 0 5px;
        }

        .receipt-date {
            padding-top: 125px;
            text-align: right;
            white-space: nowrap;
        }

        .receipt-info {
            padding-top: 8px;
        }

        .receipt-info p,
        .project-name {
            margin: 0;
            font-size: 18px;
        }

        .receipt-label {
            display: inline-block;
            padding: 5px 12px;
            background: #ddd;
            border-radius: 5px;
            color: #666;
            font-size: 23px;
            font-weight: 700;
        }

        .project-name {
            margin: 20px 0 28px;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .receipt-table th,
        .receipt-table td {
            border: 1px solid #ddd !important;
            padding: 12px 10px !important;
            vertical-align: middle !important;
            font-size: 18px;
        }

        .receipt-table th {
            background: #f5f5f5;
            text-align: center;
            font-weight: 700;
        }

        .receipt-table .amount,
        .receipt-table .total-label {
            text-align: right;
        }

        .receipt-table .words {
            text-align: center;
        }

        .signature-section {
            margin-top: 50px;
        }

        .signature-section p {
            display: inline-block;
            width: 70%;
            padding-top: 8px;
            border-top: 1px dashed #000;
            text-align: center;
            font-size: 18px;
        }

        .action-buttons {
            margin: 35px 0 10px;
            text-align: center;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            html, body {
                width: 100%;
                min-width: 0;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .receipt-page {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                box-shadow: none;
            }

            .action-buttons {
                display: none !important;
            }

            .receipt-table thead {
                display: table-header-group;
            }

            .receipt-table tr {
                page-break-inside: avoid;
            }

            .receipt-header,
            .receipt-info,
            .project-name,
            .receipt-table,
            .signature-section {
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 767px) {
            .receipt-page {
                margin: 0;
                padding: 15px;
            }

            .receipt-company h2 {
                font-size: 24px;
            }

            .receipt-company p {
                font-size: 15px;
            }

            .receipt-date {
                padding-top: 10px;
                text-align: left;
            }

            .receipt-table th,
            .receipt-table td {
                font-size: 13px;
                padding: 7px !important;
            }
        }
    </style>
</head>

<body>
@php
    $currentBillCollection = $bill_collection;
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
@endphp

<div class="receipt-page" id="print">
    <!-- Same receipt header as the View page -->
    <div class="receipt-header">
        <div class="row align-items-start">
            <div class="col-3">
                <img
                    src="{{ asset('assets/img/favicon.png') }}"
                    alt="Project Management System Logo"
                    class="receipt-logo"
                >
            </div>

            <div class="col-6 receipt-company text-center">
                <h2>Project Management System</h2>
                <p>Baltu Pr 122, kaunas Lithuania</p>
                <p>Email: shawonazadi10@gmail.com, Phone: +37063807400</p>
            </div>

            <div class="col-3 receipt-date">
                <p>Date: {{ date('d-m-Y') }}</p>
            </div>
        </div>
    </div>

    <div class="receipt-info">
        <div class="row align-items-center">
            <div class="col-5">
                <p>
                    <strong>
                        Receiver Name:
                        {{ $currentBillCollection->get_user->name ?? 'N/A' }}
                    </strong>
                </p>
            </div>

            <div class="col-2 text-center">
                <span class="receipt-label">Money Receipt</span>
            </div>

            <div class="col-5"></div>
        </div>
    </div>

    <p class="project-name">
        Project Name:
        {{ $currentBillCollection->get_bill_collection->project_name ?? 'N/A' }}
    </p>

    <div class="table-responsive">
        <table class="table table-bordered receipt-table">
            <thead>
                <tr>
                    <th>Billing Date</th>
                    <th>Request By</th>
                    <th>Payment Method</th>
                    <th>Account</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($bill_collections as $collection)
                    <tr>
                        <td>
                            {{ $collection->billing_date
                                ? \Carbon\Carbon::parse($collection->billing_date)->format('d-m-Y')
                                : 'N/A' }}
                        </td>

                        <td>{{ $collection->requested_by ?? 'N/A' }}</td>

                        <td>{{ $collection->payment_method ?? 'N/A' }}</td>

                        <td>
                            @if ($collection->payment_method == 'Cash')
                                Cash Memo No: {{ $collection->cash_memo ?? 'N/A' }}

                            @elseif ($collection->payment_method == 'Bank')
                                {{ $collection->bank_name ?? 'N/A' }} /
                                {{ $collection->account_name ?? 'N/A' }} /
                                {{ $collection->account_number ?? 'N/A' }}

                            @elseif ($collection->payment_method == 'Bkash')
                                {{ $collection->get_bkash->account_name ?? 'N/A' }} /
                                {{ $collection->get_bkash->account_number ?? 'N/A' }}

                            @elseif ($collection->payment_method == 'Nagad')
                                {{ $collection->get_nagad->account_name ?? 'N/A' }} /
                                {{ $collection->get_nagad->account_number ?? 'N/A' }}

                            @else
                                N/A
                            @endif
                        </td>

                        <td class="amount">{{ $collection->amount ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No Bill Collection Records Found.
                        </td>
                    </tr>
                @endforelse

                <tr>
                    <td colspan="4" class="total-label">
                        <strong>TOTAL</strong>
                    </td>
                    <td class="amount">
                        <strong>{{ $total_bill_collections ?? 'N/A' }}</strong>
                    </td>
                </tr>

                <tr>
                    <td colspan="5" class="words">
                        (In Word:
                        <strong style="text-transform: capitalize;">
                            {{ $numberTransformer->toWords((int) $total_bill_collections) }}
                            Taka Only.
                        </strong>)
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Same signature section as the View page -->
    <div class="row signature-section">
        <div class="col-4 text-center">
            <p>Approved By</p>
        </div>

        <div class="col-4 text-center">
            <p>Paid By</p>
        </div>

        <div class="col-4 text-center">
            <p>Received By</p>
        </div>
    </div>
</div>

<div class="action-buttons">
    <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="fa fa-print"></i> Print
    </button>

    <a href="{{ route('ViewBillCollection', $currentBillCollection->id) }}"
       class="btn btn-secondary">
        <i class="fa fa-eye"></i> Back to View
    </a>

    <a href="{{ route('AllBillCollections') }}" class="btn btn-danger">
        <i class="fa fa-arrow-left"></i> Back to List
    </a>
</div>

</body>
</html>
