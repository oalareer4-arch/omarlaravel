@extends('layouts.parent') @section('content')
@section('page_title', 'Create Task')

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Add New Task</h3>
    </div>
    <form id="create_form" onsubmit="event.preventDefault();">
        <div class="card-body">
            <div class="form-group">
                <label>Task Title</label>
                <input type="text" class="form-control" id="title" placeholder="Enter title">
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select class="form-control" id="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" id="description" placeholder="Enter description"></textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select class="form-control" id="status">
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="button" onclick="performStore()" class="btn btn-primary">Save Task</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function performStore() {
        let data = {
            title: document.getElementById('title').value,
            category_id: document.getElementById('category_id').value,
            description: document.getElementById('description').value,
            status: document.getElementById('status').value,
        };

        axios.post('/tasks', data)
            .then(function (response) {
                alert(response.data.message);
                window.location.href = '/tasks'; // Redirect to index
            })
            .catch(function (error) {
                alert(error.response.data.message);
            });
    }
</script>
@endsection