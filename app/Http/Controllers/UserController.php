<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Lista todos os usuários
     */
    public function index()
    {
        $usuarios = User::orderBy('name')->paginate(15);
        return view('users.index', compact('usuarios'));
    }

    /**
     * Mostra o formulário de criação
     */
    public function create()
    {
        $setores = $this->getSetores();
        return view('users.create', compact('setores'));
    }

    /**
     * Salva novo usuário
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:colaborador,gestor,rh'],
            'setor' => ['nullable', 'string', 'max:255'],
        ]);

        // Se for gestor, setor é obrigatório
        if ($validated['role'] === 'gestor' && empty($validated['setor'])) {
            return back()->withErrors(['setor' => 'O setor é obrigatório para gestores.'])->withInput();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'setor' => $validated['setor'] ?? null,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Usuário criado com sucesso!');
    }

    /**
     * Mostra o formulário de edição
     */
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        $setores = $this->getSetores();
        return view('users.edit', compact('usuario', 'setores'));
    }

    /**
     * Atualiza usuário
     */
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $usuario->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:colaborador,gestor,rh'],
            'setor' => ['nullable', 'string', 'max:255'],
        ]);

        // Se for gestor, setor é obrigatório
        if ($validated['role'] === 'gestor' && empty($validated['setor'])) {
            return back()->withErrors(['setor' => 'O setor é obrigatório para gestores.'])->withInput();
        }

        $usuario->name = $validated['name'];
        $usuario->email = $validated['email'];
        $usuario->role = $validated['role'];
        $usuario->setor = $validated['setor'] ?? null;

        if (!empty($validated['password'])) {
            $usuario->password = Hash::make($validated['password']);
        }

        $usuario->save();

        return redirect()->route('users.index')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Remove usuário
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        
        // Não permitir deletar a si mesmo
        if ($usuario->id === auth()->id()) {
            return back()->withErrors(['error' => 'Você não pode deletar seu próprio usuário.']);
        }

        $usuario->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuário removido com sucesso!');
    }

    /**
     * Retorna lista de setores disponíveis
     */
    private function getSetores()
    {
        return [
            'RH' => 'RH',
            'DP' => 'DP',
            'SESMT' => 'SESMT',
            'TI' => 'TI',
            'GESTORES SETORIAIS' => 'GESTORES SETORIAIS',
            'GESTOR IMEDIATO' => 'GESTOR IMEDIATO',
            'DIREÇÃO EQUIPE MULTI' => 'DIREÇÃO EQUIPE MULTI',
        ];
    }
}
