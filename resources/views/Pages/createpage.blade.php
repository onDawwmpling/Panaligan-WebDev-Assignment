@extends('NavBar.main')
@section('title', "Create A New Thought")
@section('content')
    <h1 class="fw-bold">Create A New Thought</h1>
    <div class="container">
        <form action="{{ route('blog.store') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label for="blogAuthor">Author</label>
                <select class="form-select" id="blogAuthor" name="user_id" required>
                    <option value="" selected disabled>Choose an author...</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label for="thoughtTitle" class="form-label">What are you thinking about?</label>
                <input type="text" class="form-control" id="thoughtTitle" name="title" value="{{ old('title') }}" maxlength="255" required>
            </div>
            <div class="form-group mb-3">
                <label for="thoughtDesc" class="form-label">Describe it</label>
                <input type="text" class="form-control" id="thoughtDesc" name="description" value="{{ old('description') }}" maxlength="255" required>
            </div>
            <div class="form-group mb-4">
                <label for="thoughtBody" class="form-label">Explain your thoughts</label>
                <textarea class="form-control" id="thoughtBody" name="body" placeholder="Write your thoughts here..." rows="5" required>{{ old('body') }}</textarea>
            </div>
            <div class="form-group text-center mb-3">
                <button type="submit" class="btn glass-button fw-bold w-25" style="font-size: large; background-color: #c0c0c0;">Publish Thought</button>
            </div>
        </form>
    </div>
@endsection