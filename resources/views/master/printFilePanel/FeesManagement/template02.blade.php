    @php
$getSetting = Helper::getSetting();
$account = Helper::getQRCode($getSetting->account_id);
//dd($invoice_data);

@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Print </title>
    <style>
     
        body {
            font-family: serif;
            /*font-family: Arial, sans-serif;*/
            font-size:20px;
            max-width:750px;
            margin: 25px auto;
            //border: 0.5px solid; 
        }
        
        .student_img {
            width: 80px; 
            height:100; 
            margin-top: 5%;
            margin-left:20%;
            padding-bottom: 10px;
        }
        
        .row{
            margin-right: 0px;
        }
        .img_background_fixed{
            position: relative;
        }
        
        .img_absolute{
            position: absolute;
            top: 85px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            right: 0;
        }
        
        .backhround_img{
           opacity: 0.3;
           width: 34%;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #1a1919;
            text-align: left;
            padding: 5px;
        }
        /*th {
            background-color: #f2f2f2;
        }*/
        .invoice-header {
            margin-bottom: 20px;
            text-align:'center'
        }

        .border_none{
            border: none;
        }
        
        .bg_color_heading td{
            background-color:#f2f2f2;
            font-weight:600;
        }
        
        .information_text{
            font-size:12px;
        }
        
        .note_listing{
            margin-bottom:0px;
            /*list-style:none;*/
        }
        
        .note_listing li{
            margin-top:10px;
            font-size:12px;
        }
        .copy_font{
            text-align: center;
            margin: 0px;
            font-size: 17px;
            font-family: emoji;
        }
        
        @media print {
        .pageBreak {
            page-break-after: always;
        }
    
        @page {size: portrait}
        @page {
        size: 8.5in 11in;
        margin: 0;
    }
}
    .canceled{
        font-size: 80px;
        color: #ff00008a;
        position: absolute;
        top: 103px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        right: 0;
        transform: rotate(-26deg);
    }
    
    .border_td{
        border: 0px solid;
    }
    
    .font_family{
            font-size: 13px;
    font-weight: normal;
    font-family: math;
    }
     
   </style>
</head>
<body class='page'>
<div>
@if(!empty($data->status) && $data->status == 2)
    <p class="canceled">Canceled</p>
@endif

@php
$images = $getSetting['base64logo'];

@endphp

<table style="border-bottom: 0px solid;width:100%;margin-bottom: -23px;">
			<tbody >
	<tr >

      <td    style="border:none;width: 0%;">
          <img src="{{$images}} " style="width: 117px;height: 117px;" onerror="this.src='{{ env('IMAGE_SHOW_PATH').'/default/rukmani_logo.png' }}'"></td>
          
          </td>
        <td colspan="2" class="border_none" width='50%' style="font-size:30px;text-align:center;"> <span class="style71"><strong>{{$getSetting['name'] ?? ''}}</strong></span></td>
       
        </td>
   
  
   </tr>
 
  </tbody>
  </table> 

  
 
