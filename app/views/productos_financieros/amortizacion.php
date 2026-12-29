<?php
/** Simulador de esquemas de amortización */
?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-gray-600">Compara cómo se paga un crédito con cada esquema. Los créditos autorizados en el sistema usan el francés (cuota fija).</p>
        <a href="<?= BASE_URL ?>/productos-financieros" class="text-gray-600 hover:text-gray-800 whitespace-nowrap"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>
    </div>
    <form id="simulador" class="bg-white rounded-lg shadow p-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <label class="text-sm text-gray-700">Monto ($)<input type="number" id="sim-monto" min="1" step="0.01" class="w-full border rounded px-3 py-2 mt-2" required></label>
        <label class="text-sm text-gray-700">Tasa mensual (%)<input type="number" id="sim-tasa" min="0" step="0.01" class="w-full border rounded px-3 py-2 mt-2" required></label>
        <label class="text-sm text-gray-700">Plazo (meses)<input type="number" id="sim-plazo" min="1" max="600" class="w-full border rounded px-3 py-2 mt-2" required></label>
        <label class="text-sm text-gray-700">Esquema
            <select id="sim-esquema" class="w-full border rounded px-3 py-2 mt-2">
                <option value="frances">Francés (cuota fija)</option>
                <option value="aleman">Alemán (capital fijo)</option>
                <option value="vencimiento">Al vencimiento</option>
            </select>
        </label>
        <div class="md:col-span-4 flex justify-end"><button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded">Calcular</button></div>
    </form>
    <div id="sim-resultado" class="bg-white rounded-lg shadow overflow-x-auto" hidden>
        <p id="sim-resumen" class="p-4 font-semibold text-gray-800"></p>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50"><tr>
                <?php foreach (['Pago', 'Capital', 'Interés', 'Cuota', 'Saldo'] as $t): ?><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><?= $t ?></th><?php endforeach; ?>
            </tr></thead>
            <tbody id="sim-filas" class="divide-y divide-gray-200"></tbody>
        </table>
    </div>
</div>
<script>
document.getElementById('simulador').addEventListener('submit', function (e) {
    e.preventDefault();
    var monto = +document.getElementById('sim-monto').value;
    var tasa = document.getElementById('sim-tasa').value / 100;
    var plazo = parseInt(document.getElementById('sim-plazo').value, 10);
    var esquema = document.getElementById('sim-esquema').value;
    var cuotaFija = tasa > 0 ? monto * tasa / (1 - Math.pow(1 + tasa, -plazo)) : monto / plazo;
    var saldo = monto, total = 0, filas = '';
    var dinero = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
    for (var i = 1; i <= plazo; i++) {
        var interes = saldo * tasa;
        var capital = esquema === 'frances' ? cuotaFija - interes : esquema === 'aleman' ? monto / plazo : (i === plazo ? monto : 0);
        saldo -= capital;
        total += capital + interes;
        filas += '<tr><td class="px-4 py-2">' + i + '</td>' + [capital, interes, capital + interes, Math.abs(saldo) < 0.005 ? 0 : saldo]
            .map(function (v) { return '<td class="px-4 py-2">' + dinero.format(v) + '</td>'; }).join('') + '</tr>';
    }
    document.getElementById('sim-filas').innerHTML = filas;
    document.getElementById('sim-resumen').textContent = 'Total a pagar: ' + dinero.format(total) + ' · Intereses: ' + dinero.format(total - monto);
    document.getElementById('sim-resultado').hidden = false;
});
</script>
