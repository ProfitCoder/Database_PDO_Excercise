<?php
declare(strict_types=1);

namespace Controllers;

use Core\Pages;
use Core\Session;
use Models\UserModel;

/**
 * Autenticación: comprueba credenciales y abre/cierra la sesión.
 * NO es el controlador de UserModel (para eso está UserController).
 */
final class AuthController
{
    // Etapa 5: leed los flash 'error' e 'info' con Session::getFlash()
    // y pasadlos a la vista (la vista no accede a Session).
    public function showLogin(): void
    {
        (new Pages())->render('auth/login', [
            'error' => Session::getFlash('error'), 
            'info' => Session::getFlash('info')
        ]);
    }

    private const SEGUNDOS_BLOQUEO = 60;

    public function login(): void
    {
        $bloqueadoHasta = Session::get('login_bloqueado_hasta', 0);
        $segundosRestantes = $bloqueadoHasta - time();

        if ($segundosRestantes > 0) {
            Session::setFlash('error', "Vuelve a intentarlo en $segundosRestantes segundos.");
            redirect('login');
        }

        if ($bloqueadoHasta > 0) {
            Session::remove('login_bloqueado_hasta');
            Session::remove('login_fallos');
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $usuario = is_string($email) ? (new UserModel())->findByEmail($email) : null;

        if ($usuario !== null && is_string($password) && password_verify($password, $usuario['hash'])) {
            Session::remove('login_fallos');
            Session::regenerar();
            Session::set('user_id', $usuario['id']);
            Session::set('ultima_actividad', time());

            if (($_POST['recordarme'] ?? '') === '1') {
                Session::recordar();
            }

            redirect('perfil');
        }

        $fallos = Session::get('login_fallos', 0) + 1;
        Session::set('login_fallos', $fallos);

        if ($fallos >= 3) 
        {
            Session::set('login_bloqueado_hasta', time() + 60);
            Session::setFlash('error', 'Demasiados intentos. Espera 60 segundos.');
        } 
        elseif ($fallos === 2) 
        {
            Session::setFlash('error', 'Correo o contraseña incorrectos. Te queda 1 intento.');
        } 
        else 
        {
            Session::setFlash('error', 'Correo o contraseña incorrectos. Te quedan 2 intentos.');
        }

        redirect('login');
    }

    public function logout(): void
    {
        // TODO (Etapa 2): Session::destruir() y redirect('login')
        Session::destruir();

        Session::reiniciar();

        Session::setFlash('info','Has cerrado la sesion correctamente');

        redirect('login');
    }
}
