<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $role = $request->string('role')->toString();

        $users = User::query()
            ->withCount('sales')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role === 'admin', fn ($query) => $query->where('role', 'admin'))
            ->when($role === 'cashier', fn ($query) => $query->where('role', 'cashier'))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('usuarios.index', compact('users', 'search', 'role'));
    }

    public function create(): View
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request, null);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'avatar' => $data['avatar'] ?? null,
            'quick_login' => $request->boolean('quick_login'),
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', "Empleado {$user->name} registrado correctamente.");
    }

    public function edit(User $user): View
    {
        return view('usuarios.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validatedData($request, $user);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $oldAvatar = $user->avatar;

        $user->fill($data);
        $user->role = $request->input('role');
        $user->quick_login = $request->boolean('quick_login');

        if ($user->isDirty('avatar') && $oldAvatar && str_starts_with($oldAvatar, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $oldAvatar));
        }

        $user->save();

        return redirect()
            ->route('usuarios.index')
            ->with('success', "Empleado {$user->name} actualizado correctamente.");
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No se puede eliminar al último administrador del sistema.');
        }

        if ($user->id === auth()->id()) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta desde aquí.');
        }

        if ($user->sales()->exists()) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No se puede eliminar un empleado que tiene ventas asociadas.');
        }

        $this->deleteAvatar($user);

        $user->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }

    private function validatedData(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'cashier'])],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'quick_login' => ['sometimes', 'boolean'],
        ]);

        if (isset($data['avatar'])) {
            $data['avatar'] = $this->storeAvatar($request->file('avatar'));
        } else {
            unset($data['avatar']);
        }

        return $data;
    }

    private function storeAvatar($file): string
    {
        $filename = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('avatars', $filename, 'public');

        return Storage::url($path);
    }

    private function deleteAvatar(User $user): void
    {
        if (! empty($user->avatar) && str_starts_with($user->avatar, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->avatar));
        }
    }
}
