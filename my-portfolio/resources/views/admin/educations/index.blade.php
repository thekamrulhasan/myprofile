@extends('layouts.admin')

@section('title', 'Educations')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Educations List</h3>
            <div class="card-tools">
                <a href="{{ route('admin.educations.create') }}" class="btn btn-primary btn-sm">Add New Education</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table id="educations-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Degree</th>
                        <th>Institution</th>
                        <th>Passing Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($educations as $education)
                        <tr>
                            <td>{{ $education->degree }}</td>
                            <td>{{ $education->institution }}</td>
                            <td>{{ $education->passing_year }}</td>
                            <td>
                                <a href="{{ route('admin.educations.edit', $education->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.educations.destroy', $education->id) }}" method="POST" style="display:inline;">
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
    $('#educations-table').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
@endsection