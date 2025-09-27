@extends('students.layout')

@section('content')
<h1 class="mb-4">Students List</h1>

<a href="{{ route('students.create') }}" class="btn btn-success mb-3">Add New Student</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($students->isEmpty())
    <div class="alert alert-info">No Students Exist</div>
@else
<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th style="width:160px">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->age }}</td>
            <td>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm">Edit</a>

                <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Are You Sure To Delete Student?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

@endsection
