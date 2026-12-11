<?php
declare(strict_types=1);

namespace Core;

final class Session
{
    // Tiempo máximo que puede pasar sin que el usuario haga ninguna petición
    // Valor para pruebas (segundos). En producción sería mucho mayor.
    private const INACTIVIDAD_MAX = 60;

    // ---------- Etapa 1 y 4: arranque ----------
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        // TODO (Etapa 4, Exp. B): ini_set de use_strict_mode,
        //      use_only_cookies y use_trans_sid
        ini_set('session.use_strict_mode', '1');            //Rechaza identificadores de sesión no inicializados por PHP.
        ini_set('session.use_only_cookies', '1');           //Obliga a utilizar cookies para transportar el identificador.
        ini_set('session.use_trans_sid', '0');              //Desactiva la propagación automática del ID en las URL.

        // TODO (Etapa 4, Exp. B): detectar HTTPS dinámicamente
        //      $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        // TODO (Etapa 4, Exp. B): session_set_cookie_params([...])
        //      con httponly, samesite y secure
        session_set_cookie_params([
            'httponly' => true,                     //Impide leer la cookie desde JavaScript.
            'samesite' => 'Lax',                    //Reduce ciertos ataques CSRF limitando cuándo se envía la cookie entre sitios.
            'secure' => $https                      //Hace que la cookie requiera HTTPS cuando la conexión es HTTPS.
        ]);

        session_start();
    }

    // ---------- Etapa 1: métodos básicos ----------
    public static function get(string $clave, mixed $defecto = null): mixed
    {
        return $_SESSION[$clave] ?? $defecto;
    }

    public static function set(string $clave, mixed $valor): void
    {
        $_SESSION[$clave] = $valor;
    }

    public static function has(string $clave): bool
    {
        // TODO
        return isset($_SESSION[$clave]);
    }

    public static function remove(string $clave): void
    {
        // TODO
        unset($_SESSION[$clave]);
    }

    // ---------- Etapa 1 y 2: cierre de sesión ----------
    public static function destruir(): void
    {
        // Etapa 1: solo session_destroy().
        // Etapa 2 (TODO): completar con los 3 pasos del apartado 3.6
        $_SESSION = [];

        if(ini_get('session.use_cookies'))
        {
            $p = session_get_cookie_params();
            setcookie(session_name(), '',[
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'],
            ]);
        }
        
        session_destroy();
    }

    // ---------- Etapa 4: regeneración del ID ----------
    public static function regenerar(): void
    {
        // TODO: session_regenerate_id(true)
        session_regenerate_id(true);
    }

    public static function recordar(): void
    {
        $opciones = session_get_cookie_params();
        unset($opciones['lifetime']);

        $opciones['expires'] = time() + 86400;
        setcookie(session_name(), session_id(), $opciones);
    }

    // ---------- Etapa 5: mensajes flash ----------
    public static function setFlash(string $clave, string $mensaje): void
    {
        // TODO: guardarlo dentro de $_SESSION['_flash'][$clave]
        $_SESSION['_flash'][$clave] = $mensaje;
    }

    public static function getFlash(string $clave): ?string
    {
        // TODO: devolver el mensaje Y borrarlo en el mismo instante
        $mensaje = $_SESSION['flash'][$clave] ?? null;

        unset($_SESSION['flash'][$clave]);

        return $mensaje;
    }

    //Creamos este metodo para optimizar en vez de llamar repetidamente los argumentos de dentro de este metodo en otras partes del codigo
    public static function reiniciar(): void
    {
        /*
            Este paso se hace, porque si se destruye la sesion, no se puede guardar el mensaje flash
            como solucion, creamos una asi, para poder mostrar el mensaje de info
        */
        session_id('');
        self::iniciar();
    }

    // ---------- Etapa 6: caducidad por inactividad ----------
    public static function comprobarCaducidad(): void
    {
        if (self::has('user_id')) {
            $ahora = time();
            $ultima = self::get('ultima_actividad', $ahora);

            if ($ahora - $ultima >= self::INACTIVIDAD_MAX) {
                self::destruir();
                self::reiniciar();
                self::setFlash('error', 'Tu sesión ha caducado por inactividad');
                redirect('login');
            }

            self::set('ultima_actividad', $ahora);
        }
    }
}
