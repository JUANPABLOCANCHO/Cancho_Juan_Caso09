<?php
declare(strict_types=1);

namespace App\Service;

use App\Auth\Permisos;
use App\Domain\ReglasCotizacion;
use App\Repository\CotizacionRepositorio;
use PDO;
use Throwable;

final class CotizacionServicio
{
    public function __construct(private PDO $pdo, private CotizacionRepositorio $repo) {}

    public function crearCotizacion(array $actor, string $codigo, int $clienteId, int $tiraje, float $ancho, float $alto, array $partidas): int
    {
        if (!Permisos::puedeCrearCotizacion($actor)) {
            return 403;
        }

        ReglasCotizacion::validarCodigo($codigo);
        ReglasCotizacion::validarTiraje($tiraje);
        ReglasCotizacion::validarMedidas($ancho, $alto);
        ReglasCotizacion::validarPartidas($partidas);

        if ($this->repo->buscarCliente($clienteId) === false) {
            return 404;
        }
        if ($this->repo->buscarCotizacionPorCodigo($codigo) !== false) {
            return 409;
        }

        $this->pdo->beginTransaction();
        try {
            $cotizacionId = $this->repo->crearCotizacion($codigo, $clienteId);
            $versionId = $this->repo->crearVersion($cotizacionId, 1, $tiraje, $ancho, $alto);
            foreach ($partidas as $partida) {
                $this->repo->insertarPartida($versionId, $partida);
            }
            $total = $this->repo->recalcularTotal($versionId);
            $this->repo->registrarEvento(
                $cotizacionId,
                $versionId,
                (string) $actor['usuario'],
                'VERSION_EMITIDA',
                'Version 1 emitida. Total S/ ' . number_format($total, 2, '.', '')
            );
            $this->pdo->commit();
            return 201;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function crearRevision(array $actor, string $codigo, int $tiraje, float $ancho, float $alto, array $partidas): int
    {
        if (!Permisos::puedeCrearRevision($actor)) {
            return 403;
        }

        ReglasCotizacion::validarTiraje($tiraje);
        ReglasCotizacion::validarMedidas($ancho, $alto);
        ReglasCotizacion::validarPartidas($partidas);

        $this->pdo->beginTransaction();
        try {
            $cot = $this->repo->buscarCotizacionPorCodigo($codigo, true);
            if ($cot === false) {
                $this->pdo->rollBack();
                return 404;
            }
            if ($cot['estado'] !== 'Abierta') {
                $this->pdo->rollBack();
                return 409;
            }

            $ultima = $this->repo->ultimaVersion((int) $cot['id'], true);
            if ($ultima === false) {
                $this->pdo->rollBack();
                return 409;
            }

            $this->repo->reemplazarVersionAnterior((int) $ultima['id']);
            $numero = (int) $ultima['numero_version'] + 1;
            $versionId = $this->repo->crearVersion((int) $cot['id'], $numero, $tiraje, $ancho, $alto);
            foreach ($partidas as $partida) {
                $this->repo->insertarPartida($versionId, $partida);
            }
            $total = $this->repo->recalcularTotal($versionId);
            $this->repo->registrarEvento(
                (int) $cot['id'],
                $versionId,
                (string) $actor['usuario'],
                'VERSION_EMITIDA',
                "Version {$numero} emitida. Total S/ " . number_format($total, 2, '.', '')
            );
            $this->pdo->commit();
            return 201;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function aceptar(array $actor, string $codigo, int $versionId): int
    {
        $this->pdo->beginTransaction();
        try {
            $cot = $this->repo->buscarCotizacionPorCodigo($codigo, true);
            if ($cot === false) {
                $this->pdo->rollBack();
                return 404;
            }
            if (!Permisos::puedeAceptar($actor, (int) $cot['cliente_id'])) {
                $this->pdo->rollBack();
                return 403;
            }
            if ($cot['estado'] !== 'Abierta') {
                $this->pdo->rollBack();
                return 409;
            }

            $ultima = $this->repo->ultimaVersion((int) $cot['id'], true);
            if ($ultima === false || (int) $ultima['id'] !== $versionId || $ultima['estado'] !== 'Vigente') {
                $this->pdo->rollBack();
                return 409;
            }

            $this->repo->aceptarVersion($versionId);
            $this->repo->cerrarCotizacion((int) $cot['id']);
            $this->repo->registrarEvento(
                (int) $cot['id'],
                $versionId,
                (string) $actor['usuario'],
                'VERSION_ACEPTADA',
                'El cliente acepto la ultima version vigente.'
            );
            $this->pdo->commit();
            return 200;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
