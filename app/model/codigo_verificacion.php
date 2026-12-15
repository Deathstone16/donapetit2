<?php
declare(strict_types=1);

require_once __DIR__ . '/model.php';

/**
 * Códigos de recuperación de contraseña. Se guardan encriptados.
 */
class CodigoVerificacion extends Model
{
    protected string $table = 'codigo_verificacion';
    protected string $pk = 'id_cod';

    /** Anula los códigos anteriores y guarda uno nuevo, válido por 10 minutos. */
    public function generar(int $idUsuario, string $codigo): void
    {
        self::initDb();
        self::$db->prepare("UPDATE codigo_verificacion SET activo = '0' WHERE id_usuario = ?")->execute([$idUsuario]);
        $this->insert([
            'id_usuario' => $idUsuario,
            'fecha_expiracion' => date('Y-m-d H:i:s', time() + 600),
            'activo' => '1',
            'codigo' => password_hash($codigo, PASSWORD_BCRYPT),
        ]);
    }

    /** Devuelve true una sola vez para el código correcto. Admite 5 intentos. */
    public function usar(int $idUsuario, string $codigo): bool
    {
        self::initDb();
        $stmt = self::$db->prepare(
            "SELECT * FROM codigo_verificacion
             WHERE id_usuario = ? AND activo = '1' AND fecha_expiracion >= ? AND intentos < 5
             ORDER BY id_cod DESC LIMIT 1"
        );
        $stmt->execute([$idUsuario, date('Y-m-d H:i:s')]);
        $fila = $stmt->fetch();

        if (!$fila) {
            return false;
        }

        if (!password_verify($codigo, $fila['codigo'])) {
            $this->update($fila['id_cod'], ['intentos' => $fila['intentos'] + 1]);
            return false;
        }

        return $this->update($fila['id_cod'], ['activo' => '0']);
    }
}
