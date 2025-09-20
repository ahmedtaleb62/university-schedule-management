<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Models\Enseignant;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('Backend.Enseignants.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'specialite' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email' , 'unique:'.Enseignant::class],
            'about' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $enseignant = Enseignant::create([
            'nom' => $request->nom,
            'specialite' => $request->specialite,
            'email' => $request->email,
            'about' => $request->about,
            'image' => $request->image,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($enseignant));

        Auth::guard('enseignant')->login($enseignant);

        return redirect()->route('enseignant.dashboard');
    }
}
