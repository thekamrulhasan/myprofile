@extends('layouts.admin')

@section('title', 'Add Skill')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add New Skill</h3>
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
            <form action="{{ route('admin.skills.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="percentage">Percentage</label>
                    <input type="number" name="percentage" id="percentage" class="form-control" value="{{ old('percentage') }}" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" name="category" id="category" class="form-control" value="{{ old('category') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection