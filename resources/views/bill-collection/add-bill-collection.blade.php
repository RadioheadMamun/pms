@extends('master')

@section('title')
Bill Collection Add | PMS
@endsection

@section('content')

@can('bill-collections.create')


<style>
    .payment_ul {
        display: flex;
        justify-content: flex-start;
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
</style>

<div class="breadcrumbs-area border">
    <ul>
        <li><a href="{{ route('dashboard') }}">Home</a></li>
        <li>Bill Collection Add</li>
    </ul>
</div>

<div class="card height-auto">
    <div class="card-body">

        <div class="heading-layout1">
            <div class="item-title">
                <h3>
                    <i class="fas fa-plus text-blue"></i>
                    Add Bill Collection
                </h3>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="new-added-form from-prevent-multiple-submits"
              action="{{ route('PostBillCollection') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <!-- Project -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Name <span style="color:red;">*</span> </label>

                    <select name="project_name"
                            class="form-control select2 @error('project_name') is-invalid @enderror">

                        <option value="">Select Project Name</option>

                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_name') == $project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach

                    </select>

                    @error('project_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Billing Date -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Billing Date <span style="color:red;">*</span> </label>

                    <input type="date"
                           name="billing_date"
                           class="form-control"
                           value="{{ old('billing_date') }}">
                    @error('billing_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Requested By -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Requested By</label>

                    <input type="text"
                           name="requested_by"
                           placeholder="Requested By"
                           class="form-control"
                           value="{{ old('requested_by') }}">
                </div>

                <!-- Amount -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Amount <span style="color:red;">*</span> </label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="amount"
                           placeholder="000 €"
                           class="form-control"
                           value="{{ old('amount') }}">

                    @error('amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Payment Method -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Payment Method</label>

                    <ul class="payment_ul">

                        <li class="payment_li">
                            <input type="radio"
                                   name="payment_method"
                                   id="Cash"
                                   value="Cash"
                                   {{ old('payment_method', 'Cash') == 'Cash' ? 'checked' : '' }}>

                            <label for="Cash">
                                <img src="{{ asset('assets/img/cash.png') }}"
                                     class="payment_img"
                                     alt="Cash">
                            </label>
                        </li>

                        <li class="payment_li">
                            <input type="radio"
                                   name="payment_method"
                                   id="Bank"
                                   value="Bank"
                                   {{ old('payment_method') == 'Bank' ? 'checked' : '' }}>

                            <label for="Bank">
                                <img src="{{ asset('assets/img/bank.png') }}"
                                     class="payment_img"
                                     alt="Bank">
                            </label>
                        </li>

                    </ul>
                </div>

                <!-- Payment Details -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">

                    <div id="cash-details" class="payment-details">
                        <label>Memo Number</label>

                        <input type="text"
                               name="cash_memo"
                               class="form-control"
                               placeholder="Memo Number"
                               value="{{ old('cash_memo') }}">
                    </div>

                    <div id="bank-details" class="payment-details">
                        <label>Bank Name</label>

                        <input type="text"
                               name="bank_name"
                               class="form-control"
                               placeholder="Enter Bank Name"
                               value="{{ old('bank_name') }}">
                    </div>

                </div>

                <!-- Account Name -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Account Name</label>

                    <input type="text"
                           name="account_name"
                           placeholder="Account Name"
                           class="form-control"
                           value="{{ old('account_name') }}">
                </div>

                <!-- Account Number -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Account Number</label>

                    <input type="text"
                           name="account_number"
                           placeholder="Account Number"
                           class="form-control"
                           value="{{ old('account_number') }}">
                </div>

                <!-- Documents -->
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Documents</label>

                    <input type="file"
                           name="documents[]"
                           class="form-control"
                           multiple
                           accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv">

                    <small class="text-muted">
                        You can upload multiple images and documents.
                    </small>

                    @error('documents')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    @error('documents.*')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="col-12 form-group mg-t-8">

                    <button type="submit"
                            class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">
                        <i class="fas fa-save"></i> Save
                    </button>

                    <a href="{{ route('AllBillCollections') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>

                </div>

            </div>
        </form>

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
