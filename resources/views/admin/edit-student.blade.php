@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Student</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.student.update', $student->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="enrollment_number" class="form-label">Enrollment Number</label>
                            <input type="text" id="enrollment_number" name="enrollment_number" class="form-control" value="{{ $student->enrollment_number }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ $student->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ $student->email }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="{{ $student->date_of_birth->format('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="program" class="form-label">Program</label>
                            <input type="text" id="program" name="program" class="form-control" value="{{ $student->program ?? '' }}">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">Update Student</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
