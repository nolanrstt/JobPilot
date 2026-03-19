<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all(); // récupère tous les utilisateurs
        return view('dashboard', compact('users'));
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Candidat');
        });
        
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:Candidat,Entreprise,Admin',
        ]);

        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Rôle mis à jour !');
    }
}
