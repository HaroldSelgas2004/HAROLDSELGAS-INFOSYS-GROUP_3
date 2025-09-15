<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserControl extends Controller
{
    public function showRegisterForm($role)
    {
        if (!in_array($role, ['student', 'landlord'])) {
            abort(404);
        }
        return view('register', ['role' => $role]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:student,landlord',
            'school_id' => 'nullable|required_if:role,student|string',
            'valid_id' => 'nullable|required_if:role,landlord|string|max:55',
        ]);
        
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;   
        if ($request->role === 'student') {
    $user->school_id = $request->school_id;
} elseif ($request->role === 'landlord') {
    $user->valid_id = $request->valid_id;
}

        $user->save();

        Auth::login($user);

        return $this->redirectToDashboard($user);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectToDashboard(Auth::user());
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
    }

    private function redirectToDashboard(User $user)
    {
        if ($user->role === 'landlord') {
            return redirect()->route('landlord.dashboard');
        }
        return redirect()->route('student.dashboard');
    }
}
