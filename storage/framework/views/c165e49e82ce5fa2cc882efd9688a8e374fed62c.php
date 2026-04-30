<?php
  $classType = Helper::classType();
  $getCountry = Helper::getCountry();
  $getAllUsers = Helper::getAllUsers();
  $getSession = Helper::getSession();
?>

 
<?php $__env->startSection('content'); ?>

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
        <i class="fa fa-bar-chart-o"></i> <?php echo e(__('Store Daily Collection')); ?>

    </h3>
    <div class="card-tools">
        <a href="<?php echo e(url('storeDashboard')); ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-arrow-left"></i> <?php echo e(__('messages.Back')); ?>

        </a>
    </div>
</div>


<form method="post">
<?php echo csrf_field(); ?>
<div class="row m-2">

    <div class="col-md-2">
        <label><?php echo e(__('fees.From Date')); ?></label>
        <input type="date" class="form-control" name="starting"
               value="<?php echo e(request('starting')); ?>">
    </div>

    <div class="col-md-2">
        <label><?php echo e(__('fees.To Date')); ?></label>
        <input type="date" class="form-control" name="ending"
               value="<?php echo e(request('ending')); ?>">
    </div>

    <div class="col-md-2">
        <label><?php echo e(__('Tran. Status')); ?></label>
        <select class="form-control" name="transaction_status">
            <option value="">All</option>
            <option value="success" <?php echo e(request('transaction_status') == 'success' ? 'selected' : ''); ?>>Success</option>
            <option value="cancelled" <?php echo e(request('transaction_status') == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
            <option value="failure" <?php echo e(request('transaction_status') == 'failure' ? 'selected' : ''); ?>>Failure</option>
            <option value="pending" <?php echo e(request('transaction_status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
        </select>
    </div>

    <div class="col-md-2">
        <label><?php echo e(__('Payment Mode')); ?></label>
        <select class="form-control" name="payment_mode_id">
            <option value="">All</option>
            <option value="1" <?php echo e(request('payment_mode_id') == 1 ? 'selected' : ''); ?>>Cash</option>
            <option value="6" <?php echo e(request('payment_mode_id') == 6 ? 'selected' : ''); ?>>UPI/Online</option>
            <option value="10" <?php echo e(request('payment_mode_id') == 10 ? 'selected' : ''); ?>>Debit/Credit Card</option>
        </select>
    </div>

    <div class="col-md-2 mt-4">
        <button class="btn btn-primary mt-2">
            <i class="fa fa-search"></i> <?php echo e(__('messages.Search')); ?>

        </button>
    </div>

</div>
</form>


<div class="row m-2">
<div class="col-12" id="downloadLeaflet">

<table id="example1"
       class="table table-bordered table-striped dataTable dtr-inline padding_table">

<thead>
<tr>
    <th><?php echo e(__('messages.Sr.No.')); ?></th>
    <th>Collect By</th>
    <th>Receipt No.</th>
    <th>Txn Id & Status</th>
    <th><?php echo e(__('student.Admission No.')); ?></th>
    <th>Class</th>
    <th><?php echo e(__('Student Name')); ?></th>
    <th><?php echo e(__('messages.Fathers Name')); ?></th>
    <th><?php echo e(__('Payment date')); ?></th>
    <th><?php echo e(__('Items')); ?></th>
    <th><?php echo e(__('Payment Modes')); ?></th>
    <th><?php echo e(__('Discount')); ?></th>
    <th><?php echo e(__('Amount')); ?></th>
</tr>
</thead>

<tbody>
<?php
    $srNo = 1;
    $totalAmt = 0;
?>

<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php
    $totalAmt += $row->total_amount;
?>
<tr>

    <td><?php echo e($srNo++); ?></td>

    
    <td>Admin</td>

    
    <td>
          <a target='_blank' class='btn btn-info btn-xs' href="<?php echo e(url('storeReceipt')); ?>/<?php echo e($row->receipt_no ?? ''); ?>"> #<?php echo e($row->receipt_no); ?></a>
       
    </td>

    
    <td>
        <?php if(!empty($row->transaction_id)): ?>
            <small class="text-primary"><?php echo e($row->transaction_id ?? ''); ?></small>
        <?php endif; ?>
        <?php if(in_array($row->payment_mode_id, [6, 10])): ?>
                                       
        <br><span class="<?php echo e($row->transaction_status === 'success' ? 'text-success' : ($row->transaction_status === 'pending' ? 'text-warning' : 'text-danger')); ?>"><?php echo e(!empty($row->transaction_status) ? $row->transaction_status : 'N/A'); ?></span>

        <?php endif; ?>
                                   
        <?php if($row->payment_mode_id == 1): ?> 
            <br><span class="text-success">Paid Cash</span>
        <?php endif; ?>
    </td>

    <td><?php echo e($row->admissionNo); ?></td>
    <td><?php echo e($row->class_name); ?></td>
    <td><?php echo e($row->first_name); ?> <?php echo e($row->last_name); ?></td>
    <td><?php echo e($row->father_name); ?></td>

    <td><?php echo e(date('d-m-Y', strtotime($row->date))); ?></td>
    <td>
        <?php
            $items = DB::table('store_item_student_requests')
                ->where('receipt_no', $row->receipt_no)
                ->pluck('store_item_id')
                ->toArray();
            $items = DB::table('store_items')
                ->whereIn('id', $items)
                ->pluck('name')
                ->toArray();
        ?>
        <span class="text-primary"><?php echo e(implode(', ', $items)); ?></span>
    </td>

    <td><?php echo e($row->payment_mode ?? 'Cash'); ?></td>

    <td>0</td>

    <td class="text-right">
        <?php echo e(number_format($row->total_amount,2)); ?>

    </td>

</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>

<tfoot style="font-weight:bold;">
<tr>
    <td colspan="12" style="text-align:right;">Total Amount</td>
    <td class="text-right"><?php echo e(number_format($totalAmt,2)); ?></td>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u984479814/domains/rusofterp.in/public_html/demogiansagar/resources/views/store_management/storeDailyCollection.blade.php ENDPATH**/ ?>