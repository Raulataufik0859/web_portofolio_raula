@extends('layouts.app')

@section('content')

<div class="container">

```
<div class="text-center mb-5">

    <h1 class="display-5 fw-bold">
        Contact Me
    </h1>

    <p class="text-muted">
        If you are interested in Raula's services, please contact us through the following platforms, Thank you
    </p>

</div>

<div class="row justify-content-center">

    @forelse($contacts as $contact)

        <div class="col-md-4 mb-4">

            <div class="card shadow text-center h-100">

                <div class="card-body">

                    @if(strtolower($contact->contact_type) == 'email')

                        <i class="bi bi-envelope-fill display-4 text-primary"></i>

                    @elseif(strtolower($contact->contact_type) == 'whatsapp')

                        <i class="bi bi-whatsapp display-4 text-success"></i>

                    @elseif(strtolower($contact->contact_type) == 'instagram')

                        <i class="bi bi-instagram display-4 text-danger"></i>

                    @elseif(strtolower($contact->contact_type) == 'github')

                        <i class="bi bi-github display-4"></i>

                    @elseif(strtolower($contact->contact_type) == 'linkedin')

                        <i class="bi bi-linkedin display-4 text-primary"></i>

                    @else

                        <i class="bi bi-person-lines-fill display-4"></i>

                    @endif

                    <h5 class="mt-3">
                        {{ $contact->contact_type }}
                    </h5>

                    <p class="text-muted">

                        @if(strtolower($contact->contact_type) == 'email')

                            <a href="mailto:{{ $contact->contact_value }}"
                               class="text-decoration-none">
                                {{ $contact->contact_value }}
                            </a>

                        @elseif(strtolower($contact->contact_type) == 'whatsapp')

                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->contact_value) }}"
                               target="_blank"
                               class="text-decoration-none">
                                {{ $contact->contact_value }}
                            </a>

                        @elseif(strtolower($contact->contact_type) == 'instagram')

                            <a href="https://instagram.com/{{ ltrim($contact->contact_value, '@') }}"
                               target="_blank"
                               class="text-decoration-none">
                                {{ $contact->contact_value }}
                            </a>

                        @elseif(strtolower($contact->contact_type) == 'github')

                            <a href="https://github.com/{{ $contact->contact_value }}"
                               target="_blank"
                               class="text-decoration-none">
                                {{ $contact->contact_value }}
                            </a>

                        @elseif(strtolower($contact->contact_type) == 'linkedin')

                            <a href="{{ $contact->contact_value }}"
                               target="_blank"
                               class="text-decoration-none">
                                {{ $contact->contact_value }}
                            </a>

                        @else

                            {{ $contact->contact_value }}

                        @endif

                    </p>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-warning text-center">

                Contact information not available.

            </div>

        </div>

    @endforelse

</div>
```

</div>

@endsection
