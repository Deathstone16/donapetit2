<?php
declare(strict_types=1);

require_once __DIR__ . '/model.php';

/**
 * Productos disponibles de cada donante (tabla stock_productos).
 * El nombre, la unidad y la categoria salen del catalogo (tabla productos).
 */
class Stock extends Model
{
    protected string $table = 'stock_productos';
    protected string $pk = 'id_stock';

    private const BASE = 'SELECT s.*, p.descripcion AS detalle_producto, d.nom_comercial, u.Latitud, u.Longitud
        FROM stock_productos s
        JOIN productos p ON p.id_productos = s.id_producto
        JOIN donante d ON d.id_usu_donante = s.id_donante
        JOIN usuarios u ON u.id_usuario = s.id_donante';

    /** Todo lo cargado, de un donante o de todos. */
    public function listado(?int $idDonante = null): array
    {
        $donde = $idDonante === null ? '' : ' WHERE s.id_donante = ?';

        return $this->consultar(self::BASE . $donde . ' ORDER BY s.id_stock DESC', $idDonante === null ? [] : [$idDonante]);
    }

    /** Solo lo que todavia se puede donar: con cantidad y sin vencer. */
    public function disponibles(?int $idDonante = null): array
    {
        $sql = self::BASE . " WHERE s.cantidad > 0 AND u.activo = '1' AND (s.fecha_vencimiento IS NULL OR s.fecha_vencimiento >= ?)";
        $parametros = [date('Y-m-d')];

        if ($idDonante !== null) {
            $sql .= ' AND s.id_donante = ?';
            $parametros[] = $idDonante;
        }

        return $this->consultar($sql . ' ORDER BY s.fecha_vencimiento', $parametros);
    }

    /** Crea la ficha de donante si la cuenta es anterior a ese formulario. */
    public function asegurarDonante(int $idUsuario): void
    {
        self::initDb();
        self::$db->prepare(
            "INSERT IGNORE INTO donante (id_usu_donante, nom_comercial, CUIT)
             SELECT id_usuario, Nombre, '' FROM usuarios WHERE id_usuario = ?"
        )->execute([$idUsuario]);
    }

    private function consultar(string $sql, array $parametros): array
    {
        self::initDb();
        $stmt = self::$db->prepare($sql);
        $stmt->execute($parametros);

        return array_map(static function (array $fila): array {
            $producto = json_decode((string)$fila['detalle_producto'], true) ?: [];
            $fila['nombre'] = (string)($producto['nom_producto'] ?? 'Producto');
            $fila['unidad'] = (string)($producto['unidad'] ?? '');
            $fila['categoria'] = (string)($producto['categoria'] ?? '');

            return $fila;
        }, $stmt->fetchAll());
    }
}
