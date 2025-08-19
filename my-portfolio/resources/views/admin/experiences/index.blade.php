@extends('layouts.admin')

@section('title', 'Experiences')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Experiences List</h3>
            <div class="card-tools">
                <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary btn-sm">Add New Experience</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table id="experiences-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($experiences as $experience)
                        <tr>
                            <td>{{ $experience->title }}</td>
                            <td>{{ $experience->company }}</td>
                            <td>{{ $experience->location }}</td>
                            <td>{{ $experience->start_date }}</td>
                            <td>{{ $experience->end_date ?? 'Present' }}</td>
                            <td>
                                <a href="{{ route('admin.experiences.edit', $experience->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.experiences.destroy', $experience->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
<script>
  $(function () {
    $('#experiences-table').DataTable();
  });
</script>
@endsection