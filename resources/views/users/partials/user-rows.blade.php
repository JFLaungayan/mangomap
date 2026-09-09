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
                class="btn btn-sm btn-warning text-white"
            >
                <span class="user-action-icon material-icons align-middle">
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
                    class="btn btn-sm btn-info text-white"
                >
                    <span class="user-action-icon material-icons align-middle">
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
                    class="btn btn-sm btn-danger text-white"
                >
                    <span class="user-action-icon material-icons align-middle">
                        delete
                    </span>
                    Delete
                </button>
            </form>
        </td>

    </tr>

@endforeach