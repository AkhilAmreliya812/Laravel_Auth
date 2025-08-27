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
<P class="h4 m-4">My profile</P>
<div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="card-text"><strong>ID:</strong> {{ Auth::user()->id }}</p>
                    <p class="card-text"><strong>Name:</strong> {{ Auth::user()->name }}</p>
                    <p class="card-text"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p class="card-text"><strong>Phone:</strong> {{ Auth::user()->phone }}</p>
                    <p class="card-text"><strong>Gender:</strong> {{ Auth::user()->gender }}</p>
                    <p class="card-text"><strong>DOB:</strong> {{ Auth::user()->dob }}</p>
                    <p class="card-text"><strong>Country:</strong> {{ Auth::user()->country }}</p>
                    <p class="card-text"><strong>State:</strong> {{ Auth::user()->state }}</p>
                    <p class="card-text"><strong>City:</strong> {{ Auth::user()->city }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection