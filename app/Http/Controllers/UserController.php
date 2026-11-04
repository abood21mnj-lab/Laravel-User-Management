<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function success(string $message, string $route, array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)
            ->with('success', $message);
    }

    private function failure(string $message, string $route, array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)
            ->with('error', $message);
    }

    public function index(Request $request): View|RedirectResponse
    {
        $allowedQueryParameters = ['search', 'status', 'per_page', 'page'];
        $unknownQueryParameters = array_diff(
            array_keys($request->query()),
            $allowedQueryParameters
        );

        if ($unknownQueryParameters !== []) {
            return redirect()->route('users.index')
                ->with('error', 'Invalid search or pagination parameters.');
        }

        $validator = Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', 'active', 'banned'])],
            'per_page' => ['nullable', Rule::in(['10', '20', '50'])],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('users.index')
                ->withErrors($validator)
                ->with('error', 'Invalid search or pagination parameters.');
        }

        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $perPage = (int) $request->query('per_page', 10);

        $query = User::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "{$search}%")
                    ->orWhere('email', 'like', "{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $users = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('users.index', compact(
            'users',
            'search',
            'status',
            'perPage'
        ));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s()]+$/',
                'unique:users,phone',
            ],
            'password' => ['required', 'string', 'min:8'],
        ]);

        try {
            User::create($data);

            return $this->success(
                'User created successfully.',
                'users.index'
            );
        } catch (QueryException $e) {
            report($e);

            return back()->withInput($request->except('password'))
                ->with('error', 'Unable to create the user.');
        }
    }

    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s()]+$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        try {
            $user->update($data);

            return $this->success(
                'User updated successfully.',
                'users.show',
                ['user' => $user->id]
            );
        } catch (QueryException $e) {
            report($e);

            return back()->withInput($request->except('password'))
                ->with('error', 'Unable to update the user.');
        }
    }

    public function destroy(User $user): RedirectResponse
    {
        try {
            $user->delete();

            return $this->success(
                'User deleted successfully.',
                'users.index'
            );
        } catch (QueryException $e) {
            report($e);

            return $this->failure(
                'Unable to delete the user.',
                'users.index'
            );
        }
    }

    public function ban(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'ban_reason' => ['required', 'string', 'max:1000'],
        ]);

        if ($user->status === 'banned') {
            return $this->failure(
                'This user is already banned.',
                'users.show',
                ['user' => $user->id]
            );
        }

        try {
            $user->update([
                'status' => 'banned',
                'ban_reason' => $data['ban_reason'],
                'banned_at' => now(),
            ]);

            return $this->success(
                'User banned successfully.',
                'users.show',
                ['user' => $user->id]
            );
        } catch (QueryException $e) {
            report($e);

            return $this->failure(
                'Unable to ban this user.',
                'users.show',
                ['user' => $user->id]
            );
        }
    }

    public function unban(User $user): RedirectResponse
    {
        if ($user->status !== 'banned') {
            return $this->failure(
                'This user is not banned.',
                'users.show',
                ['user' => $user->id]
            );
        }

        try {
            $user->update([
                'status' => 'active',
                'ban_reason' => null,
                'banned_at' => null,
            ]);

            return $this->success(
                'User unbanned successfully.',
                'users.show',
                ['user' => $user->id]
            );
        } catch (QueryException $e) {
            report($e);

            return $this->failure(
                'Unable to unban this user.',
                'users.show',
                ['user' => $user->id]
            );
        }
    }
}
