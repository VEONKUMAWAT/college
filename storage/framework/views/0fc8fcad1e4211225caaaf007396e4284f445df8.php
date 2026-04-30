<?php
$role = Helper::roleType();
$getPermission = Helper::getPermission();
$actionPermission = Helper::actionPermission();
$getPaymentMode = Helper::getPaymentMode();
?>

<?php $__env->startSection('content'); ?>


<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card card-outline card-orange">
                        <div class="card-header bg-primary">
                            <h3 class="card-title"><i class="fa fa-money"></i> &nbsp;<?php echo e(__('Fees History')); ?></h3>
                             <div class="card-tools">
                                 <?php if(Session::get('role_id') == 3): ?>
                                <a href="<?php echo e(url('dashboard')); ?>" class="btn btn-primary  btn-xs "><i class="fa fa-arrow-left"></i> <span class="" ><?php echo e(__('Back')); ?> </span></a>
                                 <?php endif; ?>
                            </div>
                        </div>
                        
                            <section class="content">
                                <div class="container-fluid">
                                    
                                    <div class="row">
                                   <div class="col-md-12">
                                        <div class="listing_tab tabs-custom">
                                            <ul class="nav-tabs">
                                                <li class="get_data active" data-title="fees">
                                                    <a href="#fees">Fees</a>
                                                </li>
                                                <li class="get_data" data-title="payment_history">
                                                    <a href="#payment_history">Payment History</a>
                                                </li>
                                                <li class="get_data" id="onlinePay" data-title="online_pay">
                                                    <a href="#online_pay"> Pay Fees</a>
                                                </li>
                                            </ul>
                                        </div>
                                
                                        <div class="tabData w-100" id="tab_fees" style="display:none;">
                                        <form action="<?php echo e(url('fees_history')); ?>" method="post">
                                        <?php echo csrf_field(); ?>
                                        <div class="row pt-2">
                                            <?php if(!empty($sessions)): ?>
                                            <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stuSession): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-md-2 col-4">
                                                    <button type="submit" name="session_id" value="<?php echo e($stuSession->id ?? ''); ?>" class="btn <?php if($stuSession->id == $ActiveSession_id): ?> btn-primary <?php else: ?> btn-light <?php endif; ?>"><?php echo e($stuSession->from_year ?? ''); ?> - <?php echo e($stuSession->to_year ?? ''); ?></button>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        </div>
                                    </form>
                                            <div class="col-md-12">
                                                <div class="card-body pr-0 pl-0">
                                                      <table class="table table-responsive">
                                                        <thead>
                                                            <tr class="sky_tr">
                                                                <th>#</th>
                                                                <th>Fees Type</th>
                                                                <th>Due Date</th>
                                                                <th>Status</th>
                                                                <th>Amount</th>
                                                                <th>Discount</th>
                                                                <th>Fine</th>
                                                                <th>Paid</th>
                                                                <th style="text-align: right;">Balance</th>
                                                            </tr>
                                                        </thead>
    
                                                        <tbody>
                                                            <?php if(!empty($getFees)): ?>
                                                                <?php
                                                                    $i = 1;
                                                                    $grand_total = 0;
                                                                    $Paids = 0;
                                                                    $Discount  = 0;
                                                                    $Fine  = 0;
                                                                    $balances = 0;
                                                                    $fine_amt = 0;
                                                                ?>
                                                                <?php $__currentLoopData = $getFees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                                                   <tr>
                                                                       <?php
                                                                      
                                                                       $pad = App\Models\FeesDetail::where('fees_type',0)->whereIn('status', [0, 1]) 
                                                                       ->where('admission_id',$item->admission_id)
                                                                       ->where('fees_group_id',$item->fees_group_id)
                                                                       ->where('session_id',$ActiveSession_id)

                                                                       ->sum('total_amount');
                                                                       
                                                                       $discount = App\Models\FeesDetail::select('fees_detail.*')->where('fees_type',0)->where('admission_id',Session::get('id'))->where('fees_group_id',$item->fees_group_id)
                                                                       ->whereIn('status', [0, 1])
                                                                       ->where('session_id',$ActiveSession_id)->sum('discount');
                                                                      
                                                                       $balance  = $item->fees_group_amount - $pad - $item->discount;
                                                                       ?>
                                                                        <td><?php echo e($i++); ?></td>
                                                                        <td><?php echo e($item->group_name ?? ''); ?> </td>
                                                                        <td>
                                                                            <?php if(!empty($item->installment_due_date)): ?> 
                                                                                <?php echo e(date('d-M-Y', strtotime($item->installment_due_date))); ?>

                                                                                <?php
                                                                                if($item->installment_due_date > date('Y-m-d')){
                                                                                $fine_amt = $balance/100*$item->installment_fine;
                                                                                }
                                                                                ?>
                                                                            <?php endif; ?>
                                                                            
                                                                        </td>
                                                                        <td><?php if($item->fees_group_amount > $pad ): ?><span class="label1 label-danger-custom ">Unpaid</span> <?php else: ?> <span class="label1 label-success-custom ">Total Paid</span>  <?php endif; ?></td>
                                                                        <td><?php echo e($item->fees_group_amount ?? '0'); ?></td>
                                                                        <td><?php echo e($item->discount ?? '0'); ?></td>
                                                                        <td><?php echo e($fine_amt ?? '0'); ?></td>
                                                                        <td><?php echo e($pad ?? '0'); ?> </td>
                                                                         <td style="text-align: right;"><?php echo e($balance ?? ''); ?></td>
                                                                         
                                                                         <?php
                                                                         $grand_total += $item->fees_group_amount;
                                                                         $Paids += $pad;
                                                                         $Discount  += $item->discount;
                                                                         $Fine  += $fine_amt;
                                                                         $balances += $balance;
                                                                         ?>
                                                                   </tr>
                                                                  
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                    								<div class="row">
                                                            <div class="col-6">
                                            
                                                              <div class="table-responsive">
                                                                  
                                                                <table class="table">
                                                                  <tbody>
                                                                <tr>
                                                                    <th colspan="3" style="text-align: right;font-weight: normal;"><strong>Grand Total : </strong> <?php echo e($grand_total ?? ''); ?> </th>
                                                                    
                                                                 </tr>
                                                                <tr>
                                                                    <th colspan="3" style="text-align: right;font-weight: normal;"><strong>Paid  :</strong> <?php echo e($Paids ?? ''); ?> </th>
                                                                 </tr>
                                                                <tr>
                                                                    <th colspan="3" style="text-align: right;font-weight: normal;"><strong>Discount   :</strong> <?php echo e($Discount ?? ''); ?> </th>
                                                                 </tr>
                                                                <tr>
                                                                    <th colspan="3" style="text-align: right;font-weight: normal;"><strong>Fine  :</strong> <?php echo e($Fine ?? ''); ?> </th>
                                                                 </tr>
                                                                <tr>
                                                                    <th colspan="3" style="text-align: right;font-weight: normal;"><strong>Balance  :</strong> <?php echo e($balances ?? ''); ?></th>
                                                                 </tr>
                                                               
                                                                <input type="hidden"id="balance" value="<?php echo e($balances ?? ''); ?>">
                                                                </tbody></table>
                                                              </div>
                                                            </div>
                                                            <!-- /.col -->
                                                          </div>
                                                                </tr>
                                                                <?php else: ?>
                                                                <tr class="text-center">
                                                                    <td colspan="12"><b>!! NO DATA FOUND !!</b></td>
                                                                </tr>
                                                            <?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                 
                                                </div>
                                            </div>
                                         <div class="tabData w-100" id="tab_online_pay" style="display:none;">
                                         <div class="container">
                                         
                                        <form id="myForm" action="<?php echo e(url('studentSidePaySubmit')); ?>" method="post">
                                            <?php echo csrf_field(); ?>

                                            <input  type="hidden" id="admission_id" name="admission_id" value="<?php echo e(Session::get('id') ?? ''); ?>" />
                                            <input  type="hidden" id="advance_payment" name="advance_payment" value="no" />
                                            <input  type="hidden" id="session_id" name="session_id" value="<?php echo e(Session::get('session_id') ?? ''); ?>" />
                                            <input  type="hidden" id="email" name="email" value="<?php echo e(Session::get('email') ?? ''); ?>" />
                                            <input  type="hidden" id="mobile" name="mobile" value="<?php echo e(Session::get('mobile') ?? ''); ?>" />
                                            <input  type="hidden" id="name" name="name" value="<?php echo e(Session::get('first_name') ?? ''); ?>" />
                                            <input  type="hidden" id="class_type_id1" name="class_type_id" value="<?php echo e(Session::get('class_type_id') ?? ''); ?>" />
                                            <input  type="hidden" name="slip_no"  value="<?php echo e(sprintf('%004s', $BillCounter['counter']+1)  ?? ''); ?>" >
                                            <input  type="hidden" id="payment_status" name="payment_status" value="1" />

                                                                    <div class="row">
                                                                    <!-- <div class="col-md-6">
                                                                        <label for="feesType">Fees Type <span class="text-danger">*</span></label>
                                                <select class="form-control" id="feesType" required>
                                                <option value="" selected>Select</option>
                                                </select>
                                            </div> -->
                                            
                                            </div>
                                            <div class="row mt-3">
                                            <div class="col-md-12 html">
                                                
                                            </div>

                                            

                                            <!-- <div class="col-md-6">
                                                <label for="paymentMethod">Payment Method <span class="text-danger">*</span></label>
                                                <select class="form-control" name="payment_mode_id" id="paymentMethod" required>
                                                <option value="" selected>Select Payment Method</option>
                                                 <?php if(!empty($getPaymentMode)): ?>
                                                <?php $__currentLoopData = $getPaymentMode; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paymode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($paymode->id ?? ''); ?>" class="<?php echo e(in_array($paymode->id ?? '', [3, 4, 5]) ? '' : 'd-none'); ?>"><?php echo e($paymode->name ?? ''); ?> </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php endif; ?> 

                                                <option value="4">Offline</option>
                                                   
                                                        <option value="6">Online</option>
                                                   
                                                </select>
                                            </div> -->

                                                <div class="col-md-12 payment-box d-none">
                                                    <div class="row mt-2 mb-2 ">
                                                        
                                                        <div class="col-md-12">
                                                            <div class="">
                                                                <label for="amount" class="text-center"> You Are Paying, Amount (₹)</label>
                                                                <input type="tel" class=" payment-input" style="width:320px" name="amount" id="amount" oninput="validateAmount(this)" placeholder="0.00" value="<?php echo e($balances ?? '0'); ?>" required readonly>
                                                                
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12 text-center">
                                                        <lable class="d-block pt-4 pb-2 text-white">Choose Payment Method</lable>
                                                            <div class="form-group clearfix" style="display: block ruby;">
                                                                
                                                                <div class="icheck-warning d-inline">
                                                                    <input class="paymentMode" type="radio" name="payment_mode_id" id="offline" value="4" required>
                                                                    <label for="offline">Offline</label>
                                                                </div>
                                                        
                                                                <div class="icheck-success d-inline">
                                                                    <input class="paymentMode" type="radio" name="payment_mode_id" id="online" value="6"  required>
                                                                    <label for="online">Online</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 offlineInput d-none">
                                                            <div class="form-group">
                                                            <label for="account_holder">Account Holder <span class="text-danger">*</span></label>
                                                            <input class=" payment-input" type="text" id="account_holder" name="account_holder" placeholder="Account Holder" >
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 offlineInput d-none">
                                                            <div class="form-group">
                                                            <label for="transaction_id">UTR No./Transaction Id <span class="text-danger">*</span></label>
                                                            <input class=" payment-input" type="text" id="transaction_id" name="transaction_id" placeholder="UTR No./ Transaction Id" >
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 offlineInput d-none">
                                                            <div class="form-group">
                                                            <label for="payment_receipt">Payment Slip <span class="text-danger">*</span></label>
                                                            <input class=" payment-input" type="file" id="payment_receipt" name="payment_receipt" accept="image/*,application/pdf" >
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12 text-center pt-4">
                                                            <button type="submit" class=" pay-btn btn-submit">
                                                            <i class="fa fa-money"></i>  Pay Fees Now
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </form>
                                           
                                                <div class="row m-2 d-none" id="noRemaining">
                                                    <div class="col-md-12 text-center">!! NO REMAINING FEES FOUND !!</div>
                                                </div>
                                            
                                        </div>

                                     
                                      
                                        </div>
                                        <div class="tabData w-100" id="tab_payment_history" style="display:none;">
                                            <div class="col-md-12">
                                                <div class="card-body pr-0 pl-0">
                                                      <table class="table table-responsive">
                                                        <thead>
                                                            <tr class="sky_tr">
                                                                <th>#</th>
                                                                <th>Invoice No</th>
                                                                <th>Fees Type</th>
                                                                <th>Date</th>
                                                                <th>Method</th>
                                                                <th>Discount</th>
                                                                <th>Fine</th>
                                                                <th>Amount</th>
                                                                <th>Payment Status</th>
                                                            </tr>
                                                        </thead>
    
                                                        <tbody>
                                                            <?php if(!empty($getPaidFees)): ?>
                                                            <?php
                                                                $i = 1;
                                                                
                                                            ?>
                                                                <?php $__currentLoopData = $getPaidFees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                   <tr>
                                                                       <?php
                                                                            $fee_detail_id = explode(',',$item2->fees_details_id);
                                                                           $head_names = '';
                               
                                                                            $head_names = DB::table('fees_detail')
                                                                                ->leftJoin('fees_group', 'fees_detail.fees_group_id', '=', 'fees_group.id')
                                                                                ->whereIn('fees_detail.id', $fee_detail_id)
                                                                                ->whereNull('fees_detail.deleted_at')
                                                                                ->pluck('fees_group.name') 
                                                                                ->implode(',');        
                                                                     
                                                                       ?>
                                                                        <td><?php echo e($i++); ?></td>
                                                                        <td>
                                                                               <form target='_blank'action="<?php echo e(url('printFeesInvoice')); ?>" method="post">
                                                                                     <?php echo csrf_field(); ?>
                                                                                     
                                                                                     <input type='hidden' name='fees_details_invoice_id' value='<?php echo e($item2->id); ?>' />
                                                                                     <button class='btn btn-xs btn-primary'>
                                                                                    <?php echo e($item2->invoice_no ?? ''); ?>

                                                                                    
                                                                                    </button>
                                                                                    
                                                                                </form>
                                                                            </td>
                                                                        <td><?php echo e($head_names ?? ''); ?></td>
                                                                        <td>
                                                                            <?php if(!empty($item2->payment_date)): ?> 
                                                                                <?php echo e(date('d-M-Y', strtotime($item2->payment_date))); ?>

                                                                            <?php endif; ?>
                                                                            
                                                                        </td>
                                                                        <td><?php echo e($item2->payment_mode ?? ''); ?></td>
                                                                        <td><?php echo e($item2->discount ?? '0'); ?></td>
                                                                        <td><?php echo e($item2->total_fine ?? '0'); ?></td>
                                                                        <td><?php echo e($item2->amount ?? '0'); ?></td>
                                                                        <td>
                                                                            <?php if($item2->status == 0): ?>
                                                                                <span style="color: green;">Received</span>
                                                                            <?php elseif($item2->status == 1): ?>
                                                                                <span style="color: #fd7e14;">Pending</span>
                                                                            <?php else: ?>
                                                                               <span style="color: red;">Cancelled</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                                                                                                 
                                                                   </tr>
                                                                  
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                               
                                                                <?php else: ?>
                                                                <tr class="text-center">
                                                                    <td colspan="12"><b>!! NO DATA FOUND !!</b></td>
                                                                </tr>
                                                            <?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                 
                                                </div>
                                            </div>
                                           
                                      
                                </div>
                                </div>
                                </div>
                             </div>
                            </section>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Loading screen modal -->
