@php
$account = Helper::getQRCode($getSetting->account_id);

@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Print </title>
    <style>
     
      body {
   font-family: Arial, sans-serif;
      font-size:12px;
      max-width:750px;
      margin: 25px auto ;
   // border: 0.5px solid; 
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

   table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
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
     
   </style>
   @php
$images = $getSetting['base64logo'];

@endphp
</head>
<body class='page'>
<div style="border:1px solid;">    
<table style="border-bottom: 0px solid;width:100%;" >
			<tbody >
	<tr>
      <td class="border_none" rowspan='1' colspan="12"width='20%'>
                 <img rowspan="4" src="{{$images}} " style="width: 97px;" onerror="this.src='{{ env('IMAGE_SHOW_PATH').'/default/rukmani_logo.png' }}'"></td>
  
         
          
          
          </td>
          <td style="text-align:center; border: none"><span class="style71"><strong style="font-size: 40px">{{$getSetting['name'] ?? ''}}</strong></span>
          <p style="margin-bottom: 0px;"><b >Address </b> {{$getSetting['address'] ?? ''}}</p>
          <p style="margin-bottom:6px;"><b >Phone:-</b> {{$getSetting['mobile'] ?? ''}} &nbsp;<b>Email :</b> {{$getSetting['gmail'] ?? ''}}  </p>
          </td>
          
        
   </tr>
   


  </tbody>
  </table> 
  
<table>
     @php
        $sessions  = DB::table('sessions')->whereNull('deleted_at')->where('id',$getSetting['current_active_session_id'])->first();
     @endphp
      	<tbody >
      	    <tr><td rowspan='3'style="text-align: center;"><b>Reg.No.: <span style='color:red' >{{$reg['unique_registration_id'] ?? ''}}</span></b>
      	  
      	    </td>
      	    </tr>
      <tr>
          <th>Name</th>
          <td>{{ $reg['first_name'] ?? '' }} </td>
          <th>Father's Name</th>
          <td>{{ $reg['father_name'] ?? '' }}</td>
         
      </tr>
      <tr>
          
          <th>Mobile</th>
          <td>{{ $reg['mobile'] ?? '' }}</td>
         
      </tr>
      <tr>
          <td rowspan='2'style="text-align: center;">
      	    <b>Session : <span>{{$sessions->from_year ?? ''}}-{{$sessions->to_year ?? ''}}</span></b>
      	    </td>
          <th></th>
          <td></td>
          <th>Generated On</th>
          <td>{{ date('d-M-Y') }}</td>
          
      </tr>
       </tbody>
      
  </table>
<table style="margin-bottom: 0px;">

                    <tbody>
                        
              
            
                    @php $total_amount = 0; @endphp
            
                    <table border="1" width="100%" cellpadding="5" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Fees Head</th>
                                <th>Payment Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                                <tr>
                                    {{-- Fees Group Name --}}
                                    <td>
                                        @php
                                            $feesGroup = DB::table('fees_group')
                                                ->where('id',$item->fees_group_id)
                                                ->first();
                                        @endphp
                                        {{ $feesGroup->name ?? '-' }}
                                    </td>
            
                                   
                                    <td>{{ date('d-M-Y', strtotime($item->created_at)) }}</td>
                                    <td style="text-align:right;">{{ number_format($item->fees_group_amount ?? 0, 2) }}</td>
                                </tr>
            
                                @php 
                                  $total_amount += $item->fees_group_amount ?? 0;
                                @endphp
                            @endforeach
                        </tbody>
                    </table>

         @php
    $firstItem = $data->first();
    $payment_name = null;

    if ($firstItem) {
        $payment_name = DB::table('payment_modes')
            ->whereNull('deleted_at')
            ->where('id', $firstItem->payment_mode_id)
            ->first();
    }
@endphp
                    @php
                       
            
                        $formatter = new NumberFormatter('en_IN', NumberFormatter::SPELLOUT);
                        $words = $formatter->format($total_amount) . ' rupees';
                    @endphp
            
                    <table width="100%" style="margin-top:10px;">
                        <tr>
                            <td><b>Payment Mode:</b> {{ $payment_name->name ?? '-' }}</td>
                            <td><b>Transaction ID:</b> {{ $firstItem->transition_id ?? '-' }}</td>
                            <td><b>Bank Name:</b> {{ $firstItem->bank_name ?? '-' }}</td>
                            <td style="text-align:right;"><b>Total Paid:</b> INR {{ number_format($total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; text-transform:capitalize;">
                                <b>Amount in Words:</b> {{ $words }}
                            </td>
                        </tr>
                    </table>
            
           
        </tbody>

  </table>
      

           
      
    <!--<p style="margin: 3px;">Note :-</p>
    <p style="margin: 0px 14px;">1. Cheque Bounce Charge Rs 500/-</p>-->
    <p style="margin: 4px 16px;text-align: center;  font-weight: bold;">This receipt is computer generated, no signature required</p>

</div>




</body>
</html>