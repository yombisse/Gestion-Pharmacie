<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Affiche la liste des utilisateurs présents dans la base.
     */
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        return view('users.index', compact('users'));
    }

    /**
     * Affiche le formulaire d'ajout d'un nouvel utilisateur.
     */
    public function create()
    {
        $roles = Role::pluck('name');
        return view('users.create', compact('roles'));
    }

    /**
     * Enregistre un nouvel utilisateur dans la base.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|string|exists:roles,name',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->firstname = $request->firstname;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('status', 'Utilisateur ajouté avec succès.');
    }

    /**
     * Affiche le formulaire de modification d'un utilisateur.
     */
    public function edit(User $user)
    {
        $roles = Role::pluck('name');
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Met à jour un utilisateur existant.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|string|exists:roles,name',
        ]);

        $user->name = $request->name;
        $user->firstname = $request->firstname;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('status', 'Utilisateur modifié avec succès.');
    }

    /**
     * Supprime un utilisateur.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('status', 'Utilisateur supprimé avec succès.');
    }

    public function login_form(Request $request) {
        if ($request->session()->get('user')) {
            return redirect("/profile_personnel")->with("status", "Vous êtes déjà connecté(e).");
        }
        return view("auth.login");
    }

    public function register_form(Request $request) {
        if ($request->session()->get('user')) {
            return redirect("/profile_personnel")->with("status", "Vous êtes déjà connecté(e).");
        }
        return view("auth.register");
    }

    public function admin_board() {
        return view("auth.admin_board");
    }

    public function profile() {
        return view("auth.profile_personnel");
    }

    public function gestionnaire() {
        return view("auth.gestionnaire_vente");
    }

    public function save_form(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'firstname'=>'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->firstname = $request->firstname;
        $user->email = $request->email;
        $user->password = bcrypt($request->password); // hachage du mot de passe
        $user->save();

        $user->assignRole('client'); // Assigne le rôle via Spatie

        return redirect('/login')->with('status', 'Inscription faite avec succès.');
    }

    public function save_login_form(Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:8',
    ]);

    $user = User::where('email', $request->input('email'))->first();

    if ($user && Hash::check($request->input('password'), $user->password)) {
        Auth::login($user); // Connexion via Auth

        // Redirection selon le rôle
        if ($user->hasRole('admin')) {
            return redirect('/admin');
        } elseif ($user->hasRole('employee')) {
            return redirect('/employee');
        } elseif ($user->hasRole('client')) {
            return redirect('/profile_personnel');
        } else {
            Auth::logout();
            return redirect('/login')->withErrors("Aucun rôle défini pour cet utilisateur.");
        }
    } else {
        return back()->with('status', 'Identifiants incorrects.');
    }
}


    public function createAdminUser() {
        return view('auth.create');
    }

    public function storeAdminUser(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|string|min:8',
            'role' => 'required|string',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        $user->assignRole($request->role); // Attribution du rôle

        return redirect()->back()->with('status', 'Utilisateur créé avec succès');
    }

    /*public function index(Request $request) {
        $user = Auth::user(); // Utilise le système de session d'Auth Laravel

        if (!$user) {
            return redirect('/login')->withErrors("Vous n'êtes pas connecté.");
        }

        if ($user->hasRole('admin')) {
            return view('auth.admin_board');
        } elseif ($user->hasRole('employee')) {
            return view('auth.gestionnaire_vente');
        } elseif ($user->hasRole('client')) {
            return view('auth.profile_personnel');
        } else {
            Auth::logout();
            return redirect('/login')->withErrors("Aucun rôle défini pour cet utilisateur.");
        }
    } */
}
