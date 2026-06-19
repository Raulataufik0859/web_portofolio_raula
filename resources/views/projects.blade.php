@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')

<div class="container">

    <div class="text-center mb-5">

        <h1 class="display-5 fw-bold">
            My Projects
        </h1>

        <p class="text-muted">
            Collection of projects and works that I have developed.
        </p>

    </div>

    <div class="text-center mb-4">

    <a href="{{ route('projects') }}"
       class="btn btn-outline-primary m-1">

        All

    </a>

    @foreach($types as $type)

        <a href="{{ route('projects', ['type' => $type]) }}"
           class="btn btn-outline-primary m-1">

            {{ $type }}

        </a>

    @endforeach

</div>

    <div class="row">

        @forelse($projects as $project)

            <div class="col-lg-4 col-md-6 mb-4">

                <div class="card shadow h-100">

                    <img src="{{ asset($project->thumbnail) }}"
                         class="card-img-top"
                         style="height:220px; object-fit:cover;"
                         alt="{{ $project->project_title }}">

                    <div class="card-body">

                        <span class="badge bg-primary mb-2">
                            {{ $project->project_type }}
                        </span>

                        <h5 class="fw-bold">
                            {{ $project->project_title }}
                        </h5>

                        <p class="text-muted">

                            {{ Str::limit($project->description, 100) }}

                        </p>

                        <hr>

                        <p>
                            <strong>Role:</strong>
                            {{ $project->role }}
                        </p>

                        <p>
                            <strong>Client:</strong>
                            {{ $project->client_name }}
                        </p>

                        <p>
                            <strong>Technology:</strong>
                            {{ $project->technologies }}
                        </p>

                    </div>

                    <div class="card-footer bg-white">

                        @if($project->project_url)

                            <a href="{{ $project->project_url }}"
                               target="_blank"
                               class="btn btn-primary">

                                <i class="bi bi-globe"></i>
                                Demo

                            </a>

                        @endif

                        @if($project->github_url)

                            <a href="{{ $project->github_url }}"
                               target="_blank"
                               class="btn btn-dark">

                                <i class="bi bi-github"></i>
                                Github

                            </a>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info text-center">

                    No projects available yet.

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection