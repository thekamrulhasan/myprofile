@extends('layouts.admin')

@section('title', 'Personal Information')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Personal Information</h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ $personalInformation ? route('admin.personal-information.update', $personalInformation->id) : route('admin.personal-information.store') }}" method="POST">
                @csrf
                @if($personalInformation)
                    @method('PUT')
                @endif
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $personalInformation->name ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $personalInformation->email ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $personalInformation->phone ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $personalInformation->address ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="about_me">About Me</label>
                    <textarea name="about_me" id="about_me" class="form-control" rows="5" required>{{ old('about_me', $personalInformation->about_me ?? '') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">{{ $personalInformation ? 'Update' : 'Save' }}</button>
            </form>
        </div>
    </div>
@endsection