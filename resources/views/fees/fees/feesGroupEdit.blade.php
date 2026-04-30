@php

@endphp
@extends('layout.app') 
@section('content')

<div class="content-wrapper">
	<section class="content pt-3">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-md-12">
					<div class="card card-outline card-orange">
						<div class="card-header bg-primary">
            <h3 class="card-title"><i class="fa fa-edit"></i> &nbsp;{{ __('fees.Edit Fees Group') }} </h3>
            <div class="card-tools">
      
            <a href="{{url('feesGroup')}}" class="btn btn-primary  btn-sm" ><i class="fa fa-eye"></i> {{ __('messages.View') }} </a>
            <a href="{{url('master_dashboard')}}" class="btn btn-primary  btn-sm" ><i class="fa fa-arrow-left"></i> {{ __('Back') }} </a>
            </div>
            
            </div>                 
                <form id="quickForm" action="{{ url('feesGroupEdit') }}/{{$data['id']}}" method="post">
                @csrf
                	<div class="row mb-2 m-2">
		    <div class="col-md-4">
				<div class="form-group">
                			<label style="color:red;"{{ __('fees.Add Fees Group') }}>{{ __('messages.Name') }}*</label>
                			<input class="form-control @error('name') is-invalid @enderror" type="text" name="name" id="name" placeholder="Name"value="{{ $data['name'] ?? '' }}">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror                    			
                    	</div>
                    	</div>
                        	
                    <div class="col-md-2" style="align-content: flex-end;">
                    <div class="form-group">
                    <label for="refund_fees_value" class="pointer">Refund Fees :</label>
                    <!-- Checkbox for Refund Fees -->
                    <input type="checkbox" class="pointer"   id="refund_fees_value" value="yes"  @if(old('fees_refund', $data->fees_refund) === 'yes') checked @endif  onchange="updateRefundFees(this)" >
                    <input type="hidden" id="fees_refund" name="fees_refund" value="{{ $data['fees_refund'] ?? '' }}">     
                </div>                    	
                        </div>
                        
                       

                        <div class="col-md-2" style="align-content: flex-end;">
                    <div class="form-group">
                    <label for="fees_partial_checkbox" class="pointer">Partial Payable (50%) :</label>
                    <!-- Checkbox for Refund Fees -->
                    <input type="checkbox" class="pointer"   id="fees_partial_checkbox" value="1"  @if(old('fees_partial', $data->fees_partial) === 1) checked @endif  onchange="updatePartialPayable(this)" >
                    <input type="hidden" id="fees_partial" name="fees_partial" value="{{ $data['fees_partial'] ?? '' }}">
                       </div>                    	
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                            <label for="fees_partial_checkbox" class="pointer">Group Type</label>
                            <select class="form-control" name="group_type" id="group_type">
                                <option value="">Select</option>
                                <option value="registration" {{ ($data['group_type'] == 'registration') ? 'selected' : '' }}>Registration Fees</option>
                            </select>
                            </div>                    	
                        </div>
                        
                        
 
                
                          <div class="col-md-12 text-center">
			<button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button><br><br>
		</div>
    	</form>
             </div>
        </div>
    </div>
    </section>
</div>
<script>
    function updateRefundFees(checkbox) {
        if (checkbox.checked) {
            document.getElementById('fees_refund').value = 'yes';
        } else {
            document.getElementById('fees_refund').value = 'no';
        }
    }

    function updatePartialPayable(checkbox) {
        if (checkbox.checked) {
            document.getElementById('fees_partial').value = 1;
        } else {
            document.getElementById('fees_partial').value = 0;
        }
    }
</script>
@endsection      