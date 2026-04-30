@php
$getgenders = Helper::getgender();
$getState = Helper::getState();
$getCity = Helper::getCity();
$getCountry = Helper::getCountry();
$getSetting = Helper::getSetting();
$bloodGroupType = Helper::bloodGroupType();
$batches = DB::table('batches')->get();
$getAllBranch = Helper::getAllBranch();
$getFeesGroups = DB::table('fees_group')->where('group_type','registration')->get();
$courses = DB::table('courses')->get();

@endphp

<head>
<title>{{ $getSetting->name ?? '' }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0"/>
        <link rel="icon" type="image/x-icon" href="{{ env('IMAGE_SHOW_PATH').'setting/left_logo/'.$getSetting->left_logo }}" onerror="this.src='{{ env('IMAGE_SHOW_PATH').'default/mini_logo.png' }}'">
<link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
   <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

   <link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/bs-stepper/css/bs-stepper.min.css">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
   <!-- jQuery not required in Bootstrap 5, so remove it if using this -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

   <script src="https://adminlte.io/themes/v3/plugins/bs-stepper/js/bs-stepper.min.js"></script>
   <script src="{{URL::asset('public/assets/school/js/form/submit-form.js')}}"></script>
</head>
<div class="content-wrapper">
@include('layout.message')

<div class="header">
          <img src="{{env('IMAGE_SHOW_PATH').'/setting/left_logo/'.$getSetting->left_logo}}" width='40px' alt="Company Logo">
         @if(!empty(Session::get('role_id')))
        <a href="{{url('registrationDashboard')}}"><button class='btn btn-danger'>&larr; Back</button></a>
      @else
              <a href="https://www.giansagar.net"><button class='btn btn-danger'>&larr; Back</button></a>

        @endif    
    </div>
     @if(!empty(Session::get('role_id')))		   

		<div class="container">
		    
			<div class="row">
				<div class="col-12 col-md-12">
						<form id="" action="{{ url('registration') }}" class="submit-form1" method="post" enctype="multipart/form-data">
							@csrf

                            <input type="hidden" name="transaction_id" id="transaction_id">
							<div class="row m-2">

								<div class="col-md-12">
									<div class="card card-default">
										<div class="card-header">
											<h3 class="card-title text-center">Registration for Gian Sagar Educational and Charitable Trust	2025-26</h3>
										</div>
										<div class="card-body p-0">
											<div class="bs-stepper linear">
											<div class="bs-stepper-header" role="tablist">
												<!-- your steps here -->
												<div class="step" data-target="#logins-part">
												<button type="button" class="step-trigger" role="tab" aria-controls="logins-part" id="logins-part-trigger" aria-selected="false" disabled="disabled">
													<span class="bs-stepper-circle">1</span>
													<span class="bs-stepper-label">Registration</span>
												</button>
												</div>
												<div class="line"></div>
												<div class="step active" data-target="#information-part">
												<button type="button" class="step-trigger" role="tab" aria-controls="information-part" id="information-part-trigger" aria-selected="true">
													<span class="bs-stepper-circle">2</span>
													<span class="bs-stepper-label">Payment Process</span>
												</button>
												</div>
											</div>
											<div class="bs-stepper-content">
												<!-- your steps content here -->
											<div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">
											<div class="row">
                                                    <div class="col-md-3">
                                                        <p class="text-success pointer">
                                                            Already Registered?
                                                            <span class="text-primary" id="showNeetInput" style="cursor: pointer;">Click Here</span>
                                                        </p>
                                                    </div>

                                                    <div class="col-md-5" id="neetInputBox" style="display: none;">
                                                        <div class="form-group">
                                                            <label>Please Enter NEET Roll No. of Registered Student</label>
                                                            <input type="text" class="form-control" id="find_neet_roll_no"
                                                                placeholder="NEET Roll No." value="{{ old('mobile') }}" maxlength="10"
                                                                onkeypress="return isNumber(event)">

                                                                <input type="hidden"  id="registration_id" name="registration_id" value="{{ old('registration_id') }}">

                                                        </div>
                                                    </div>

                                                    <div class="col-md-2" id="searchBtnBox" style="display: none; margin-top: 32px;">
                                                        <button type="button" class="btn btn-primary" id="searchNeetBtn">Search</button>
                                                    </div>
                                                </div>
                                                <div class="row">
												<!--<div class="col-md-3">
													<div class="form-group">
														<label >Select College/Branch<span style="color:red;">*</span></label>
														<select class="form-control select2  invalid" id="branch_id" name="branch_id">
															<option value="">{{ __('common.Select') }}</option>
															@if(!empty($getAllBranch)) 
																@foreach($getAllBranch as $Branch)
															        <option value="{{ $Branch->id ?? ''  }}">{{ $Branch->branch_name ?? ''  }}</option>
																@endforeach
															@endif                                    
														</select>
															<span class="invalid-feedback" id="branch_id_invalid" role="alert">
                                                                <strong>Branch is required</strong>
                                                            </span>
													</div>
												</div>-->
												<div class="col-md-3">
													<div class="form-group">
														<label >Select College/Branch<span style="color:red;">*</span></label>
														<select class="form-control select2  invalid" id="branch_id" name="branch_id">
															<option value="">{{ __('common.Select') }}</option>
															@if(!empty($getAllBranch)) 
															
																	@foreach($getAllBranch as $Branch)
																	if(@if(!empty(Session::get('role_id'))))
																		<option value="{{ $Branch->id ?? ''  }}">{{ $Branch->branch_name ?? ''  }}</option>
																	@else
                                                                         @if(in_array($Branch->id, [1, 2]))
    																		  <option value="{{ $Branch->id ?? ''  }}">{{ $Branch->branch_name ?? ''  }}</option>
    																		@endif
																			@endif
																	@endforeach
															@endif                                    
														</select>
															<span class="invalid-feedback" id="branch_id_invalid" role="alert">
                                                                <strong>Branch is required</strong>
                                                            </span>
													</div>
												</div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                      <label>{{ __('Course') }}<span style="color:red;">*</span></label>
                                                      <select class="form-control select2 invalid" id="course_id" name="course_id">
                                                        <option value="">{{ __('Select Course') }}</option>
                                                        
                                                      </select>
                                                      <span class="invalid-feedback" id="course_id_invalid" role="alert">
                                                                <strong>Course is required</strong>
                                                            </span>
                                                    </div>
                                                </div>
												<div class="col-md-3">
													<div class="form-group">
														<label>NEET Roll No.<span style="color:red;">*</span></label>
														<input type="text" class="form-control  invalid" id="neet_roll_no" name="neet_roll_no" placeholder="NEET Roll No." value="{{old('mobile')}}" maxlength="10" onkeypress="javascript:return isNumber(event)">
														
														<span class="invalid-feedback" id="neet_roll_no_invalid" role="alert">
                                                                <strong>NEET Roll No. is required</strong>
                                                            </span>
                                                            <span class="invalid-feedback" id="neet_roll_no_invalid" role="alert" style="display:none;">
                                                                    <strong></strong>
                                                                </span>
													</div>
												</div>
											
                                

												<div class="col-md-3">
													<div class="form-group">
													<label>{{ __('Student Type') }}<span style="color:red;">*</span></label>
														<select class="form-control  select2 invalid" id="student_type" name="student_type">
															<option value="">{{ __('common.Select') }}</option>
															<option value="NRI" >NRI</option>
															<option value="Management" >Management</option>
															<option value="Govt" >Govt.</option>
														</select>
															<span class="invalid-feedback" id="student_type_invalid" role="alert">
                                                                <strong>Student Type is required</strong>
                                                            </span>
													</div>
												</div>
											
                               											
												<div class="col-md-3">
													<div class="form-group">
													<label>{{ __('Batch') }}<span style="color:red;">*</span></label>
													@php
                                                        $currentYear = date('Y');
                                                        $savedBatch = old('batch') ?? '';
                                                        $isEdit = !empty( Session::get('role_id')); // login / edit mode
                                                    @endphp
                                                    
                                                    <select class="form-control select2 batch_val" id="batch">
                                                        <option value="">{{ __('common.Select') }}</option>
                                                    
                                                        @foreach($batches as $batch)
                                                            @php
                                                                $isPastYear = $batch->name < $currentYear;
                                                            @endphp
                                                    
                                                            <option value="{{ $batch->name }}"
                                                                {{ ($batch->name == $savedBatch) ? 'selected' : '' }}
                                                                {{ (!$isEdit && $isPastYear) ? 'disabled' : '' }}>
                                                                
                                                                {{ $batch->name }}
                                                              
                                                            </option>
                                                        @endforeach
                                                    </select>

<input type="hidden" name="batch" id="batch_hidden" class="batch_val" value="{{ $savedBatch ?? '' }}">

													</div>
												</div>
												<!-- ✅ REAL VALUE (Always Submit) -->
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('Student Name') }}<span style="color:red;">*</span></label>
														<input type="text" name="first_name" id="first_name" class="form-control  invalid" value="{{ old('first_name') }}" placeholder="{{ __('Student Name') }}" onkeydown="return /[a-zA-Z ]/i.test(event.key)">
														<span class="invalid-feedback" id="first_name_invalid" role="alert">
                                                                <strong>Student Name is required</strong>
                                                            </span>
													
													</div>
												</div>


												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Fathers Name') }}<span style="color:red;">*</span></label>
														<input type="text" class="form-control invalid" id="father_name" name="father_name" placeholder="{{ __('common.Fathers Name') }}" value="{{old('father_name')}}" onkeydown="return /[a-zA-Z ]/i.test(event.key)">
														
													<span class="invalid-feedback" id="father_name_invalid" role="alert">
                                                                <strong>Fathers Name is required</strong>
                                                            </span>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Mothers Name') }}<span style="color:red;">*</span></label>
														<input type="text" class="form-control invalid" id="mother_name" name="mother_name" placeholder="{{ __('common.Mothers Name') }}" value="{{old('mother_name')}}" onkeydown="return /[a-zA-Z ]/i.test(event.key)">
														
														<span class="invalid-feedback" id="mother_name_invalid" role="alert">
                                                                <strong>Mothers Name is required</strong>
                                                            </span>
														
													</div>
												</div>
												
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('Date Of Registration') }}<span style="color:red;">*</span></label>
														<input type="date" class="form-control invalid" id="registration_date" name="registration_date" value="{{date('Y-m-d')}}">
													    <span class="invalid-feedback" id="registration_date_invalid" role="alert">
                                                                <strong>Date Of Registration is required</strong>
                                                            </span>
													</div>
												</div>

                                

												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Date Of  Birth') }}<span style="color:red;">*</span></label>
														<input type="date" class="form-control invalid" id="dob" name="dob" placeholder=" Date Of  Birth" value="{{old('dob')}}">
														<span class="invalid-feedback" id="dob_invalid" role="alert">
                                                                <strong>Date Of  Birth is required</strong>
                                                            </span>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Gender') }}<span style="color:red;">*</span></label>
														<select class="form-control  select2 invalid" id="gender_id" name="gender_id">
															<option value="">{{ __('common.Select') }}</option>
															@if(!empty($getgenders))
															@foreach($getgenders as $value)
															<option value="{{ $value->id}}" {{ ($value->id == old('gender_id')) ? 'selected' : '' }}>{{ $value->name ?? ''  }}</option>
															@endforeach
															@endif
														</select>
														<span class="invalid-feedback" id="gender_id_invalid" role="alert">
                                                                <strong>Gender is required</strong>
                                                            </span>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('Blood Group') }}<span style="color:red;">*</span></label>
														<select class="form-control select2 invalid" id="blood_group" name="blood_group">
															<option value="">{{ __('common.Select') }}</option>
																@if(!empty($bloodGroupType))
																	@foreach($bloodGroupType as $bloodtype)
																	<option value="{{ $bloodtype->name ?? ''  }}" {{ ($bloodtype->name == old('blood_group')) ? 'selected' : '' }}>{{ $bloodtype->name ?? ''  }}</option>
																	@endforeach
																@endif
														</select>
														
														<span class="invalid-feedback" id="blood_group_invalid" role="alert">
                                                                <strong>Blood Group is required</strong>
                                                            </span>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Mobile No.') }}<span style="color:red;">*</span></label>
														<input type="text" class="form-control invalid" id="mobile" name="mobile" placeholder="{{ __('common.Mobile No.') }}" value="{{old('mobile')}}" maxlength="10" onkeypress="javascript:return isNumber(event)">
															<span class="invalid-feedback" id="mobile_invalid" role="alert">
                                                                <strong>Mobile No. is required</strong>
                                                            </span>
													</div>
												</div>
								
												<div class="col-md-3">
													<div class="form-group">
														<label>Category<span style="color:red;">*</span></label>
														<select class="form-control select2 invalid" id="category" name="category">
															<option value="">Select</option>
															<option value="OBC" {{ ('OBC' == old('category')) ? 'selected' : '' }}>OBC</option>
															<option value="ST" {{ ('ST' == old('category')) ? 'selected' : '' }}>ST</option>
															<option value="SC" {{ ('SC' == old('category')) ? 'selected' : '' }}>SC</option>
															<option value="BC" {{ ('BC' == old('category')) ? 'selected' : '' }}>BC</option>
															<option value="GEN" {{ ('GEN' == old('category')) ? 'selected' : '' }}>GEN</option>
															<option value="SBC" {{ ('SBC' == old('category')) ? 'selected' : '' }}>SBC</option>
															<option value="Other" {{ ('Other' == old('category')) ? 'selected' : '' }}>Other</option>
														</select>
															<span class="invalid-feedback" id="category_invalid" role="alert">
                                                                <strong>Category is required</strong>
                                                            </span>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.E-Mail') }}<span style="color:red;">*</span></label>
														<input type="email" class="form-control invalid" id="email" name="email" placeholder="{{ __('common.E-Mail') }}" value="{{old('email')}}">
																<span class="invalid-feedback" id="email_invalid" role="alert">
                                                                <strong>E-Mail is required</strong>
                                                            </span>							
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Religion<span style="color:red;">*</span></label>
														<select class="form-control select2 invalid" id="religion" name="religion">
															<option value="">{{ __('common.Select') }}</option>
															<option value="Hindu" {{ ('Hindu' == old('religion')) ? 'selected' : '' }}>Hindu</option>
															<option value="Islam" {{ ('Islam' == old('religion')) ? 'selected' : '' }}>Islam</option>
															<option value="Sikh" {{ ('Sikh' == old('religion')) ? 'selected' : '' }}>Sikh</option>
															<option value="Buddhism" {{ ('Buddhism' == old('religion')) ? 'selected' : '' }}>Buddhism</option>
															<option value="Adivasi" {{ ('Adivasi' == old('religion')) ? 'selected' : '' }}>Adivasi</option>
															<option value="Jain" {{ ('Jain' == old('religion')) ? 'selected' : '' }}>Jain</option>
															<option value="Christianity" {{ ('Christianity' == old('religion')) ? 'selected' : '' }}>Christianity</option>
															<option value="Other" {{ ('Other' == old('religion')) ? 'selected' : '' }}>Other</option>
														</select>
													<span class="invalid-feedback" id="religion_invalid" role="alert">
                                                                <strong>Religion is required</strong>
                                                            </span>	
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Country') }}<span style="color:red;">*</span></label>
														<select class="form-control select2 invalid" name="country_id" id="country_id">
															<option value="">{{ __('common.Select') }}</option>
															@if(!empty($getCountry))
															@foreach($getCountry as $country)
															<option value="{{ $country->id ?? ''  }}" {{ ($country->id == $getSetting->country_id) ? 'selected' : '' }}>{{ $country->name ?? ''  }}</option>
															@endforeach
															@endif
														</select>
														<span class="invalid-feedback" id="country_id_invalid" role="alert">
                                                                <strong>Country is required</strong>
                                                            </span>	
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label for="State" class="required">{{ __('common.State') }}<span style="color:red;">*</span></label>
														<select class="form-control stateId invalid " id="state_id" name="state_id">
															<option value="">{{ __('common.Select') }}</option>
															@if(!empty($getState))
															@foreach($getState as $state)
															<option value="{{ $state->id ?? ''}}" >{{ $state->name ?? ''}}</option>
															@endforeach
															@endif
														</select>
                                                            <span class="invalid-feedback" id="state_id_invalid" role="alert">
                                                                <strong>State is required</strong>
                                                            </span>	
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label for="City">{{ __('common.City') }}<span style="color:red;">*</span></label>
														<select class="form-control cityId  invalid" name="city_id" id="city_id">
															<option value="">{{ __('common.Select') }}</option>
															<!-- @if(!empty($getCity))
															@foreach($getCity as $cities)
															<option value="{{ $cities->id ?? ''  }}" {{ ($cities->id == $getSetting->city_id) ? 'selected' : '' }}>{{ $cities->name ?? ''  }}</option>
															@endforeach
															@endif -->
														</select>
														<span class="invalid-feedback" id="city_id_invalid" role="alert">
                                                                <strong>City is required</strong>
                                                            </span>	
													</div>
												</div>
								
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('student.Village/City') }}<span style="color:red;">*</span></label>
														<input type="text" class="form-control invalid" id="village_city" name="village_city" placeholder="{{ __('student.Village/City') }}" value="{{old('village_city')}}">
													<span class="invalid-feedback" id="village_city_invalid" role="alert">
                                                                <strong>Village/City is required</strong>
                                                            </span>	
													
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('student.Students Address') }}<span style="color:red;">*</span></label>
														<input type="text" class="form-control invalid" id="address" name="address" placeholder="{{ __('student.Students Address') }}" value="{{old('address')}}">
														<span class="invalid-feedback" id="address_invalid" role="alert">
                                                                <strong>Students Address is required</strong>
                                                            </span>	
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>{{ __('common.Pin Code') }}<span style="color:red;">*</span></label>
														<input type="text" class="form-control invalid" id="pincode" name="pincode" placeholder="{{ __('common.Pin Code') }}" value="{{old('pincode')}}" maxlength="6" onkeypress="javascript:return isNumber(event)">
															<span class="invalid-feedback" id="pincode_invalid" role="alert">
                                                                <strong>Pin Code is required</strong>
                                                            </span>	
													</div>
												</div>

												<div class="col-md-12 text-center">
													<button type="submit" class="btn btn-primary" id="submit_registration">Submit & Next</button>
												</div>
											</div>
												
												</div>
												<div id="information-part" class="content active dstepper-block" role="tabpanel" aria-labelledby="information-part-trigger">
													<div class="row">
                                                        <h1>Payment Process</h1>
                                         
                                                    </div>
                                                <div class="row">
														<div class="col-md-12">
                                                        <!-- <select name="fees_group_id" class="form-control">
                                                                <option value="">Select Fees Group</option>
                                                                @foreach($getFeesGroups as $group)
                                                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                                                @endforeach
                                                            </select>-->
                                                            <div class="form-group">
                                                            <label>Applicable Fees Groups</label>
                                                            <ul id="fees_group_list" class="list-group">
                                                                <li class="list-group-item text-muted">No fees group selected.</li>
                                                            </ul>
                                                        </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mt-2">
                                                                <strong>Total Amount: ₹<span id="total_amount">0</span></strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6"></div>
                                                        <div class="col-md-6">
                                                            <label>Payment Mode</label>
                                                            <select class="form-control" id="payment_mode_id" name="payment_mode_id" required="">
                                                                <option value="">Select</option>
                                                                @if(!empty(Session::get('role_id')))
                                                                <option value="1">Cash</option> 
                                                         <option value="10">Debit/Credit Card</option> 
                                                                @endif                         
                                                                <option value="6">UPI/Online</option>                                                                                                
                                                            </select>
                                                        </div>
                                            <input type="hidden" class="form-control invalid w-20" id="registration_invoice_no" name="registration_invoice_no"  value="{{$BillCounter ?? ''}}">
                                                            <div  class="fees_group_list">
                                                            </div>
                                                            <div  class="idsHtmlamont">
                                                            </div>

                                                            
                                                       
														<div class="col-md-12 text-center mt-4">
															<button type="button" class="btn btn-primary" onclick="stepper.previous()">Previous</button>
															<button type="submit" class="btn btn-primary" id="final_submit">Pay Fees & Submit</button>
														</div>
													</div>
												
												</div>
											</div>
											</div>
										</div>
										<!-- /.card-body -->
										<div class="card-footer">
											<i>For any query visit the Gian Sagar Educational and Charitable Trust : Ram Nagar, Rajpura Distt. Patiala, Punjab-140401	</i>
										</div>
									</div>
								</div>

								
						    </div>		
							
						</form>
				
				</div>
			</div>
			
		</div>
	

