@extends('layouts.app') @section('content')
<div class="card">
    <div class="card-header">Example List</div>

    <div class="card-body">
        @session('success')
        <div class="alert alert-secondary" role="alert">
            {{ $value }}
        </div>
        @endsession
        <a
            href="{{ route('examples.create') }}"
            class="btn btn-success btn-sm my-2"
            ><i class="bi bi-plus-circle"></i> Add New Example</a
        >
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Address</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($examples as $example)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $example->name }}</td>
                    <td>{{ $example->address }}</td>
                    <td>
                        <form
                            action="{{ route('examples.destroy', $example->id) }}"
                            method="post"
                        >
                            @csrf @method('DELETE')

                            <a
                                href="{{ route('examples.show', $example->id) }}"
                                class="btn btn-warning btn-sm"
                                ><i class="bi bi-eye"></i> Show</a
                            >

                            <a
                                href="{{ route('examples.edit', $example->id) }}"
                                class="btn btn-primary btn-sm"
                                ><i class="bi bi-pencil-square"></i> Edit</a
                            >
                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Do you want to delete this example?');"
                            >
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <td colspan="4">
                    <span class="text-danger">
                        <strong>No Example Found!</strong>
                    </span>
                </td>
                @endforelse
            </tbody>
        </table>

        {{ $examples->links() }}
    </div>
</div>
@endsection
