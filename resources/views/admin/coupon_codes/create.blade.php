@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
	<section class="content-header">					
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Create Coupon Code</h1>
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
			<form name="addForm" id="addForm" method="post" action="" enctype="multipart/form-data">
				<div class="card">
					<div class="card-body">								
						<div class="row">
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Code Name</label>
									<input type="text" name="code_name" id="code_name" class="form-control" placeholder="Enter...">
									<p></p>	
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Code Type</label>
									<select name="code_type" id="code_type" class="form-control" placeholder="Enter...">
									<option value="">Select Code Type</option>
									<option value="Percentage">Percentage</option>
									<option value="Number">Number</option>
									</select>
									<p></p>	
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Code Value</label>
									<input type="text" name="code_value" id="code_value" class="form-control" placeholder="Enter...">
									<p></p>	
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Start Date</label>
									<input type="date" name="start_date" id="start_date" class="form-control" placeholder="Enter...">
									<p></p>	
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">End Date</label>
									<input type="date" name="end_date" id="end_date" class="form-control" placeholder="Enter...">
									<p></p>	
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Minimum Billing</label>
									<input type="text" name="minimum_billing" id="minimum_billing" class="form-control" placeholder="Enter...">
									<p></p>
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Maximum Discount</label>
									<input type="text" name="maximum_discount" id="maximum_discount" class="form-control" placeholder="Enter...">
									<p></p>	
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="status">Active</label>
									<input type="checkbox" name="is_active" id="is_active" checked />
									<p></p>
								</div>
							</div>									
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

$("#addForm").submit(function(event){

	event.preventDefault();

    $("button[type=submit]").prop('disabled', true);

	$.ajax({
		url:'{{ route("couponcodes.store") }}',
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
					.html(errors['name']);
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


$("#start_date").datepicker({
   "dateFormat" : "dd-mm-yyyy";
});
</script>

@endsection