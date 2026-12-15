@extends('layouts.app')

@section('title', 'Schedule Activity')

@section('content')

<div class="container-fluid py-4 activity-form-page">

    <div class="activity-form-heading mb-4">
        <div class="activity-form-heading-icon" aria-hidden="true">
            <span class="material-icons">event_available</span>
        </div>
        <div>
            <h1 class="h3 fw-bold mb-1">Schedule Activity</h1>
            <p class="text-muted mb-0">Plan and assign a mango production activity.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-7">

            <div class="card activity-form-card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form
                        method="POST"
                        action="{{ route('activities.store') }}"
                        class="activity-form"
                    >
                        @csrf
                        @include('activities.partials.scheduling-fields')

                        <div class="activity-form-actions d-flex justify-content-end gap-2 pt-3 mt-4">

<a
    href="{{
        request('from') === 'map'
            ? route('map.index', [
                'action' => 'view',
                'lot' => request('lot'),
            ])
            : route('activities.index')
    }}"
    class="btn btn-outline-secondary"
>
    Cancel
</a>

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                Schedule Activity
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
    @vite('resources/js/activities/forms.js')
@endpush

@endsection
