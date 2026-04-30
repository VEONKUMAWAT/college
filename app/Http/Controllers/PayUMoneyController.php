<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;
use App\Models\FeesDetail;
use App\Models\fees\FeesDetailsInvoices;
use App\Models\Master\MessageTemplate;
use App\Models\Master\Branch;
use App\Models\Master\PaymentMode;
use App\Models\Setting;
use Helper;
use Session;
use PDF;

class PayUMoneyController extends Controller
{
    


    public function payUSuccess(Request $request, $id)
    {
        $feesDetailInvoice = FeesDetailsInvoices::find($id);
        $feesDetailInvoice->status = 0;
        $feesDetailInvoice->remark = 'Online transaction successful.';
        $feesDetailInvoice->save();

        $feesDetailId = $feesDetailInvoice->fees_details_id;
        $feesDetailId = explode(',', $feesDetailId);
        $feesDetail = FeesDetail::whereIn('id', $feesDetailId)->update(['status' => 0, ]);

        $admission = Admission::find($feesDetailInvoice->admission_id);
        $template =  MessageTemplate::Select('message_templates.*','message_types.slug')
                            ->leftjoin('message_types','message_types.id','message_templates.message_type_id')
                          ->where('message_types.status',1)->where('message_types.slug','fees-collect')->first();

        $branch = Branch::find(Session::get('branch_id'));
                    $setting = Setting::where('branch_id',Session::get('branch_id'))->first();
                    $payment_mode = PaymentMode::where('id',$feesDetailInvoice->payment_mode)->first();
                    

                    $arrey1 = array(
                                    '{#name#}',
                                    '{#collect_amount#}',
                                    '{#method#}',
                                    '{#school_name#}');
                    $arrey2 = array(
                                    $admission->first_name,
                                    $feesDetailInvoice->amount,
                                    $payment_mode->name,
                                    $setting->name);

        $invoice_data = FeesDetailsInvoices::select('fees_details_invoices.*', 'admissions.first_name','gender.name as gender_name','admissions.category',
            'admissions.last_name','admissions.batch','admissions.course','class_types.name as class_name', 'class_types.id as class_type_id',
            'admissions.father_name', 'admissions.admissionNo', 'payment_modes.name as payment_mode', 
            'payment_modes.id as payment_mode_id')
            ->leftJoin('admissions', 'admissions.id', 'fees_details_invoices.admission_id')
            ->leftJoin('gender', 'gender.id', 'admissions.gender_id')
            ->leftJoin('class_types', 'class_types.id', 'admissions.class_type_id')
            ->leftJoin('payment_modes', 'payment_modes.id', 'fees_details_invoices.payment_mode')->find($id); 

        $fees_print = FeesDetail::select('fees_detail.*', 'payment_modes.name as payment_mode', 'fees_group.name as fees_group_name')
            ->leftJoin('payment_modes', 'payment_modes.id', 'fees_detail.payment_mode_id')
            ->leftJoin('fees_collect', 'fees_collect.id', 'fees_detail.fees_collect_id')
            ->leftJoin('fees_group', 'fees_group.id', 'fees_detail.fees_group_id')
            ->whereIn('fees_detail.id', $feesDetailId)
            ->get();

        $printPreview = Helper::printPreview('Fees Collect');
        $pdf = PDF::loadView($printPreview,['data' => $fees_print,'invoice_data' => $invoice_data]);  
        $slip = $feesDetailInvoice->invoice_no;
        $file_name = 'Fees Receipt '. $slip . '-' . time() . '.pdf';
        $destinationPath = env('IMAGE_UPLOAD_PATH').'fees_receipt_pdf/';
        $file_path = $destinationPath . $file_name;
        file_put_contents($file_path, $pdf->output());
        $file_show_path = env('IMAGE_SHOW_PATH').'fees_receipt_pdf/'.$file_name;

        if($branch->whatsapp_srvc != 0){
            if ($admission->mobile != ""){
                if($template->whatsapp_status != 0){
                    $whatsapp = str_replace($arrey1,$arrey2,$template->whatsapp_content);
                    Helper::MessageQueueSetup(Session::get('id'), $admission->branch_id, $admission->session_id, $template->message_type_id, $admission->mobile, $whatsapp, $file_show_path, 'Fees Receipt');
                }
            }
        }

        return view('onlinePayment.payUSuccess');
    }

