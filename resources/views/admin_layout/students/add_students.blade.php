
@extends('admin_layout.sidebar.sidebar')

@section('title', 'User Registration')

@section('content')
    <h1>Registration Page</h1>

    <form action="" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Name">
        <input type="email" name="email" placeholder="Email">
        <button type="submit">Register</button>
    </form>
@endsection
