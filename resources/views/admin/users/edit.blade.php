@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
	<section class="content-header">					
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Edit User</h1>
				</div>
				<div class="col-sm-6 text-right">
					<a href="{{ route('users.index') }}" class="btn btn-primary">Back</a>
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
									<input type="text" name="name" id="name" class="form-control" placeholder="Name..." value="{{ $user->name }}"><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Email</label>
									<input type="text" name="email" id="email" class="form-control" placeholder="Enter..." value="{{ $user->email }}"><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Password</label>
									<input type="password" name="password" id="password" class="form-control" placeholder="Enter..." value=""><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Phone No.</label>
									<input type="text" name="phone_no" id="phone_no" class="form-control" placeholder="Enter..." value="{{ $user->phone_no }}"><p></p>	
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Role</label>
									<select name="role_type" id="role_type" class="form-control" placeholder="Enter...">
									<option value="">Select Role Type</option>
									<option value="1" {{ ($user->role_type_id==1) ? 'selected' : '' }}>Admin</option>
									<option value="2" {{ ($user->role_type_id==2) ? 'selected' : '' }}>Customer</option>
									</select>
									<p></p>	
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Image</label>
									<input type="file" name="profile_image" id="profile_image" class="form-control"><p></p>	
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>

							@if(!empty($user->profile_image))
							
							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<input type="hidden" name="old_profile_image" id="old_profile_image" value="{{ $user->profile_image }}">
								<div class="mb-6"><img src="{{ asset('uploads/users/'.$user->profile_image) }}" class="img-thumbnail"></div>
							</div>	
							
							@endif
							
							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-6">
									<label for="status">Active</label>
									<input type="checkbox" name="is_active" id="is_active" {{ ($user->is_active=='1') ? 'checked' : '' }}  />
									<p></p>
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>

						</div>
					</div>							
				</div>
				<div class="pb-5 pt-3">
					<button class="btn btn-primary">Submit</button>
					<a href="{{ route('users.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
		url:'{{ route("users.update", [$user->id]) }}',
		type:'post',
		data : new FormData(this),
		dataType: 'json',
		processData: false,
        contentType: false,
		success:function(response){

			$("button[type=submit]").prop('disabled', false);

			var errors = response['errors'];

			if(response['status'] == true){

				window.location.href='{{ route("users.index") }}';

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