</div>

            @else
            		<div class="flex justify-center items-center my-10">
                <div class="bg-gradient-to-r from-red-500 to-pink-600  p-6 rounded-2xl shadow-xl max-w-xl text-center">
                    <h2 class="text-2xl font-bold mb-2">
                        🚫 Online Registration Closed
                    </h2>
                    <p class="text-lg font-medium">
                        For Offline Registration, please visit our <span class="font-bold underline">College Campus</span>.
                    </p>
                </div>
            </div>


			@endif 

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
document.getElementById('batch').addEventListener('change', function () {
    document.getElementById('batch_hidden').value = this.value;
});
</script>

<script>
    
     let allCourses = @json($courses);
$(document).ready(function () {
    $('#branch_id').on('change', function () {
        let branchId = $(this).val();

        // Clear old options
        $('#course_id').empty().append('<option value="">Select Course</option>');

        // Filter courses by branch_id
        let filteredCourses = allCourses.filter(course => course.branch_id == branchId);

        // Populate dropdown
        filteredCourses.forEach(function(course) {
            $('#course_id').append('<option value="' + course.id + '">' + course.name + '</option>');
        });
    });
});
</script>
<script>
    // Delegate change event to dynamically added checkboxes
$(document).on('change', '.fees_group_checkbox, .partial_checkbox', function () {
    let total = 0;

    $('.fees_group_checkbox:checked').each(function () {
        total += parseFloat($(this).data('amount'));
    });

    $('#total_amount').text(total.toFixed(2));
});
$(document).on('change', '.partial_checkbox', function () {
    const partial = $(this);
    const id = partial.data('id');
    const full = parseFloat(partial.data('full'));

    const isChecked = partial.is(':checked');
    const newAmount = isChecked ? (full / 2) : full;

    // 1. Update show होने वाला amount
    $('.amount_display[data-id="' + id + '"]').text(newAmount);

    // 2. Update main checkbox का data-amount
    let mainCheckbox = $('.fees_group_checkbox[value="' + id + '"]');
    mainCheckbox.data('amount', newAmount);

    // 3. Re-calculate total
    calculateTotal(); // Call function below
});
$(document).on('change', '.fees_group_checkbox', function () {
    calculateTotal();
});
function calculateTotal() {
    let total = 0;

    $('.fees_group_checkbox:checked').each(function () {
        total += parseFloat($(this).data('amount'));
    });

    $('#total_amount').text(total.toFixed(2));
}



