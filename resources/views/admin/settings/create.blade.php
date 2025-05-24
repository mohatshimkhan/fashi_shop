@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
	<section class="content-header">					
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Create Setting</h1>
				</div>
				<div class="col-sm-6 text-right">
					<a href="{{ route('settings.index') }}" class="btn btn-primary">Back</a>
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
									<label for="name">Name</label>
									<input type="text" name="name" id="name" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Logo Image</label>
									<input type="file" name="logo_image" id="logo_image" class="form-control"><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Email</label>
									<input type="text" name="email" id="email" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Phone No.</label>
									<input type="text" name="phone_no" id="phone_no" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Address</label>
									<textarea name="address" id="address" class="form-control" placeholder="Enter..."></textarea><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="copyright">Copyright</label>
									<input type="text" name="copyright" id="copyright" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Facebook</label>
									<input type="text" name="facebook" id="facebook" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Twitter</label>
									<input type="text" name="twitter" id="twitter" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Linkedin</label>
									<input type="text" name="linkedin" id="linkedin" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Pinterest</label>
									<input type="text" name="pinterest" id="pinterest" class="form-control" placeholder="Enter..."><p></p>	
								</div>
							</div>

							<div class="col-md-12">&nbsp;</div>								
						</div>
					</div>							
				</div>
				<div class="pb-5 pt-3">
					<button class="btn btn-primary">Submit</button>
					<a href="{{ route('settings.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
		url:'{{ route("settings.store") }}',
		type:'post',
		data : new FormData(this),
		dataType: 'json',
		processData: false,
        contentType: false,
		success:function(response){

			$("button[type=submit]").prop('disabled', false);

			if(response['status'] == true){

				window.location.href='{{ route("settings.index") }}';

			} else {

				var errors = response['errors'];

				if(errors['name']){
					$('#name').addClass('is-invalid')
					.siblings('p')
					.addClass('invalid-feedback')
					.html(errors['name']);
				} else {
					$('#name').removeClass('is-invalid')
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