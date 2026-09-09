@props([
    'paginator',
    'ajax' => false,
])

<div class="d-flex align-items-center gap-2">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            disabled
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                chevron_left
            </span>
        </button>

    @elseif ($ajax)

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary table-pagination-button"
            data-page="{{ $paginator->currentPage() - 1 }}"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                chevron_left
            </span>
        </button>

    @else

        <a
            href="{{ $paginator->previousPageUrl() }}"
            class="btn btn-sm btn-outline-secondary"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                chevron_left
            </span>
        </a>

    @endif


    {{-- Page Number --}}
    <span class="small fw-semibold text-nowrap">
        {{ $paginator->currentPage() }}
        /
        {{ $paginator->lastPage() }}
    </span>


    {{-- Next --}}
    @if (! $paginator->hasMorePages())

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            disabled
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                chevron_right
            </span>
        </button>

    @elseif ($ajax)

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary table-pagination-button"
            data-page="{{ $paginator->currentPage() + 1 }}"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                chevron_right
            </span>
        </button>

    @else

        <a
            href="{{ $paginator->nextPageUrl() }}"
            class="btn btn-sm btn-outline-secondary"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                chevron_right
            </span>
        </a>

    @endif

</div>