<div class="modal" id="loadingModal" style="background:#000000ba" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="loadingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="w-100">
      <div class="modal-body text-center">
        <div class="spinner-border text-primary" role="status">
          <span class="sr-only text-white">Paying fees please wait...</span>
        </div>
        <p class="mt-2 text-white">‼️ Paying fees please wait... ‼️ </p>
        <p class="text-white">⚠️ Please do not hit refresh or back button or close this window. </p>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function(){
        var length = $('.get_data').length;
        for(var i= 0; i < length; i++){
            var title = $('.get_data').eq(0).data('title');
            $('.get_data').eq(0).addClass('active');
        }
        
        $('#tab_' + title).show();
        
        $('.get_data').click(function(){
            var title = $(this).data('title');
            $('.tabData').hide();
            $('.get_data').removeClass('active');
            
            $(this).addClass('active');
            $('#tab_' + title).show();
        }); 

        if ($(window).width() >= 768) { 
            $("table").removeClass("table-responsive");
        }
    });

</script>




<script>

let allowRefresh = false;

$(document).ready(function() {

    var payable_amount = 0;
    
    $('#onlinePay').on('click', function(event) {
        var amount = Number($('#amount').val());
        var balance = Number($('#balance').val());
        var onlinePayBtn = $("#onlinePay");
        payable_amount = amount;
        if(balance >= amount){
        $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                    },
                    url: "<?php echo e(url('fees_check')); ?>",  // Replace with your actual route
                    method: 'POST',
                    data: {
                        amount: amount,
                    },
                    beforeSend: function () {
                        onlinePayBtn.prop("disabled", true).html('<a href="#online_pay"><i class="fa fa-spinner fa-spin"></i> Pay Fees</a>');
                        $(".error, .alert").remove(); // Clear old messages
                            $(".is-invalid").removeClass('is-invalid');
                    },
                    success: function(response) {
                       $('.html').html(response.data);
                        $('#amount').val(response.remaining);
                        onlinePayBtn.prop("disabled", false).html('<a href="#online_pay"> Pay Fees</a>');
                        if(response.remaining === 0){
                            $('#myForm,.payment-box').addClass('d-none');
                            $('#noRemaining').removeClass('d-none');
                        }else{
                            $('#myForm,.payment-box').removeClass('d-none');
                            $('#noRemaining').addClass('d-none');
                        }
                    },
                    error: function(xhr) {
                        onlinePayBtn.prop("disabled", false).html('<a href="#online_pay">  Pay Fees</a>');
                        console.log('An error occurred:', xhr);
                    }
                }); 
            }else{
                //toastr.error('Amount cannot be greater than total pending.' + balance);

                Number($('#amount').val(''));
                $('.html').html('');
            }
    });

    $(document).on('click', '.partial_checkbox', function(){
        
        var partial_checkbox_id = $(this).attr('id');
        var payableElement = $('.html').find('#payable_' + partial_checkbox_id);
        var this_pay = $(this).data('pay');
        var this_id = $(this).data('id');
        payableElement.find('.main-amount').toggleClass('line-through', this.checked);

        // Append or remove '5000' separately
        if (this.checked) {
            if (payableElement.find('.extra-amount').length === 0) {
                payableElement.append(' <span class="extra-amount">' + Math.round(this_pay/2) + '</span>');
                $('.html').find('#selected_head_amount_' + this_id).val(Math.round(this_pay/2));
                payable_amount = payable_amount - this_pay/2;
            }
        } else {
            payableElement.find('.extra-amount').remove();
            $('.html').find('#selected_head_amount_' + this_id).val(this_pay);
            payable_amount = payable_amount + this_pay/2;
        }
        
        $('#amount').val(Math.round(payable_amount));

        checkUnselected();
        //$('.html').find('#total_payable').append(' <span class="">' + payable_amount + '</span>');
    });

    function checkUnselected() {
        if ($('.partial_checkbox:checked').length === 0) {
            $('.html').find('#total_payable').css('text-decoration', 'none');
            $('.html').find('#total_payable_text').html('');
        }else{
            $('.html').find('#total_payable').css('text-decoration', 'line-through');
            $('.html').find('#total_payable_text').html(Math.round(payable_amount));
        }
    }

    $("#myForm").submit(function(event){
       
       event.preventDefault();
        var $form = $(this);
        var btn = $form.find(".btn-submit");
   $('#loadingModal').modal('show');
   $('.collect_btn_hide').hide();
    var buttonValue = $('.collect_btn').val(); 
       var formData = new FormData($('#myForm')[0]); // Get all form data, including files

       var paymentModeId = formData.get('payment_mode_id');

       
       //alert('Payment Done');
   
        $.ajax({
           headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
           },
           type: 'post',
           url: "<?php echo e(url('studentSidePaySubmit')); ?>",
           data: formData,
           processData: false,  // Important: Don't process the data
           contentType: false,  // Important: Set content type to false, letting jQuery assign it
           beforeSend: function () {
                btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> ' + btn.text()).addClass('d-none');
            },
           success: function(data) {
               if(data.status == true)
               {

                    if(paymentModeId == 6){

                        let newTab = window.open("", "_blank"); // Open new blank tab
                        var name = "<?php echo e(Session::get('first_name')); ?>";
                        var email = "<?php echo e(Session::get('email')); ?>";
                        var requestAmount = $('#amount').val();
                        var invoiceId = data.invoiceId;
                        fetch("<?php echo e(url('payuPaymentInitiate')); ?>", { // Fetch Laravel route
                            headers: {
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                                "Content-Type": "application/json" // Ensures JSON format
                            },
                            method: "POST",
                            body: JSON.stringify({invoiceId:invoiceId, amount: requestAmount, name: name, email: email})
                        })
                        .then(response => response.text()) // Get response as text (HTML content)
                        .then(html => {
                            if (newTab) { // Check if newTab was successfully opened
                                newTab.document.open();
                                newTab.document.write(html); // Write content to new tab
                                newTab.document.close();

                                

                                 // Start monitoring if the tab is closed
                                let checkTab = setInterval(() => {
                                    if (newTab.closed) {
                                        clearInterval(checkTab);
                                                                                
                                        checkTransactionStatus(invoiceId, requestAmount);
                                        
                                        $('#loadingModal').modal('hide');
                                        btn.prop("disabled", false).text(btn.text()).removeClass('d-none');

                                    }
                                }, 500); // Check every 500ms

                                
                                //toastr.success('Fee History Ccreated');
                                window.onbeforeunload = function () {
                                    if (!allowRefresh) {
                                        return "Are you sure you want to cancel the payment?";
                                    }
                                };
                               
                            } else {
                                alert("Popup blocked! Please allow popups for this site.");
                            }
                        })
                        .catch(error => {
                            if (newTab) newTab.close();
                            console.error("Error loading payment page:", error);
                        });

                    }else{
                        $('#loadingModal').modal('hide');
                        btn.prop("disabled", false).text(btn.text()).removeClass('d-none');
                        toastr.success('Fee Collected Successfully');
                        window.location.href = 'fees_history';
                    }
                                    
               }
               else
               {
                btn.prop("disabled", false).text(btn.text());
                   $('#loadingModal').modal('hide');
                   toastr.error('Something Went Wrong');
                   btn.prop("disabled", false).text(btn.text()).removeClass('d-none');
               }
           },
           error: function (xhr) {
               
                    var errorMessage = xhr.responseJSON?.message || "An unexpected error occurred.";
                    toastr.error(errorMessage);

                btn.prop("disabled", false).text(btn.text()).removeClass('d-none');
            },
       });
     });

    
    function checkTransactionStatus(invoiceId, requestAmount) {
        fetch("<?php echo e(url('checkTransactionStatus')); ?>/" + invoiceId, {
            method: "GET"
        })
        .then(response => response.json()) 
        .then(data => {

            console.log("Payment status:", data.message); 
            if(data.status == 1){
                fetch("<?php echo e(url('payUCancel')); ?>/" + invoiceId, {
                    method: "GET"
                })
                .then(response => {
                    showPhonePeModal("failed", 0);
                })
                .catch(error => console.error("Error:", error));
            }else if(data.status == 2){
                showPhonePeModal("failed", 0);
            }else if(data.status == 0){
                showPhonePeModal("success", requestAmount);
            }else{
                alert(data.message);
            }
            
        })
        .catch(error => console.error("Error:", error));
    }

     $('.paymentMode').change(function(){
        
        var paymentMethodVal = $(this).val();
        if(paymentMethodVal == 4){
            $('.offlineInput').removeClass('d-none');
            $('#account_holder,#transaction_id,#payment_receipt').attr('required', true);
        }else{
            //alert('Online Payment is Under Testing Phase till Avoid using Online Payment');
            $('.offlineInput').addClass('d-none');
            $('#account_holder,#transaction_id,#payment_receipt').attr('required', false);
        }
     });

     

    function showPhonePeModal(status, amount) {
        let modalHtml = `
            <div class="phonepe-modal" id="transactionResultModal">
                <div class="modal-box ${status}">
                    <div class="icon">${status === "success" ? "✅" : "❌"}</div>
                    <h2>${status === "success" ? "Payment Successful!" : "Payment Failed"}</h2>
                    <p>${status === "success" ? `₹${amount} paid successfully` : "Your transaction was unsuccessful."}</p>
                    <button id="transactionResultBtn">OK</button>
                </div>
            </div>`;
        document.body.insertAdjacentHTML("beforeend", modalHtml);
    }

    $(document).on("click", "#transactionResultBtn", function(){
        allowRefresh = true;
        window.location.href = 'fees_history';
        let modal = document.getElementById("transactionResultModal").remove();
    });

    checkPopUps();
    
    function checkPopUps() {

        if (!isSafari()) return;
        
        var newWindow = window.open('', '_blank'); // Try opening a new window

        if (!newWindow || newWindow.closed || typeof newWindow.closed == "undefined") {
            alert("POP-UPS ARE BLOCKED! To enable them:\n\n" + 
                "📱 FOR SAFARI (iPhone/iPad):\n" +
                "1. Open 'Settings'.\n" +
                "2. Scroll down and tap 'Safari'.\n" +
                "3. Find 'Block Pop-ups' under 'General'.\n" +
                "4. Toggle OFF 'Block Pop-ups' (it should turn gray).\n\n"
            );

                window.location.href = 'fees_history';
        } else {
            newWindow.close(); // Close the window if successfully opened
        }
    }

    function isSafari() {
        let ua = navigator.userAgent.toLowerCase();
        return ua.includes("safari") && !ua.includes("chrome"); // Detect Safari but exclude Chrome
    }

});
</script>

