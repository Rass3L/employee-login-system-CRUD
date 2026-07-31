@extends('layouts.app')

@section('title', 'New Announcement')

@section('content')

<div class="container">

    <div class="card border-0 shadow rounded-4">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">
                Create Announcement
            </h3>

        </div>

        <div class="card-body">

            <form action="{{ route('announcements.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Message
                    </label>

                    <textarea
                        name="message"
                        rows="6"
                        class="form-control"
                        required></textarea>

                </div>

                <button class="btn btn-primary">

                    <i class="bi bi-check-circle me-2"></i>

                    Publish Announcement

                </button>

                <a href="{{ route('announcements.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

@endsection