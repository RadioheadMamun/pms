@extends('master')

@section('title')
Bill Collection Edit | PMS
@endsection

@section('content')

@can('bill-collections.edit')


<style>
    .payment_ul {
        display: flex;
        padding-left: 0;
        gap: 5px;
    }

    .payment_ul .payment_li {
        list-style: none;
    }

    .payment_ul .payment_li input {
        display: none;
    }

    .payment_ul .payment_li label {
        display: block;
        margin: 5px;
        padding: 5px 10px;
        border: 1px solid #ff0000;
        cursor: pointer;
        border-radius: 4px;
    }

    .payment_ul .payment_li input:checked + label {
        border: 2px solid #0FFF50;
    }

    .payment_img {
        width: 50px;
        height: 30px;
        object-fit: contain;
    }

    .payment-details {
        display: none;
    }

    .payment-details.active {
        display: block;
    }

    .bill-document {
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 15px;
        text-align: center;
        margin-bottom: 15px;
        word-break: break-word;
    }

    .bill-document i {
        font-size: 40px;
        margin-bottom: 10px;
    }

    .bill-document img {
        width: 100%;
        height: 100px;
        object-fit: contain;
    }
</style>

<div class="breadcrumbs-area border">
    <ul>
        <li><a href="{{ route('dashboard') }}">Home</a></li>
        <li>Bill Collection Edit</li>
    </ul>
</div>

