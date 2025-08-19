@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Service</h3>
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
            <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $service->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="icon">Icon (e.g., bi bi-briefcase)</label>
                    <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', $service->icon) }}">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection