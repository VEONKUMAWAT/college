<?php
  $classType = Helper::classType();
  //$getSection = Helper::getSection();
  $getCountry = Helper::getCountry();
  $getAllUsers = Helper::getAllUsers();
  $getSession = Helper::getSession();
  //dd($data);
?>
 
<?php $__env->startSection('content'); ?>

<style>
    
    .padding_table thead tr{
    background: #002c54;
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
                <div class="col-12 col-md-12">      
    <div class="card card-outline card-orange">
        <div class="card-header bg-primary">
        <h3 class="card-title"><i class="fa fa-bar-chart-o"></i> &nbsp;<?php echo e(__('Fee Receipts')); ?></h3>
        <div class="card-tools">
        <!--<a href="<?php echo e(url('hostel/collect/fees')); ?>" class="btn btn-primary  btn-sm" title="Add Fees"><i class="fa fa-plus"></i> Add</a>-->
        <a href="<?php echo e(url('fee_dashboard')); ?>" class="btn btn-primary  btn-sm" title="Back"><i class="fa fa-arrow-left"></i> <?php echo e(__('messages.Back')); ?></a>
        </div>
        
        </div>   
        
        
        <form id="quickForm" action="<?php echo e(url('ca_report')); ?>" method="post" >
                <?php echo csrf_field(); ?> 
                    <div class="row m-2">
                        <?php if(Session::get('role_id') == 1): ?>
                    <div class="col-md-1 ">
                        <div class="form-group">
                            <label><?php echo e(__('Users')); ?></label>
                            <select class="select2 form-control" id="user_id" name="user_id">
                            <option value='' >All Users </option>
                            <?php if(!empty($getAllUsers)): ?>
                            <?php $__currentLoopData = $getAllUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $getCoun): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($getCoun->id ?? ''); ?>" <?php echo e(($getCoun->id == $search['user_id']) ? 'selected' : ''); ?>><?php echo e($getCoun->first_name ?? ''); ?> <?php echo e($getCoun->last_name ?? ''); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?>
                       <div class="col-md-1">
            			<div class="form-group"> 
            				<label><?php echo e(__('student.Admission No.')); ?></label>
            				<input type="text" class="form-control" id="admission_no" name="admission_no" placeholder="<?php echo e(__('student.Admission No.')); ?>" value="<?php echo e($search['admission_no'] ?? ''); ?>">
            		    </div>
                        </div> 
                        <div class="col-md-1">
                                        <div class="form-group">
                                        <label><?php echo e(__('Batch')); ?></label>
                                            <select class="form-control" id="batch" name="batch">
                                            <?php if(!empty(DB::table('batches')->get())): ?>
                                    <option value=""><?php echo e(__('common.Select')); ?></option>
                                    <?php $__currentLoopData = DB::table('batches')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($batch->name ?? ''); ?>" <?php echo e(($batch->name == $search['batch']) ? 'selected' : ''); ?>><?php echo e($batch->name ?? ''); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
            		    
                        <div class="col-md-2">
                    		<div class="form-group">
                    			<label>Session</label>
                                <select class="form-control select2" id="session_id" name="session_id">
                                    <option value="">Select</option>
                                    <?php if(!empty($getSession)): ?>
                                        <?php $__currentLoopData = $getSession; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($session->id ?? ''); ?>" <?php echo e($session->id == $search['session_id'] ? 'selected' : ''); ?>><?php echo e($session->from_year ?? ''); ?> - <?php echo e($session->to_year ?? ''); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>                 	    
                            </div>
                    	</div>
                        <div class="col-md-2">
                    		<div class="form-group">
                    			<label>Class</label>
                                    <select class="form-control select2" id="class_type_id" name="class_type_id">
                                        <option value="">All</option>
                                        <?php if(!empty($classType)): ?>
                                            <?php $__currentLoopData = $classType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($class->id ?? ''); ?>" <?php echo e($class->id == $search['class_type_id'] ? 'selected' : ''); ?>><?php echo e($class->name ?? ''); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </select>                 	    
                            </div>
                    	</div>
                    	<div class="col-md-2">
                    		<div class="form-group">
                    			<label><?php echo e(__('fees.From Date')); ?></label>
                                    <input type="date" class="form-control " id="starting" name="starting" value="<?php echo e($_POST['starting'] ?? ''); ?>">                 	    
                            </div>
                    	</div>
                    	<div class="col-md-2">
                            <div class="form-group ">
                                <label><?php echo e(__('fees.To Date')); ?></label>
                                    <input type="date" class="form-control " id="ending" name="ending" value="<?php echo e($_POST['ending'] ?? ''); ?>">
                			</div> 
                        </div>
                    	
            		<div class="col-md-2">
            			<div class="form-group"> 
            				<label><?php echo e(__('messages.Search By Keywords')); ?></label>
            				<input type="text" class="form-control" id="name" name="name" placeholder="<?php echo e(__('messages.Ex. Name, Father Name, Mobile, Email, etc.')); ?>" value="<?php echo e($search['name'] ?? ''); ?>">
            		    </div>
            		</div>                     	
                        <div class="col-md-1 ">
                             <label for="" style="color: white;">Search</label>
                    	    <button type="submit" class="btn btn-primary" srtle="margin-top: 26px !important;"><?php echo e(__('messages.Search')); ?></button>
                    	</div>
                    			
                    </div>
                </form>   
          

        
    	<div class="row m-2">
    	    <div class="col-md-12 head_table text-center"></div>
    	    </div>
    	<div class="row m-2">
        <div class="col-md-12  " style="overflow-x:auto;">	
        <table id="example1" class="table table-bordered table-striped dataTable dtr-inline padding_table">
            <thead>
          <tr role="row">
            <th><?php echo e(__('messages.Sr.No.')); ?></th>
            <th>Collect By</th>
            <th>Receipt No.</th>
            <th>Txn Id & Status</th>
            <th><?php echo e(__('student.Admission No.')); ?></th>
            <th><?php echo e(__('Student Name')); ?></th>
            <th><?php echo e(__('messages.Fathers Name')); ?></th>
            <th><?php echo e(__('Gender')); ?></th>
            <th><?php echo e(__('Category ')); ?></th>
            <th>Student Type</th>
            <th>Course</th>
            <th>Class</th>
            <th>Session </th>
            <th>Batch  </th>
            <th><?php echo e(__('Status')); ?></th>

            <th><?php echo e(__('Payment date')); ?></th>
            <th><?php echo e(__('Discount')); ?></th>
            <th><?php echo e(__('Fine')); ?></th>
            <th><?php echo e(__('Amount')); ?></th>
         
          </thead>
         <tbody>
             
             <?php if(!empty($data)): ?>
             <?php
            $amount = 0;
            $fine = 0;
            $discount =0;
             ?>
             <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $receipt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              
             <tr>
                 <?php
                 $genderName = DB::table('gender')->whereNull('deleted_at')->where('id',$receipt->gender_id)->first();
                  $session = DB::table('sessions')->whereNull('deleted_at')->where('id', $receipt->session_id ?? '')->first();

                 ?>
                 
                 <td><?php echo e($key+1); ?></td>
                 <td><?php echo e($receipt->users_first_name ?? ''); ?> <?php echo e($receipt->users_last_name ?? ''); ?>

                    <small class="text-success"><?php echo e($receipt->payment_mode ?? ''); ?></small>
                 </td>
                 <td class='d-flex'>
                     <form action="<?php echo e(url('printFeesInvoice')); ?>" method="post" target="_blank">
                         <?php echo csrf_field(); ?>
                         <button class="text-primary" type="submit" id="fees_details_invoice_id" style="border: none; background: transparent; border-bottom: 2px solid #1f2d3d;" name="fees_details_invoice_id" value="<?php echo e($receipt->id ?? ''); ?>"><?php echo e($receipt->invoice_no ?? ''); ?></button>
                     </form>
                 </td>
               <td>
                   <?php if(!empty($receipt->transaction_id)): ?>
                   <small class="text-primary"><?php echo e($receipt->transaction_id ?? ''); ?> <br></small>
                   <?php endif; ?>
                      <?php if($receipt->status == 0): ?>
                        <span style="color: green;">Received</span>
                    <?php elseif($receipt->status == 1): ?>
                        <span style="color: red;">Pending</span>
                    <?php elseif($receipt->status == 2): ?>
                       <span style="color: red;">Cancelled</span>
                    <?php endif; ?>
                   
                    <?php if($receipt->payment_mode_id == 6 && $receipt->transaction_id != null): ?>
                    <br><button class="btn btn-success btn-xs checkTxnStatusBtn" data-txnid="<?php echo e($receipt->transaction_id ?? ''); ?>">Check PayU Status</button>
                    <?php endif; ?>
               </td>
                   <td><?php echo e($receipt['admissionNo'] ?? ''); ?></td>
                    <td><?php echo e($receipt['first_name'] ?? ''); ?> <?php echo e($item['last_name'] ?? ''); ?></td>
                    <td><?php echo e($receipt['father_name'] ?? ''); ?></td>
                    <td><?php echo e($genderName->name ?? ''); ?></td>
                    <td><?php echo e($receipt['category']); ?></td>
                    <td><?php echo e($receipt['student_type'] ?? ''); ?></td>
                    <td><?php echo e($receipt['course'] ?? ''); ?></td>
                    <td><?php echo e($receipt['class_name'] ?? ''); ?></td>
                    <td><?php echo e($session->from_year ?? ''); ?>-<?php echo e($session->to_year ?? ''); ?></td>
                    <td><?php echo e($receipt['batch'] ?? ''); ?></td>
                    <td>
                    <?php if($receipt['ad_status'] == 1): ?>
                        Continue
                    <?php else: ?>
                       <spam class='text-danger' >Discontinue </spam>
                    <?php endif; ?>
                    </td>
                 <td><?php echo e(date('d-m-Y', strtotime($receipt->payment_date ?? ''))); ?></td>
                 <td>
                    <?php if($receipt->status == 0  ): ?>
                        <span style="color: green;"><?php echo e($receipt->discount ?? 0); ?></span>
                        <?php $discount +=$receipt->discount; ?>
                    <?php elseif($receipt->status == 1): ?>
                        <span style="color: #fd7e14;"><?php echo e($receipt->discount ?? 0); ?></span>
                        <?php $discount +=$receipt->discount; ?>
                    <?php elseif($receipt->status == 2): ?>
                       <span style="color: red;"><?php echo e($receipt->discount ?? 0); ?></span>
                    <?php endif; ?>
                 </td>
                 <td>
                    <?php if($receipt->status == 0  ): ?>
                        <span style="color: green;"><?php echo e($receipt->total_fine ?? 0); ?></span>
                        <?php $fine +=$receipt->total_fine; ?>
                    <?php elseif($receipt->status == 1): ?>
                        <span style="color: #fd7e14;"><?php echo e($receipt->total_fine ?? 0); ?></span>
                        <?php $fine +=$receipt->total_fine; ?>
                    <?php elseif($receipt->status == 2): ?>
                       <span style="color: red;"><?php echo e($receipt->total_fine ?? 0); ?></span>
                    <?php endif; ?>
                 </td>
                 <td>
                    <?php if($receipt->status == 0  ): ?>
                        <span style="color: green;"><?php echo e($receipt->amount ?? 0); ?></span>
                        <?php $amount +=$receipt->amount; ?>
                    <?php elseif($receipt->status == 1): ?>
                        <span style="color: #fd7e14;"><?php echo e($receipt->amount ?? 0); ?></span>
                        <?php $amount +=$receipt->amount; ?>
                    <?php elseif($receipt->status == 2): ?>
                       <span style="color: red;"><?php echo e($receipt->amount ?? 0); ?></span>
                    <?php endif; ?>
                 </td>
                 
             </tr>
             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             <?php endif; ?>
         </tbody>
         <tfoot>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td><?php echo e(number_format($discount,2) ?? ''); ?></td>
                <td><?php echo e(number_format($fine,2) ?? ''); ?></td>
                <td><?php echo e(number_format($amount,2) ?? ''); ?></td>
            </tr>
            </tfoot>
        </table>
        </div>
        </div>
    </div>

    </div>
  </div>
