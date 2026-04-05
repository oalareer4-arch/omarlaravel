@extends('layouts.parent')

@section('page_title', 'Update Tasks')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Modify task: {{ $task->title }}</h3>
    </div>
    
    <form id="edit_form">
    <div class="card-body">
            <div class="form-group">
                <label>Task Title</label>
                <input type="text" class="form-control" id="title" value="{{ $task->title }}">
            </div>
            
            <div class="form-group">
                <label>Category Group</label>
                <select class="form-control" id="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @if($task->category_id == $category->id) selected @endif>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" id="description" >{{ $task->description }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select class="form-control" id="status">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}> Completed</option>
                </select>
            </div>
            </div>
            
        <div class="card-footer">
            <button type="button" onclick="performUpdate({{ $task->id }})" class="btn btn-info">Update </button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function performUpdate(id) {
        axios.put('/cms/admin/tasks/' + id, {
            title: document.getElementById('title').value,
            category_id: document.getElementById('category_id').value,
            description: document.getElementById('description').value,
            status: document.getElementById('status').value
        })
        .then(function (response) {
            alert(response.data.message);
            window.location.href = '/cms/admin/tasks'; 
        })
        .catch(function (error) {
            alert('Error');
        });
    }
</script>
@endsection