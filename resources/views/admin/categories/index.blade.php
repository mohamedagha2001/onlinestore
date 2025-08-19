@extends('admin.master')

@section('content')
    <div class="container">
        <h1>Categories</h1>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>photo</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" width="50" alt="{{ $category->name }}">
                                @endif
                            </td>
                            <td>{{ $category->name }}</td>
                             

                            <td>
                                <a href="{{ route('admin.categories.edit', ['category' => $category]) }}"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.categories.destroy', ['category' => $category]) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
@endsection