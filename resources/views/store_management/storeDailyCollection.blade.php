@php
  $classType = Helper::classType();
  $getCountry = Helper::getCountry();
  $getAllUsers = Helper::getAllUsers();
  $getSession = Helper::getSession();
@endphp

@extends('layout.app') 
@section('content')

<style>
.padding_table thead tr{
    background:#002c54;
    color:white;
}
.padding_table th, .padding_table td{
    padding:5px;
    font-size:14px;
}
</style>

<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">
<div class="row">
<div class="col-12">

<div class="card card-outline card-orange">
<div class="card-header bg-primary">
    <h3 class="card-title">
        <i class="fa fa-bar-chart-o"></i> {{ __('Store Daily Collection') }}
    </h3>
    <div class="card-tools">
        <a href="{{ url('storeDashboard') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-arrow-left"></i> {{ __('messages.Back') }}
        </a>
    </div>
</div>

{{-- ================= FILTER FORM ================= --}}
<form method="post">
@csrf
<div class="row m-2">

    <div class="col-md-2">
        <label>{{ __('fees.From Date') }}</label>
        <input type="date" class="form-control" name="starting"
               value="{{ request('starting') }}">
    </div>

    <div class="col-md-2">
        <label>{{ __('fees.To Date') }}</label>
        <input type="date" class="form-control" name="ending"
               value="{{ request('ending') }}">
    </div>

    <div class="col-md-2">
        <label>{{ __('Tran. Status') }}</label>
        <select class="form-control" name="transaction_status">
            <option value="">All</option>
            <option value="success" {{ request('transaction_status') == 'success' ? 'selected' : '' }}>Success</option>
            <option value="cancelled" {{ request('transaction_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            <option value="failure" {{ request('transaction_status') == 'failure' ? 'selected' : '' }}>Failure</option>
            <option value="pending" {{ request('transaction_status') == 'pending' ? 'selected' : '' }}>Pending</option>
        </select>
    </div>

    <div class="col-md-2">
        <label>{{ __('Payment Mode') }}</label>
        <select class="form-control" name="payment_mode_id">
            <option value="">All</option>
            <option value="1" {{ request('payment_mode_id') == 1 ? 'selected' : '' }}>Cash</option>
            <option value="6" {{ request('payment_mode_id') == 6 ? 'selected' : '' }}>UPI/Online</option>
            <option value="10" {{ request('payment_mode_id') == 10 ? 'selected' : '' }}>Debit/Credit Card</option>
        </select>
    </div>

    <div class="col-md-2 mt-4">
        <button class="btn btn-primary mt-2">
            <i class="fa fa-search"></i> {{ __('messages.Search') }}
        </button>
    </div>

</div>
</form>

{{-- ================= TABLE ================= --}}
<div class="row m-2">
<div class="col-12" id="downloadLeaflet">

<table id="example1"
       class="table table-bordered table-striped dataTable dtr-inline padding_table">

<thead>
<tr>
    <th>{{ __('messages.Sr.No.') }}</th>
    <th>Collect By</th>
    <th>Receipt No.</th>
    <th>Txn Id & Status</th>
    <th>{{ __('student.Admission No.') }}</th>
    <th>Class</th>
    <th>{{ __('Student Name') }}</th>
    <th>{{ __('messages.Fathers Name') }}</th>
    <th>{{ __('Payment date') }}</th>
    <th>{{ __('Items') }}</th>
    <th>{{ __('Payment Modes') }}</th>
    <th>{{ __('Discount') }}</th>
    <th>{{ __('Amount') }}</th>
</tr>
</thead>

<tbody>
@php
    $srNo = 1;
    $totalAmt = 0;
@endphp

@foreach($data as $row)
@php
    $totalAmt += $row->total_amount;
@endphp
<tr>

    <td>{{ $srNo++ }}</td>

    {{-- Collect By --}}
    <td>Admin</td>

    {{-- Receipt No --}}
    <td>
          <a target='_blank' class='btn btn-info btn-xs' href="{{url('storeReceipt')}}/{{$row->receipt_no ?? ''}}"> #{{ $row->receipt_no }}</a>
       
    </td>

    {{-- Txn Id & Status --}}
    <td>
        @if(!empty($row->transaction_id))
            <small class="text-primary">{{ $row->transaction_id ?? '' }}</small>
        @endif
        @if(in_array($row->payment_mode_id, [6, 10]))
                                       
        <br><span class="{{ $row->transaction_status === 'success' ? 'text-success' : ($row->transaction_status === 'pending' ? 'text-warning' : 'text-danger') }}">{{ !empty($row->transaction_status) ? $row->transaction_status : 'N/A' }}</span>

        @endif
                                   
        @if($row->payment_mode_id == 1) 
            <br><span class="text-success">Paid Cash</span>
        @endif
    </td>

    <td>{{ $row->admissionNo }}</td>
    <td>{{ $row->class_name }}</td>
    <td>{{ $row->first_name }} {{ $row->last_name }}</td>
    <td>{{ $row->father_name }}</td>

    <td>{{ date('d-m-Y', strtotime($row->date)) }}</td>
    <td>
        @php
            $items = DB::table('store_item_student_requests')
                ->where('receipt_no', $row->receipt_no)
                ->pluck('store_item_id')
                ->toArray();
            $items = DB::table('store_items')
                ->whereIn('id', $items)
                ->pluck('name')
                ->toArray();
        @endphp
        <span class="text-primary">{{ implode(', ', $items) }}</span>
    </td>

    <td>{{ $row->payment_mode ?? 'Cash' }}</td>

    <td>0</td>

    <td class="text-right">
        {{ number_format($row->total_amount,2) }}
    </td>

</tr>
@endforeach
</tbody>

<tfoot style="font-weight:bold;">
<tr>
    <td colspan="12" style="text-align:right;">Total Amount</td>
    <td class="text-right">{{ number_format($totalAmt,2) }}</td>
</tr>
</tfoot>

</table>

<div class="text-center my-2">
    <button class="btn btn-sm btn-success" id="printFile">
        <i class="fa fa-print"></i> Print
    </button>
</div>

</div>
</div>

</div>
</div>
</div>
</section>
</div>

{{-- ================= PRINT SCRIPT ================= --}}
<script>
$(document).ready(function () {
    $('#printFile').click(function () {
        printContent();
    });
});

function printContent() {
    var styles = '';
    $('style, link[rel="stylesheet"]').each(function () {
        styles += this.outerHTML;
    });

    var content = $('#downloadLeaflet').html();
    var win = window.open('', '_blank');

    win.document.write('<html><head><title>Store Daily Collection</title>');
    win.document.write(styles);
    win.document.write('</head><body style="margin:10px;">');
    win.document.write(content);
    win.document.write('</body></html>');

    win.document.close();
    setTimeout(function () {
        win.print();
        win.close();
    }, 500);
}
</script>

@endsection
