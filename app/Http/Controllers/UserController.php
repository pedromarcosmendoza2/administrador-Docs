<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        $departamentos = Departamento::all();
        $roles = ['admin', 'direccion', 'usuario']; // Roles permitidos
        return view('users.create', compact('departamentos', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|in:admin,direccion,usuario',
            'departamento_id' => 'nullable|exists:departamentos,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'departamento_id' => $request->departamento_id,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente');
    }
    public function index()
    {
        $users = User::with('departamento')->paginate(10); // Paginación de 10 por página
        return view('users.index', compact('users'));
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // (Opcional) Evitar que un admin se elimine a sí mismo
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('success', 'No puedes eliminar tu propio usuario');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario eliminado correctamente');
    }


}
