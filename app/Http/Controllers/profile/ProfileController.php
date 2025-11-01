<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // ✅ ADICIONAR

class ProfileController extends Controller
{
    use AuthorizesRequests; // ✅ ADICIONAR ESTE TRAIT
    
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Exibe a página de perfil de um usuário
     */
    public function show(User $user): View
    {
        $profileData = $this->userService->getProfileData($user);

        return view('profile.show', [
            'user' => $user,
            'likedMovies' => $profileData['likedMovies'],
            'watchlistMovies' => $profileData['watchlistMovies'],
            'likedGames' => $profileData['likedMovies'],
            'watchlistGames' => $profileData['watchlistGames'],
            'reviews' => $profileData['reviews'],
        ]);
    }

    /**
     * Exibe o formulário de edição do perfil
     */
    public function edit(User $user): View
    {
        // Garante que apenas o próprio usuário possa editar seu perfil
        $this->authorize('update', $user);

        return view('profile.edit', compact('user'));
    }

    /**
     * Atualiza o perfil do usuário
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // Garante que apenas o próprio usuário possa atualizar seu perfil
        $this->authorize('update', $user);

        // Validação dos dados
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'arroba' => [
                'required',
                'string',
                'regex:/^[a-zA-Z0-9_]{3,20}$/',
                Rule::unique('table_users', 'arroba')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('table_users', 'email')->ignore($user->id),
            ],
            'bio' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ], [
            // Mensagens de erro personalizadas
            'name.required' => 'O nome é obrigatório.',
            'name.max' => 'O nome deve ter no máximo 255 caracteres.',
            
            'arroba.required' => 'O nome de usuário é obrigatório.',
            'arroba.regex' => 'O nome de usuário deve conter apenas letras, números e underscore.',
            'arroba.unique' => 'Este nome de usuário já está em uso.',
            
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email deve ser válido.',
            'email.unique' => 'Este email já está em uso.',
            
            'bio.max' => 'A bio deve ter no máximo 500 caracteres.',
            
            'profile_picture.image' => 'O arquivo deve ser uma imagem.',
            'profile_picture.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'profile_picture.max' => 'A imagem deve ter no máximo 5MB.',
            
            'current_password.required_with' => 'Informe a senha atual para alterar a senha.',
            
            'new_password.min' => 'A nova senha deve ter no mínimo 8 caracteres.',
            'new_password.confirmed' => 'As senhas não conferem.',
        ]);

        // Atualiza os dados básicos
        $user->name = $validated['name'];
        $user->arroba = $validated['arroba'];
        $user->email = $validated['email'];
        $user->bio = $validated['bio'] ?? null;

        // Atualiza a foto de perfil se fornecida
        if ($request->hasFile('profile_picture')) {
            // Remove a foto antiga se existir
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Salva a nova foto
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        // Atualiza a senha se fornecida
        if ($request->filled('new_password')) {
            // Verifica a senha atual
            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'A senha atual está incorreta.'])
                    ->withInput();
            }

            $user->password = Hash::make($request->new_password);
        }

        // Salva as alterações
        $user->save();

        return redirect()
            ->route('profile.show', $user->arroba)
            ->with('success', 'Perfil atualizado com sucesso!');
    }
}