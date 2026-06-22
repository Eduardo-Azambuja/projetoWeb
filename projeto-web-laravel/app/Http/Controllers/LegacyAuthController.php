<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LegacyAuthController extends Controller
{
    public function showLogin()
    {
        return view('legacy.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'senha' => 'required|string',
        ]);

        $usuario = Usuario::where('email', $data['email'])->first();
        if ($usuario && (Hash::check($data['senha'], $usuario->senha) || $usuario->senha === $data['senha'])) {
            $request->session()->put('legacy_user_id', $usuario->id);
            return redirect()->route('legacy.index');
        }

        return back()->withErrors(['email' => 'E-mail ou senha incorretos.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget('legacy_user_id');
        $request->session()->flush();
        return redirect()->route('legacy.login');
    }
}
