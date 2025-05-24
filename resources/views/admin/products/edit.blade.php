@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
	<section class="content-header">					
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Edit Product</h1>
				</div>
				<div class="col-sm-6 text-right">
					<a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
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
								<div class="mb-6">
									<label for="name">Product Name</label>
									<input type="text" name="product_name" id="product_name" class="form-control" placeholder="Enter..." value="{{ $product->name }}">
									<p></p>
								</div>
								<div class="mb-6"></div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Category</label>
									<select name="category" id="category" class="form-control">
									<option value="">Select Category</option>
									@foreach($categories as $category)
									<option value="{{ $category->id }}" {{ ($category->id==$product->category_id) ? 'selected' : '' }}>{{ $category->name }}</option>
									@endforeach
									</select>
									<p></p>
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="name">Sub Category</label>
									<select name="sub_category" id="sub_category" class="form-control">
									<option value="">Select Sub Category</option>
									@foreach($sub_categories as $sub_category)
									<option value="{{ $sub_category->id }}" {{ ($sub_category->id==$product->sub_category_id) ? 'selected' : '' }}>{{ $sub_category->name }}</option>
									@endforeach
									</select>
									<p></p>
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-6">
									<label for="name">Quantity</label>
									<input type="text" name="quantity" id="quantity" class="form-control" placeholder="Enter..." value="{{ $product->quantity }}">
									<p></p>	
								</div>
								<div class="mb-6"></div>
							</div>

							<div class="col-md-12">
								<div class="mb-6">
									<label for="name">Price</label>
									<input type="text" name="price" id="price" class="form-control" placeholder="Enter..." value="{{ $product->price }}">
									<p></p>	
								</div>
								<div class="mb-6"></div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="name">Description</label>
									<textarea name="description" id="description" class="form-control" placeholder="Enter...">{{ $product->description }}</textarea>
									<p></p>	
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-6">
									<label for="name">Image</label>
									<input type="file" name="product_image" id="product_image" class="form-control">
									<p></p>	
								</div>
								<div class="mb-6"></div>
							</div>	
							
							@if(!empty($product->image))

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<input type="hidden" name="old_product_image" id="old_product_image" value="{{ $product->image }}">
								<div class="mb-6"><img src="{{ asset('website_assets/img/products/'.$product->image) }}" class="img-thumbnail"></div>
							</div>	

							@endif

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label for="status">Tags</label><br />
									@foreach($tags as $tag)
									<input type="checkbox" name="tags[]" value="{{ $tag->id }}" />
									&nbsp;{{ $tag->name }}
									<p></p>
									@endforeach
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>

							<div class="col-md-12">
								<div class="mb-6">
									<label for="status">Featured</label>
									<input type="checkbox" name="is_featured" id="is_featured" {{ ($product->is_featured=='1') ? 'checked' : '' }}  />
									<p></p>
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>
							
							<div class="col-md-12">
								<div class="mb-6">
									<label for="status">Active</label>
									<input type="checkbox" name="is_active" id="is_active" {{ ($product->is_active=='1') ? 'checked' : '' }} />
									<p></p>
								</div>
							</div>	

							<div class="col-md-12">&nbsp;</div>

						</div>
					</div>							
				</div>
				<div class="pb-5 pt-3">
					<button class="btn btn-primary">Submit</button>
					<a href="{{ route('products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
		url:'{{ route("products.update", [$product->id]) }}',
		type:'post',
		data : new FormData(this),
		dataType: 'json',
		processData: false,
        contentType: false,
		success:function(response){

			$("button[type=submit]").prop('disabled', false);

			var errors = response['errors'];

			if(response['status'] == true){

				window.location.href='{{ route("products.index") }}';

			} else {

				if(errors['product_name']){
					$('#product_name').addClass('is-invalid')
					.siblings('p')
					.addClass('invalid-feedback')
					.html(errors['product_name']);
				} else {
					$('#product_name').removeClass('is-invalid')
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