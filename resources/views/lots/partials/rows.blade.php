@forelse($lots as $lot)

    <tr>

        {{-- ID --}}
        <td class="ps-4">
            {{ $lot->id }}
        </td>


        {{-- LOT TAG --}}
        <td class="fw-semibold" title="{{ $lot->lot_tag ?? '—' }}">
            {{ $lot->lot_tag ?? '—' }}
        </td>


        {{-- LOT NAME --}}
        <td title="{{ $lot->lot_name }}">
            {{ $lot->lot_name }}
        </td>


        {{-- DESCRIPTION --}}
        <td title="{{ $lot->description ?? '—' }}">
            {{ $lot->description ?? '—' }}
        </td>


        {{-- STATUS --}}
        <td>

            @if($lot->status === 'Active')

                <span class="badge bg-success-subtle text-success">
                    Active
                </span>

            @else

                <span class="badge bg-danger-subtle text-danger">
                    Inactive
                </span>

            @endif

        </td>


        {{-- ACTIONS --}}
        <td class="text-center text-nowrap">

            {{-- VIEW --}}
<a
    href="{{ route('map.index', [
        'lot' => $lot->id,
        'action' => 'view',
        'from' => 'lots',
    ]) }}"
    class="btn btn-info btn-sm text-white"
>
                <span
                    class="material-icons align-middle"
                    style="font-size: 16px;"
                >
                    visibility
                </span>

                View
            </a>


            {{-- EDIT --}}
<a
    href="{{ route('map.index', [
        'lot' => $lot->id,
        'action' => 'edit',
        'from' => 'lots',
    ]) }}"
    class="btn btn-warning btn-sm text-white"
>
                <span
                    class="material-icons align-middle"
                    style="font-size: 16px;"
                >
                    edit
                </span>

                Edit
            </a>


            {{-- DELETE --}}
            @if(auth()->user()->role === 'Admin')

                <button
                    type="button"
                    class="btn btn-danger btn-sm text-white lot-delete-button"
                    data-id="{{ $lot->id }}"
                    data-tag="{{ $lot->lot_tag }}"
                >
                    <span
                        class="material-icons align-middle"
                        style="font-size: 16px;"
                    >
                        delete
                    </span>

                    Delete
                </button>

            @endif

        </td>

    </tr>

@empty

    <tr>

        <td
            colspan="6"
            class="text-center text-muted py-4"
        >
            No lots found.
        </td>

    </tr>

@endforelse
