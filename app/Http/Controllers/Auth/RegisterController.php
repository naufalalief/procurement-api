<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $roles = Role::all();
        $departments = Department::all();
        return view('auth.register', compact('roles', 'departments'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'department_id' => ['required', 'exists:departments,department_id'],
            'role_id' => ['required', 'exists:roles,role_id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try { $user = User::create(array("\x6e\x61\155\145" => $request->name, "\145\155\x61\151\154" => $request->email, "\x70\141\163\x73\x77\x6f\162\144" => Hash::make($request->password), "\144\x65\160\x61\x72\x74\x6d\145\156\164\137\151\x64" => $request->department_id, "\162\157\154\x65\x5f\x69\x64" => $request->role_id)); $token = $user->createToken("\141\165\x74\x68\137\x74\157\153\145\156")->plainTextToken; return response()->json(array("\155\145\163\163\141\x67\x65" => "\x55\x73\145\162\40\x72\x65\147\151\163\x74\145\x72\x65\144\x20\163\x75\143\x63\145\x73\x73\x66\x75\154\154\x79", "\x75\x73\x65\162" => array("\151\144" => $user->id, "\156\141\x6d\x65" => $user->name, "\145\x6d\141\151\x6c" => $user->email, "\162\x6f\x6c\x65\137\x69\144" => $user->role_id, "\144\x65\x70\141\162\x74\155\x65\156\x74\x5f\151\144" => $user->department_id), "\x74\157\153\x65\156" => $token), 201); } catch (\Exception $e) { return response()->json(array("\x6d\145\x73\163\141\x67\x65" => "\122\145\147\x69\163\x74\162\x61\164\x69\157\x6e\40\146\141\151\x6c\x65\144", "\145\162\162\157\162" => $e->getMessage()), 500); }
    }
}