<style>
.phonepe-modal {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1050;
    background: rgba(0, 0, 0, 0.5); display: flex; justify-content: center; align-items: center;
    backdrop-filter: blur(8px);
}
.modal-box {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: white; text-align: center; padding: 20px; border-radius: 15px;
    width: 280px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); animation: slideUp 0.3s;
}
@keyframes  slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.icon { font-size: 50px; margin: 10px 0; }
button {
    background: #ffcc00; color: #333; border: none; padding: 10px 20px;
    border-radius: 8px; cursor: pointer; font-size: 16px; margin-top: 15px;
}
button:hover { background: #ffdd44; }


.form-group {
    display: flex;
    align-items: center; 
    gap: 10px;
    flex-wrap: wrap; 
}

.table th, .table td {
  padding: 4px 8px;
}
.tabs-custom .nav-tabs {
    position: relative;
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
}
.label-success-custom {
    border: #47a447 1px solid;
    color: #47a447;
    
}
.label-danger-custom {
    border: #d2322d 1px solid;
    color: #d2322d;
}
.label1 {
     display: inline;
    padding: .2em .6em .3em;
    font-size: 75%;
    font-weight: bold;
    line-height: 1;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: .25em;
}

.tabs-custom .nav-tabs > li {
    position: relative;
    margin-right: 20px;
}

.tabs-custom .nav-tabs > li a {
    text-decoration: none;
  padding: 3px 19px;
  display: inline-block;
  position: relative;
  color: #333;
  font-weight: bold;
  transition: all 250ms ease;
  font-size: 13px;
}

/*.tabs-custom .nav-tabs > li.active a {
    color: #ffbd2e;
}*/
.nav-tabs {
  border-bottom: none;
}
.tabs-custom .nav-tabs > li.active:before {
    content: '';
    height: 4px;
    width: 8px;
    display: block;
    position: absolute;
    bottom: -5px;
    left: 50%;
    border-radius: 0 0 8px 8px;
    transform: translateX(-50%);
    background: #ffbd2e;
}

.tabs-custom .nav-tabs > li.active {
    border-bottom: 2px solid #ffbd2e;
}

    .listing_tab ul{
        padding-left: 0px;
        margin-bottom: 0px;
        list-style: none;
        display: flex;
        align-items: center;
    }
    
    .padding_table td,
    .padding_table th{
        padding: 10px;
    }
    
  
    
    .listing_tab{
        margin: 10px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #c6c6c6;
       
    }
    
    /*.listing_tab ul li{
        background: lightgray;
        padding: 10px;
        margin: 0px 10px;
        border-radius: 4px;
        cursor:pointer;
        font-size:16px;
        font-weight:400;
    }*/
    
   
    
    .listing_tab ul li:first_child{
        margin-left:0px;
    }
    .sky_tr {
  background: #e6e6e659;
  color: black;
}
.line-through {
    text-decoration: line-through;
}


        .payment-box {
            background: #1e1e1e;
            padding: 25px;
            border-radius: 10px;
            width: 100%;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.4);
            text-align: center;
        }
        .payment-box label {
            display: block;
            color: #999;
            font-size: 16px;
            text-align: left;
            margin-bottom: 5px;
        }
        .payment-input {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            border-radius: 8px;
            border: 2px solid #555;
            background: #222;
            color: #fff;
            outline: none;
        }
        .payment-input:focus {
            border-color: #4caf50;
        }
        .pay-btn {
            position: relative;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            background: linear-gradient(45deg, #007BFF, #0056b3);
            border: none;
            border-radius: 30px;
            cursor: pointer;
            outline: none;
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            box-shadow: 0px 5px 15px rgba(0, 123, 255, 0.4);
        }

        .pay-btn:hover {
            background: linear-gradient(45deg, #0056b3, #003d82);
            box-shadow: 0px 8px 20px rgba(0, 123, 255, 0.6);
            transform: translateY(-2px);
        }

        .pay-btn:active {
            transform: scale(0.95);
            box-shadow: 0px 3px 10px rgba(0, 123, 255, 0.3);
        }

        /* Ripple Effect */
        .pay-btn::after {
            content: "";
            position: absolute;
            width: 300%;
            height: 300%;
            top: 50%;
            left: 50%;
            background: rgba(255, 255, 255, 0.3);
            transition: transform 0.6s ease-out, opacity 0.6s ease-out;
            transform: translate(-50%, -50%) scale(0);
            border-radius: 50%;
            opacity: 0;
        }

        .pay-btn:active::after {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
            transition: 0s;
        }
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u984479814/domains/rusofterp.in/public_html/demogiansagar/resources/views/dashboard/student/fees/fees_history.blade.php ENDPATH**/ ?>