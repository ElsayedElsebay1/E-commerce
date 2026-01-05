@extends('admin.main')
@section('titl','category')
@section('body')
    <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                      <a href="{{route('create-product')}}"  class="btn btn-success btn-rounded btn-fw" style="width: 15px" >Create Product</a>                 
                    <h4 class="card-title">Products</h4>  
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Created</th>
                            <th>Update</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product ) 
                          <tr>
                            <td>{{$loop->iteration}}</td>
                          <td><img src="{{ asset('storage/' . $product->image) }}" alt="" width="80"></td>
                            <td>{{$product->name}}</td>
                            <td>{{$product->description}}</td>
                            <td>{{$product->quantity}}</td>
                            <td>{{$product->price}}</td>
                            <td>{{$product->category->name}}</td>
                            <td>{{$product->created_at}}</td>
                          <td>
                              <a href="{{ route('edit-product', $product->id) }}" 
                                 class="btn btn-primary btn-sm btn-icon-text">
                                  <i class="mdi mdi-pencil btn-icon-prepend"></i>
                                  Edit
                              </a>
                          </td>
                          
                          <td>
                              <a href="{{ route('delete-product', $product->id) }}" 
                                 class="btn btn-danger btn-sm btn-icon-text">
                                  <i class="mdi mdi-delete btn-icon-prepend"></i>
                                  Delete
                              </a>
                          </td>

                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

@endsection