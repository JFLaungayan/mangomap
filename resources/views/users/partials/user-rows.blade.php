@foreach($users as $user)

    <tr>

        <td class="ps-4">
            {{ $user->id }}
        </td>

        <td>
            <span class="fw-semibold">
                {{ $user->username }}
            </span>
        </td>

        <td class="text-muted">
            {{ $user->email }}
        </td>

        <td>
            {{ $user->role }}
        </td>

        <td>

            @if($user->status === 'Active')

                <span class="badge bg-success-subtle text-success">
                    Active
                </span>

            @else

                <span class="badge bg-danger-subtle text-danger">
                    Inactive
                </span>

            @endif

        </td>

        <td class="text-center">

            <a
                href="{{ route('users.edit', $user) }}"
                class="btn btn-sm btn-warning"
            >
                <span class="material-icons align-middle" style="font-size: 16px;">
                    edit
                </span>
                Edit
            </a>

            <form
                action="{{ route('users.reset-password', $user) }}"
                method="POST"
                class="d-inline reset-password-form"
                data-email="{{ $user->email }}"
            >
                @csrf

                <button
                    type="submit"
                    class="btn btn-sm btn-info"
                >
                    <span class="material-icons align-middle" style="font-size: 16px;">
                        lock_reset
                    </span>
                    Reset Password
                </button>
            </form>

            <form
                action="{{ route('users.delete', $user) }}"
                method="POST"
                class="d-inline delete-form"
                data-email="{{ $user->email }}"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="btn btn-sm btn-danger"
                >
                    <span class="material-icons align-middle" style="font-size: 16px;">
                        delete
                    </span>
                    Delete
                </button>
            </form>
        </td>

    </tr>

@endforeach