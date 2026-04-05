@extends('layouts.parent')

@section('page_title', 'Archived Tasks')

@section('content')
<div class="card">
    <div class="card-header" style="background: rgba(239, 68, 68, 0.05);">
        <h3 class="card-title"><i class="fas fa-trash-history"></i> Recycle Archived</h3>
    </div>
    
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem;">Id</th>
                    <th>Task Content</th>
                    <th>Deleted  At</th>
                    <th>Settings</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->deleted_at }}</td>
                    <td>
                        <form action="{{ route('tasks.restore', $task->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm">Recover</button>
                            </form>

                        <form action="{{ route('tasks.forceDelete', $task->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                            <button type="submit" class="btn btn-dark btn-sm" onclick="return confirm('Are you sure you want to delete this task?')">Permently Delete </button>
                            </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">empty</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection