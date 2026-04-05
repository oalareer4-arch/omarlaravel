@extends('layouts.parent')

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Add Task</a>
            <a href="{{ route('tasks.trashed') }}" class="btn btn-warning float-right">Archive</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td>
                                {{ $task->title }}
                                <div style="font-size: 0.75rem; color: #64748b;">Owned by: {{ $task->user->name }}</div>
                            </td>
                            <td>{{ $task->category->name }}</td>
                            <td>
                                @if($task->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-secondary">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <button type="button" onclick="performDestroy({{ $task->id }}, this)"
                                    class="btn btn-sm btn-danger">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        function performDestroy(id, reference) {
            if (confirm("Are you sure you want to delete this task?")) {
                axios.delete('/tasks/' + id)
                    .then(function (response) {
                        reference.closest('tr').remove();
                        alert(response.data.message);
                    })
                    .catch(function (error) {
                        alert(error.response.data.message);
                    });
            }
        }
    </script>
@endsection