$(document).ready(function() {

    let registrationId = null;
    let feesData = '';

    
        
    // First tab: Save student registration
    $('#submit_registration').click(function(e) {
          

        e.preventDefault();

        var all_filled_up = true;

        $('.invalid').each(function() {
            var this_value = $(this).val();
            var this_id = $(this).attr('id'); 

            if (this_value.trim() === '') {
                $('#' + this_id + '_invalid').css('display', 'block');
                all_filled_up = false;
            } else {
                $('#' + this_id + '_invalid').css('display', 'none');
            }
        });
        let student_type = $('#student_type').val();
        $('#student_type').val(student_type).trigger('change');

        if (all_filled_up) {
            var formData = new FormData($('.submit-form1')[0]);

            $.ajax({
                url: "{{ url('registration') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status === true) {
                        toastr.success(res.message);
                        registrationId = res.registration_id;
                        $('#registration_id').val(registrationId); // store in hidden input
                        const stepper = new Stepper($('.bs-stepper')[0]);
                        stepper.next(); // Move to next tab
                    } else {
                        toastr.error('Something went wrong.');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $('#' + key + '_invalid').text(value[0]).show();
                        });
                        $("html, body").animate({ scrollTop: 0 }, "slow");
                    } else {
                        toastr.error('Server error. Please try again.');
                    }
                }
            });
        } else {
            $("html, body").animate({ scrollTop: 0 }, "slow");
        }
    });
    
   

            $('#final_submit').click(function(e) {
                e.preventDefault();
            
                if (!registrationId) {
                    toastr.error("Please complete registration first.");
                    return;
                }
            
                
                 var payment_mode_id = $('#payment_mode_id').val();
        var transaction_id = $('#transaction_id').val();
        var registration_invoice_no = $('#registration_invoice_no').val();
    
        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');  // ✅ Add this line
        formData.append('registration_id', registrationId);
        formData.append('payment_mode_id', payment_mode_id);
        formData.append('transaction_id', transaction_id);
        formData.append('registration_invoice_no', registration_invoice_no);
    
        var checkedFees = $('.fees_group_checkbox:checked');
        if (checkedFees.length === 0) {
            toastr.error("Please select at least one Fees Head.");
            return;
        }
    
       $('.fees_group_checkbox:checked').each(function() {
                formData.append('registration_fees_master_ids[]', $(this).val());
                formData.append('amount[]', $(this).data('amount'));
            });
                
                // // Push multiple amount[]
                // $('.idsHtmlamont input[name="amount[]"]').each(function() {
                //     formData.append('amount[]', $(this).val());
                // });
            
                if (payment_mode_id == 1) {
                    finalSubmit(formData);
                } else if (payment_mode_id == 6) {
                    onlineTransaction(formData);
                }else if (payment_mode_id == 10) {
                    finalSubmit(formData);
                }  else {
                    toastr.error('Please Select Payment Mode');
                }
            });

    
    
    
   function finalSubmit(formData) {
       

    $.ajax({
        url: "{{ url('registration/saveFees') }}",
        type: "POST",
        
        data: formData,
        processData: false,      // Required for FormData
        contentType: false,      // Required for FormData
        success: function(res) {
            if (res.status === true) {
                toastr.success(res.message);
                @if(Session::get('role_id') == 1)
                    window.location.href = "{{ url('registrationList') }}";
                @else
                    window.location.href = "https://www.giansagar.net";
                @endif
            } else {
                toastr.error(res.message);
            }
        },
        error: function(xhr) {
            toastr.error('Failed to save fee details. Please try again.');
        }
    });
}



    function onlineTransaction(){
    
        var btn = $('#final_submit');
        
        $('#loadingModal').modal('show');

        let newTab = window.open("", "_blank"); // Open new blank tab
        var name = $('#first_name').val();
        var total_amount = $('#total_amount').text();
        var email = $('#email').val();
        var requestAmount = total_amount;
        fetch("{{ url('payuPaymentInitiateUniversal') }}", { // Fetch Laravel route
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Content-Type": "application/json" // Ensures JSON format
            },
            method: "POST",
            body: JSON.stringify({amount: requestAmount, name: name, email: email})
        })
        .then(response => response.text()) // Get response as text (HTML content)
        .then(html => {

            // ✅ Create a DOM parser to read the HTML
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");

            // ✅ Find the input by name
            const txnidInput = doc.querySelector('input[name="txnid"]');

            if (newTab) { // Check if newTab was successfully opened
                newTab.document.open();
                newTab.document.write(html); // Write content to new tab
                newTab.document.close();

                // Start monitoring if the tab is closed
                let checkTab = setInterval(() => {
                    if (newTab.closed) {
                        clearInterval(checkTab);

                        if(txnidInput.value){
                            checkTransactionStatusUniversal(txnidInput.value, requestAmount);
                        }else{
                            alert('Something went wrong !');
                        }
                        
                        $('#loadingModal').modal('hide');
                        btn.prop("disabled", false).text(btn.text()).removeClass('d-none');

                    }
                }, 500); // Check every 500ms
                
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
    
    }

    
    function checkTransactionStatusUniversal(txnid, requestAmount) {
        fetch("{{ url('checkTransactionStatusUniversal') }}/" + txnid, {
            method: "GET"
        })
        .then(response => response.json()) 
        .then(data => {

            console.log("Payment status:", data.message); 
            if(data.status == true){
                showPhonePeModal("success", requestAmount);
                
                var transaction_id = data.txnid;
                $('#transaction_id').val(transaction_id);
                
                
                 var payment_mode_id = $('#payment_mode_id').val();

                var formData1 = new FormData();
                formData1.append('_token', '{{ csrf_token() }}');  // ✅ Add this line
                formData1.append('registration_id', registrationId);
                formData1.append('payment_mode_id', payment_mode_id);
                formData1.append('transaction_id', transaction_id);
            
               $('.fees_group_checkbox:checked').each(function() {
                        formData1.append('registration_fees_master_ids[]', $(this).val());
                        formData1.append('amount[]', $(this).data('amount'));
                    });
            
                finalSubmit(formData1);

            }else if(data.status == false){
                showPhonePeModal("failed", 0);
            }else{
                alert(data.message);
            }
            
        })
        .catch(error => console.error("Error:", error));
    }
    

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

    let allowRefresh = false;
    

    $(document).on("click", "#transactionResultBtn", function(){
        allowRefresh = true;
        //window.location.reload();

        @if(Session::get('role_id') == 1)
            window.location.href = "{{ url('registrationList') }}";
        @else
            window.location.href = "https://www.giansagar.net";
        @endif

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

                window.location.reload();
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


<script>
    $('#neet_roll_no').on('change', function () {
    let neet_roll_no = $(this).val();
    let get_by_neet = $('#find_neet_roll_no').val();

    if (!get_by_neet) {
        $.ajax({
            url: "{{ url('/get_duplicate_registration') }}",
            type: "POST",
            data: {
                neet_roll_no: neet_roll_no,
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                if (!res.success) {
                    
                    $('#neet_roll_no_invalid').show();
                    $('#neet_roll_no').addClass('is-invalid');
                    $('#neet_roll_no_invalid strong').text(res.message);

                    $('#neet_roll_no').val('');
                } else {
                   
                    $('#neet_roll_no_invalid').hide();
                    $('#neet_roll_no').removeClass('is-invalid');
                }
            }
        });
    }
});
    
$('#searchNeetBtn').click(function () {
    $('#neet_roll_no_invalid').hide();
     $('#neet_roll_no').removeClass('is-invalid');
});
    
    
    $('#student_type,#branch_id,#course_id').on('change', function () {
        let type = $(this).val();
	    let branch_id	= $('#branch_id').val();
    	let course_id	= $('#course_id').val();
    	let registration_id	= $('#registration_id').val();

        if (!type) {
            $('#fees_group_list').html('<li class="list-group-item text-muted">No fees group selected.</li>');
            return;
        }

        $.ajax({
            url: "{{ url('/get-fees-groups') }}",
            type: "POST",
            data: {
                student_type: type,
                branch_id: branch_id,
                course_id: course_id,
                registration_id: registration_id,
                _token: '{{ csrf_token() }}'
            },
    success: function (res) {
    if (res.status) {
        let html = '';
        let idsHtmlamont = '';
        let student_type = $('#student_type').val();

  
//alert(res.html);
        $('#fees_group_list').html(res.html);
        // $('.idsHtmlamont').html(idsHtmlamont);
        // $('#total_amount').text('0'); // Reset total when new data loaded

    } else {
        $('#fees_group_list').html('<li class="list-group-item text-danger">No fees group found.</li>');
        $('#fees_master_hidden_inputs').html('');
    }
},

            error: function () {
                
            }
        });
    });
    $(document).on('change', '.partial_checkbox', function () {
    const partial = $(this);
    const id = partial.data('id');
    const full = parseFloat(partial.data('full'));

    const isChecked = partial.is(':checked');
    const newAmount = isChecked ? (full / 2) : full;

    // Update corresponding amount display
    $('.amount_display[data-id="' + id + '"]').text(newAmount);

    // Update data-amount of the main checkbox
    $('.fees_group_checkbox[value="' + id + '"]').data('amount', newAmount);
});

</script>

<script>
    $(document).ready(function () {
        // Show input and button on "Click Here"
        $('#showNeetInput').on('click', function () {
            $('#neetInputBox').slideDown();
            $('#searchBtnBox').slideDown();
        });

        // Search on Search button click
        $('#searchNeetBtn').on('click', function () {
            let neetRoll = $('#find_neet_roll_no').val().trim();

            if (neetRoll.length !== 10) {
                alert("Please enter a valid 10-digit NEET Roll No.");
                return;
            }

            $.ajax({
                url: '{{ url("registration/get-by-neet") }}',
                method: 'GET',
                data: { neet_roll_no: neetRoll },
                success: function (res) {
                    
                    if (res.success === true)  {
                        let d = res.data;

                        // alert("State ID: " + d.state_id);
                        $('#registration_id').val(d.id);
                        $('#first_name').val(d.first_name);
                        $('#neet_roll_no').val(d.neet_roll_no);
                        $('#father_name').val(d.father_name);
                        $('#mother_name').val(d.mother_name);
                        $('#dob').val(d.dob);
                        $('#mobile').val(d.mobile);
                        $('#email').val(d.email);
                        $('#pincode').val(d.pincode);
                        $('#address').val(d.address);
                        $('#village_city').val(d.village_city);
                        $('#registration_date').val(d.registration_date);
                        $('#category').val(d.category).trigger('change');
                        $('#blood_group').val(d.blood_group).trigger('change');
                        $('#religion').val(d.religion).trigger('change');
                        $('#student_type').val(d.student_type).trigger('change');
                        $('.batch_val').val(d.batch);
                        $('#batch').val(d.batch).trigger('change');
                        $('#gender_id').val(d.gender_id).trigger('change');
                        $('#branch_id').val(d.branch_id).trigger('change');
                        $('#country_id').val(d.country_id).trigger('change');
                        setTimeout(function () {
                            $('#course_id').val(d.course_id).trigger('change');
                            $('#state_id').val(d.state_id).trigger('change');
                        }, 500); 
                        setTimeout(function () {
                            $('#city_id').val(d.city_id).trigger('change');
                        }, 1000); 
                        
                        $('#student_type').val(d.student_type).trigger('change');

                    }else{
                                    toastr.error('No registration found for this NEET Roll No.');
                    }
                },
                error: function () {
                    alert("Something went wrong.");
                }
            });
        });
    });

    function isNumber(evt) {
        var charCode = evt.which ? evt.which : evt.keyCode;
        return (charCode >= 48 && charCode <= 57);
    }
    
</script>





<script>
// BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  });
  
  	function isNumber(evt){
			var charCode = (evt.which) ? evt.which : event.keyCode
			if (charCode > 31 && (charCode < 48 || charCode > 57))
			return false;

			return true;
	}

$(document).ready(function(){

    

    $('#country_id').on('change', function(e){
        var baseurl = "{{ url('/') }}";
        var country_id = $(this).val();
        $.ajax({
                headers: {'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')},
            url: baseurl+'/countryData/'+country_id,
            success: function(data){
                $("#state_id").html(data);
            }
        });
        
    });
    $('#state_id').on('change', function(e){
        var baseurl = "{{ url('/') }}";
        var state_id = $(this).val();
        $.ajax({
                headers: {'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')},
            url: baseurl+'/stateData/'+state_id,
            success: function(data){
                $("#city_id").html(data);
            }
        });
        
    });

})









</script>



<style>
  .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            margin-bottom:10px;
        }
        .header img {
            max-height: 50px;
        }
    .pointer{
        cursor:pointer;
    }
    .invalid-feedback {
    display: none;
    color: red;
    font-size: 13px;
}
</style>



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
@keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.icon { font-size: 50px; margin: 10px 0; }
#transactionResultBtn {
    background: #ffcc00; color: #333; border: none; padding: 10px 20px;
    border-radius: 8px; cursor: pointer; font-size: 16px; margin-top: 15px;
}
#transactionResultBtn:hover { background: #ffdd44; }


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
