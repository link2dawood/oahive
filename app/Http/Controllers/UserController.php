<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\User;
use App\Models\KeyWord;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function list()
    {
        $users = User::where('role', 'user')->get(); // Assuming you have a role field to filter admins
        return view('users.list', compact('users'));
    }

    public function usercreate()
    {
        return view('users.create');
    }
    public function userstore(Request $request)
    {
 $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'mobile' => 'required|string|max:20|unique:users,mobile',
        'password' => 'required|string|min:6',
    ]);

    // Create user
    $user = new User();
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->mobile = $validated['mobile'];
    $user->password = Hash::make($validated['password']); // Always hash passwords
    $user->save();

    return redirect(url('/users'))->with('success', 'User created successfully!');

    }

    public function useredit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function userupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:20|unique:users,mobile,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        // Update user fields
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->mobile = $validated['mobile'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return redirect(url('/users'))->with('success', 'User updated successfully!');
    }

public function userdelete($id)
{
    $user = User::findOrFail($id);

    // Delete related campaigns
    $user->campaigns()->delete();
    $user->contextualcampaigns()->delete();

    // Now delete the user
    $user->delete();

    return redirect(url('/users'))->with('success', 'User and related campaigns deleted successfully!');
}


}
