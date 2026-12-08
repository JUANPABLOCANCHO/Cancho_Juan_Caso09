<?php
declare(strict_types=1);

namespace App\Repository;

use PDO;

final class CotizacionRepositorio
{
    public function __construct(private PDO $pdo) {}

    public function buscarCliente(int $clienteId): array|false
    {
        $st = $this->pdo->prepare('SELECT id, codigo, nombre FROM clientes WHERE id = :id');
        $st->execute(['id' => $clienteId]);
        return $st->fetch();
    }

    public function buscarCotizacionPorCodigo(string $codigo, bool $bloquear = false): array|false
    {
        $sql = 'SELECT c.id, c.codigo, c.cliente_id, c.estado, c.creada_en, cl.nombre AS cliente_nombre
                FROM cotizaciones c
                INNER JOIN clientes cl ON cl.id = c.cliente_id
                WHERE c.codigo = :codigo';
        if ($bloquear) {
            $sql .= ' FOR UPDATE';
        }
        $st = $this->pdo->prepare($sql);
        $st->execute(['codigo' => $codigo]);
        return $st->fetch();
    }

    public function crearCotizacion(string $codigo, int $clienteId): int
    {
        $st = $this->pdo->prepare('INSERT INTO cotizaciones (codigo, cliente_id) VALUES (:codigo, :cliente_id)');
        $st->execute(['codigo' => $codigo, 'cliente_id' => $clienteId]);
        return (int) $this->pdo->lastInsertId();
    }

    public function ultimaVersion(int $cotizacionId, bool $bloquear = false): array|false
    {
        $sql = 'SELECT * FROM versiones WHERE cotizacion_id = :id ORDER BY numero_version DESC LIMIT 1';
        if ($bloquear) {
            $sql .= ' FOR UPDATE';
        }
        $st = $this->pdo->prepare($sql);
        $st->execute(['id' => $cotizacionId]);
        return $st->fetch();
    }

    public function crearVersion(int $cotizacionId, int $numero, int $tiraje, float $ancho, float $alto): int
    {
        $st = $this->pdo->prepare(
            'INSERT INTO versiones (cotizacion_id, numero_version, tiraje, ancho_mm, alto_mm)
             VALUES (:cotizacion_id, :numero, :tiraje, :ancho, :alto)'
        );
        $st->execute([
            'cotizacion_id' => $cotizacionId,
            'numero' => $numero,
            'tiraje' => $tiraje,
            'ancho' => $ancho,
            'alto' => $alto,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function insertarPartida(int $versionId, array $partida): void
    {
        $st = $this->pdo->prepare(
            'INSERT INTO partidas (version_id, concepto, cantidad, precio_unitario)
             VALUES (:version_id, :concepto, :cantidad, :precio)'
        );
        $st->execute([
            'version_id' => $versionId,
            'concepto' => trim((string) $partida['concepto']),
            'cantidad' => (float) $partida['cantidad'],
            'precio' => (float) $partida['precio_unitario'],
        ]);
    }

    public function recalcularTotal(int $versionId): float
    {
        $st = $this->pdo->prepare(
            'SELECT COALESCE(SUM(cantidad * precio_unitario), 0) AS total
             FROM partidas WHERE version_id = :id'
        );
        $st->execute(['id' => $versionId]);
        $total = (float) $st->fetchColumn();

        $up = $this->pdo->prepare('UPDATE versiones SET total = :total WHERE id = :id');
        $up->execute(['total' => $total, 'id' => $versionId]);
        return $total;
    }

    public function reemplazarVersionAnterior(int $versionId): void
    {
        $st = $this->pdo->prepare("UPDATE versiones SET estado = 'Reemplazada' WHERE id = :id AND estado = 'Vigente'");
        $st->execute(['id' => $versionId]);
    }

    public function aceptarVersion(int $versionId): void
    {
        $st = $this->pdo->prepare("UPDATE versiones SET estado = 'Aceptada', aceptada_en = NOW() WHERE id = :id AND estado = 'Vigente'");
        $st->execute(['id' => $versionId]);
        if ($st->rowCount() !== 1) {
            throw new \DomainException('La version ya no esta vigente.');
        }
    }

    public function cerrarCotizacion(int $cotizacionId): void
    {
        $st = $this->pdo->prepare("UPDATE cotizaciones SET estado = 'Aceptada' WHERE id = :id AND estado = 'Abierta'");
        $st->execute(['id' => $cotizacionId]);
        if ($st->rowCount() !== 1) {
            throw new \DomainException('La cotizacion ya esta cerrada.');
        }
    }

    public function registrarEvento(int $cotizacionId, ?int $versionId, string $actor, string $evento, string $detalle): void
    {
        $st = $this->pdo->prepare(
            'INSERT INTO historial_eventos (cotizacion_id, version_id, actor, evento, detalle)
             VALUES (:cotizacion_id, :version_id, :actor, :evento, :detalle)'
        );
        $st->execute([
            'cotizacion_id' => $cotizacionId,
            'version_id' => $versionId,
            'actor' => $actor,
            'evento' => $evento,
            'detalle' => $detalle,
        ]);
    }

    public function listarVersiones(int $cotizacionId): array
    {
        $sql = "SELECT v.*, COALESCE(GROUP_CONCAT(CONCAT(p.concepto, ' x', p.cantidad, ' @ ', p.precio_unitario) SEPARATOR ' | '), '') AS partidas
                FROM versiones v
                LEFT JOIN partidas p ON p.version_id = v.id
                WHERE v.cotizacion_id = :id
                GROUP BY v.id
                ORDER BY v.numero_version";
        $st = $this->pdo->prepare($sql);
        $st->execute(['id' => $cotizacionId]);
        return $st->fetchAll();
    }

    public function listarEventos(int $cotizacionId): array
    {
        $st = $this->pdo->prepare(
            'SELECT h.*, v.numero_version FROM historial_eventos h
             LEFT JOIN versiones v ON v.id = h.version_id
             WHERE h.cotizacion_id = :id ORDER BY h.id'
        );
        $st->execute(['id' => $cotizacionId]);
        return $st->fetchAll();
    }
}
