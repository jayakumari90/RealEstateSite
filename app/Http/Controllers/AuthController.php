<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Agent;
use App\Models\Builder;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect('/dashboard')->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);
        // dd($request->all());
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'country' => $request->country,
            'role_id' => $request->role,
            'phone'    => $request->phone,
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Welcome to NestVault, ' . $user->name . '!');
    }
    
    // ================= AGENT =================

    public function showAgentForm()
    {
        return view('auth.agentRegister');
    }

    public function registerAgent(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'agent'
        ]);

        // Create Agent Profile
        Agent::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'license_number' => $request->license_number,
            'experience' => $request->experience,
        ]);

        return redirect()->back()->with('success', 'Agent Registered Successfully');
    }


    // ================= BUILDER =================

    public function showBuilderForm()
    {
        return view('auth.builderRegister');
    }

    public function registerBuilder(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // Create User
        $user = User::create([
            'name' => $request->company_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'builder'
        ]);

        // Create Builder Profile
        Builder::create([
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'registration_number' => $request->registration_number,
            'project_type' => $request->project_type,
        ]);

        return redirect()->back()->with('success', 'Builder Registered Successfully');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
