<?php
/** Estrategias de cobranza con la cartera vencida actual de cada tramo */
$estrategias = [
    ['Llamadas', '1 a 30 días', 'fa-phone', ['Contacto el primer día de mora', 'Seguimiento cada 3 días', 'Recordatorios de pago']],
    ['Notificaciones', '31 a 60 días', 'fa-envelope', ['Avisos por correo y SMS', 'Notificación formal', 'Propuesta de convenio']],
    ['Visitas', '61 a 90 días', 'fa-home', ['Visita domiciliaria programada', 'Negociación directa', 'Convenio de pagos']],
    ['Legal', 'más de 90 días', 'fa-gavel', ['Requerimiento legal', 'Proceso judicial', 'Recuperación de garantías']],
];
?>
<div class="max-w-4xl mx-auto space-y-4">
    <div class="flex justify-between items-center">
        <p class="text-gray-600">Guía de gestión según los días de atraso. Las acciones las realiza el personal de cobranza.</p>
        <a href="<?= BASE_URL ?>/cobranza" class="text-gray-600 hover:text-gray-800 whitespace-nowrap"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>
    </div>
    <?php foreach ($estrategias as $i => [$nombre, $rango, $icono, $acciones]): $t = $tramos[$i]; ?>
    <section class="bg-white rounded-lg shadow p-6 flex flex-wrap justify-between gap-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-800"><i class="fas <?= $icono ?> mr-2 text-gray-500"></i><?= $nombre ?> <span class="text-sm font-normal text-gray-500">(<?= $rango ?>)</span></h2>
            <ul class="list-disc ml-6 mt-2 text-sm text-gray-600">
                <?php foreach ($acciones as $a): ?><li><?= $a ?></li><?php endforeach; ?>
            </ul>
        </div>
        <div class="text-right">
            <p class="text-2xl font-bold text-gray-800"><?= (int)$t['creditos'] ?></p>
            <p class="text-sm text-gray-500">créditos · $<?= number_format((float)$t['monto'], 2) ?> vencidos</p>
        </div>
    </section>
    <?php endforeach; ?>
</div>
