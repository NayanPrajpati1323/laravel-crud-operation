<div>
    <h1 style="border-radius: 2px slid black; background:blue; color:white; text-align:center; ">Create  new</h1>

    <form action="{{ route('categories.store') }}" method="POST" style=" background:skyblue; border:2px solid green; padding:10px; margin:10px 0;">
        @csrf
        <div style="border:1px solid black; padding:10px; margin:10px 0; box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.1);">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea>
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="batch">Batch:</label>
            <input type="text" id="batch" name="batch">
        </div>
        <div style="border:1px solid black; padding:10px; margin:10px 0;">
            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        <button type="submit" style="background:green; align-items:center; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer;">Create Category</button>
    </form>
    <!-- redirect to index page after creation -->
     
</div>
