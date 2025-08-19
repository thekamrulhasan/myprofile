@extends('layouts.admin')

@section('title', 'Add Education')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add New Education</h3>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.educations.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="degree">Degree</label>
                    <input type="text" name="degree" id="degree" class="form-control" value="{{ old('degree') }}" required>
                </div>
                <div class="form-group">
                    <label for="institution">Institution</label>
                    <input type="text" name="institution" id="institution" class="form-control" value="{{ old('institution') }}" required>
                </div>
                <div class="form-group">
                    <label for="passing_year">Passing Year</label>
                    <input type="text" name="passing_year" id="passing_year" class="form-control" value="{{ old('passing_year') }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea name="description" id="description" class="form-control" rows="5">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.educations.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection