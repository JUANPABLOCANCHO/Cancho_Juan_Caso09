<?php
declare(strict_types=1);

namespace App\Auth;

use App\Database\Conexion;

final class Sesion
{
    public static function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function autenticar(string $usuario, string $clave): bool
    {
        self::iniciar();
        $pdo = Conexion::crear();
        $sql = 'SELECT u.id, u.usuario, u.clave_hash, u.rol, u.cliente_id, c.nombre AS cliente_nombre
                FROM usuarios u
                LEFT JOIN clientes c ON c.id = u.cliente_id
                WHERE u.usuario = :usuario';
        $st = $pdo->prepare($sql);
        $st->execute(['usuario' => $usuario]);
        $fila = $st->fetch();

        if ($fila === false || !password_verify($clave, $fila['clave_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['actor'] = [
            'id' => (int) $fila['id'],
            'usuario' => $fila['usuario'],
            'rol' => $fila['rol'],
            'cliente_id' => $fila['cliente_id'] === null ? null : (int) $fila['cliente_id'],
            'cliente_nombre' => $fila['cliente_nombre'],
        ];
        return true;
    }

    public static function actor(): ?array
    {
        self::iniciar();
        $actor = $_SESSION['actor'] ?? null;
        return is_array($actor) ? $actor : null;
    }

    public static function cerrar(): void
    {
        self::iniciar();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function token(): string
    {
        self::iniciar();
        if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function tokenValido(?string $token): bool
    {
        self::iniciar();
        return is_string($token)
            && isset($_SESSION['csrf'])
            && is_string($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $token);
    }
}
