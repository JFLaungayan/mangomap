<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        #validates the passed data from the form and uses the stated rules for each one
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:Admin,Staff'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);
        
        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', "User Created Successfully.");
    }

    public function index(Request $request)
    {
        $query = User::query()
            ->whereKeyNot(Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

$users = $query
    ->paginate(10)
    ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('users.partials.user-rows', compact('users'))->render(),
                'pagination' => view('components.table-pagination', [
                    'paginator' => $users,
                    'ajax' => true,
                ])->render(),
            ]);
        }

        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        # Rule:unique is equivalent to unique:users,username that checks if the submitted data already exist in the database though ->ignore adds
        # another logic that ignores the $user->id which makes it convenient for updating/editing
        $validated = $request->validate([
            'updated_at' => ['required', 'date'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id),],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id),],
            'role' => ['required', 'in:Admin,Staff'],
            'status' => ['required', 'in:Active,Inactive']
        ]);

        $conflict = DB::transaction(function () use ($user, &$validated) {
            $current = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($current->updated_at->toISOString() !== \Illuminate\Support\Carbon::parse($validated['updated_at'])->toISOString()) {
                return true;
            }

            unset($validated['updated_at']);
            $current->update($validated);

            return false;
        });

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['conflict' => 'This user was changed by someone else. Reload the page before saving.']);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User Updated Successfully.');
    }

    public function delete(User $user)
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User Deleted Successfully.',
        ]);
    }
}
