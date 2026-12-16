<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Lista todos los usuarios para el panel de administración.
     */
    public function index()
    {
        $users = User::with('listings')->latest()->get();

        return view('admin.users.index', compact('users'));
    }

    
    /**
    * Bloquea o habilita la cuenta de un usuario.
    */
    public function toggleBlock(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'No se puede bloquear a un administrador.');
        }

        $user->is_blocked = ! $user->is_blocked;
        $user->save();

        if ($user->is_blocked) {
            $message = 'Bloqueaste la cuenta de '.$user->name.'.';
        } else {
            $message = 'Habilitaste la cuenta de '.$user->name.'.';
        }

        return redirect()->route('admin.users.index')->with('success', $message);
    }
}