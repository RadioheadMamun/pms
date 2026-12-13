@extends('master')

@section('title')
Bill Collection View | PMS
@endsection

@section('content')

@can('bill-collections.view')


@php
    $currentBillCollection = $bill_collection;

    $imageExtensions = [
        'jpg', 'jpeg', 'png', 'gif', 'webp'
    ];
@endphp

<style>
    .ppd {
        font-size: 18px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }

    .bill-document {
        display: inline-block;
        margin: 10px;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        text-align: center;
        min-width: 130px;
    }

    .bill-document i {
        font-size: 40px;
        margin-bottom: 10px;
    }

    .bill-document img {
        max-width: 120px;
        max-height: 100px;
        object-fit: contain;
    }

    @media print {
        .body-btn,
        .document-section {
            display: none !important;
        }
    }
</style>

<!-- Breadcrumbs -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Bill Collection View</li>
    </ul>
</div>

<!-- Bill Collection Information -->
<div class="card height-auto">
    <div class="card-body">

        <div class="heading-layout1">
            <div class="item-title">
                <div class="head">
                    <h3>
                        <i class="fas fa-eye text-blue"></i>
                        Bill Collection Information
                    </h3>
                </div>
            </div>
        </div>

        <div class="body-layout" id="print">

            <!-- Receipt Header -->
            <div class="body-title">
                <div class="row">

                    <div class="logo col-3-xxxl col-xl-3 col-lg-3 col-md-3 col-sm-5 col-12">
                        <img src="{{ asset('assets/img/favicon.png') }}" alt="Logo">
                    </div>

                    <div class="details text-center col-6-xxxl col-xl-6 col-lg-6 col-md-6 col-sm-7 col-12">
                        <h2>Project Management System</h2>
                        <p>Baltu Pr 122, kaunas Lithuania</p>
                        <p>Email: shawonazadi10@gmail.com, Phone: +37063807400</p>
                    </div>

                    <div class="invno text-right align-content-end col-3-xxxl col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
                        <p>Date: {{ date('d-m-Y') }}</p>
                    </div>

                </div>
            </div>

            <div class="v-body">

                <!-- Receipt Information -->
                <div class="body-h row pt-2">

                    <div class="body-l col-5 text-left">
                        <p>
                            <b>
                                Receiver Name:
                                {{ $currentBillCollection->get_user->name ?? 'N/A' }}
                            </b>
                        </p>
                    </div>

                    <div class="body-m col-2 text-center">
                        <span>Money Receipt</span>
                    </div>

                    <div class="body-r col-5 text-right">
                    </div>

                </div>

                <!-- Project Name -->
                <div class="body-f">
                    <p>
                        Project Name:
                        {{ $currentBillCollection->get_bill_collection->project_name ?? 'N/A' }}
                    </p>
                </div>

                <!-- Billing Details -->
                <div class="body-b">
                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th class="text-center">Billing Date</th>
                                    <th class="text-center">Request By</th>
                                    <th class="text-center">Payment Method</th>
                                    <th class="text-center">Account</th>
                                    <th class="text-center">Amount</th>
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

                                        <td>
                                            {{ $collection->requested_by ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $collection->payment_method ?? 'N/A' }}
                                        </td>

                                        <td>

                                            @if ($collection->payment_method == 'Cash')

                                                Cash Memo No:
                                                {{ $collection->cash_memo ?? 'N/A' }}

                                            @elseif ($collection->payment_method == 'Bank')

                                                {{ $collection->bank_name ?? 'N/A' }} /
                                                {{ $collection->account_name ?? 'N/A' }} /
                                                {{ $collection->account_number ?? 'N/A' }}

                                            @elseif ($collection->payment_method == 'Bkash')

                                                {{ $collection->get_bkash->account_name ?? 'N/A' }}
                                                /
                                                {{ $collection->get_bkash->account_number ?? 'N/A' }}

                                            @elseif ($collection->payment_method == 'Nagad')

                                                {{ $collection->get_nagad->account_name ?? 'N/A' }}
                                                /
                                                {{ $collection->get_nagad->account_number ?? 'N/A' }}

                                            @else

                                                N/A

                                            @endif

                                        </td>

                                        <td class="text-right">
                                            {{ $collection->amount ?? 'N/A' }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No Bill Collection Records Found.
                                        </td>
                                    </tr>

                                @endforelse

                                <!-- Total -->
                                <tr>
                                    <td class="text-right" colspan="4">
                                        <b>TOTAL</b>
                                    </td>

                                    <td class="text-right">
                                        <b>{{ $total_bill_collections ?? 'N/A' }}</b>
                                    </td>
                                </tr>

                                <!-- Amount in Words -->
                                <tr>
                                    <td class="text-center" colspan="5">
                                        (In Word:
                                        <b>
                                            <span style="text-transform:capitalize;">
                                                {{ $numberTransformer->toWords((int) $total_bill_collections) }}
                                                Taka Only.
                                            </span>
                                        </b>
                                        )
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                    </div>
                </div>

                <!-- Signature Section -->
                <div class="body-d row mt-5">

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
        </div>

        <!-- Uploaded Documents -->
        @can('bill-collections.view-document')
        <div class="document-section mt-4">

            <hr>

            <h4>
                <i class="fas fa-paperclip text-primary"></i>
                Uploaded Documents
            </h4>

            <div class="row">

                @forelse ($bill_collection_docs as $document)

                    @php
                        $extension = strtolower(
                            pathinfo($document->documents, PATHINFO_EXTENSION)
                        );

                        $documentUrl = asset(
                            'upload/document/' .
                            $document->bill_collection_id . '/' .
                            $document->documents
                        );

                        $icon = match($extension) {
                            'pdf' => 'fa-file-pdf text-danger',
                            'doc', 'docx' => 'fa-file-word text-primary',
                            'xls', 'xlsx', 'csv' => 'fa-file-excel text-success',
                            'ppt', 'pptx' => 'fa-file-powerpoint text-warning',
                            'txt' => 'fa-file-alt text-secondary',
                            default => 'fa-file text-secondary',
                        };
                    @endphp

                    <div class="col-md-3 col-sm-6">

                        <div class="bill-document">

                            @if (in_array($extension, $imageExtensions))

                                <a href="{{ $documentUrl }}" target="_blank">
                                    <img src="{{ $documentUrl }}"
                                         alt="Bill Collection Document">
                                </a>

                            @else

                                <i class="fas {{ $icon }}"></i>

                            @endif

                            <p class="mt-2">
                                {{ $document->documents }}
                            </p>

                            <a href="{{ $documentUrl }}"
                               target="_blank"
                               class="btn btn-primary btn-sm">

                                <i class="fas fa-external-link-alt"></i>
                                Open

                            </a>

                            <a href="{{ $documentUrl }}"
                               download
                               class="btn btn-success btn-sm">

                                <i class="fas fa-download"></i>
                                Download

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <p class="text-muted">
                            No documents uploaded.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>
        @endcan

        <!-- Action Buttons -->
        <div class="body-btn text-center" style="margin-top:50px;">

            @can('bill-collections.print')
            <a href="{{ route('PrintBillCollection', $currentBillCollection->id) }}"
               class="btn btn-primary">
                <i class="fa fa-print"></i>
                Print
            </a>
            @endcan

            <a href="{{ route('AllBillCollections') }}"
               class="btn btn-danger">

                <i class="fa fa-arrow-left"></i>
                Back

            </a>

        </div>

    </div>
</div>


@endcan

@endsection
