<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Show Login Form
    public function showLogin()
    {
        return view('signin');
    }

    // Handle Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);


        
    // if (Auth::attempt($credentials, $request->remember)) {
    //     $user = Auth::user(); 

    //     if ($user->company_id) {
    //         // User already has a company → go to company dashboard
    //         return redirect()->route('company.dashboard', $user->company_id);
    //     } else {
    //         // No company yet → ask them to create one
    //         return redirect()->route('company.create')
    //                          ->with('info', 'Please create your company to continue.');
    //     }
    // }
    //     return back()->withErrors(['email' => 'Invalid credentials']);
    // }

    if (Auth::attempt($credentials, $request->remember)) {
    $user = Auth::user();

    //  First check if user belongs to a company via pivot (members & admins)
    if ($user->companies()->exists()) {
        $company = $user->companies()->first(); // pick their company
        return redirect()->route('company.dashboard', $company->id);
    }

    //  Then check company_id column (admins who created company)
    if ($user->company_id) {
        return redirect()->route('company.dashboard', $user->company_id);
    }

    //  If no company at all → force create
    return redirect()->route('company.create')
                     ->with('info', 'Please create your company to continue.');
    }
     //  If authentication fails → show error message
    return back()->withErrors([
        'email' => 'Invalid email or password. Please try again.'
    ])->withInput();
}

    // Show Register Form
    // public function showRegister()
    // {
    //     return view('signup');
    // }
    public function showRegister(Request $request)
{
    // $request->email and $request->invitation_token may be present from invite link
    return view('signup', [
        'email' => $request->email ?? null,
        'invitation_token' => $request->invitation_token ?? null
    ]);
}

    // Handle Registration
    // public function register(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|max:255',
    //         'email' => 'required|email|unique:users',
    //         'password' => 'required|confirmed|min:8',
    //     ]);

    //     User::create([
    //         'name' => $validated['name'],
    //         'email' => $validated['email'],
    //         'password' => bcrypt($validated['password'])
    //     ]);

    //     // Auto-login after registration (optional)
    //     Auth::attempt($request->only('email', 'password'));

    //     return redirect()->route('company.create')->with('success', 'Registration successful! Please create your company.');
    // }

    public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|confirmed|min:8',
        'invitation_token' => 'nullable|string'
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password'])
    ]);

    // If there's an invitation token, attach user to the invited company
    if (!empty($validated['invitation_token'])) {
        $invitation = Invitation::where('token', $validated['invitation_token'])
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if ($invitation && $invitation->email === $user->email) {
            $user->companies()->attach($invitation->company_id, ['role' => $invitation->role]);
            $invitation->update(['status' => 'accepted']);
            Auth::login($user);
            return redirect()->route('company.dashboard', $invitation->company_id)
                             ->with('success', 'You joined ' . $invitation->company->name);
        }
    }

    // No invitation — normal signup flow
    Auth::login($user);
    return redirect()->route('company.create')
                 ->with('info', 'Please create your company to continue.');
}

    // Show Profile Page
    public function showProfile()
    {
        return view('profile', ['user' => Auth::user()]);
    }

    // Update Profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|confirmed|min:8'
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    // Handle Logout
  public function logout()
{
    Auth::logout();
    return redirect()->route('login')->with('success', 'You have been logged out successfully.');
}
}