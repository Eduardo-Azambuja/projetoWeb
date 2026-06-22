<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LegacyUserController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with('perfil')->orderBy('id')->get();
        return view('legacy.index', compact('usuarios'));
    }

    public function create()
    {
        return view('legacy.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'senha' => 'required|string|min:6',
            'perfil_nome' => 'nullable|string|max:255',
            'perfil_descricao' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $perfil = null;
            if (($data['perfil_nome'] ?? '') !== '' || ($data['perfil_descricao'] ?? '') !== '') {
                $perfil = Perfil::create([
                    'nome' => $data['perfil_nome'] ?? '',
                    'descricao' => $data['perfil_descricao'] ?? null,
                ]);
            }

            Usuario::create([
                'nome' => $data['nome'],
                'email' => $data['email'],
                'senha' => Hash::make($data['senha']),
                'perfil_id' => $perfil?->id,
            ]);
        });

        return redirect()->route('legacy.index');
    }

    public function edit(Request $request, $id = null)
    {
        $sessionId = $request->session()->get('legacy_user_id');
        $idToLoad = $id ?? $sessionId;
        if ($idToLoad === null) {
            return redirect()->route('legacy.login');
        }

        $usuario = Usuario::with('perfil')->findOrFail($idToLoad);
        return view('legacy.edit', compact('usuario'));
    }

    public function update(Request $request, $id = null)
    {
        $sessionId = $request->session()->get('legacy_user_id');
        $idToUpdate = $id ?? $sessionId;
        if ($idToUpdate === null) {
            return redirect()->route('legacy.login');
        }

        $usuario = Usuario::with('perfil')->findOrFail($idToUpdate);

        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'senha' => 'nullable|string|min:6',
            'perfil_nome' => 'nullable|string|max:255',
            'perfil_descricao' => 'nullable|string',
        ]);

        DB::transaction(function () use ($usuario, $data) {
            $usuario->nome = $data['nome'];
            $usuario->email = $data['email'];
            if (!empty($data['senha'])) {
                $usuario->senha = Hash::make($data['senha']);
            }

            if ($usuario->perfil) {
                $usuario->perfil->update([
                    'nome' => $data['perfil_nome'] ?? $usuario->perfil->nome,
                    'descricao' => $data['perfil_descricao'] ?? $usuario->perfil->descricao,
                ]);
            } elseif (($data['perfil_nome'] ?? '') !== '' || ($data['perfil_descricao'] ?? '') !== '') {
                $perfil = Perfil::create([
                    'nome' => $data['perfil_nome'] ?? '',
                    'descricao' => $data['perfil_descricao'] ?? null,
                ]);
                $usuario->perfil_id = $perfil->id;
            }

            $usuario->save();
        });

        return redirect()->route('legacy.index');
    }

    public function admin(Request $request)
    {
        $usuarios = Usuario::with('perfil')->orderBy('id')->get();
        $message = $request->session()->get('legacy_message', '');
        $messageType = $request->session()->get('legacy_message_type', '');
        // clear flash
        $request->session()->forget(['legacy_message', 'legacy_message_type']);

        return view('legacy.admin', compact('usuarios', 'message', 'messageType'));
    }

    public function destroy(Request $request, $id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return redirect()->route('legacy.admin')->with(['legacy_message' => 'Usuário não encontrado.', 'legacy_message_type' => 'error']);
        }

        $perfilId = $usuario->perfil_id;

        try {
            $usuario->delete();

            if ($perfilId !== null) {
                $count = Usuario::where('perfil_id', $perfilId)->count();
                if ($count === 0) {
                    Perfil::where('id', $perfilId)->delete();
                }
            }

            return redirect()->route('legacy.admin')->with(['legacy_message' => 'Usuário excluído com sucesso.', 'legacy_message_type' => 'success']);
        } catch (\Exception $e) {
            return redirect()->route('legacy.admin')->with(['legacy_message' => 'Erro ao excluir usuário: ' . $e->getMessage(), 'legacy_message_type' => 'error']);
        }
    }
}