<table style="margin-bottom: 0px;">
    <tr>
        <td colspan="12" class="border_td" style="text-align:center;font-size: 20px;"><p><b>Receipt</b></p></td>
    </tr>
       @php
            $sessions  = DB::table('sessions')->whereNull('deleted_at')->where('id',$invoice_data->session_id ?? '')->first();
            //dd($invoice_data);
        @endphp
    <tr>
        <td class="border_td" style="width: 15%;"><b>Student ID</b></td>
        <td class="border_td">:</td>
        <td class="border_td" style="width: 47%;">{{ $invoice_data->admissionNo ?? '-' }}</td>
        <td class="border_td" style="width: 14%;"><b>Date</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{date('d-m-Y', strtotime($invoice_data->payment_date)) ?? '' }}</td>
    </tr>
    
    <tr>
        <td class="border_td"><b>Student Name</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{ $invoice_data->first_name ?? '' }} {{$invoice_data->last_name ?? '' }}</td>
        <td class="border_td"><b>F/H Name</b></td>
        <td class="border_td">:</td>
        <td class="border_td"> {{ $invoice_data->father_name ?? '' }}</td>
    </tr>
    
    <tr>
        <td class="border_td"><b>Course </b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{ $invoice_data->course ?? '' }}</td>
        <td class="border_td"><b>Batch</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->batch ?? '' }}</td>
    </tr>
    
     <tr>
        <td class="border_td"><b>Category </b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->category}}</td>
        <td class="border_td"><b>Gender</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->gender_name}}</td>
    </tr>
     @php
            $sessions  = DB::table('sessions')->whereNull('deleted_at')->where('id',$invoice_data->session_id ?? '')->first();
        @endphp
     <tr>
        <td class="border_td"><b>Session </b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$sessions->from_year ?? ''}}-{{$sessions->to_year ?? ''}}</td>
        <td class="border_td"><b>Class</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{ $invoice_data->class_name ?? '' }}</td>
    </tr>
     <tr>
        <td class="border_td"><b>Receipt No </b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->invoice_no ?? ''}}</td>
        <td class="border_td"><b>Student Type</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->student_type ?? ''}}</td>
    </tr>
    
     
    
    
    
    <!--<tr>
        <td class="border_td" style="width: 15%;"><b>Student ID</b></td>
        <td class="border_td">:</td>
        <td class="border_td" style="width: 47%;">{{ $invoice_data->admissionNo ?? '-' }}</td>
        <td class="border_td" style="width: 14%;"><b>Session</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$sessions->from_year ?? ''}}-{{$sessions->to_year ?? ''}}</td>
    </tr>
    <tr>
        <td class="border_td"><b>Student Name</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{ $invoice_data->first_name ?? '' }} {{$invoice_data->last_name ?? '' }}</td>
        <td class="border_td"><b>F/H Name</b></td>
        <td class="border_td">:</td>
        <td class="border_td"> {{ $invoice_data->father_name ?? '' }}</td>
    </tr>
    <tr>
        <td class="border_td"><b>Course </b></td>
        <td class="border_td">:</td>
        <td class="border_td">BPT</td>
        <td class="border_td"><b>Batch</b></td>
        <td class="border_td">:</td>
        <td class="border_td">2022</td>
    </tr>
    <tr>
        <td class="border_td"><b>Category </b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->category}}</td>
        <td class="border_td"><b>Gender</b></td>
        <td class="border_td">:</td>
        <td class="border_td">{{$invoice_data->gender_name}}</td>
    </tr>
    <tr>
        @php
            $sessions  = DB::table('sessions')->whereNull('deleted_at')->where('id',$invoice_data->session_id ?? '')->first();
        @endphp
        <td class="border_td"><b>Course </b></td>
        <td class="border_td">:</td>
        <td colspan="3" class="border_td">{{ $invoice_data->class_name ?? '' }}</td>
    </tr>
    <tr>
        <td class="border_td"><b>Student Type </b></td>
        <td class="border_td">:</td>
        <td colspan="3" class="border_td">Govt. </td>
    </tr>
    <tr>
        <td class="border_td"><b>Receipt No  </b></td>
        <td class="border_td">:</td>
        <td colspan="3" class="border_td">{{$invoice_data->invoice_no ?? ''}} </td>
    </tr>-->
</table>

<table style="margin-bottom:0px;">
        <thead>
            <tr>
                <td style="text-align:center;">Sr. No.</td>
                <th width='50%'>Head Name </th>
                <!--<th>Due Date</th>-->
                <!--<th>Amount</th>-->
                <th>Fine</th>
                <th style="text-align:right;">Amount</th>
              
            </tr>
        </thead>
        <tbody>
            
            @if(!empty($data))
            @php
             $i=1;
            $total_amount = 0;
            $TotalAmt = 0;
            @endphp
            @foreach($data as $item)
            <tr>
                <td style="text-align:center;">{{$i++}}</td>
                <td >
                    @php
                        $feesGroup  = DB::table('fees_group')->whereNull('deleted_at')->where('id',$item['fees_group_id'])->first();
                        $fees_master  = DB::table('fees_master')->whereNull('deleted_at')->where('fees_group_id',$item['fees_group_id'])->where('class_type_id',$invoice_data->class_type_id ?? '')->first();
                        
                    @endphp
                
                {{$feesGroup->name ?? ''}}
                </td>
                <!--<td>{{ isset($fees_master->installment_due_date) ? date('d-M-Y', strtotime($fees_master->installment_due_date)) : '' }}</td>-->
                <!--<td>{{ number_format($fees_master->amount ?? 0, 2) }}</td>-->
                <td> {{ number_format($item['installment_fine'] ?? 0, 2) }}
                @php
                $total_amount += $item['total_amount'] ?? 0;
                @endphp
                
                </td>
                @php
                    $total_amount =$item['paid_amount'] ?? 0;
                    $total_fine = $item['installment_fine'] ?? 0;
                    $discount = $item['discount'] ?? 0;
                
              
                    $TotalfeeAmt = $total_amount  + $discount;
                    $TotalAmt += $TotalfeeAmt + $total_fine;
                    
                @endphp
                <td style="text-align:right;">{{ number_format($TotalfeeAmt ?? 0, 2) }}</td>
                
            </tr>
            @endforeach
            @endif
            <!-- Add more rows for additional items -->
        </tbody>

  </table>
  
      
 
  <table>
        <tr>
            <td class="border_td" style="width:56%;"></td>
            <td class="border_td"><b>Total:</b> </td>
            <td class="border_td" style="text-align:right;">{{ number_format($TotalAmt, 2) }}</td>
        </tr>
        <tr>
            <td class="border_td"></td>
            <td class="border_td"><b>Discount Amnt:</b> </td>
            <td class="border_td" style="text-align:right;">{{ $invoice_data->discount ?? ''}}</td>
        </tr>
        <tr>
            <td class="border_td"></td>
            <td class="border_td"><b>Received Amnt: </b> </td>
            <td class="border_td" style="text-align:right;">{{ number_format($TotalAmt, 2) }}</td>
        </tr>
  </table>
  <hr style="margin-top: -16px;">
  @php
            $payment_name = DB::table('payment_modes')->whereNull('deleted_at')->where('id',$data[0]->payment_mode_id)->first();
        @endphp
  <table>
        <!-- <tr>
            <td class="border_td font_family" style="width: 11%;">Bank Name</td>
            <td class="border_td font_family" style="width: 2%;"> :-</td>
            <td class="border_td font_family" style="width: 9%;">{{ $invoice_data->bank_name ?? '' }}; </td>
            <td class="border_td font_family" style="width: 17%;">DD/Cheque No/Date</td>
            <td class="border_td font_family" style="width: 2%;">:- </td>
            <td class="border_td font_family">{{ $data[0]->transition_id ?? $invoice_data->cheque_number ?? ''}}/@if(!empty($invoice_data->cheque_date))
    {{ date('d-M-Y', strtotime($invoice_data->cheque_date)) }}
