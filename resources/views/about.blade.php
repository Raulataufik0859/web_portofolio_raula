@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h1 class="mb-4">About Me</h1>

    <div class="card shadow">
        <div class="card-body">

            <h4>Professional Vision</h4>
            <p>{{ $profile->professional_vision }}</p>

            <h4>Mission</h4>
            <p>{{ $profile->mission }}</p>

            <h4>Location</h4>
            <p>{{ $profile->location }}</p>

            <h4>Date of Birth</h4>
            <p>{{ $profile->date_of_birth }}</p>

        </div>
    </div>

</div>

@endsection