    public function payUSuccessUniversal(Request $request)
    {
        return view('onlinePayment.payUSuccess');
    }
    public function payUCancelUniversal(Request $request)
    {
       return view('onlinePayment.payUCancel');
    }

    public function payUCancel(Request $request, $id)
    {
        $feesDetailInvoice = FeesDetailsInvoices::find($id);
        $feesDetailInvoice->status = 2;
        $feesDetailInvoice->remark = 'Online transaction failed.';
        $feesDetailInvoice->save();

        $feesDetailId = $feesDetailInvoice->fees_details_id;
        $feesDetailId = explode(',', $feesDetailId);
        $feesDetail = FeesDetail::whereIn('id', $feesDetailId)->update(['status' => 2, ]);
       
       return view('onlinePayment.payUCancel');
    }

    public function checkTransactionStatus(Request $request, $id){
        try {
            $feesDetailInvoice = FeesDetailsInvoices::find($id);
        
            if (!$feesDetailInvoice) {
                return response()->json(['status' => 404, 'message' => 'Invoice not found!']);
            }
        
            if ($feesDetailInvoice->status == 2) {
                return response()->json(['status' => 2, 'message' => 'Payment failed!']);
            } elseif ($feesDetailInvoice->status == 1) {
                return response()->json(['status' => 1, 'message' => 'Payment is pending!']);
            } elseif ($feesDetailInvoice->status == 0) {
                return response()->json(['status' => 0, 'message' => 'Payment is successful!']);
            } else {
                return response()->json(['status' => 99, 'message' => 'Unknown payment status!']);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false, 
                'error' => 'Error in fetching transaction status',
                'message' => $e->getMessage()
            ], 500);
        }
        
    }

    public function checkTransactionStatusUniversal(Request $request, $txnid){
        try {
            $response = Helper::checkPayUTxnStatus($txnid);
          
            // Convert response to array
            $result = json_decode($response, true);
           
            if (isset($result['status']) && $result['status'] === 1) {
                $transaction = $result['transaction_details'][$txnid] ?? null;

                if ($transaction) {
                    if($transaction['status'] == 'success'){
                        return response()->json([
                            'status'        => true, 
                            'message'       => 'Payment status fetched successfully!',
                            'payustatus'    => $transaction['status'],
                            'unmappedstatus'=> $transaction['unmappedstatus'],
                            'mode'          => $transaction['mode'],
                            'amount'        => $transaction['amt'],  // Use 'amt' or 'transaction_amount'
                            'bank_ref_no'   => $transaction['bank_ref_num'], // Can be null
                            'addedon'       => $transaction['addedon'],
                            'mihpayid'      => $transaction['mihpayid'],
                            'txnid'         => $transaction['txnid'],
                            'productinfo'   => $transaction['productinfo'],
                            'firstname'     => $transaction['firstname'],
                            'email'         => $transaction['email'] ?? null,
                        ]);
                    }else{
                        return response()->json([
                            'status'        => false, 
                            'message'       => 'Payment status fetched successfully!',
                            'payustatus'    => $transaction['status'],
                            'unmappedstatus'=> $transaction['unmappedstatus'],
                            'mode'          => $transaction['mode'],
                            'amount'        => $transaction['amt'],  // Use 'amt' or 'transaction_amount'
                            'bank_ref_no'   => $transaction['bank_ref_num'], // Can be null
                            'addedon'       => $transaction['addedon'],
                            'mihpayid'      => $transaction['mihpayid'],
                            'txnid'         => $transaction['txnid'],
                            'productinfo'   => $transaction['productinfo'],
                            'firstname'     => $transaction['firstname'],
                            'email'         => $transaction['email'] ?? null,
                        ]);
                    }
                    
                }else{
                    return response()->json(['status' => false, 'message' => 'Payment failed!']);
                }
            }else{
                return response()->json(['status' => false, 'message' => 'Payment failed!']);
            }

            return $result;
            //$responseData = json_decode($response['response'], true);
        } catch (Exception $e) {
            return response()->json([
                'status' => false, 
                'error' => 'Error in fetching transaction status',
                'message' => $e->getMessage()
            ], 500);
        }
        
    }

    public function checkPayUTxnStatus(Request $request){
      
        try {
            
            $response = Helper::checkPayUTxnStatus($request->txnid);

            return response()->json([
                'status' => true,
                'message' => 'Transaction status fetched successfully.',
                'response' => $response
            ], 200);
           
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => 'Error in finding result',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    
}