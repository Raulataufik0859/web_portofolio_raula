@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="text-center mb-4">
        My Skills
    </h1>

    <div class="text-center mb-4">

        <a href="{{ route('skills') }}"
           class="btn btn-outline-primary m-1">
            All
        </a>

        @foreach($categories as $category)

            <a href="{{ route('skills', ['category' => $category]) }}"
               class="btn btn-outline-primary m-1">

                {{ $category }}

            </a>

        @endforeach

    </div>

    <div class="row">

        @foreach($skills as $skill)

            <div class="col-md-4 mb-4">

                <div class="card shadow h-100">

                    <div class="card-body">

                        <h5>{{ $skill->skill_name }}</h5>

                        <p>
                            <strong>Category:</strong>
                            {{ $skill->category }}
                        </p>

                        <p>
                            <strong>Level:</strong>
                            {{ $skill->proficiency_level }}
                        </p>

                        @php
                            $level = match($skill->proficiency_level){
                                'Beginner' => 30,
                                'Intermediate' => 60,
                                'Advanced' => 90,
                                default => 50
                            };
                        @endphp

                        <div class="progress">

                            <div class="progress-bar"
                                 style="width: {{ $level }}%">

                                {{ $level }}%

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection