@extends('layouts.app')

@section('title', 'Announcements')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Company Announcements
        </h2>

        <p class="text-muted mb-0">
            Share important updates with all employees.
        </p>

    </div>

    <a href="{{ route('announcements.create') }}"
       class="btn btn-primary rounded-3">

        <i class="bi bi-plus-circle me-2"></i>

        New Announcement

    </a>

</div>

@if(session('success'))

<div class="alert alert-success rounded-3">

    {{ session('success') }}

</div>

@endif

@forelse($announcements as $announcement)

<div class="card border-0 shadow rounded-4 mb-4">

    <div class="card-body">

        <div class="d-flex justify-content-between">

            <div>

                <h4 class="fw-bold">

                    📢 {{ $announcement->title }}

                </h4>

                <p class="text-muted mb-0">

                    {{ $announcement->message }}

                </p>

                <small class="text-secondary">

                    Posted {{ $announcement->created_at->diffForHumans() }}

                </small>

            </div>

            <div>

                <a href="{{ route('announcements.edit', $announcement) }}"
                   class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil-square"></i>

                </a>

                <form
                    action="{{ route('announcements.destroy', $announcement) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this announcement?')">

                        <i class="bi bi-trash"></i>

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@empty

<div class="card border-0 shadow rounded-4">

    <div class="card-body text-center py-5">

        <i class="bi bi-megaphone fs-1 text-secondary"></i>

        <h4 class="mt-3">
            No Announcements Yet
        </h4>

        <p class="text-muted">
            HR hasn't posted any announcements.
        </p>

    </div>

</div>

@endforelse

@endsection