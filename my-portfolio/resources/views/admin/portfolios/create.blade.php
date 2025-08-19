@extends('layouts.admin')

@section('title', 'Add Portfolio Item')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add New Portfolio Item</h3>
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
            <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" name="category" id="category" class="form-control" value="{{ old('category') }}" required>
                </div>
                <div class="form-group">
                    <label for="client">Client (Optional)</label>
                    <input type="text" name="client" id="client" class="form-control" value="{{ old('client') }}">
                </div>
                <div class="form-group">
                    <label for="project_date">Project Date (Optional)</label>
                    <input type="date" name="project_date" id="project_date" class="form-control" value="{{ old('project_date') }}">
                </div>
                <div class="form-group">
                    <label for="project_url">Project URL (Optional)</label>
                    <input type="url" name="project_url" id="project_url" class="form-control" value="{{ old('project_url') }}">
                </div>
                <div class="form-group">
                    <label for="image">Image (Optional)</label>
                    <input type="file" name="image" id="image" class="form-control-file">
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection