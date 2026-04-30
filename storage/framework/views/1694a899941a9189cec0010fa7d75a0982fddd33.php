<?php
  $classType = Helper::classType();
  $getSetting = Helper::getSetting();
?>
 
<?php $__env->startSection('content'); ?>

<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>

<div class="content-wrapper">

   <section class="content pt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-12">      
    <div class="card card-outline card-orange">
        <div class="card-header bg-primary">
        <h3 class="card-title"><i class="fa fa-th-large"></i> &nbsp;<?php echo e(__('Add Store Item')); ?> </h3>
        <div class="card-tools">
        <!--<a href="<?php echo e(url('Fees/add')); ?>" class="btn btn-primary  btn-sm" title="Add Fees"><i class="fa fa-plus"></i><?php echo e(__('common.Add')); ?></a>-->
        <a href="<?php echo e(url('storeDashboard')); ?>" class="btn btn-primary  btn-sm" title="Back"><i class="fa fa-arrow-left"></i> <?php echo e(__('common.Back')); ?> </a>
        </div>
        
        </div>  
        
                  
            <div class='row m-2'>
                
                <div class='col-md-12'>
                    
             <div class="mb-3">
        <button id="addRow" class="btn btn-primary">Add Item</button>
        <button id="editRow" class="btn btn-warning">Edit Item</button>
        <button id="saveRow" class="btn btn-success" disabled>Save Item</button>
        <button id="deleteSelected" class="btn btn-danger">Delete Selected Item</button>
    </div>
    <table class="table table-bordered" id="stockTable">
        <thead class="bg-primary">
            <tr>
                <th scope="col"><input type="checkbox" id="selectAll" class="custom-checkbox pointer"></th>
                <th scope="col">Name Item</th>
                <th scope="col">Rate</th>
                  <th scope="col">Available Qty</th>
                  <th scope="col">Sale Qty</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($data)): ?>
                <?php
                    $i = 1;
                ?>
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <?php
            $available_qty = $item->qty - $item->reserved_qty - $item->sold_qty;
            $sale = DB::table('store_item_student_requests')
            ->join('store_item_billing_details', function ($join) {
                $join->on('store_item_billing_details.admission_id', '=', 'store_item_student_requests.admission_id')
                     ->on('store_item_billing_details.receipt_no', '=', 'store_item_student_requests.receipt_no');
            })
            ->where('store_item_billing_details.transaction_status', 'success')
            ->where('store_item_student_requests.store_item_id',$item->id)->whereNull('store_item_student_requests.deleted_at')->where('store_item_student_requests.session_id',Session::get('session_id'))->where('store_item_student_requests.branch_id',Session::get('branch_id'))->sum('store_item_student_requests.qty');
            ?>
            <tr data-new="false" data-id="<?php echo e($item->id ?? ''); ?>" data-item_name="<?php echo e($item->name ?? ''); ?>" class="<?php echo e(($available_qty <= 50) ? 'low-stock-row' : ''); ?>">
                <td><input type="checkbox" class="row-checkbox custom-checkbox pointer"> <?php echo e($i++ ?? ''); ?></td>
                <td><?php echo e($item->name ?? ''); ?></td>
                <td>₹ <?php echo e($item->rate ?? ''); ?></td>
                 <td><?php echo e($available_qty ?? ''); ?>

                    <?php if($available_qty <= ($item->low_stock_limit ?? 50)): ?>
                        <span class="badge badge-danger ml-2">Low</span>
                    <?php endif; ?>
                 </td>
                 <td> <button class="btn btn-success btn-sm showSoldOutItems" >Sold out <badge class="badge badge-warning"><?php echo e($item->sold_qty ?? ''); ?> </badge> </button>
                 <?php if($item->reserved_qty > 0): ?>       
                 <button class="btn btn-warning btn-sm" >Reserved <badge class="badge badge-success"><?php echo e($item->reserved_qty ?? ''); ?></badge></button>
                <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </tbody>
    </table>
                </div>
                
             

</div>           
                        
                  
    </div>
  </div>
</div>
</section>
</div>


<div class="modal fade show" id="soldOutModal" aria-modal="true" role="dialog">
<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title">Sold Items Breakdown <small class="text-muted"><i>*Showing only Successful Transactions</i></small></h4>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">×</span>
        </button>
    </div>
    <div class="modal-body scrollable" style="max-height: 500px; overflow-y: auto;">
        <p>Loading...</p>
    </div>
    <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
    </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>

<div class="modal fade" id="deleteModal">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Delete Confirmation</h4>
          <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
          Are you sure you want to do this action?
        </div>
        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" id="delete_btn">Delete</button>
        </div>
        
      </div>
    </div>
  </div>
       
  
  
<script>
    
    $(document).ready(function() {

        $(".showSoldOutItems").click(function () {
            var itemId = $(this).closest('tr').data('id');
            var item_name = $(this).closest('tr').data('item_name');

            $.ajax({
                url: "<?php echo e(url('showSoldOutItems')); ?>",
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    item_id: itemId
                },
                success: function (response) {
                    if (response.status) {
                        var summary = response.summary;
                        var itemName = response.item_name; // make sure controller returns this
                        var rows = '';
                        var excelRows = ''; // build excel rows from data directly

                        $.each(response.data, function (i, item) {
                            // Modal table rows (unchanged)
                            rows += `<tr>
                                <td>${i + 1}</td>
                                <td>${item.admission_id}</td>
                                <td>${item.first_name}</td>
                                <td>${item.qty}</td>
                                <td>₹${item.price}</td>
                                <td>${item.date.split('-').reverse().join('-')}</td>
                                <td>${item.receipt_no}</td>
                            </tr>`;

                            // Excel rows with alternating colors
                            var rowBg = (i % 2 === 0) ? '#f9f9f9' : '#ffffff';
                            excelRows += `<tr>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; text-align:center; background-color:${rowBg};">${i + 1}</td>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; text-align:center; background-color:${rowBg};">${item.admission_id}</td>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; background-color:${rowBg};">${item.first_name}</td>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; text-align:center; background-color:${rowBg};">${item.qty}</td>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; text-align:right; background-color:${rowBg};">Rs. ${item.price}</td>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; text-align:center; background-color:${rowBg};">${item.date}</td>
                                <td style="border:1px solid #b0b0b0; padding:7px 10px; text-align:center; background-color:${rowBg};">${item.receipt_no}</td>
                            </tr>`;
                        });

                        var html = `
                            <div style="background-color:#28a745; color:#fff; font-weight:bold; padding:12px 16px; border-radius:6px; margin-bottom:10px;">
                                <strong>Item: <span style="color:#ffff00;">${item_name}</span></strong> | 
                                Total Students: ${summary.total_students} | 
                                Total Qty Sold: ${summary.total_qty_sold} | 
                                Total Revenue: ₹${summary.total_revenue}
                            </div>

                            <div class="mb-2">
                                <button class="btn btn-success btn-sm" id="exportExcelBtn">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel
                                </button>
                            </div>

                            <table class="table table-bordered table-sm" id="soldOutTable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Admission ID</th>
                                        <th>Student Name</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Date</th>
                                        <th>Receipt No</th>
                                    </tr>
                                </thead>
                                <tbody>${rows}</tbody>
                            </table>`;

                        $('#soldOutModal .modal-body').html(html);
                        $('#soldOutModal').modal('show');

                        // ✅ Store pre-built excel rows and summary on the button
                        $('#exportExcelBtn').data('summary', summary);
                        $('#exportExcelBtn').data('itemname', item_name);
                        $('#exportExcelBtn').data('excelrows', response.data); // pre-built rows
                    } else {
                        alert('No data found.');
                    }
                },
                error: function (xhr) {
                    alert('An error occurred while fetching sold out items. Please try again later.');
                }
            });
        });

        $(document).on('click', '#exportExcelBtn', function () {
            var summary  = $(this).data('summary');
            var itemName = $(this).data('itemname');
            var data     = $(this).data('excelrows');

            // ── Styles ────────────────────────────────────────────────────
            var titleS  = { font:{bold:true,color:{rgb:'FFFFFF'},sz:13,name:'Calibri'}, fill:{fgColor:{rgb:'1a7a3c'}}, alignment:{horizontal:'left',vertical:'center',wrapText:true} };
            var titleItemS = { font:{bold:true,color:{rgb:'FFD700'},sz:13,name:'Calibri'}, fill:{fgColor:{rgb:'1a7a3c'}}, alignment:{horizontal:'left',vertical:'center'} };
            var headerS = { font:{bold:true,color:{rgb:'FFFFFF'},sz:12,name:'Calibri'}, fill:{fgColor:{rgb:'1f2d40'}}, alignment:{horizontal:'center',vertical:'center'}, border:{top:{style:'medium',color:{rgb:'000000'}},bottom:{style:'medium',color:{rgb:'000000'}},left:{style:'thin',color:{rgb:'333333'}},right:{style:'thin',color:{rgb:'333333'}}} };
            var evenS   = { font:{sz:11,name:'Calibri'}, fill:{fgColor:{rgb:'EAF4FB'}}, alignment:{horizontal:'center',vertical:'center'}, border:{top:{style:'thin',color:{rgb:'B8D0E0'}},bottom:{style:'thin',color:{rgb:'B8D0E0'}},left:{style:'thin',color:{rgb:'B8D0E0'}},right:{style:'thin',color:{rgb:'B8D0E0'}}} };
            var oddS    = { font:{sz:11,name:'Calibri'}, fill:{fgColor:{rgb:'FFFFFF'}}, alignment:{horizontal:'center',vertical:'center'}, border:{top:{style:'thin',color:{rgb:'B8D0E0'}},bottom:{style:'thin',color:{rgb:'B8D0E0'}},left:{style:'thin',color:{rgb:'B8D0E0'}},right:{style:'thin',color:{rgb:'B8D0E0'}}} };
            var nameES  = { ...evenS, alignment:{horizontal:'left',vertical:'center'} };
            var nameOS  = { ...oddS,  alignment:{horizontal:'left',vertical:'center'} };
            var footLS  = { font:{bold:true,color:{rgb:'333333'},sz:12,name:'Calibri'}, fill:{fgColor:{rgb:'D6EAD8'}}, alignment:{horizontal:'left',vertical:'center'}, border:{top:{style:'medium',color:{rgb:'1a7a3c'}},bottom:{style:'medium',color:{rgb:'1a7a3c'}},left:{style:'medium',color:{rgb:'1a7a3c'}},right:{style:'thin',color:{rgb:'b0b0b0'}}} };
            var footS   = { font:{bold:true,color:{rgb:'1a7a3c'},sz:12,name:'Calibri'}, fill:{fgColor:{rgb:'D6EAD8'}}, alignment:{horizontal:'right',vertical:'center'}, border:{top:{style:'medium',color:{rgb:'1a7a3c'}},bottom:{style:'medium',color:{rgb:'1a7a3c'}},left:{style:'thin',color:{rgb:'b0b0b0'}},right:{style:'thin',color:{rgb:'b0b0b0'}}} };
            var footES  = { font:{sz:11}, fill:{fgColor:{rgb:'D6EAD8'}}, border:{top:{style:'medium',color:{rgb:'1a7a3c'}},bottom:{style:'medium',color:{rgb:'1a7a3c'}},left:{style:'thin',color:{rgb:'b0b0b0'}},right:{style:'medium',color:{rgb:'1a7a3c'}}} };
            var emptyS  = { font:{sz:11}, fill:{fgColor:{rgb:'FAFAFA'}}, border:{top:{style:'thin',color:{rgb:'E8E8E8'}},bottom:{style:'thin',color:{rgb:'E8E8E8'}},left:{style:'thin',color:{rgb:'E8E8E8'}},right:{style:'thin',color:{rgb:'E8E8E8'}}} };
            var spacerS = { fill:{fgColor:{rgb:'FFFFFF'}} };
            

            // ── Build wsData ──────────────────────────────────────────────
            var wsData = [
                // Row 1: Title
                [{ v:`Item: ${itemName}  |  Total Students: ${summary.total_students}  |  Total Qty Sold: ${summary.total_qty_sold}  |  Total Revenue: Rs. ${summary.total_revenue}`, s:titleS }],
                // Row 2: Spacer
                [{ v:'', s:spacerS }],
                // Row 3: Headers
                [{v:'#',s:headerS},{v:'Admission ID',s:headerS},{v:'Student Name',s:headerS},{v:'Qty',s:headerS},{v:'Price',s:headerS},{v:'Date',s:headerS},{v:'Receipt No',s:headerS}]
            ];

            // Data rows
            $.each(data, function (i, item) {
                var rs = i%2===0 ? evenS : oddS;
                var ns = i%2===0 ? nameES : nameOS;
                wsData.push([
                    {v:i+1,                                       s:rs},
                    {v:item.admission_id,                         s:rs},
                    {v:item.first_name,                           s:ns},
                    {v:item.qty,                                  s:rs},
                    {v:'Rs. '+item.price,                         s:rs},
                    {v:item.date.split('-').reverse().join('-'),  s:rs},
                    {v:item.receipt_no,                           s:rs},
                ]);
            });

            // Spacer
            wsData.push([{v:'',s:spacerS}]);

            // Footer
            wsData.push([
                {v:'Total Summary',              s:footLS},
                {v:'',s:footS},{v:'',s:footS},
                {v:summary.total_qty_sold,       s:footS},
                {v:'Rs. '+summary.total_revenue, s:footS},
                {v:'',s:footES},{v:'',s:footES},
            ]);

            // Empty bordered rows
            for (var e=0; e<40; e++) wsData.push(Array(7).fill({v:'',s:emptyS}));

            // ── Workbook ──────────────────────────────────────────────────
            var ws = XLSX.utils.aoa_to_sheet(wsData);

            ws['!cols']   = [{wch:5},{wch:14},{wch:26},{wch:7},{wch:13},{wch:13},{wch:12}];
            ws['!merges'] = [
                {s:{r:0,c:0}, e:{r:0,c:6}},  // title
                {s:{r:1,c:0}, e:{r:1,c:6}},  // spacer
            ];

            // Row heights
            ws['!rows'] = [
                {hpt:28}, // title
                {hpt:6},  // spacer
                {hpt:22}, // header
            ];

            var wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Sold Items');
            XLSX.writeFile(wb, 'Sold_Item_'+ itemName.replace(/\s+/g,'_') +'.xlsx');
        });

        $('#addRow').on('click', function() {
            $('#saveRow').prop('disabled',false);
            const newRow = `<tr data-new="true">
                <td><input type="checkbox" checked class="row-checkbox custom-checkbox"></td>
                <td><input type="text" class="form-control" placeholder="Enter Name"></td>
                <td><input type="tel" class="form-control" placeholder="Enter Rate" onkeypress="javascript:return isNumber(event)"></td>
                <td><input type="tel" class="form-control" placeholder="Enter Qty" onkeypress="javascript:return isNumber(event)"></td>
            </tr>`;
            $('table tbody').append(newRow);
        });

        $('#deleteSelected').on('click', function() {
            const checkedRows = $('table tbody').find('input.row-checkbox:checked');
            if (checkedRows.length === 0) {
                toastr.error('Please select at least one row to delete.');
                return;
            }else{
                $('#deleteModal').modal('show');
            }
        });
        
        $('#delete_btn').click(function(){
            const checkedRows = $('table tbody').find('input.row-checkbox:checked');
            checkedRows.each(function() {
                const row = $(this).closest('tr');
                const isNew = row.attr('data-new') === 'true';
                const id = row.attr('data-id');
                
                if(isNew){
                    toastr.success('Row Deleted successfully!');
                    row.remove();
                }else{
                    $.ajax({
                        url: 'deleteStoreItem',
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            id: id,
                        },
                        success: function(response) {
                            toastr.success('Row Deleted successfully!');
                            row.remove();
                        },
                        error: function(xhr) {
                            alert('An error occurred while saving the row.');
                        }
                    });
                }
                
                $('#deleteModal').modal('hide');
                
                $('#selectAll').prop('checked',false);
            }); 
        });

        $('#selectAll').on('click', function() {
            if($(this).is(':checked')){
                $('table tbody').find('input.row-checkbox').prop('checked', true);
                // $('#addRow').prop('disabled',true);
            }else{
                $('table tbody').find('input.row-checkbox').prop('checked', false);
                // $('#addRow').removeAttr('disabled');
            }
        });

        $('#editRow').on('click', function() {
            const checkedRows = $('table tbody').find('input.row-checkbox:checked');
            if (checkedRows.length === 0) {
                toastr.error('Please select at least one row to edit.');
                return;
            }
            
            $('#saveRow').prop('disabled',false);

            checkedRows.each(function() {
                const row = $(this).closest('tr');
                const nameCell = row.children().eq(1);
                const rateCell = row.children().eq(2);
                const qtyCell = row.children().eq(3);

                if (!nameCell.has('input').length) {
                    const nameText = nameCell.text().trim();
                    const rateText = rateCell.text().trim().replace('₹', '').trim();
                    const qtyText = qtyCell.text().trim().match(/-?\d+/)?.[0] || 0;
                    nameCell.html(`<input type="text" class="form-control" value="${nameText}">`);
                    rateCell.html(`<input type="tel" class="form-control" value="${rateText}" onkeypress="javascript:return isNumber(event)">`);
                    qtyCell.html(`<input type="tel" class="form-control" value="${qtyText}" onkeypress="javascript:return isNumber(event)">`);
                }
            });

            $('#deleteSelected').prop('disabled', true);
        });

        $('#saveRow').on('click', function() {
    const checkedRows = $('table tbody').find('input.row-checkbox:checked');
    if (checkedRows.length === 0) {
        toastr.error('Please select at least one row to save.');
        return;
    }
    checkedRows.each(function() {
        const row = $(this).closest('tr');
        const isNew = row.attr('data-new') === 'true';
        const id = row.attr('data-id');
        const name = row.find('td:eq(1) input').val();
        const rate = row.find('td:eq(2) input').val();
        const qty = row.find('td:eq(3) input').val(); // New qty field

        if(name != "" && rate != "" && qty != ""){
            $.ajax({
                url: 'addStoreItem',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    id: isNew ? null : id,
                    name: name,
                    rate: rate,
                    qty: qty // Send qty data to the server
                },
                success: function(response) {
                    toastr.success('Row saved successfully!');
                    row.removeAttr('data-new');
                    row.attr('data-id', response.id); // Assuming response contains the new id
                    row.find('td:eq(1)').html(name);
                    row.find('td:eq(2)').html('₹ ' + rate);
                    row.find('td:eq(3)').html(qty); // Update the qty column
                    row.find('input.row-checkbox').prop('checked', false);
                },
                error: function(xhr) {
                    alert('An error occurred while saving the row. Please try again later');
                }
            });
        } else {
            toastr.error('All Input Fields Are Required');
        }
    });

    $('#selectAll').prop('checked',false);
    $('#deleteSelected').prop('disabled', false);
});
    });

$(document).ready(function(){

    let lowStockItems = [];

    $('#stockTable tr').each(function(){
        let qty = parseInt($(this).find('td:eq(3)').text().trim());

        if(qty <= 50){ // you can make this dynamic later
            let itemName = $(this).data('item_name');
            lowStockItems.push(itemName);
        }
    });

    if(lowStockItems.length > 0){
        alert("⚠️ Low Stock Alert:\n\n" + "➜ " + lowStockItems.join("\n➜ ") + "\n\nPlease restock these items soon!");
    }

});
</script>
<style>
    .scrollable::-webkit-scrollbar {
        width: 8px;
    }
    .scrollable::-webkit-scrollbar-thumb {
        background-color: #888;
        border-radius: 4px;
    }
    .scrollable::-webkit-scrollbar-thumb:hover {
        background-color: #555;
    }

    .low-stock-row {
        background-color: #fff3cd !important; /* light warning */
    }

    .low-stock-row td {
        color: #856404;
        font-weight: 600;
    }
</style>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u984479814/domains/rusofterp.in/public_html/demogiansagar/resources/views/store_management/addStoreItem.blade.php ENDPATH**/ ?>