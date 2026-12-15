<?php
/**
 * Vista imprimible de Bitácora de Acciones
 * Sistema de Gestión Integral de Caja de Ahorros
 */

$usuarioSeleccionado = '';

if ($usuarioFilter !== '') {
    foreach ($usuarios as $usuario) {
        if ((string) $usuario['id'] === (string) $usuarioFilter) {
            $usuarioSeleccionado = $usuario['nombre'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Imprimir</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .page {
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 16px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            border: 0;
            cursor: pointer;
            font-size: 14px;
        }

        .button-secondary {
            background: #4b5563;
        }

        .button-primary {
            background: #15803d;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            padding: 32px;
        }

        .header {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
        }

        .subtitle,
        .meta,
        .summary {
            color: #4b5563;
            font-size: 14px;
            margin: 8px 0 0;
        }

        .logo {
            max-height: 56px;
            width: auto;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .filter-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            background: #f9fafb;
        }

        .filter-label {
            color: #6b7280;
            font-weight: 600;
            font-size: 14px;
            margin: 0 0 8px;
        }

        .filter-value {
            margin: 0;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            border: 1px solid #e5e7eb;
            padding: 12px 16px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
        }

        .whitespace-nowrap {
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 24px 16px;
        }

        @media (max-width: 900px) {
            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .page {
                padding: 16px;
            }

            .toolbar,
            .header-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
                background: #fff !important;
            }

            .page {
                max-width: none;
                padding: 0;
            }

            .card {
                box-shadow: none;
                margin: 0 !important;
                padding: 0 !important;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="toolbar no-print">
            <a href="javascript:window.close()" class="button button-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Cerrar
            </a>
            <div class="actions">
                <button onclick="window.print()" class="button button-primary">
                    <i class="fas fa-print mr-2"></i>Imprimir/Guardar PDF
                </button>
            </div>
        </div>

        <div class="card">
            <div class="header">
                <div class="header-top">
                    <div>
                        <h1 class="title"><?= htmlspecialchars($pageTitle) ?></h1>
                        <p class="subtitle"><?= htmlspecialchars($siteName) ?></p>
                    </div>
                    <?php if ($logoUrl): ?>
                        <img src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="logo">
                    <?php endif; ?>
                </div>
                <p class="meta">Fecha de impresión: <?= date('d/m/Y H:i:s') ?></p>
            </div>

            <div class="filters">
                <div class="filter-card">
                    <p class="filter-label">Fecha inicio</p>
                    <p class="filter-value"><?= $fechaInicio ? htmlspecialchars(date('d/m/Y', strtotime($fechaInicio))) : 'Todas' ?></p>
                </div>
                <div class="filter-card">
                    <p class="filter-label">Fecha fin</p>
                    <p class="filter-value"><?= $fechaFin ? htmlspecialchars(date('d/m/Y', strtotime($fechaFin))) : 'Todas' ?></p>
                </div>
                <div class="filter-card">
                    <p class="filter-label">Usuario</p>
                    <p class="filter-value"><?= htmlspecialchars($usuarioSeleccionado ?: 'Todos') ?></p>
                </div>
                <div class="filter-card">
                    <p class="filter-label">Acción</p>
                    <p class="filter-value"><?= htmlspecialchars($accionFilter ?: 'Todas') ?></p>
                </div>
            </div>

            <div>
                <p class="summary">Registros filtrados: <strong><?= number_format($total) ?></strong></p>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>Entidad</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($registros)): ?>
                            <tr>
                                <td colspan="6" class="empty">No hay registros que mostrar con los filtros seleccionados.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($registros as $reg): ?>
                                <tr>
                                    <td class="whitespace-nowrap"><?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($reg['fecha']))) ?></td>
                                    <td><?= htmlspecialchars($reg['usuario_nombre'] ?? 'Sistema') ?></td>
                                    <td class="whitespace-nowrap"><?= htmlspecialchars($reg['accion']) ?></td>
                                    <td><?= htmlspecialchars($reg['descripcion']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($reg['entidad'] ?? '-') ?>
                                        <?php if (!empty($reg['entidad_id'])): ?>
                                            <span style="color: #6b7280;">#<?= htmlspecialchars((string) $reg['entidad_id']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap"><?= htmlspecialchars($reg['ip'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
