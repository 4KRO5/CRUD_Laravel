<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:admin,user'],
        ], [
            'string' => 'El campo :attribute debe ser texto.',
            'max.string' => 'El campo :attribute no debe tener más de :max caracteres.',
            'in' => 'El campo :attribute seleccionado no es válido.',
        ], [
            'search' => 'búsqueda',
            'role' => 'rol',
        ]);

        $users = User::query()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, fn ($query, string $role) => $query->where('role', $role))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $rows = UserResource::collection($users)->resolve();

        return view('admin.users.index', compact('users', 'rows', 'filters'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.users.create', [
            'roles' => $this->roles(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        try {
            $user = User::create($request->validated());

            Log::channel('structured')->info('admin.user.created', [
                'admin_id' => $request->user()->id,
                'user_id' => $user->id,
            ]);

            return redirect()->route('admin.users.index')->with('status', 'Usuario creado correctamente.');
        } catch (Throwable $exception) {
            Log::channel('structured')->error('admin.user.create_failed', [
                'admin_id' => $request->user()->id,
                'error' => $exception->getMessage(),
            ]);

            report($exception);

            return back()->withInput()->withErrors(['general' => 'No se pudo crear el usuario. Intenta nuevamente.']);
        }
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.edit', [
            'managedUser' => $user,
            'roles' => $this->roles(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->user()->is($user) && $data['role'] !== User::ROLE_ADMIN) {
                return back()->withInput()->withErrors(['role' => 'No puedes quitarte el rol administrador a ti mismo.']);
            }

            if (blank($data['password'] ?? null)) {
                unset($data['password']);
            }

            $user->update($data);

            Log::channel('structured')->info('admin.user.updated', [
                'admin_id' => $request->user()->id,
                'user_id' => $user->id,
            ]);

            return redirect()->route('admin.users.index')->with('status', 'Usuario actualizado correctamente.');
        } catch (Throwable $exception) {
            Log::channel('structured')->error('admin.user.update_failed', [
                'admin_id' => $request->user()->id,
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            report($exception);

            return back()->withInput()->withErrors(['general' => 'No se pudo actualizar el usuario. Intenta nuevamente.']);
        }
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        try {
            $userId = $user->id;
            $user->delete();

            Log::channel('structured')->warning('admin.user.deleted', [
                'admin_id' => $request->user()->id,
                'user_id' => $userId,
            ]);

            return redirect()->route('admin.users.index')->with('status', 'Usuario eliminado correctamente.');
        } catch (Throwable $exception) {
            Log::channel('structured')->error('admin.user.delete_failed', [
                'admin_id' => $request->user()->id,
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            report($exception);

            return back()->withErrors(['general' => 'No se pudo eliminar el usuario. Intenta nuevamente.']);
        }
    }

    /**
     * @return array<string, string>
     */
    private function roles(): array
    {
        return [
            User::ROLE_ADMIN => 'Administrador',
            User::ROLE_USER => 'Usuario',
        ];
    }
}
