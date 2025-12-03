<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Http\Requests\UsersRequestValidation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class UsersController extends Controller
{
    public function index()
    {
        // Query with pagination, not all()
        $users = User::with('roles')->paginate(10);

        // Return the users index view with users data
        return view('management.users.index', compact('users'));
    }

    public function addUser()
    {
        // Fetch all roles from Spatie Role model
        $roles = Role::all();

        // Return the add-userList view with roles data
        return view('management.users.add-userList', compact('roles'));
    }

    // Function GET Data Users for DataTable AJAX
    public function getData()
    {   
        // Fetch all users with their roles
        $users = User::with('roles')->get();

        // Format users data for DataTable
        $formattedUsers = $users->map(function ($user) {
            $roleName = $user->roles->pluck('name')->implode(', ');

            // fallback: jika tidak ada role dari relasi Spatie, ambil kolom `role` dari tabel users
            if (empty($roleName) && isset($user->role)) {
                $roleName = $user->role;
            }

            // Format timestamps dengan format yang lebih user-friendly
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $roleName ?: 'N/A',
                'plan' => $user->plan ?? 'Free',
                'status' => $user->status ?? 'Active',
                'created_at' => $user->created_at ? $user->created_at->format('M j, Y g:i A') : 'N/A',
                'updated_at' => $user->updated_at ? $user->updated_at->format('M j, Y g:i A') : 'N/A',
                'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/images/default-avatar.png'),
            ];
        });

        // Return JSON response
        return response()->json($formattedUsers);
    }

    // Other methods like store, edit, update, delete can be added here
    public function store(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', 'min:8', Rules\Password::defaults()],
            'role' => 'required|string|in:Super-Admin,Teacher,Teacher-Assistant,Student',
            'plan' => 'nullable|string|in:Free,Premium,Super-Premium',
            'status' => 'nullable|string|in:Active,Pending,Inactive',
            'avatar' => 'nullable|image|max:2048',
            'client_timezone' => 'nullable|string|max:100',
            'client_time' => 'nullable|string',
        ]);

        // DEBUG: Log incoming time data
        Log::info('User Create - Time Data', [
            'client_timezone' => $validatedData['client_timezone'] ?? 'not provided',
            'client_time' => $validatedData['client_time'] ?? 'not provided',
            'plan' => $validatedData['plan'] ?? 'not provided',
            'status' => $validatedData['status'] ?? 'not provided',
            'server_time' => now()->toString(),
            'server_timezone' => config('app.timezone'),
        ]);

        // Parse client time to determine created_at
        $createdAt = $this->parseClientTime(
            $validatedData['client_time'] ?? null,
            $validatedData['client_timezone'] ?? null
        );

        // Create new user
        $userData = [
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];

        // Add Plan If Provided
        if (!empty($validatedData['plan'])) {
            $userData['plan'] = $validatedData['plan'];
        }

        // Add Status If Provided
        if (!empty($validatedData['status'])) {
            $userData['status'] = $validatedData['status'];
        }

        $user = User::create($userData);

        // Assign role to user
        $user->assignRole($validatedData['role']);

        // Handle avatar upload if provided
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
            $user->save();
        }

        // Return JSON response for AJAX request
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User created successfully.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'plan' => $user->plan ?? 'Free',
                    'status' => $user->status ?? 'Active',
                ],
                'created_at_formatted' => $createdAt->format('M j, Y g:i A'),
                'timezone_used' => $validatedData['client_timezone'] ?? config('app.timezone'),
                'debug' => [
                    'client_time_received' => $validatedData['client_time'] ?? null,
                    'client_timezone_received' => $validatedData['client_timezone'] ?? null,
                    'final_created_at' => $createdAt->toString(),
                    'final_created_at_utc' => $createdAt->utc()->toString(),
                ]
            ], 201);
        }

        return redirect()->route('super-admin.users')->with('success', 'User created successfully.');
    }

    // Function Edit Users
    public function edit($id)
    {   
        try {
            // Find user by ID
            $user = User::find($id);
            
            // Check if user exists
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }
            
            // Return user data as JSON response
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'plan' => $user->plan ?? 'Free',
                    'status' => $user->status ?? 'Active',
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Edit user error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error while loading user data'
            ], 500);
        }
    }

    // Function UPDATE Users
    public function update(Request $request, $id)
    {
        // Validate incoming request data 
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => ['nullable', 'string', 'min:8', Rules\Password::defaults()],
            'plan' => 'nullable|string|in:Free,Premium,Super-Premium',
            'status' => 'nullable|string|in:Active,Pending,Inactive',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'client_timezone' => 'nullable|string|max:100',
            'client_time' => 'nullable|string',
            'client_datetime' => 'nullable|string',
        ]);

        try {
            // Find user
            $user = User::findOrFail($id);

            // DEBUG: Log incoming time data
            Log::info('User Update - Time Data', [
                'user_id' => $id,
                'client_timezone' => $validatedData['client_timezone'] ?? 'not provided',
                'client_time' => $validatedData['client_time'] ?? 'not provided',
                'client_datetime' => $validatedData['client_datetime'] ?? 'not provided',
                'server_time' => now()->toString(),
            ]);

            // Determine updated_at time
            $updatedAt = $this->parseClientTime(
                $validatedData['client_time'] ?? null,
                $validatedData['client_timezone'] ?? null
            );

            // Update user data
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            $user->plan = $validatedData['plan'] ?? $user->plan;
            $user->status = $validatedData['status'] ?? $user->status;
            $user->updated_at = $updatedAt;
            
            // Update password only if provided
            if (!empty($validatedData['password'])) {
                $user->password = Hash::make($validatedData['password']);
            }

            // Handle avatar upload if provided
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $avatarPath;
            }

            $user->save();

            // Return JSON response for AJAX request
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'plan' => $user->plan ?? 'Free',
                    'status' => $user->status ?? 'Active',
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'updated_at' => $updatedAt->format('Y-m-d H:i:s'),
                    'updated_at_formatted' => $updatedAt->format('M j, Y g:i A'),
                ],
                'timezone_used' => $validatedData['client_timezone'] ?? config('app.timezone'),
                'debug' => [
                    'client_time_received' => $validatedData['client_time'] ?? null,
                    'client_timezone_received' => $validatedData['client_timezone'] ?? null,
                    'final_updated_at' => $updatedAt->toString(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Update user error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error while updating user'
            ], 500);
        }
    }

    // Function DELETE user
    public function delete($id)
    {   
        // Find user
        $user = User::find($id);
        
        // Check if user exists
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        // Delete user
        $user->delete();
        
        // Return JSON response
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    // SIMPLE APPROACH: Use client time directly without conversion
    private function parseClientTime($clientTime, $clientTimezone)
    {
        try {
            Log::info('SIMPLE Approach - Input', [
                'client_time' => $clientTime,
                'client_timezone' => $clientTimezone
            ]);

            // If client time is provided, use it directly
            if ($clientTime) {
                // Parse client time directly
                $carbonTime = Carbon::parse($clientTime);
                Log::info('SIMPLE Approach - Result', [
                    'parsed_time' => $carbonTime->toString(),
                    'formatted' => $carbonTime->format('M j, Y g:i A')
                ]);
                return $carbonTime;
            }

            // Fallback to server time if no client time provided
            return now();
            
        } catch (\Exception $e) {
            Log::warning('SIMPLE Approach failed: ' . $e->getMessage());
            return now();
        }
    }
}