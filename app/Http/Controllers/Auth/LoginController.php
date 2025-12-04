<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Este controlador gerencia a autenticação dos usuários e redireciona
    | para a página inicial após o login. Também trata o logout corretamente.
    |
    */

    use AuthenticatesUsers;

    /**
     * Para onde redirecionar após login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Construtor.
     *
     * Aplica middleware:
     * - 'guest' para todas as rotas, exceto logout
     * - 'auth' apenas para logout
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Logout personalizado.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function logout(Request $request)
    {
        // Desconecta o usuário
        $this->guard()->logout();

        // Limpa a sessão
        $request->session()->flush();
        $request->session()->regenerate();

        // Redireciona para a página de login
        return redirect()->route('login');
    }

    /**
     * Redirecionamento pós-login baseado em roles (Spatie/Permission).
     *
     * Opcional: se você quiser redirecionar admins para outra rota
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard'); // Ajuste conforme sua rota
        }

        return redirect()->intended($this->redirectTo);
    }
}
