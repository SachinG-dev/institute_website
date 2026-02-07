@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Welcome, {{ session('student') }}!</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5>Enrollment Number</h5>
                    <p class="lead">{{ session('student_id') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5>Account Status</h5>
                    <p class="lead text-success">Active</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5>Messages</h5>
                    <p class="lead">0 Unread</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h3>Quick Links</h3>
        <ul class="list-group">
            <li class="list-group-item"><a href="/courses">View Courses</a></li>
            <li class="list-group-item"><a href="/programs">View Programs</a></li>
            <li class="list-group-item"><a href="/">Back to Home</a></li>
        </ul>
    </div>
@endsection
