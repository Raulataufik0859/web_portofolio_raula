@extends('layouts.app')

@section('content')

<div class="container">

    <div class="text-center mb-5">

        <h1 class="display-5 fw-bold">
            My Experience
        </h1>

        <p class="text-muted">
            Professional journey and organizational experiences.
        </p>

    </div>

    <div class="timeline">

        @forelse($experiences as $experience)

            <div class="timeline-item">

                <div class="timeline-dot"></div>

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between flex-wrap">

                            <div>

                                <h4 class="fw-bold mb-1">
                                    {{ $experience->position_title }}
                                </h4>

                                <h6 class="text-primary">
                                    {{ $experience->organization_name }}
                                </h6>

                            </div>

                            <div>

                                @if($experience->is_current)

                                    <span class="badge bg-success">
                                        Current
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Completed
                                    </span>

                                @endif

                            </div>

                        </div>

                        <hr>

                        <p class="text-muted">

                            <i class="bi bi-calendar-event"></i>

                            {{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }}

-

{{ $experience->is_current
    ? 'Present'
    : \Carbon\Carbon::parse($experience->end_date)->format('M Y')
}}

                        </p>

                        <p>

                            {{ $experience->description }}

                        </p>

                    </div>

                </div>

            </div>

        @empty

            <div class="alert alert-info text-center">

                No experience available.

            </div>

        @endforelse

    </div>

</div>

<style>

.timeline{
    position:relative;
    margin-left:20px;
}

.timeline::before{
    content:'';
    position:absolute;
    left:15px;
    top:0;
    width:4px;
    height:100%;
    background:#0d6efd;
}

.timeline-item{
    position:relative;
    margin-bottom:40px;
    padding-left:50px;
}

.timeline-dot{
    position:absolute;
    left:0;
    top:20px;
    width:35px;
    height:35px;
    border-radius:50%;
    background:#0d6efd;
    border:5px solid white;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.timeline .card{
    border-radius:20px;
}

</style>

@endsection