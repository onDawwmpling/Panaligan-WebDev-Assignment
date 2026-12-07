@extends('NavBar.main')
@section('title', "Authors")
@section('content')
    <h1 class="fw-bold">Authors</h1>
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success flash-message">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger flash-message">{{ session('error') }}</div>
        @endif
        <form action="{{ route('users.store') }}" method="POST" class="row mb-3 justify-content-center align-items-end">
            @csrf
            <div class="form-group col-sm-12 col-md-5 col-lg-5">
                <label for="authorName" class="col-form-label" style="color:grey">Name</label>
                <input type="text" class="form-control" id="authorName" name="author_name" value="{{ old('author_name') }}" required>
            </div>
            <div class="form-group col-sm-12 col-md-5 col-lg-5">
                <label for="authorEmail" class="col-form-label" style="color:grey">Email</label>
                <input type="email" class="form-control" id="authorEmail" name="author_email" value="{{ old('author_email') }}" required>
            </div>
            <div class="form-group col-sm-12 col-md-2 col-lg-2">
                <button type="submit" class="btn glass-button w-100" style="background-color: #c0c0c0;">Save Author</button>
            </div>
        </form>
    </div>
    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col" style="width: 30%;">Name</th>
                    <th scope="col" style="width: 45%;">Email</th>
                    <th scope="col" style="width: 15%;">No. of Thoughts</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->thoughts_count }} thoughts</td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(message => message.remove());
        }, 2000);
    </script>
@endsection