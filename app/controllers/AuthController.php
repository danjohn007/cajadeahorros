<?php
/**
 * Controlador de autenticación
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class AuthController extends Controller {
    
    /** Fallos permitidos en la ventana, por correo desde una misma IP y por IP en total */
    const INTENTOS_POR_CUENTA = 5;
    const INTENTOS_POR_IP = 20;
    const MINUTOS_BLOQUEO = 15;
    
    public function login() {
        // Si ya está autenticado, redirigir al dashboard
        if ($this->isLoggedIn()) {
            // Si es cliente, redirigir al portal cliente
            if ($_SESSION['user_role'] === 'cliente') {
                $this->redirect('cliente');
            }
            $this->redirect('dashboard');
        }
        
        $error = '';
        $email = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Validar CSRF
            $token = $_POST['csrf_token'] ?? '';
            if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                $error = 'Token de seguridad inválido. Por favor, recarga la página.';
            } elseif ($this->loginBloqueado($email)) {
                // No se revisa la contraseña: así no se puede seguir probando
                $error = 'Demasiados intentos fallidos. Espera ' . self::MINUTOS_BLOQUEO . ' minutos e inténtalo de nuevo.';
            } else {
                // Buscar usuario
                $user = $this->db->fetch(
                    "SELECT * FROM usuarios WHERE email = :email AND activo = 1",
                    ['email' => $email]
                );
                
                if ($user && password_verify($password, $user['password'])) {
                    // Login exitoso
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nombre'] = $user['nombre'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['rol'];
                    $_SESSION['requiere_cambio_password'] = $user['requiere_cambio_password'] ?? 0;
                    
                    // Actualizar último acceso
                    $this->db->update('usuarios', 
                        ['ultimo_acceso' => date('Y-m-d H:i:s')],
                        'id = :id',
                        ['id' => $user['id']]
                    );
                    
                    // Registrar en bitácora
                    $this->logAction('LOGIN', 'Inicio de sesión exitoso', 'usuarios', $user['id']);
                    
                    // Si requiere cambio de contraseña, redirigir al perfil
                    if (!empty($user['requiere_cambio_password'])) {
                        $this->setFlash('warning', 'Por seguridad, debes cambiar tu contraseña en el primer inicio de sesión.');
                        $this->redirect('usuarios/perfil');
                    }
                    
                    // Si es cliente, redirigir al portal cliente
                    if ($user['rol'] === 'cliente') {
                        $this->redirect('cliente');
                    }

                    // Si es socio con perfil pendiente, redirigir a completar perfil
                    if ($user['rol'] === 'socios') {
                        $socioId = $this->getSocioIdForCurrentUser();
                        if ($socioId) {
                            $socio = $this->db->fetch(
                                "SELECT estatus FROM socios WHERE id = :id",
                                ['id' => $socioId]
                            );
                            if ($socio && $socio['estatus'] === 'pendiente') {
                                $_SESSION['socio_pendiente'] = true;
                                $this->redirect('socios/completar-perfil');
                            }
                        }
                        // Not pending – clear any stale flag
                        unset($_SESSION['socio_pendiente']);
                    }

                    $this->redirect('dashboard');
                } else {
                    $error = 'Credenciales incorrectas. Por favor, verifica tu correo y contraseña.';
                    
                    // Registrar intento fallido
                    $this->db->insert('bitacora', [
                        'accion' => 'LOGIN_FALLIDO',
                        'descripcion' => $this->descripcionFallo($email),
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                        'fecha' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        
        $this->viewPartial('auth/login', [
            'error' => $error,
            'email' => $email,
            'csrf_token' => $this->csrf_token()
        ]);
    }
    
    private function descripcionFallo($email) {
        return 'Intento de login fallido para: ' . strtolower($email);
    }
    
    /**
     * Cuenta los fallos registrados en la bitácora. El límite por correo vale solo para la IP
     * que falla, así nadie puede dejar bloqueada la cuenta de otra persona desde fuera.
     */
    private function loginBloqueado($email) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $desde = date('Y-m-d H:i:s', time() - self::MINUTOS_BLOQUEO * 60);
        $contar = "SELECT COUNT(*) as total FROM bitacora WHERE accion = 'LOGIN_FALLIDO' AND ip = :ip AND fecha > :desde";
        
        $porIp = $this->db->fetch($contar, ['ip' => $ip, 'desde' => $desde])['total'];
        
        // Por correo, lo anterior a un acceso correcto desde esa IP ya no cuenta
        $acceso = $this->db->fetch(
            "SELECT MAX(b.fecha) as fecha FROM bitacora b
             JOIN usuarios u ON u.id = b.entidad_id
             WHERE b.accion = 'LOGIN' AND b.entidad = 'usuarios' AND b.ip = :ip AND LOWER(u.email) = :email",
            ['ip' => $ip, 'email' => strtolower($email)]
        )['fecha'] ?? null;
        $porCuenta = $this->db->fetch(
            $contar . ' AND descripcion = :descripcion',
            ['ip' => $ip, 'desde' => max($desde, (string)$acceso), 'descripcion' => $this->descripcionFallo($email)]
        )['total'];
        
        if ($porCuenta < self::INTENTOS_POR_CUENTA && $porIp < self::INTENTOS_POR_IP) {
            return false;
        }
        
        // Un solo aviso en bitácora por bloqueo, para no llenarla
        $avisado = $this->db->fetch(
            "SELECT id FROM bitacora WHERE accion = 'LOGIN_BLOQUEADO' AND ip = :ip AND fecha > :desde LIMIT 1",
            ['ip' => $ip, 'desde' => $desde]
        );
        if (!$avisado) {
            $this->logAction('LOGIN_BLOQUEADO', 'Acceso bloqueado por intentos fallidos: ' . strtolower($email));
        }
        return true;
    }
    
    public function logout() {
        if ($this->isLoggedIn()) {
            $this->logAction('LOGOUT', 'Cierre de sesión', 'usuarios', $_SESSION['user_id']);
        }
        
        // Destruir sesión
        session_unset();
        session_destroy();
        
        $this->redirect('auth/login');
    }
    
    public function forgotPassword() {
        $success = '';
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->sanitize($_POST['email'] ?? '');
            
            $user = $this->db->fetch(
                "SELECT * FROM usuarios WHERE email = :email AND activo = 1",
                ['email' => $email]
            );
            
            if ($user) {
                // Generar token de recuperación
                $token = bin2hex(random_bytes(32));
                $expiration = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                $this->db->update('usuarios',
                    [
                        'token_recuperacion' => $token,
                        'token_expiracion' => $expiration
                    ],
                    'id = :id',
                    ['id' => $user['id']]
                );
                
                // Enviar correo de recuperación con estilo
                $siteName = getSiteName();
                $resetLink = BASE_URL . '/auth/reset-password?token=' . $token;
                
                $emailContent = "<p style='font-size: 16px;'>Hola <strong>{$user['nombre']}</strong>,</p>";
                $emailContent .= "<p>Has solicitado restablecer tu contraseña en <strong>{$siteName}</strong>.</p>";
                $emailContent .= "<p>Para continuar con el proceso, haz clic en el botón de abajo:</p>";
                $emailContent .= "<p style='background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 12px; margin: 20px 0; border-radius: 4px;'>";
                $emailContent .= "<strong>⏰ Importante:</strong> Este enlace expirará en <strong>1 hora</strong>.";
                $emailContent .= "</p>";
                $emailContent .= "<p style='color: #6b7280; font-size: 14px;'>Si no solicitaste este cambio, puedes ignorar este correo de forma segura.</p>";
                
                $emailResult = sendStyledEmail(
                    $user['email'],
                    "Recuperar Contraseña - {$siteName}",
                    "Recuperar Contraseña",
                    $emailContent,
                    "Restablecer Contraseña",
                    $resetLink
                );
                
                if ($emailResult !== true) {
                    // Log the error but don't expose it to user
                    $this->db->insert('bitacora', [
                        'usuario_id' => $user['id'],
                        'accion' => 'EMAIL_ERROR',
                        'descripcion' => 'Error al enviar correo de recuperación: ' . $emailResult,
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                        'fecha' => date('Y-m-d H:i:s')
                    ]);
                }
                
                $success = 'Si el correo existe en nuestro sistema, recibirás instrucciones para recuperar tu contraseña.';
                
                $this->logAction('RECUPERAR_PASSWORD', 'Solicitud de recuperación de contraseña', 'usuarios', $user['id']);
            } else {
                // Por seguridad, mostrar el mismo mensaje
                $success = 'Si el correo existe en nuestro sistema, recibirás instrucciones para recuperar tu contraseña.';
            }
        }
        
        $this->viewPartial('auth/forgot-password', [
            'success' => $success,
            'error' => $error,
            'csrf_token' => $this->csrf_token()
        ]);
    }
    
    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        $success = '';
        $error = '';
        $validToken = false;
        
        if (empty($token)) {
            $error = 'Token de recuperación no proporcionado.';
        } else {
            // Validate token
            $user = $this->db->fetch(
                "SELECT * FROM usuarios WHERE token_recuperacion = :token AND token_expiracion > NOW() AND activo = 1",
                ['token' => $token]
            );
            
            if ($user) {
                $validToken = true;
                
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $csrfToken = $_POST['csrf_token'] ?? '';
                    if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
                        $error = 'Token de seguridad inválido. Por favor, recarga la página.';
                    } else {
                        $password = $_POST['password'] ?? '';
                        $passwordConfirm = $_POST['password_confirm'] ?? '';
                        
                        if (empty($password)) {
                            $error = 'La contraseña es requerida.';
                        } elseif (strlen($password) < 6) {
                            $error = 'La contraseña debe tener al menos 6 caracteres.';
                        } elseif ($password !== $passwordConfirm) {
                            $error = 'Las contraseñas no coinciden.';
                        } else {
                            // Update password
                            $this->db->update('usuarios', [
                                'password' => password_hash($password, PASSWORD_DEFAULT),
                                'token_recuperacion' => null,
                                'token_expiracion' => null,
                                'requiere_cambio_password' => 0
                            ], 'id = :id', ['id' => $user['id']]);
                            
                            $this->logAction('CAMBIO_PASSWORD', 'Contraseña restablecida mediante enlace de recuperación', 'usuarios', $user['id']);
                            
                            $validToken = false; // Hide form after success
                            $success = 'Tu contraseña ha sido restablecida exitosamente. Ahora puedes iniciar sesión con tu nueva contraseña.';
                        }
                    }
                }
            } else {
                $error = 'El enlace de recuperación es inválido o ha expirado. Por favor, solicita uno nuevo.';
            }
        }
        
        $this->viewPartial('auth/reset-password', [
            'success' => $success,
            'error' => $error,
            'validToken' => $validToken,
            'token' => $token,
            'csrf_token' => $this->csrf_token()
        ]);
    }
    
    public function registro() {
        // Si ya está autenticado, redirigir
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }
        
        $errors = [];
        $success = '';
        $data = [];
        $socioEncontrado = null;
        
        // Generar captcha
        if (!isset($_SESSION['captcha_num1']) || !isset($_SESSION['captcha_num2'])) {
            $_SESSION['captcha_num1'] = rand(1, 9);
            $_SESSION['captcha_num2'] = rand(1, 9);
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validar CSRF
            $token = $_POST['csrf_token'] ?? '';
            if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                $errors[] = 'Token de seguridad inválido. Por favor, recarga la página.';
            } else {
                $data = $this->sanitize($_POST);
                
                // Validar captcha
                $captchaRespuesta = (int)($_POST['captcha'] ?? 0);
                $captchaEsperado = $_SESSION['captcha_num1'] + $_SESSION['captcha_num2'];
                
                if ($captchaRespuesta !== $captchaEsperado) {
                    $errors[] = 'La respuesta del captcha es incorrecta';
                }
                
                // Validaciones
                if (empty($data['nombre'])) $errors[] = 'El nombre es requerido';
                if (empty($data['email'])) $errors[] = 'El correo electrónico es requerido';
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'El correo electrónico no es válido';
                if (empty($data['password'])) $errors[] = 'La contraseña es requerida';
                if (strlen($data['password'] ?? '') < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres';
                if ($data['password'] !== ($data['password_confirm'] ?? '')) $errors[] = 'Las contraseñas no coinciden';
                
                // Validar teléfono (max 10 dígitos)
                if (!empty($data['telefono'])) {
                    $telefono = preg_replace('/[^0-9]/', '', $data['telefono']);
                    if (strlen($telefono) > 10) {
                        $errors[] = 'El teléfono debe tener máximo 10 dígitos';
                    }
                }
                
                // Validar celular (max 10 dígitos)
                if (!empty($data['celular'])) {
                    $celular = preg_replace('/[^0-9]/', '', $data['celular']);
                    if (strlen($celular) > 10) {
                        $errors[] = 'El celular debe tener máximo 10 dígitos';
                    }
                }
                
                // Validar términos
                if (empty($data['acepta_terminos'])) {
                    $errors[] = 'Debe aceptar los términos y condiciones';
                }
                
                // Verificar email único
                if (empty($errors)) {
                    $exists = $this->db->fetch(
                        "SELECT id FROM usuarios WHERE email = :email",
                        ['email' => $data['email']]
                    );
                    if ($exists) $errors[] = 'El correo electrónico ya está registrado';
                }
                
                if (empty($errors)) {
                    // Crear usuario cliente
                    $userId = $this->db->insert('usuarios', [
                        'nombre' => $data['nombre'],
                        'email' => $data['email'],
                        'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                        'telefono' => $data['telefono'] ?? null,
                        'celular' => $data['celular'] ?? null,
                        'rol' => 'cliente',
                        'activo' => 1,
                        'requiere_cambio_password' => 0
                    ]);
                    
                    // Buscar si existe un socio con este email, teléfono o celular y vincularlo
                    $socio = $this->buscarSocioParaVincular($data);
                    
                    if ($socio) {
                        // Vincular usuario con socio existente
                        $this->db->insert('usuarios_socios', [
                            'usuario_id' => $userId,
                            'socio_id' => $socio['id']
                        ]);
                    }
                    
                    // Registrar en bitácora
                    $this->db->insert('bitacora', [
                        'usuario_id' => $userId,
                        'accion' => 'REGISTRO_CLIENTE',
                        'descripcion' => 'Registro de cliente: ' . $data['nombre'] . ($socio ? ' - Vinculado a socio ' . $socio['numero_socio'] : ' - Cuenta no vinculada'),
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                        'fecha' => date('Y-m-d H:i:s')
                    ]);
                    
                    $success = '¡Registro exitoso! Ahora puedes iniciar sesión con tus credenciales.';
                    if (!$socio) {
                        $success .= ' Tu cuenta aún no está vinculada a un socio. Podrás solicitar la vinculación desde tu portal.';
                    }
                    $data = []; // Limpiar datos
                    
                    // Regenerar captcha
                    $_SESSION['captcha_num1'] = rand(1, 9);
                    $_SESSION['captcha_num2'] = rand(1, 9);
                }
            }
            
            // Si hubo errores, regenerar captcha
            if (!empty($errors)) {
                $_SESSION['captcha_num1'] = rand(1, 9);
                $_SESSION['captcha_num2'] = rand(1, 9);
            }
        }
        
        $this->viewPartial('auth/registro', [
            'errors' => $errors,
            'success' => $success,
            'data' => $data,
            'captcha_num1' => $_SESSION['captcha_num1'],
            'captcha_num2' => $_SESSION['captcha_num2'],
            'csrf_token' => $this->csrf_token()
        ]);
    }

    public function solicitudIngreso() {
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }

        $errors = [];
        $success = '';
        $data = [];

        $tipo = $this->db->fetch(
            "SELECT id, nombre, descripcion
             FROM tipos_credito
             WHERE nombre = :nombre
             LIMIT 1",
            ['nombre' => 'Solicitud de Ingreso al Sistema']
        );

        if (!$tipo) {
            $errors[] = 'El formulario de solicitud de ingreso no está configurado. Contacta al administrador.';
            $this->viewPartial('auth/solicitud_ingreso', [
                'errors' => $errors,
                'success' => $success,
                'data' => $data,
                'tipo' => null,
                'campos' => [],
                'csrf_token' => $this->csrf_token()
            ]);
            return;
        }

        $campos = $this->db->fetchAll(
            "SELECT id, campo_nombre, campo_etiqueta, campo_tipo, campo_placeholder, campo_opciones, es_requerido
             FROM tipo_credito_campos
             WHERE tipo_credito_id = :tipo_id AND activo = 1
             ORDER BY orden, id",
            ['tipo_id' => $tipo['id']]
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                $errors[] = 'Token de seguridad inválido. Por favor, recarga la página.';
            } else {
                $valores = [];
                $nombreSolicitante = null;
                $emailSolicitante = null;
                $telefonoSolicitante = null;

                foreach ($campos as $campo) {
                    if ($campo['campo_tipo'] === 'titulo') {
                        continue;
                    }

                    $key = 'campo_' . $campo['id'];
                    $valor = $campo['campo_tipo'] === 'checkbox'
                        ? (isset($_POST[$key]) ? '1' : '')
                        : trim($_POST[$key] ?? '');

                    $data[$key] = $valor;

                    if ((int)$campo['es_requerido'] === 1 && $valor === '') {
                        $errors[] = 'El campo "' . $campo['campo_etiqueta'] . '" es requerido.';
                    }

                    if ($campo['campo_tipo'] === 'email' && $valor !== '' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = 'El campo "' . $campo['campo_etiqueta'] . '" debe contener un correo válido.';
                    }

                    if (in_array($campo['campo_tipo'], ['select', 'radio'])) {
                        $opciones = json_decode($campo['campo_opciones'] ?? '[]', true);
                        if ($valor !== '' && is_array($opciones) && !in_array($valor, $opciones)) {
                            $errors[] = 'El valor seleccionado para "' . $campo['campo_etiqueta'] . '" no es válido.';
                        }
                    }

                    if ($valor !== '') {
                        if (!$emailSolicitante && $campo['campo_tipo'] === 'email') {
                            $emailSolicitante = $valor;
                        }
                        if (!$telefonoSolicitante && $campo['campo_tipo'] === 'tel') {
                            $telefonoSolicitante = $valor;
                        }
                        if (
                            !$nombreSolicitante
                            && $campo['campo_nombre'] === 'nombre_completo'
                        ) {
                            $nombreSolicitante = $valor;
                        }
                    }

                    $valores[] = [
                        'campo_id' => (int)$campo['id'],
                        'campo_nombre' => $campo['campo_nombre'],
                        'campo_etiqueta' => $campo['campo_etiqueta'],
                        'campo_tipo' => $campo['campo_tipo'],
                        'valor' => $valor
                    ];
                }

                if (empty($campos)) {
                    $errors[] = 'El formulario no tiene campos configurados. Contacta al administrador.';
                }

                if (empty($errors)) {
                    try {
                        $folio = $this->generarFolioSolicitudIngreso();

                        $solicitudId = $this->db->insert('solicitudes_ingreso_sistema', [
                            'folio' => $folio,
                            'tipo_credito_id' => $tipo['id'],
                            'nombre_solicitante' => $nombreSolicitante,
                            'email_solicitante' => $emailSolicitante,
                            'telefono_solicitante' => $telefonoSolicitante,
                            'datos_formulario' => json_encode($valores, JSON_UNESCAPED_UNICODE),
                            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                            'estatus' => 'pendiente'
                        ]);

                        $this->db->insert('bitacora', [
                            'accion' => 'SOLICITUD_INGRESO_SISTEMA',
                            'descripcion' => 'Nueva solicitud pública de ingreso al sistema (' . $folio . ')',
                            'entidad' => 'solicitudes_ingreso_sistema',
                            'entidad_id' => $solicitudId,
                            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                            'fecha' => date('Y-m-d H:i:s')
                        ]);

                        $success = 'Tu solicitud fue enviada correctamente. Folio: ' . $folio;
                        $data = [];
                    } catch (Exception $e) {
                        $errors[] = 'Error al procesar la solicitud. Intenta nuevamente más tarde.';
                    }
                }
            }
        }

        $this->viewPartial('auth/solicitud_ingreso', [
            'errors' => $errors,
            'success' => $success,
            'data' => $data,
            'tipo' => $tipo,
            'campos' => $campos,
            'csrf_token' => $this->csrf_token()
        ]);
    }

    private function generarFolioSolicitudIngreso() {
        // Formato: ING-YYYYMMDDHHMMSSUUUUUU-RANDOM
        $micro = sprintf('%06d', (int) ((microtime(true) * 1000000) % 1000000));
        return 'ING-' . date('YmdHis') . $micro . '-' . strtoupper(substr(bin2hex(random_bytes(6)), 0, 12));
    }
    
    /**
     * Buscar socio existente en la DB por email, teléfono o celular para vincular
     */
    private function buscarSocioParaVincular($data) {
        // Buscar por email
        if (!empty($data['email'])) {
            $socio = $this->db->fetch(
                "SELECT id, numero_socio FROM socios WHERE email = :email AND estatus = 'activo'",
                ['email' => $data['email']]
            );
            if ($socio) return $socio;
        }
        
        // Buscar por celular
        if (!empty($data['celular'])) {
            $celular = preg_replace('/[^0-9]/', '', $data['celular']);
            $socio = $this->db->fetch(
                "SELECT id, numero_socio FROM socios WHERE (celular = :celular OR celular = :celular2) AND estatus = 'activo'",
                ['celular' => $celular, 'celular2' => $data['celular']]
            );
            if ($socio) return $socio;
        }
        
        // Buscar por teléfono
        if (!empty($data['telefono'])) {
            $telefono = preg_replace('/[^0-9]/', '', $data['telefono']);
            $socio = $this->db->fetch(
                "SELECT id, numero_socio FROM socios WHERE (telefono = :telefono OR telefono = :telefono2) AND estatus = 'activo'",
                ['telefono' => $telefono, 'telefono2' => $data['telefono']]
            );
            if ($socio) return $socio;
        }
        
        return null;
    }
    
    /**
     * API para buscar socios por teléfono, email o WhatsApp en el registro público
     */
    public function buscarSocio() {
        header('Content-Type: application/json');
        
        $query = $_GET['q'] ?? '';
        if (strlen($query) < 3) {
            echo json_encode(['found' => false, 'socio' => null]);
            exit;
        }
        
        // Limpiar solo dígitos si parece un teléfono
        $queryDigits = preg_replace('/[^0-9]/', '', $query);
        
        // Buscar por email, teléfono o celular
        $socio = $this->db->fetch(
            "SELECT id, nombre, apellido_paterno, apellido_materno, email, telefono, celular, numero_socio
             FROM socios 
             WHERE estatus = 'activo' AND (
                 email = :email OR 
                 telefono = :tel1 OR telefono = :tel2 OR
                 celular = :cel1 OR celular = :cel2
             )
             LIMIT 1",
            [
                'email' => $query,
                'tel1' => $query,
                'tel2' => strlen($queryDigits) >= 10 ? $queryDigits : '',
                'cel1' => $query,
                'cel2' => strlen($queryDigits) >= 10 ? $queryDigits : ''
            ]
        );
        
        if ($socio) {
            echo json_encode([
                'found' => true,
                'socio' => [
                    'nombre' => $socio['nombre'] . ' ' . $socio['apellido_paterno'] . ' ' . ($socio['apellido_materno'] ?? ''),
                    'email' => $socio['email'] ? substr($socio['email'], 0, 3) . '***@***' . substr($socio['email'], strrpos($socio['email'], '.')) : '',
                    'telefono' => $socio['telefono'] ? '****' . substr($socio['telefono'], -4) : '',
                    'celular' => $socio['celular'] ? '****' . substr($socio['celular'], -4) : '',
                    'numero_socio' => $socio['numero_socio']
                ]
            ]);
        } else {
            echo json_encode(['found' => false, 'socio' => null]);
        }
        exit;
    }
}