</div>
</section>
</div>

<script src="<?php echo e(URL::asset('public/assets/school/js/jquery.min.js')); ?>"></script>
<script>
$(document).ready(function () {
  
   
    $(".checkTxnStatusBtn").click(async function () {

        const btn = $(this);
        const originalBtnText = btn.text();
        var txnid = $(this).data('txnid');

        try {
            btn.prop("disabled", true).html(`<i class="fa fa-spinner fa-spin"></i> ${originalBtnText}`);

            const response = await fetch("<?php echo e(url('checkPayUTxnStatus')); ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                body: JSON.stringify({ txnid: txnid })
            });

            const data = await response.json();

            if (response.ok) {
                toastr.success(data.message);
                $('#checkTxnStatusModal').modal('show');
                const parsed = typeof data.response === 'string' ? JSON.parse(data.response) : data.response;
                const prettyHTML = syntaxHighlight(parsed);
                $('#txnJsonOutput').html(prettyHTML);
                // const parsedData = JSON.parse(data.response); 
                // var prettyJson = JSON.stringify(parsedData, null, 4);
                // $('#txnJsonOutput').text(prettyJson);
            } else {
                toastr.error(data.message || "Something went wrong. Please try again.");
            }
        } catch (error) {
            let errorMessage = error.message || "An unexpected error occurred.";
            toastr.error(errorMessage);
            console.error("Error:", errorMessage);
        } finally {
            btn.prop("disabled", false).text(originalBtnText);
        }
        
    });    

    function syntaxHighlight(json) {
        if (typeof json != 'string') {
            json = JSON.stringify(json, null, 4);
        }

        json = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

        return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, function (match) {
            let cls = 'number';
            if (/^"/.test(match)) {
                if (/:$/.test(match)) {
                    cls = 'key';
                } else {
                    cls = 'string';
                }
            } else if (/true|false/.test(match)) {
                cls = 'boolean';
            } else if (/null/.test(match)) {
                cls = 'null';
            }
            return `<span class="${cls}">${match}</span>`;
        });
    }

});

</script>
 <div id="checkTxnStatusModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg">

    <div class="modal-content">
      <div class="modal-header">
        <h3>Transaction Result</h3>
        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
      <pre class="json-viewer bg-dark text-white p-3 rounded" style="font-family: monospace; max-height: 500px; overflow-y: auto;">
        <code id="txnJsonOutput"></code>
    </pre>
      </div>
     <!-- <div class="modal-footer">
        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
      </div>-->
    </div>

  </div>
</div>       
<style>
    th, td{
    white-space: nowrap !important;

}

.json-viewer .key       { color: #ffd700; }  /* yellow */
  .json-viewer .string    { color:rgb(69, 248, 135); }  /* green */
  .json-viewer .number    { color: #fe774f; }  /* orange */
  .json-viewer .boolean   { color: #82aaff; }  /* blue */
  .json-viewer .null      { color: #c670ff; }  /* purple */

  
</style>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u984479814/domains/rusofterp.in/public_html/demogiansagar/resources/views/fees/reports/CA.blade.php ENDPATH**/ ?>