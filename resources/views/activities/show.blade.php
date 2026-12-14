@extends('layouts.app')

@section('title', 'Activity Details')

@section('content')

<div class="container-fluid py-4">

    <div
        class="d-flex justify-content-center align-items-center"
        style="min-height: calc(100vh - 120px);"
    >

        <div
            class="w-100"
            style="max-width: 720px;"
        >

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <div class="row g-4">

                        {{-- Title --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Title
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->title }}"
                                readonly
                            >

                        </div>


                        {{-- Status --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Status
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->status }}"
                                readonly
                            >

                        </div>


                        {{-- Category --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Category
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->activity_type }}"
                                readonly
                            >

                        </div>


                        {{-- Scheduled By --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Scheduled By
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->creator?->username ?? 'Unknown' }}"
                                readonly
                            >

                        </div>


                        {{-- Lot --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Lot
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}"
                                readonly
                            >

                        </div>


                        {{-- Scheduled Date --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Scheduled Date
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->scheduled_date->format('M d, Y') }}"
                                readonly
                            >

                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Time
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->start_time ? substr($activity->start_time, 0, 5) . ' - ' . substr($activity->end_time, 0, 5) : 'Not specified' }}"
                                readonly
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Assigned Staff
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $activity->assignee?->username ?? 'Unassigned' }}"
                                readonly
                            >
                        </div>


                        {{-- Description --}}
                        <div class="col-12">

                            <label class="form-label fw-semibold">
                                Description
                            </label>

                            <textarea
                                class="form-control"
                                rows="4"
                                readonly
                            >{{ $activity->description ?: 'No description.' }}</textarea>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Actions --}}
            <div class="d-flex justify-content-end gap-2 mt-3">

                @if (request('from') === 'map')

                    <a
                        href="{{ route('map.index', [
                            'action' => 'view',
                            'lot' => $activity->lot_id,
                        ]) }}"
                        class="btn btn-sm btn-secondary text-white"
                    >
                        Back
                    </a>

                @else

                    <a
                        href="{{ route('activities.index') }}"
                        class="btn btn-sm btn-secondary text-white"
                    >
                        Back
                    </a>

                @endif


                <form
                    method="POST"
                    action="{{ route('activities.destroy', $activity) }}"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-sm btn-danger text-white"
                    >
                        Delete
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection