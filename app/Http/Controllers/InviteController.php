<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;

class InviteController extends Controller
{
    public function create()
    {
        $authUser = auth()->user();
        $companies = Company::all();


        if ($authUser->hasRole('SuperAdmin')) {

            $users = User::role('Admin')->get();

            return view('users.invite', [
                'companies' => $companies,
                'users' => $users,
            ]);
        }


        if ($authUser->hasRole('Admin')) {

            $users = User::where('company_id', $authUser->company_id)
                ->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['Admin', 'Member']);
                })
                ->get();

            return view('users.invite', [
                'companies' => $companies,
                'users' => $users,
            ]);
        }

        abort(403, 'You are not allowed to invite users.');
    }

    public function accept($token)
    {
        $invitation = Invitation::where('token', $token)->where('accepted', false)->first();

        if (!$invitation) {
            return redirect('/dashboard')->withErrors(['error' => 'Invalid or expired invitation.']);
        }

        $user = User::findOrFail($invitation->user_id);

        $user->company_id = $invitation->company_id;
        $user->save();

        $user->syncRoles([$invitation->role]);

        $invitation->accepted = true;
        $invitation->save();

        return redirect('/dashboard')->with('success', 'Invitation accepted successfully.');
    }


    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'company_id' => 'required|exists:companies,id',
            'role'       => 'required|in:Admin,Member',
        ]);

        $authUser  = auth()->user();
        $company   = Company::findOrFail($request->company_id);
        $targetUser = User::findOrFail($request->user_id);


        if ($authUser->hasRole('SuperAdmin')) {
            if ($request->role !== 'Admin') {
                return back()->withErrors(['error' => 'SuperAdmin can only assign Admin role.']);
            }
        }

        if ($authUser->hasRole('Admin')) {
            if ($authUser->company_id !== $company->id) {
                return back()->withErrors(['error' => 'You can only assign users to your own company.']);
            }
        }

        $invitation = Invitation::create([
            'user_id' => $targetUser->id,
            'company_id' => $company->id,
            'role' => $request->role,
            'token' => \Str::random(40),
        ]);

        return back()->with('success', 'Invitation created. User must accept.');
    }
}
