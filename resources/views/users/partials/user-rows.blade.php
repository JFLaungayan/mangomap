@forelse($users as $user)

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

<td class="text-center text-nowrap">

    <div class="dropdown d-inline-block">

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="User actions"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 20px;"
            >
                more_vert
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            {{-- EDIT --}}
            <li>
                <a
                    href="{{ route('users.edit', $user) }}"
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


            {{-- RESET PASSWORD --}}
            <li>
                <form
                    action="{{ route('users.reset-password', $user) }}"
                    method="POST"
                    class="reset-password-form"
                    data-email="{{ $user->email }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="dropdown-item user-reset-password-button"
                    >
                        <span
                            class="material-icons align-middle me-2"
                            style="font-size: 18px;"
                        >
                            lock_reset
                        </span>

                        Reset Password
                    </button>
                </form>
            </li>


            <li>
                <hr class="dropdown-divider">
            </li>


            {{-- DELETE --}}
            <li>
                <form
                    action="{{ route('users.delete', $user) }}"
                    method="POST"
                    class="delete-form"
                    data-email="{{ $user->email }}"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="dropdown-item text-danger user-delete-button"
                    >
                        <span
                            class="material-icons align-middle me-2"
                            style="font-size: 18px;"
                        >
                            delete
                        </span>

                        Delete
                    </button>
                </form>
            </li>

        </ul>

    </div>

</td>

    </tr>

@empty

    <x-table-empty
        :colspan="6"
        message="No users found."
    />

@endforelse