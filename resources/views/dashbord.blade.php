@extends('layout.comman')
@section('redirection')
@if(Auth::user()->role == 'admin')
    <li><a class="text-decoration-none text-light mx-3" href="{{ route('userInfo') }}">AdminPanel</a></li>
@endif
<li><a class="text-decoration-none text-light mx-3" href="{{ route('profile') }}">Profile</a></li> 
@endsection

@section('main')
    Dashbord
@endsection