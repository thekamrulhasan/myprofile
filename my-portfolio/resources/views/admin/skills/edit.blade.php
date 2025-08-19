@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Skill</h3>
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
            <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $skill->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="percentage">Percentage</label>
                    <input type="number" name="percentage" id="percentage" class="form-control" value="{{ old('percentage', $skill->percentage) }}" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" name="category" id="category" class="form-control" value="{{ old('category', $skill->category) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection