@extends('layouts.admin')

@section('title', 'Skills')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Skills List</h3>
            <div class="card-tools">
                <a href="{{ route('admin.skills.create') }}" class="btn btn-primary btn-sm">Add New Skill</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table id="skills-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Percentage</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($skills as $skill)
                        <tr>
                            <td>{{ $skill->name }}</td>
                            <td>{{ $skill->percentage }}%</td>
                            <td>{{ $skill->category }}</td>
                            <td>
                                <a href="{{ route('admin.skills.edit', $skill->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.skills.destroy', $skill->id) }}" method="POST" style="display:inline;">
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
    $('#skills-table').DataTable({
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