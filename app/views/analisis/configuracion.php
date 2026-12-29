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
                Sin una API externa, el sistema usa los reportes reales que publica analytics/ejecutar.php.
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
                            URL base de la API de PySpark. Dejar en http://localhost:5000 para usar los reportes de analytics/ejecutar.php.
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
                            Token Bearer para autenticar las peticiones a la API de PySpark (solo si usa una API externa).
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Test Connection -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-plug text-green-500 mr-2"></i> Probar Conexión
                </h3>
                
                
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
        <p><strong>Sin API externa:</strong> si la URL es http://localhost:5000, los resultados salen de la tabla analytics_resultados, que llena analytics/ejecutar.php (a mano o con un cron).</p>
        <p><strong>Requisitos de la API:</strong> La API debe tener un endpoint POST /analizar que acepte JSON con los parámetros del análisis.</p>
        <p><strong>Formato de Respuesta:</strong> La API debe devolver JSON con la estructura: <code>{"success": true, "data": {...}}</code></p>
        <p><strong>Timeout:</strong> Las peticiones tienen un timeout de 120 segundos para permitir análisis complejos.</p>
    </div>
</div>

