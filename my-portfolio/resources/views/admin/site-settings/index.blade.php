@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Site Settings</h3>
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
            <form action="{{ route('admin.site-settings.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="hero_title">Hero Title</label>
                    <input type="text" name="hero_title" id="hero_title" class="form-control" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="hero_subtitle">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" id="hero_subtitle" class="form-control" value="{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="twitter_url">Twitter URL</label>
                    <input type="url" name="twitter_url" id="twitter_url" class="form-control" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="facebook_url">Facebook URL</label>
                    <input type="url" name="facebook_url" id="facebook_url" class="form-control" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="instagram_url">Instagram URL</label>
                    <input type="url" name="instagram_url" id="instagram_url" class="form-control" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="skype_url">Skype URL</label>
                    <input type="url" name="skype_url" id="skype_url" class="form-control" value="{{ old('skype_url', $settings['skype_url'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="linkedin_url">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" id="linkedin_url" class="form-control" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}">
                </div>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
@endsection