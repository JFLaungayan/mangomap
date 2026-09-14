@props([
    'colspan',
    'message' => 'No records found.',
    'description' => null,
    'icon' => 'search_off',
])

<tr>
    <td
        colspan="{{ $colspan }}"
        class="p-0"
    >
        <div class="table-empty-state">

            <span class="material-icons table-empty-icon">
                {{ $icon }}
            </span>

            <div class="fw-semibold">
                {{ $message }}
            </div>

            @if ($description)
                <div class="small text-muted mt-1">
                    {{ $description }}
                </div>
            @endif

        </div>
    </td>
</tr>