<?php

namespace App\Http\Controllers\Api\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\LoginRequest;
use App\Http\Resources\Admin\Auth\LoginResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(LoginRequest $request) {
        $user = User::where('email', $request->email)->first();

        if (!$user || !$this->validateLogin($user, $request->password)) {
            return response()->json(['message' => 'Credenciais incorretas.'], 401);
        }

        $user->token = $user->createToken('api-token')->plainTextToken;

        return new LoginResource($user);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout realizado com sucesso.'
        ]);
    }

    private function validateLogin(User $user, string $password): bool {
        return Hash::check($password, $user->password);
    }
}