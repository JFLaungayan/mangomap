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

        <td>
            {{ number_format($lot->tree_count ?? 0) }}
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

    <div class="dropdown d-inline-block">

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="Lot actions"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 20px;"
            >
                more_vert
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            {{-- VIEW --}}
            <li>
                <a
                    href="{{ route('map.index', [
                        'lot' => $lot->id,
                        'action' => 'view',
                        'from' => 'lots',
                    ]) }}"
                    class="dropdown-item"
                >
                    <span
                        class="material-icons align-middle me-2"
                        style="font-size: 18px;"
                    >
                        visibility
                    </span>

                    View
                </a>
            </li>


            {{-- EDIT --}}
            <li>
                <a
                    href="{{ route('map.index', [
                        'lot' => $lot->id,
                        'action' => 'edit',
                        'from' => 'lots',
                    ]) }}"
                    class="dropdown-item"
                >
                    <span
                        class="material-icons align-middle me-2"
                        style="font-size: 18px;"
                    >
                        edit
                    </span>

                    Edit
                </a>
            </li>


            @if(auth()->user()->role === 'Admin')

                <li>
                    <hr class="dropdown-divider">
                </li>

                {{-- DELETE --}}
                <li>
                    <button
                        type="button"
                        class="dropdown-item text-danger lot-delete-button"
                        data-id="{{ $lot->id }}"
                        data-tag="{{ $lot->lot_tag }}"
                    >
                        <span
                            class="material-icons align-middle me-2"
                            style="font-size: 18px;"
                        >
                            delete
                        </span>

                        Delete
                    </button>
                </li>

            @endif

        </ul>

    </div>

</td>

    </tr>

@empty

    <x-table-empty
        :colspan="7"
        message="No lots found."
    />

@endforelse
