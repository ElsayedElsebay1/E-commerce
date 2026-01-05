@extends('admin.main')
@section('titl','category')
@section('body')
    <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                      <a href="{{route('create-user')}}"  class="btn btn-success btn-rounded btn-fw" style="width: 15px" >Create user</a>                 
                    <h4 class="card-title">Users</h4>  
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Update</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user ) 
                          <tr>
                            <td>{{$loop->iteration}}</td>
                          <td><img src="{{ asset('storage/' . $user->image) }}" alt="" width="80"></td>
                            <td>{{$user->name}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->role}}</td>
                            <td>{{$user->created_at}}</td>
                          <td>
                              <a href="{{ route('edit-user', $user->id) }}" 
                                 class="btn btn-primary btn-sm btn-icon-text">
                                  <i class="mdi mdi-pencil btn-icon-prepend"></i>
                                  Edit
                              </a>
                          </td>
                          
                          <td>
                              <a href="{{ route('delete-user', $user->id) }}" 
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