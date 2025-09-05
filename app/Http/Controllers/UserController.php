<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Mostrar la lista de usuarios
     */
    public function index()
    {
        $this->authorize('ver usuarios');
        
        $users = User::all();
        return view('users.index', compact('users'));
    }
    
    /**
     * Mostrar el formulario para crear un nuevo usuario
     */
    public function create()
    {
        $this->authorize('crear usuarios');
        
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }
    
    /**
     * Almacenar un nuevo usuario
     */
    public function store(Request $request)
    {
        $this->authorize('crear usuarios');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|array',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        $user->syncRoles($request->roles);
        
        return redirect()->route('users.index')
            ->with('success', 'Usuario creado correctamente.');
    }
    
    /**
     * Mostrar un usuario específico
     */
    public function show(User $user)
    {
        $this->authorize('ver usuarios');
        
        return view('users.show', compact('user'));
    }
    
    /**
     * Mostrar el formulario para editar un usuario
     */
    public function edit(User $user)
    {
        $this->authorize('editar usuarios');
        
        $roles = Role::all();
        $userRoles = $user->roles->pluck('name')->toArray();
        
        return view('users.edit', compact('user', 'roles', 'userRoles'));
    }
    
    /**
     * Actualizar un usuario
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('editar usuarios');
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'roles' => 'required|array',
        ];
        
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }
        
        $request->validate($rules);
        
        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        $user->syncRoles($request->roles);
        
        return redirect()->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }
    
    /**
     * Eliminar un usuario
     */
    public function destroy(User $user)
    {
        $this->authorize('eliminar usuarios');
        
        // No permitir eliminar al usuario actual
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }
        
        $user->delete();
        
        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}