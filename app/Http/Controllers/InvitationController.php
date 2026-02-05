<?php 

namespace App\Http\Controllers;

use App\Mail\CompanyInvitationMail;

use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class InvitationController extends Controller
{

public function inviteMember(Request $request, $companyId)
{
    $request->validate([
        'email' => 'required|email',
        'role' => 'required|in:admin,member,hr_manager,recruiter,intern,recruiter,',
    ]);

    $token = Str::random(40);

    $invitation = Invitation::create([
        'company_id' => $companyId,
        'email' => $request->email,
        'role' => $request->role,
        'token' => $token,
        'status' => 'pending',
        'expires_at' => Carbon::now()->addDays(7),
    ]);

    // If user already registered -> attach directly and mark accepted
    $user = User::where('email', $request->email)->first();
    if ($user) {
        // Prevent duplicate attach
        if (!$user->companies()->where('companies.id', $companyId)->exists()) {
            $user->companies()->attach($companyId, ['role' => $request->role]);
        }
        $invitation->update(['status' => 'accepted']);
    } else {
        // send invitation email
        Mail::to($request->email)->send(new CompanyInvitationMail($invitation));
    }

    return back()->with('success', 'Invitation processed (sent or added).');
}

public function accept($token)
{
    $invitation = Invitation::where('token', $token)
        ->where('status', 'pending')
        ->where('expires_at', '>', now())
        ->firstOrFail();

    // Redirect to your signup page with query params (signup route name is 'register')
    return redirect()->route('register', [
        'email' => $invitation->email,
        'invitation_token' => $invitation->token
    ]);
}


} 