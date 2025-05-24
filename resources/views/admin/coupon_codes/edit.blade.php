@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
	<section class="content-header">					
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Edit Coupon Code</h1>
				</div>
				<div class="col-sm-6 text-right">
					<a href="{{ route('couponcodes.index') }}" class="btn btn-primary">Back</a>
				</div>
			</div>
		</div>
		<!-- /.container-fluid -->
	</section>
	
	<!-- Main content -->
	<section class="content">
		<!-- Default box -->
		<div class="container-fluid">
			<form name="editForm" id="editForm" method="post" action="" enctype="multipart/form-data">
				<div class="card">
					<div class="card-body">								
						<div class="row">

							<input type="hidden" name="_method" value="PUT">
							
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Code Name</label>
									<input type="text" name="code_name" id="code_name" class="form-control" placeholder="Enter..." value="{{ $couponCode->code_name }}">
									<p></p>	
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Code Type</label>
									<select name="code_type" id="code_type" class="form-control" placeholder="Enter...">
									<option value="">Select Code Type</option>
									<option value="Percentage" {{ ($couponCode->code_type=='Percentage') ? 'selected' : '' }}>Percentage</option>
									<option value="Number" {{ ($couponCode->code_type=='Number') ? 'selected' : '' }}>Number</option>
									</select>
									<p></p>	
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Code Value</label>
									<input type="text" name="code_value" id="code_value" class="form-control" placeholder="Enter..." value="{{ $couponCode->code_value }}">
									<p></p>
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Start Date</label>
									<input type="date" name="start_date" id="start_date" class="form-control" placeholder="Enter..." value="{{ $couponCode->start_date }}">
									<p></p>
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">End Date</label>
									<input type="date" name="end_date" id="end_date" class="form-control" placeholder="Enter..." value="{{ $couponCode->end_date }}">
									<p></p>	
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>
							
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Minimum Billing</label>
									<input type="text" name="minimum_billing" id="minimum_billing" class="form-control" placeholder="Enter..." value="{{ $couponCode->minimum_billing }}">
									<p></p>
								</div>
							</div>
							
							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Maximum Discount</label>
									<input type="text" name="maximum_discount" id="maximum_discount" class="form-control" placeholder="Enter..." value="{{ $couponCode->maximum_discount }}">
									<p></p>	
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-6">
									<label for="status">Active</label>
									<input type="checkbox" name="is_active" id="is_active" {{ ($couponCode->is_active=='1') ? 'checked' : '' }}  />
									<p></p>
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>

						</div>
					</div>							
				</div>
				<div class="pb-5 pt-3">
					<button class="btn btn-primary">Submit</button>
					<a href="{{ route('couponcodes.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
				</div>
			</form>
		</div>

		<!-- /.card -->
		
	</section>
	<!-- /.content -->

@endsection

@section('custom_js')

<script>

$("#editForm").submit(function(event){

	event.preventDefault();

    $("button[type=submit]").prop('disabled', true);

	$.ajax({
		url:'',
		type:'post',
		data : new FormData(this),
		dataType: 'json',
		processData: false,
        contentType: false,
		success:function(response){

			$("button[type=submit]").prop('disabled', false);

			var errors = response['errors'];

			if(response['status'] == true){

				window.location.href='{{ route("couponcodes.index") }}';

			} else {

				if(errors['code_name']){
					$('#code_name').addClass('is-invalid')
					.siblings('p')
					.addClass('invalid-feedback')
					.html(errors['code_name']);
				} else {
					$('#code_name').removeClass('is-invalid')
					.siblings('p')
					.removeClass('invalid-feedback')
					.html('');
				}
			}

		}, error:function(jqXHR, exception){
			console.log("Something went wrong");
		}
	});

});

</script>

@endsection