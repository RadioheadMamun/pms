
@extends('master')

@section('title')
Expense View | PMS
@endsection

@section('content')

@can('expenses.view')

<style>
    .ppd {
        font-size: 24px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }

    .expense-invoice {
        max-width: 100%;
        max-height: 450px;
        object-fit: contain;
        border: 1px solid #ddd;
        padding: 5px;
        border-radius: 5px;
    }

    .invoice-container {
        text-align: center;
        padding: 25px;
        min-height: 150px;
    }

    @media print {
        .body-btn,
        .breadcrumbs-area {
            display: none !important;
        }

        .expense-invoice {
            max-height: 350px;
        }
    }
</style>

<!-- Breadcrumbs Area Start -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Expense View</li>
    </ul>
</div>
<!-- Breadcrumbs Area End -->

<!-- Expense Information Area Start -->
<div class="card height-auto">
    <div class="card-body">

        <div class="heading-layout1">
            <div class="item-title">
                <div class="head">
                    <h3>
                        <i class="fas fa-eye text-blue"></i>
                        Expense Information
                    </h3>
                </div>
            </div>
        </div>

        <div class="body-layout" id="print">

            <!-- Expense Name -->
            <div class="body-title">
                <div class="details text-center col-12"
                     style="border-bottom: 1px solid #000;">

                    <h3>{{ $expense->expense_name ?? 'N/A' }}</h3>

                </div>
            </div>

            <div class="v-body">
                <div class="body-b">

                    <div class="table-responsive">

                        <table class="table">
                            <tbody>

                                <!-- Project and Given Date -->
                                <tr>
                                    <td class="text-left" style="border:none;">
                                        Project Name
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        : {{ $expense->get_project->project_name ?? 'N/A' }}
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        Given Date
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        :
                                        {{ $expense->given_date
                                            ? \Carbon\Carbon::parse($expense->given_date)->format('d/m/Y')
                                            : 'N/A' }}
                                    </td>
                                </tr>

                                <!-- Expense Type and Created By -->
                                <tr>
                                    <td class="text-left" style="border:none;">
                                        Expense Type
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        : {{ $expense->exp_category->category_name ?? 'N/A' }}
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        Created By
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        : {{ $expense->get_user->name ?? 'N/A' }}
                                    </td>
                                </tr>

                                <!-- Expense Name and Updated By -->
                                <tr>
                                    <td class="text-left" style="border:none;">
                                        Expense Name
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        : {{ $expense->expense_name ?? 'N/A' }}
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        Updated By
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        : {{ $expense->up_user->name ?? 'N/A' }}
                                    </td>
                                </tr>

                                <!-- Amount -->
                                <tr>
                                    <td class="text-left" style="border:none;">
                                        Amount
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        :
                                        {{ $expense->amount ?? 'N/A' }}

                                        @if ($expense->amount !== null && $expense->amount !== '')
                                            (In Word:

                                            <span style="text-transform: capitalize;">
                                                {{ $numberTransformer->toWords((int) $expense->amount) }}
                                                Taka Only.
                                            </span>
                                            )
                                        @endif
                                    </td>
                                </tr>

                                <!-- Requested By -->
                                <tr>
                                    <td class="text-left" style="border:none;">
                                        Requested By
                                    </td>

                                    <td class="text-left" style="border:none;">
                                        : {{ $expense->requested ?? 'N/A' }}
                                    </td>
                                </tr>

                                <!-- Invoice -->
                                <tr>
                                    <td colspan="4"
                                        style="width:100%; text-align:center;">

                                        <div class="invoice-container">

                                            @if ($expense->invoice)

                                                @php
                                                    $extension = strtolower(
                                                        pathinfo($expense->invoice, PATHINFO_EXTENSION)
                                                    );

                                                    $invoiceUrl = asset(
                                                        'upload/expenses/' . $expense->invoice
                                                    );

                                                    $imageExtensions = [
                                                        'jpg',
                                                        'jpeg',
                                                        'png',
                                                        'gif',
                                                        'webp'
                                                    ];
                                                @endphp

                                                @if (in_array($extension, $imageExtensions))

                                                    <!-- Image Preview -->
                                                    <a href="{{ $invoiceUrl }}"
                                                       target="_blank">

                                                        <img
                                                            src="{{ $invoiceUrl }}"
                                                            alt="Expense Invoice"
                                                            class="expense-invoice"
                                                        >

                                                    </a>

                                                @else

                                                    <!-- Document Preview / Download -->
                                                    <div class="mt-3">

                                                        @php
                                                            $fileIcon = match($extension) {
                                                                'pdf' => 'fa-file-pdf text-danger',
                                                                'doc', 'docx' => 'fa-file-word text-primary',
                                                                'xls', 'xlsx', 'csv' => 'fa-file-excel text-success',
                                                                'ppt', 'pptx' => 'fa-file-powerpoint text-warning',
                                                                'txt' => 'fa-file-alt text-secondary',
                                                                default => 'fa-file text-secondary',
                                                            };
                                                        @endphp

                                                        <i class="fas {{ $fileIcon }}"
                                                           style="font-size:60px;"></i>

                                                        <p class="mt-2">
                                                            {{ $expense->invoice }}
                                                        </p>

                                                        <a href="{{ $invoiceUrl }}"
                                                           target="_blank"
                                                           class="btn btn-primary">

                                                            <i class="fas fa-external-link-alt"></i>
                                                            Open Invoice

                                                        </a>

                                                        <a href="{{ $invoiceUrl }}"
                                                           download
                                                           class="btn btn-success">

                                                            <i class="fas fa-download"></i>
                                                            Download Invoice

                                                        </a>

                                                    </div>

                                                @endif

                                            @else

                                                <p class="text-muted">
                                                    <i class="fas fa-file-alt"></i>
                                                    No Invoice Uploaded
                                                </p>

                                            @endif

                                        </div>

                                    </td>
                                </tr>

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="body-btn text-center" style="margin-top:50px;">

            <a href="javascript:void(0)"
               onclick="printDiv('print')"
               class="btn btn-primary">

                <i class="fa fa-print"></i>
                Print

            </a>

            <a href="{{ route('AllExpenses') }}"
               class="btn btn-danger">

                <i class="fa fa-arrow-left"></i>
                Back

            </a>

        </div>

    </div>
</div>
<!-- Expense Information Area End -->

@endcan

@endsection
