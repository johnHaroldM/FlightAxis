<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use App\Mail\UserCredentials;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
class UserUpdateRoleController extends Controller
{
   public function index(Request $request)
{
    $search = $request->get('search');
    $status = $request->get('status', 'all'); // Default to showing all users

    $users = User::with('role')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        })
        ->when($status !== 'all', function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->orderBy('name')
        ->paginate(10); // Using 10 per page as in the first function

    $roles = Role::all();

    // Maintain search and status parameters in pagination links
    if ($search || $status !== 'all') {
        $users->appends([
            'search' => $search,
            'status' => $status,
        ]);
    }

    return view('UserUpdate.index', compact('users', 'roles', 'search', 'status'));
}


    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::all();
        return view('UserUpdate.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username', 'regex:/^[a-zA-Z0-9_]+$/'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role_id' => ['required', 'exists:roles,id'],
    ], [
        'username.regex' => 'Username can only contain letters, numbers, and underscores.',
        'username.unique' => 'This username is already taken.',
        'email.unique' => 'This email address is already registered.',
    ]);

    // Store the plain password before hashing
    $plainPassword = $request->password;

    $user = User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role_id' => $request->role_id,
    ]);

    // Load the role relationship for the email
    $user->load('role');

    // Send credentials email
    try {
    Log::info('Attempting to send credentials email.', ['email' => $user->email]);

    Mail::to($user->email)->send(new UserCredentials($user, $plainPassword));

    Log::info('Credentials email sent successfully.', ['email' => $user->email]);

    return redirect()->route('users.index')
                    ->with('success', 'User created successfully! Credentials have been sent to their email.');

} catch (\Exception $e) {
    Log::error('Error occurred during email sending.', [
        'message' => $e->getMessage(),
        'email' => $user->email,
        'trace' => $e->getTraceAsString()
    ]);

    return redirect()->route('users.index')
                    ->with('warning', 'User created successfully, but there was an issue sending the credentials email. Please provide the credentials manually.');
}

}

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('UserUpdate.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id, 'regex:/^[a-zA-Z0-9_]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $userData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('users.index')
                        ->with('success', 'User updated successfully!');
    }

    /**
     * Update the specified user's role (AJAX).
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->role_id = $request->role_id;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User role updated successfully',
            'role_name' => $user->role ? $user->role->name : null
        ]);
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting your own account
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                            ->with('error', 'You cannot delete your own account!');
        }

        $user->delete();

        return redirect()->route('users.index')
                        ->with('success', 'User deleted successfully!');
    }

    /**
     * Generate a random password for new users
     */
    public function generatePassword()
    {
        $password = Str::random(12);
        
        return response()->json([
            'password' => $password
        ]);
    }
    
public function toggleStatus(Request $request, User $user)
{
    // Prevent self-deactivation
    if ($user->id === auth()->id()) {
        return response()->json([
            'success' => false,
            'message' => 'You cannot deactivate your own account.'
        ], 403);
    }

    // Log current status
    \Log::info("Before toggle - User {$user->id} status: {$user->status}");

    if ($user->isActive()) {
        $user->deactivate(auth()->id());
        $message = "User {$user->name} has been deactivated.";
        $status = 'inactive';
    } else {
        $user->activate();
        $message = "User {$user->name} has been activated.";
        $status = 'active';
    }

    // Refresh the model to get updated data
    $user->refresh();
    
    // Log after toggle
    Log::info("After toggle - User {$user->id} status: {$user->status}");

    return response()->json([
        'success' => true,
        'message' => $message,
        'status' => $user->status, // Use the actual model status
        'status_text' => ucfirst($user->status)
    ]);
}
}