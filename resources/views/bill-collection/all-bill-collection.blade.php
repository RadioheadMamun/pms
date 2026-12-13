@extends('master')

@section('title')
Bill Collection List | PMS
@endsection

@section('content')

@can('bill-collections.view')


<style>
    .ppd {
        font-size: 18px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }

    .document-link {
        display: inline-block;
        margin: 3px;
        text-decoration: none;
    }

    .document-link i {
        font-size: 24px;
    }
</style>

<!-- Breadcrumbs -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Bill Collection List</li>
    </ul>
</div>

<!-- Bill Collection List -->
<div class="card height-auto">
    <div class="card-body">

        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <h3>
                        <i class="fas fa-list text-blue"></i>
                        Bill Collection List
                    </h3>
                </div>

                @can('bill-collections.create')
                <div class="button" style="padding-left:15px;">
                    <a href="{{ route('AddBillCollection') }}"
                       class="btn btn-primary"
                       style="font-size:14px;background:#0000ff;border:none;">
                        <i class="fas fa-plus"></i> Add
                    </a>
                </div>
                @endcan
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('delete'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('delete') }}
                </div>
            @endif
        </div>

        <div class="table-responsive">

            <table id="example"
                   class="table table-striped table-bordered nowrap"
                   style="width:100%">

                <thead>
                    <tr>
                        <th width="5%" class="text-center">ID</th>
                        <th class="text-center">Project Name</th>
                        <th class="text-center">Billing Date</th>
                        <th class="text-center">Requested By</th>
                        <th class="text-center">Amount</th>
                        <th class="text-center">Account Number</th>
                        <th class="text-center">Document</th>
                        <th class="text-center">User</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($bill_collections as $bill_collection)

                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $bill_collection->get_bill_collection->project_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $bill_collection->billing_date
                                    ? \Carbon\Carbon::parse($bill_collection->billing_date)->format('d-m-Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                {{ $bill_collection->requested_by ?? 'N/A' }}
                            </td>

                            <td class="text-right">
                                {{ $bill_collection->amount ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $bill_collection->account_number ?? 'N/A' }}
                            </td>

                            <!-- Documents -->
                            <td class="text-center">

                                @php
                                    $documents = $bill_collection_docs->where(
                                        'bill_collection_id',
                                        $bill_collection->id
                                    );

                                    $imageExtensions = [
                                        'jpg', 'jpeg', 'png', 'gif', 'webp'
                                    ];
                                @endphp

                                @forelse ($documents as $document)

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
                                            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'fa-file-image text-info',
                                            default => 'fa-file text-secondary',
                                        };
                                    @endphp

                                    <a href="{{ $documentUrl }}"
                                       target="_blank"
                                       class="document-link"
                                       title="{{ $document->documents }}">

                                        @if (in_array($extension, $imageExtensions))
                                            <img src="{{ $documentUrl }}"
                                                 alt="Document"
                                                 width="35"
                                                 height="35"
                                                 style="object-fit:cover;border-radius:4px;">
                                        @else
                                            <i class="fas {{ $icon }}"></i>
                                        @endif

                                    </a>

                                @empty
                                    N/A
                                @endforelse

                            </td>

                            <!-- User -->
                            <td class="text-left">

                                @if (!$bill_collection->update_user ||
                                    $bill_collection->update_user == $bill_collection->add_user)

                                    {{ $bill_collection->get_user->name ?? 'N/A' }}

                                @else

                                    {{ $bill_collection->get_user->name ?? 'N/A' }}

                                    (<span style="color:#0000ff">
                                        Update by
                                        {{ $bill_collection->up_user->name ?? 'N/A' }}
                                    </span>)

                                @endif

                            </td>

                            <!-- Actions -->
                            <td class="text-center">

                                @can('bill-collections.view')
                                <a class="item-title"
                                   href="{{ route('ViewBillCollection', $bill_collection->id) }}"
                                   title="View">
                                    <i class="fas fa-eye text-yellow"></i>
                                </a>
                                @endcan

                                &nbsp;&nbsp;

                                @can('bill-collections.edit')
                                <a class="item-title"
                                   href="{{ route('EditBillCollection', $bill_collection->id) }}"
                                   title="Edit">
                                    <i class="fas fa-edit text-dark-pastel-green"></i>
                                </a>
                                @endcan

                                &nbsp;&nbsp;

                                @can('bill-collections.trash')
                                <a class="item-title"
                                   href="{{ route('DeleteBillCollection', $bill_collection->id) }}"
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this bill collection?')">
                                    <i class="fas fa-trash-alt text-orange-red"></i>
                                </a>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                No Bill Collections Found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>
    </div>
</div>


@endcan

@endsection
