@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
	<section class="content-header">					
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Edit Setting</h1>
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
			<form name="editForm" id="editForm" method="post" action="" enctype="multipart/form-data">
				<div class="card">
					<div class="card-body">								
						<div class="row">

							<input type="hidden" name="_method" value="PUT">

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Name</label>
									<input type="text" name="name" id="name" class="form-control" placeholder="Name..." value="{{ $setting->name }}"><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Logo Image</label>
									<input type="file" name="logo_image" id="logo_image" class="form-control"><p></p>	
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>

							@if(!empty($setting->logo_image))
							
							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<input type="hidden" name="old_logo_image" id="old_logo_image" value="{{ $setting->logo_image }}">
								<div class="mb-6"><img src="{{ asset('uploads/settings/'.$setting->logo_image) }}" class="img-thumbnail"></div>
							</div>	
							
							@endif

							<div class="col-md-12">&nbsp;</div>
							<div class="col-md-12">&nbsp;</div>
							
							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Email</label>
									<input type="text" name="email" id="email" class="form-control" placeholder="Enter..." value="{{ $setting->email }}"><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Phone No.</label>
									<input type="text" name="phone_no" id="phone_no" class="form-control" placeholder="Enter..." value="{{ $setting->phone }}"><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Address</label>
									<textarea name="address" id="address" class="form-control" placeholder="Enter...">{{ $setting->address }}</textarea><p></p>	
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="mb-3">
									<label for="copyright">Copyright</label>
									<input type="text" name="copyright" id="copyright" class="form-control" placeholder="Enter..." value="{{ $setting->copyright }}"><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Facebook</label>
									<input type="text" name="facebook" id="facebook" class="form-control" placeholder="Enter..." value="{{ $setting->facebook }}"><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Twitter</label>
									<input type="text" name="twitter" id="twitter" class="form-control" placeholder="Enter..." value="{{ $setting->twitter }}"><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Linkedin</label>
									<input type="text" name="linkedin" id="linkedin" class="form-control" placeholder="Enter..." value="{{ $setting->linkedin }}"><p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="facebook">Pinterest</label>
									<input type="text" name="pinterest" id="pinterest" class="form-control" placeholder="Enter..." value="{{ $setting->pinterest }}"><p></p>	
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

$("#editForm").submit(function(event){

	event.preventDefault();

    $("button[type=submit]").prop('disabled', true);

	$.ajax({
		url:'{{ route("settings.update", [$setting->id]) }}',
		type:'post',
		data : new FormData(this),
		dataType: 'json',
		processData: false,
        contentType: false,
		success:function(response){

			$("button[type=submit]").prop('disabled', false);

			var errors = response['errors'];

			if(response['status'] == true){

				window.location.href='{{ route("settings.index") }}';

			} else {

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