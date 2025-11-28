@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Student: {{ $student->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $student->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $student->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $student->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">Courses</label>
                <div class="row">
                    @foreach($courses as $course)
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="courses[]" 
                                       value="{{ $course->id }}" 
                                       id="course{{ $course->id }}"
                                       {{ in_array($course->id, $student->courses->pluck('id')->toArray()) ? 'checked' : '' }}>
                                <label class="form-check-label" for="course{{ $course->id }}">
                                    {{ $course->name }} ({{ $course->code }})
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Student</button>
            </div>
        </form>
    </div>
</div>
@endsection
