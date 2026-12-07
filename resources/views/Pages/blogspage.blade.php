@extends('NavBar.main')
@section('title', "Thoughts")
@section('content')
    <h1 class="fw-bold">Thoughts</h1>
    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col" style="width: 20%;">Thought</th>
                    <th scope="col" style="width: 35%;">Description</th>
                    <th scope="col" style="width: 20%;">Author</th>
                    <th scope="col" style="width: 15%;">Published</th>
                </tr>
            </thead>
            <tbody id="thought-accordion">
                @forelse ($thoughts as $thought)
                <tr data-bs-toggle="collapse" data-bs-target="#thought-body-{{ $thought->id }}" aria-controls="thought-body-{{ $thought->id }}" aria-expanded="false">
                    <td>{{ $thought->title }}</td>
                    <td>{{ $thought->description }}</td>
                    <td>{{ $thought->user->name }}</td>
                    <td>{{ $thought->created_at?->format('Y-m-d') }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="p-0">
                        <div class="collapse" id="thought-body-{{ $thought->id }}" data-bs-parent="#thought-accordion">
                            <div class="accordion-body p-3">
                                <strong>Body</strong>
                                <div style="overflow-wrap: anywhere; white-space: pre-wrap;">{{ $thought->body }}</div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
@endsection