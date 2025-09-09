<div>
    <h1 style="border-radius: 2px slid black; background:gray; text-align:center; ">crud operation</h1>
    <span>
    <a href="{{ route('categories.create') }}"  style="background:green; text-decoration:none;  color:white; padding:5px; border:none; border-radius:4px; cursor:pointer;">Create Category</a>

    </span>
    <table border="2" style="width:100%; border-collapse:collapse; margin-top:20px;">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Email</th>
                <th>Batch</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>{{ $category->email }}</td>
                <td>{{ $category->batch }}</td>
                <td>{{ $category->status == 1 ? 'Active' : 'Inactive' }}</td>
                <td>

                     <a href="{{ route('categories.edit', $category->id) }}"  style="background:blue; color:white; margin: 2px; padding:5px 10px; border:none; border-radius:4px; cursor:pointer; text-decoration:none;">Edit</a> |
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this record?')" style="background:red; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer;">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>