@extends('admin.main')
@section('titl','category')
@section('body')
    <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                      <a href="{{route('create-category')}}" class="btn btn-primary btn-rounded btn-fw " style="">Create Category</a>                 
                    <h4 class="card-title">Categories</h4>  
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Created</th>
                            <th>Status</th>
                            <th>Update</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category ) 
                          <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$category->name}}</td>
                            <td>{{$category->created_at}}</td>
                            <td><label class="badge badge-danger">{{$category->status}}</label></td>
                            <td><a href="{{route('edit-category',$category->id)}}">Edit</a></td>
                            <td><a href="{{route('delete-category',$category->id)}}">Delete</a></td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

@endsection