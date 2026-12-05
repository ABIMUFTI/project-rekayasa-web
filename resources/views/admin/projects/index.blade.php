@extends('admin.template')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 py-3">
            <h3 class="mb-0">Data Projects</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Project</a>
                <a href="{{ route('projects.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
            </div>
        </div>

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="table_project">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Technology</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $project)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($project->image)
                                    <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}"
                                        style="max-width: 100px;" class="img-thumbnail">
                                    @else
                                    <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $project->title }}</td>
                                <td>{{ $project->teknologi }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($project->description, 50) }}</td>
                                <td>{{ $project->status }}</td>
                                <td>
                                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/jquery-3.7.1.js') }}"></script>
<script src="{{ asset('js/dataTables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#table_project').DataTable();
    });
</script>
@endsection