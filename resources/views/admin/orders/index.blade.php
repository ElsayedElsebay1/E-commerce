@extends('admin.main')
@section('titl','category')
@section('body')
    <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                      {{-- <a href="{{route('create-user')}}"  class="btn btn-success btn-rounded btn-fw" style="width: 15px" >Create user</a>                  --}}
                    <h4 class="card-title">Orders</h4>  
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Userame</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Update</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order ) 
                          <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$order->user->name}}</td>
                            <td>{{$order->total}}</td>
                            <td>{{$order->status}}</td>
                            <td>{{$order->created_at}}</td>
                          {{-- <td>
                              <a href="{{ route('edit-order', $order->id) }}" 
                                 class="btn btn-primary btn-sm btn-icon-text">
                                  <i class="mdi mdi-pencil btn-icon-prepend"></i>
                                  Edit
                              </a>
                          </td> --}}
                          
                          <td>
                              <a href="{{ route('delete-order', $order->id) }}" 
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