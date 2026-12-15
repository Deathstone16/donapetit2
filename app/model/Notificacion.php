<?php
declare(strict_types=1);

require_once __DIR__ . '/model.php';
require_once __DIR__ . '/Usuario.php';
require_once __DIR__ . '/../core/correo.php';

/**
 * Avisos a receptores y radio de cercania.
 */
class Notificacion extends Model
{
    protected string $table = 'notificaciones';
    protected string $pk = 'id_notificacion';

    public function radioPorDefecto(): float
    {
        self::initDb();
        $valor = self::$db->query("SELECT valor FROM configuracion WHERE clave = 'radio_km'")->fetchColumn();

        return $valor ? (float)$valor : 5.0;
    }

    public function guardarRadioPorDefecto(float $km): void
    {
        self::initDb();
        self::$db->prepare("REPLACE INTO configuracion (clave, valor) VALUES ('radio_km', ?)")->execute([(string)$km]);
    }

    /** Radio elegido por el receptor, o el general si no eligio. */
    public function radioDe(int $idUsuario): float
    {
        self::initDb();
        $stmt = self::$db->prepare('SELECT radio_km FROM receptor WHERE id_usu_receptor = ?');
        $stmt->execute([$idUsuario]);

        return (float)($stmt->fetchColumn() ?: $this->radioPorDefecto());
    }

    public function guardarRadioDe(int $idUsuario, float $km): void
    {
        self::initDb();
        self::$db->prepare(
            "INSERT INTO receptor (id_usu_receptor, num_renacom, nom_institucion, responsable, radio_km)
             SELECT id_usuario, '', Nombre, '', ? FROM usuarios WHERE id_usuario = ?
             ON DUPLICATE KEY UPDATE radio_km = ?"
        )->execute([$km, $idUsuario, $km]);
    }

    /** Avisa a los receptores que tienen al donante dentro de su radio. Devuelve cuantos. */
    public function publicar(int $idDonante, string $negocio, string $detalle): int
    {
        $donante = (new Usuario())->find($idDonante);

        if (!$donante || !Usuario::tieneUbicacion($donante)) {
            return 0;
        }

        $general = $this->radioPorDefecto();
        $receptores = self::$db->query(
            "SELECT u.*, r.radio_km FROM usuarios u
             LEFT JOIN receptor r ON r.id_usu_receptor = u.id_usuario
             WHERE u.rol = 'receptor' AND u.activo = '1'"
        )->fetchAll();
        $avisados = 0;

        foreach ($receptores as $receptor) {
            if (!Usuario::tieneUbicacion($receptor)) {
                continue;
            }

            $km = Usuario::distanciaKm($donante, $receptor);

            if ($km > (float)($receptor['radio_km'] ?: $general)) {
                continue;
            }

            $mensaje = mb_substr(sprintf('%s publicó %s, a %.1f km.', $negocio, $detalle, $km), 0, 255);
            $this->insert([
                'id_usuario' => $receptor['id_usuario'],
                'id_donante' => $idDonante,
                'mensaje' => $mensaje,
                'create_at' => date('Y-m-d H:i:s'),
            ]);
            enviar_correo($receptor['Email'], 'Nueva donación cerca tuyo', $mensaje);
            $avisados++;
        }

        return $avisados;
    }

    /** Devuelve los avisos del usuario y los marca como leidos. */
    public function leer(int $idUsuario): array
    {
        self::initDb();
        $stmt = self::$db->prepare('SELECT * FROM notificaciones WHERE id_usuario = ? ORDER BY id_notificacion DESC LIMIT 50');
        $stmt->execute([$idUsuario]);
        $avisos = $stmt->fetchAll();
        self::$db->prepare('UPDATE notificaciones SET leida = 1 WHERE id_usuario = ?')->execute([$idUsuario]);

        return $avisos;
    }
}
