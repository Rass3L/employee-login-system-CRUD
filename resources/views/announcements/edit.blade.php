@extends('layouts.app')

@section('title', 'Edit Announcement')

@section('content')

<div class="container">

    <div class="card border-0 shadow rounded-4">

        <div class="card-header bg-warning">

            <h3 class="mb-0">

                Edit Announcement

            </h3>

        </div>

        <div class="card-body">

            <form action="{{ route('announcements.update', $announcement) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ $announcement->title }}"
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
                        required>{{ $announcement->message }}</textarea>

                </div>

                <button class="btn btn-warning">

                    Update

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