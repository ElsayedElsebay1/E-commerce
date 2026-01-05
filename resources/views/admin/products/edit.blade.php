@extends('admin.main')
@section('titl','category')
@section('body')
    <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Update Product</h4>
            
                    <form class="forms-sample" action="{{route('update-product', $product->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                      <div class="form-group">
                        <label for="exampleInputUsername1">Name</label>
                        <input type="text" name="name" class="form-control"  value="{{$product->name }}" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Description</label>
                        <input type="text" name="description" class="form-control"  value="{{ $product->description }}" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Price</label>
                        <input type="text" name="price" class="form-control"  value="{{ $product->price}}" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Quantity</label>
                        <input type="text" name="quantity" class="form-control"  value="{{ $product->quantity}}" placeholder="Username">
                      </div>
                       <div class="form-group">
                        <label for="exampleInputUsername1">Category</label>
                        <select class="btn btn-sm btn-outline-primary dropdown-toggle" name="category_id">
                          @foreach ($categories as $category )
                            <option value="{{$category->id}}">{{$category->name}}</option>
                          @endforeach
                        </select>
                      </div>
                       <div class="form-group">
                        <label for="exampleInputUsername1">image</label>
                        <input type="file" name="image" class="form-control">
                       </div>
                    
                      <button type="submit" class="btn btn-primary mr-2">Submit</button>

                    </form>
                  </div>
                </div>
              </div>

@endsection