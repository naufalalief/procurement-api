<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        goto BBY6n; BBY6n: $user = User::with(array("\x72\157\154\x65", "\144\x65\x70\141\x72\164\155\145\x6e\x74"))->where("\x65\155\x61\x69\x6c", $request->email)->first(); goto dLcRo; dLcRo: if (!$user || !Hash::check($request->password, $user->password)) { return response()->json(array("\155\145\x73\x73\x61\x67\x65" => "\x49\156\166\141\x6c\151\144\40\x63\162\145\144\145\156\x74\151\x61\154\x73", "\145\x72\162\x6f\162" => "\105\155\141\151\154\x20\x6f\162\x20\160\x61\x73\x73\x77\x6f\162\144\40\151\x73\40\x69\156\143\x6f\x72\162\x65\143\x74"), 401); } goto r2ZgR; r2ZgR: try { $token = $user->createToken("\141\165\x74\x68\137\x74\157\x6b\145\156")->plainTextToken; return response()->json(array("\155\145\163\163\x61\147\x65" => "\114\x6f\147\151\156\x20\x73\165\143\143\145\163\163\146\x75\154", "\x75\163\145\x72" => array("\151\x64" => $user->id, "\x6e\141\155\x65" => $user->name, "\x65\155\x61\x69\154" => $user->email, "\162\157\x6c\145\137\151\x64" => $user->role_id, "\144\x65\160\x61\x72\164\x6d\x65\x6e\164\137\151\x64" => $user->department_id, "\162\x6f\154\145" => $user->role, "\x64\145\x70\141\162\164\x6d\145\x6e\x74" => $user->department), "\x74\x6f\x6b\145\x6e" => $token), 200); } catch (\Exception $e) { return response()->json(array("\x6d\145\163\163\141\147\x65" => "\x4c\x6f\147\x69\x6e\40\146\141\151\154\x65\x64", "\145\162\162\157\x72" => $e->getMessage()), 500); }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Logout successful'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function profile(Request $request)
    {
        try {
            $user = $request->user()->load(['role', 'department']);

            return response()->json([
                'message' => 'Current user data',
                'user' => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}