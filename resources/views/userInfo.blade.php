@extends('layout.comman')
@section('redirection')
@if(Auth::user()->role == 'admin')
    <li><a class="text-decoration-none text-light mx-3" href="{{ route('userInfo') }}">UserInfo</a></li>
@endif
    <li><a class="text-decoration-none text-light mx-3" href="{{ route('profile') }}">Profile</a></li>
@endsection

@section('main')
<div class="justify-content-end m-3">
    <a class="btn btn-danger" href="{{ route('logout') }}">Logout</a>
</div>

    <table class="table">
        <thead>
          <tr>
            <th scope="col">Id</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            <th scope="col">Gender</th>
            <th scope="col">Dob</th>
            <th scope="col">Role</th>
            <th scope="col">Countru</th>
            <th scope="col">State</th>
            <th scope="col">City</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{$user->id}}</td>
                <td>{{ucfirst($user->name) }}</td>
                <td>{{$user->email}}</td>
                <td>{{'+91 ' . $user->phone}}</td>
                <td>{{$user->gender}}</td>
                <td>{{$user->dob}}</td>
                <td>{{$user->role}}</td>
                <td>{{$user->country}}</td>
                <td>{{$user->state}}</td>
                <td>{{$user->city}}</td>
                <td>
                    <a class="btn btn-danger" href="{{ route('deleteUser', $user->id)}}">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
      </table>

@endsection