@endif</td>
        </tr> -->
        <tr>
             <td class="border_td font_family" style="width: 20%;"> Transaction Details </td>
             <td class="border_td font_family" style="width: 2%;"> <b>:</b></td>
             <td colspan="4" class="border_td font_family">{{ $invoice_data->payment_mode ?? '' }} {{ $invoice_data->bank_name ?? '' }} {{ $invoice_data->transaction_id ?? '' }} </td>
        </tr>
        
         
            
            @php
                $formatter = new NumberFormatter('en_IN', NumberFormatter::SPELLOUT);
                $words = $formatter->format($TotalAmt);
                $words = ucwords($words); // Capitalize the first letter of each word
                $words .= ' Rupees Only';
            @endphp
        <tr>
            <td colspan="12" class="border_td font_family">{{ $words}}</td>
        </tr>
       
       
              
       
       
       
  </table>
  <!-- <table>
        
        <tr>
            <td colspan="12" class="border_td font_family">Authorised Signatory</td>
        </tr>
       
  </table> -->
  <table>
        
        <tr>
             <td class="border_td" style="width: 16%;"> <b>Receipt By</b></td>
             <td class="border_td" style="width: 2%;"> <b>:</b></td>
             <td class="border_td" style="width: 50%;"><b>  {{$invoice_data->user_email ?? ''}}</b> </td>
             <td class="border_td" style="width: 5%;"> <b>Date</b></td>
             <td class="border_td" style="width: 2%;"> <b>:</b></td>
             <td class="border_td" style="width: 80%;"> <b>{{ date('d-M-Y', strtotime($invoice_data->created_at ?? ''))  }} {{ date('h:s:i A', strtotime($invoice_data->created_at ?? '')) }}</b></td>
        </tr>
        <tr>
             <td class="border_td"> <b>Remarks</b></td>
             <td class="border_td"> <b>:</b></td>
             <td colspan="4" class="border_td"><b>{{$invoice_data->remark}}</b> </td>
        </tr>
        <tr>
             <td class="border_td font_family">Note</td>
             <td class="border_td font_family">:</td>
             <td colspan="4" class="border_td font_family">This Receipt is computer generated, no signature needed</td>
        </tr>
       
  </table>
  <hr style="margin-top: -16px;">
  <table>
      <tr>
          <td class="border_td" style="text-align:center;"><b>{{$getSetting['name'] ?? ''}}</b></td>
      </tr>
      <tr>
          <td class="border_td" style="text-align:center;"><b>{{$getSetting['address'] ?? ''}} Ph No.{{$getSetting['mobile'] ?? ''}}, Fax No.01762-520024</b></td>
      </tr>
      <tr>
          <td class="border_td" style="text-align:center;"><b>Pin No - {{$getSetting['pincode'] ?? ''}}</b></td>
      </tr>
  </table>
    
      
  
</div>
  
</div>

<br>
<div> 


</body>
</html>