<div class="card height-auto">

    <!-- Edit Bill Collection -->
    <div class="card-body">

        <div class="heading-layout1">
            <div class="item-title">
                <h3>
                    <i class="fas fa-edit text-green"></i>
                    Edit Bill Collection
                </h3>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="new-added-form"
              action="{{ route('UpdateBillCollection') }}"
              method="POST">

            @csrf

            <input type="hidden" name="id" value="{{ $bill_collection->id }}">

            <div class="row">

                <!-- Project -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Name</label>

                    <select name="project_name"
                            class="form-control select2">

                        <option value="">Select Project Name</option>

                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_name', $bill_collection->project_name) == $project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Billing Date -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Billing Date</label>

                    <input type="date"
                           name="billing_date"
                           class="form-control"
                           value="{{ old('billing_date', $bill_collection->billing_date) }}">
                </div>

                <!-- Requested By -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Requested By</label>

                    <input type="text"
                           name="requested_by"
                           class="form-control"
                           value="{{ old('requested_by', $bill_collection->requested_by) }}">
                </div>

                <!-- Amount -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Amount</label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="amount"
                           class="form-control"
                           value="{{ old('amount', $bill_collection->amount) }}">
                </div>

                <!-- Payment Method -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Payment Method</label>

                    <ul class="payment_ul">

                        @foreach (['Cash', 'Bank', 'Bkash', 'Nagad'] as $method)

                            <li class="payment_li">

                                <input type="radio"
                                       name="payment_method"
                                       id="{{ $method }}"
                                       value="{{ $method }}"
                                       {{ old('payment_method', $bill_collection->payment_method) == $method ? 'checked' : '' }}>

                                <label for="{{ $method }}">
                                    <img src="{{ asset('assets/img/' . strtolower($method) . '.png') }}"
                                         class="payment_img"
                                         alt="{{ $method }}">
                                </label>

                            </li>

                        @endforeach

                    </ul>
                </div>

                <!-- Payment Details -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">

                    <div id="cash-details" class="payment-details">
                        <label>Memo Number</label>

                        <input type="text"
                               name="cash_memo"
                               class="form-control"
                               value="{{ old('cash_memo', $bill_collection->cash_memo) }}">
                    </div>

                    <div id="bank-details" class="payment-details">
                        <label>Bank Name</label>

                        <input type="text"
                               name="bank_name"
                               class="form-control"
                               value="{{ old('bank_name', $bill_collection->bank_name) }}">
                    </div>

                    <div id="bkash-details" class="payment-details">
                        <label>Bkash Account Information</label>
                    </div>

                    <div id="nagad-details" class="payment-details">
                        <label>Nagad Account Information</label>
                    </div>

                </div>

                <!-- Account Name -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Account Name</label>

                    <input type="text"
                           name="account_name"
                           class="form-control"
                           value="{{ old('account_name', $bill_collection->account_name) }}">
                </div>

                <!-- Account Number -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Account Number</label>

                    <input type="text"
                           name="account_number"
                           class="form-control"
                           value="{{ old('account_number', $bill_collection->account_number) }}">
                </div>

                <div class="col-12 form-group">
                    <button type="submit"
                            class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">
                        <i class="fas fa-save"></i> Update
                    </button>

                    <a href="{{ route('AllBillCollections') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>
                </div>

            </div>
        </form>

    </div>

    <!-- Edit Documents -->
    <div class="card-body">

        <div class="heading-layout1">
            <div class="item-title">
                <h3>
                    <i class="fas fa-file-alt text-green"></i>
                    Manage Documents
                </h3>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('delete'))
            <div class="alert alert-danger">
                {{ session('delete') }}
            </div>
        @endif

        <!-- Existing Documents -->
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

                    $imageExtensions = [
                        'jpg', 'jpeg', 'png', 'gif', 'webp'
                    ];

                    $icon = match($extension) {
                        'pdf' => 'fa-file-pdf text-danger',
                        'doc', 'docx' => 'fa-file-word text-primary',
                        'xls', 'xlsx', 'csv' => 'fa-file-excel text-success',
                        'ppt', 'pptx' => 'fa-file-powerpoint text-warning',
                        'txt' => 'fa-file-alt text-secondary',
                        default => 'fa-file text-secondary',
                    };
                @endphp

                <div class="col-xl-3 col-lg-4 col-md-6 col-12">

                    <div class="bill-document">

                        @if (in_array($extension, $imageExtensions))

                            <a href="{{ $documentUrl }}" target="_blank">
                                <img src="{{ $documentUrl }}"
                                     alt="Document">
                            </a>

                        @else

                            <div>
                                <i class="fas {{ $icon }}"></i>
                            </div>

                        @endif

                        <p class="mt-2">
                            {{ $document->documents }}
                        </p>

                        <a href="{{ $documentUrl }}"
                           target="_blank"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Open
                        </a>

                        <a href="{{ $documentUrl }}"
                           download
                           class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i>
                        </a>

                        @can('bill-collections.delete-document')
                        <a href="{{ route('DeleteBillCollectionDoc', $document->id) }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this document?')">
                            <i class="fas fa-trash"></i>
                        </a>
                        @endcan

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <p class="text-muted">No documents uploaded yet.</p>
                </div>

            @endforelse

        </div>

        <hr>

        <!-- Upload More Documents -->
        @can('bill-collections.upload-document')
        <form action="{{ route('UpdateBillCollectionDoc') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden"
                   name="id"
                   value="{{ $bill_collection->id }}">

            <div class="row">

                <div class="col-xl-4 col-lg-6 col-12 form-group">
                    <label>Upload More Documents</label>

                    <input type="file"
                           name="documents[]"
                           class="form-control"
                           multiple
                           accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv">

                    <small class="text-muted">
                        Images, PDF, Word, Excel, PowerPoint and text files supported.
                    </small>
                </div>

                <div class="col-12 form-group">
                    <button type="submit"
                            class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">
                        <i class="fas fa-upload"></i> Upload Documents
                    </button>
                </div>

            </div>

        </form>
        @endcan

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const paymentRadios = document.querySelectorAll(
        'input[name="payment_method"]'
    );

    const paymentPanels = document.querySelectorAll('.payment-details');

    function updatePaymentDetails() {

        const selected = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        paymentPanels.forEach(panel => {
            panel.classList.remove('active');
        });

        if (!selected) return;

        const panel = document.getElementById(
            selected.value.toLowerCase() + '-details'
        );

        if (panel) {
            panel.classList.add('active');
        }
    }

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', updatePaymentDetails);
    });

    updatePaymentDetails();
});
</script>


@endcan

@endsection
