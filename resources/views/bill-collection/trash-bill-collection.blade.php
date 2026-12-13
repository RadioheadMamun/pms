@extends('master')
@section('title')
Bill Collection Trash | PMS
@endsection
@section('content')

@can('bill-collections.trash')

<style>
    .ppd {
        font-size: 24px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }
    .html5buttons a {
        display: none;
    }
</style>
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Bill Collection Trash</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head"><h3>Bill Collection Trash</h3></div>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('delete'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('delete') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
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
                        <th width="5%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bill_collections as $bill_collection)
                        <tr>
                            <td class="text-center">{{ $loop->index + 1 }}</td>
                            <td>{{ $bill_collection->get_bill_collection->project_name ?? 'N/A' }}</td>
                            <td>{{ Carbon\Carbon::parse($bill_collection->billing_date)->format('d-m-Y') ?? 'N/A' }}</td>
                            <td>{{ $bill_collection->requested_by ?? 'N/A' }}</td>
                            <td>{{ $bill_collection->amount ?? 'N/A' }}</td>
                            <td>{{ $bill_collection->account_number ?? 'N/A' }}</td>
                            <td>
                                @foreach ($bill_collection_docs as $bill_collection_doc)
                                    @if ($bill_collection->id == $bill_collection_doc->bill_collection_id)
                                        <a href="{{ asset('upload/document/' . $bill_collection_doc->bill_collection_id . '/' . $bill_collection_doc->documents) ?? 'N/A' }}" target="_blank" class="ppd"><img src="{{ asset('upload/document/' . $bill_collection_doc->bill_collection_id . '/' . $bill_collection_doc->documents) ?? 'N/A' }}" alt="" width="30" height="30"></a>
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-left">
                                @if ($bill_collection->update_user == NULL)
                                    {{ $bill_collection->get_user->name ?? 'N/A' }}
                                @elseif($bill_collection->update_user == $bill_collection->add_user)
                                    {{ $bill_collection->get_user->name ?? 'N/A' }}
                                @else
                                    {{ $bill_collection->get_user->name ?? 'N/A' }} (<span style="color: #0000ff">Update by {{ $bill_collection->up_user->name ?? 'N/A' }}</span>)
                                @endif
                            </td>
                            <td class="text-center">
                                @can('bill-collections.restore')
                                    <a class="item-title" href="{{ route('RestoreBillCollection', $bill_collection->id) }}" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fas fa-edit text-dark-pastel-green"></i></a>&nbsp;&nbsp;&nbsp;
                                @endcan
                                @can('bill-collections.force-delete')
                                    <a class="item-title" href="{{ route('PermanentDeleteBillCollection', $bill_collection->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Project Table Area End Here -->

@endcan

@endsection
