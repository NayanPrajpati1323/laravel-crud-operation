<div>
    <h1 style="border-radius: 2px solid black; background:gray; text-align:center;"> Edit category</h1>
    <form action="{{ route('categories.update', $category->id) }}" method="POST" style=" background:skyblue; border:2px solid green; padding:10px; margin:10px 0;">
        @csrf
        @method('PUT')
        <div style="border:1px solid black; padding:10px; margin:10px 0; box-shadow: 2px 2px 5px rgba(0,0,0,0.1);">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ $category->name }}" required>
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="description">Description:</label>
            <textarea id="description" name="description" required>{{ $category->description }}</textarea>
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ $category->email }}" required>
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="batch">Batch:</label>
            <input type="text" id="batch" name="batch" value="{{ $category->batch }}">
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" style="background:green; align-items:center; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer;">Update Category</button>

</div>
