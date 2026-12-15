<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/analisis" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Análisis
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Configuración del Módulo de Análisis</h2>
    <p class="text-gray-600">Configurar integración con PySpark y parámetros del módulo</p>
</div>

<!-- Info Alert -->
<div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
    <div class="flex items-start">
        <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
        <div>
            <p class="text-sm text-blue-800">
                <strong>Acerca de PySpark:</strong> Este módulo puede integrarse con una API externa de PySpark para análisis avanzados.
                Si no configuras una API, el sistema funcionará en modo simulación con datos de ejemplo.
            </p>
        </div>
    </div>
</div>

<!-- Configuration Form -->
<div class="bg-white rounded-xl shadow-sm">
    <form method="POST" action="<?= BASE_URL ?>/analisis/configuracion">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <div class="p-6 space-y-6">
            <!-- Module Enable/Disable -->
            <div class="pb-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-toggle-on text-blue-500 mr-2"></i> Estado del Módulo
                </h3>
                
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="modulo_analisis_habilitado" 
                           id="modulo_analisis_habilitado" 
                           value="1"
                           <?= $modulo_analisis_habilitado ? 'checked' : '' ?>
                           class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="modulo_analisis_habilitado" class="ml-3">
                        <span class="font-medium text-gray-700">Habilitar módulo de análisis de datos</span>
                        <p class="text-sm text-gray-500">Si está deshabilitado, el módulo no estará visible en el menú</p>
                    </label>
                </div>
            </div>
            
            <!-- PySpark API Configuration -->
            <div class="pb-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-server text-purple-500 mr-2"></i> Configuración de API PySpark
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            URL de la API PySpark
                        </label>
                        <input type="url" 
                               name="pyspark_api_url" 
                               id="pyspark_api_url"
                               value="<?= htmlspecialchars($pyspark_api_url) ?>"
                               placeholder="http://localhost:5000"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">
                            URL base de la API de PySpark. Dejar en http://localhost:5000 para usar modo simulación.
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Token de Autenticación
                        </label>
                        <input type="password" 
                               name="pyspark_api_token" 
                               id="pyspark_api_token"
                               value="<?= htmlspecialchars($pyspark_api_token) ?>"
                               placeholder="Token de autenticación Bearer"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">
                            Token Bearer para autenticar las peticiones a la API de PySpark (opcional en modo simulación).
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Test Connection -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-plug text-green-500 mr-2"></i> Probar Conexión
                </h3>
                
                <button type="button" 
                        onclick="testConnection()"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-plug mr-2"></i> Probar Conexión con API
                </button>
                
                <div id="connectionResult" class="mt-4 hidden"></div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
            <a href="<?= BASE_URL ?>/analisis" 
               class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                Cancelar
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i> Guardar Configuración
            </button>
        </div>
    </form>
</div>

<!-- Documentation -->
<div class="mt-6 bg-yellow-50 rounded-lg p-6">
    <h3 class="font-semibold text-yellow-800 mb-3">
        <i class="fas fa-book mr-2"></i> Documentación
    </h3>
    <div class="text-sm text-yellow-700 space-y-2">
        <p><strong>Modo Simulación:</strong> Si la URL es http://localhost:5000 o la API no está disponible, el sistema generará resultados simulados para demostración.</p>
        <p><strong>Requisitos de la API:</strong> La API debe tener un endpoint POST /analizar que acepte JSON con los parámetros del análisis.</p>
        <p><strong>Formato de Respuesta:</strong> La API debe devolver JSON con la estructura: <code>{"success": true, "data": {...}}</code></p>
        <p><strong>Timeout:</strong> Las peticiones tienen un timeout de 120 segundos para permitir análisis complejos.</p>
    </div>
</div>

<script>
function testConnection() {
    const url = document.getElementById('pyspark_api_url').value;
    const token = document.getElementById('pyspark_api_token').value;
    const resultDiv = document.getElementById('connectionResult');
    
    resultDiv.classList.remove('hidden');
    resultDiv.innerHTML = '<p class="text-gray-600"><i class="fas fa-spinner fa-spin mr-2"></i> Probando conexión...</p>';
    
    fetch('<?= BASE_URL ?>/api/test-pyspark', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ url: url, token: token })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = `
                <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-800">
                        <i class="fas fa-check-circle mr-2"></i>
                        <strong>Conexión exitosa!</strong> La API responde correctamente.
                    </p>
                    ${data.message ? '<p class="text-sm text-green-700 mt-1">' + data.message + '</p>' : ''}
                </div>
            `;
        } else {
            resultDiv.innerHTML = `
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-800">
                        <i class="fas fa-times-circle mr-2"></i>
                        <strong>Error de conexión</strong>
                    </p>
                    <p class="text-sm text-red-700 mt-1">${data.error || 'No se pudo conectar con la API'}</p>
                    <p class="text-sm text-red-600 mt-2">
                        <strong>Nota:</strong> El sistema funcionará en modo simulación hasta que se configure una API válida.
                    </p>
                </div>
            `;
        }
    })
    .catch(error => {
        resultDiv.innerHTML = `
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-yellow-800">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Advertencia:</strong> No se pudo probar la conexión
                </p>
                <p class="text-sm text-yellow-700 mt-1">El sistema funcionará en modo simulación.</p>
            </div>
        `;
    });
}
</script>
