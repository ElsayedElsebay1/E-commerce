@extends('admin.main')
@section('titl','category')
@section('body')
    <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Update user</h4>
            
                    <form class="forms-sample" action="{{route('update-user', $user->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                      <div class="form-group">
                        <label for="exampleInputUsername1">Name</label>
                        <input type="text" name="name" class="form-control"  value="{{$user->name }}" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Email</label>
                        <input type="text" name="email" class="form-control"  value="{{ $user->email }}" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Password</label>
                        <input type="text" name="password" class="form-control"  value="{{ $user->password}}" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Role</label>
                        <input type="text" name="role" class="form-control"  value="{{ $user->role}}" placeholder="Username">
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