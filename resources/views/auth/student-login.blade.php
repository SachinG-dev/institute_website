@extends('layouts.app')

@section('title', 'Student Login')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Student Login</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first('msg') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('student.login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="enrollment_number" class="form-label">Enrollment Number</label>
                            <input type="text" id="enrollment_number" name="enrollment_number" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>

                    <div class="mt-3 text-center">
                        <p>Are you an admin? <a href="{{ route('admin.login') }}">Admin Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
