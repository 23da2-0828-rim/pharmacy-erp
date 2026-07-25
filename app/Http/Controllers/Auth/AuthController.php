<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view("auth.login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "username" => ["required", "string"],
            "password" => ["required", "string"],
        ]);

        $user = User::where("username", $credentials["username"])
            ->orWhere("email", $credentials["username"])
            ->first();

        if (! $user || ! Hash::check($credentials["password"], $user->password)) {
            throw ValidationException::withMessages([
                "username" => "The provided credentials do not match our records.",
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                "username" => "Your account has been deactivated. Contact the admin.",
            ]);
        }

        Auth::login($user, $request->boolean("remember"));
        $request->session()->regenerate();

        return redirect()->intended(route("dashboard"));
    }

    public function showRegister()
    {
        return view("auth.register");
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            "full_name" => ["required", "string", "max:255"],
            "username" => ["required", "string", "max:255", "unique:users,username"],
            "email" => ["required", "string", "email", "max:255", "unique:users,email"],
            "contact_number" => ["nullable", "string", "max:20"],
            "password" => ["required", "string", "min:8", "confirmed"],
        ]);

        $user = User::create([
            "full_name" => $validated["full_name"],
            "username" => $validated["username"],
            "email" => $validated["email"],
            "contact_number" => $validated["contact_number"] ?? null,
            "password" => Hash::make($validated["password"]),
            // First registered user becomes admin, everyone after defaults to cashier
            "role" => User::count() === 0 ? "admin" : "cashier",
        ]);

        Auth::login($user);

        return redirect()->route("dashboard");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route("login");
    }
}
