<?php
/**
 * Controlador de Solicitudes de Ingreso al Sistema
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class SolicitudesIngresoController extends Controller {

    public function index() {
        $this->requireRole(['administrador']);

        $page    = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $search  = $_GET['q'] ?? '';
        $estatus = $_GET['estatus'] ?? '';

        // Estadísticas rápidas
        $stats = [
            'total'     => (int)($this->db->fetch("SELECT COUNT(*) AS c FROM solicitudes_ingreso_sistema")['c'] ?? 0),
            'pendiente' => (int)($this->db->fetch("SELECT COUNT(*) AS c FROM solicitudes_ingreso_sistema WHERE estatus = 'pendiente'")['c'] ?? 0),
            'atendida'  => (int)($this->db->fetch("SELECT COUNT(*) AS c FROM solicitudes_ingreso_sistema WHERE estatus = 'atendida'")['c'] ?? 0),
            'rechazada' => (int)($this->db->fetch("SELECT COUNT(*) AS c FROM solicitudes_ingreso_sistema WHERE estatus = 'rechazada'")['c'] ?? 0),
        ];

        $conditions = '1=1';
        $params     = [];

        if ($search) {
            $conditions .= " AND (s.folio LIKE :search1
                              OR s.nombre_solicitante LIKE :search2
                              OR s.email_solicitante LIKE :search3
                              OR s.telefono_solicitante LIKE :search4)";
            $params['search1'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
            $params['search3'] = "%{$search}%";
            $params['search4'] = "%{$search}%";
        }

        if ($estatus) {
            $conditions .= " AND s.estatus = :estatus";
            $params['estatus'] = $estatus;
        }

        $total      = (int)($this->db->fetch("SELECT COUNT(*) AS c FROM solicitudes_ingreso_sistema s WHERE {$conditions}", $params)['c'] ?? 0);
        $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;
        $offset     = ($page - 1) * $perPage;

        $solicitudes = $this->db->fetchAll(
            "SELECT s.*,
                    u.nombre AS atendido_nombre
             FROM solicitudes_ingreso_sistema s
             LEFT JOIN usuarios u ON s.atendido_por = u.id
             WHERE {$conditions}
             ORDER BY s.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $this->view('solicitudes_ingreso/index', [
            'pageTitle'   => 'Solicitudes de Ingreso',
            'solicitudes' => $solicitudes,
            'stats'       => $stats,
            'total'       => $total,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'search'      => $search,
            'estatus'     => $estatus,
        ]);
    }

    public function ver() {
        $this->requireRole(['administrador']);

        $id = (int)($this->params['id'] ?? 0);

        if ($id <= 0) {
            $this->setFlash('error', 'Solicitud no encontrada');
            $this->redirect('solicitudes-ingreso');
        }

        $solicitud = $this->db->fetch(
            "SELECT s.*, u.nombre AS atendido_nombre
             FROM solicitudes_ingreso_sistema s
             LEFT JOIN usuarios u ON s.atendido_por = u.id
             WHERE s.id = :id",
            ['id' => $id]
        );

        if (!$solicitud) {
            $this->setFlash('error', 'Solicitud no encontrada');
            $this->redirect('solicitudes-ingreso');
        }

        // Decodificar el JSON con los datos del formulario
        $datosCampos = json_decode($solicitud['datos_formulario'] ?? '[]', true) ?: [];

        $this->view('solicitudes_ingreso/ver', [
            'pageTitle'   => 'Solicitud de Ingreso — ' . htmlspecialchars($solicitud['folio']),
            'solicitud'   => $solicitud,
            'datosCampos' => $datosCampos,
            'csrf_token'  => $this->csrf_token(),
        ]);
    }

    public function aprobar() {
        $this->requireRole(['administrador']);

        $id = (int)($this->params['id'] ?? 0);

        if ($id <= 0) {
            $this->setFlash('error', 'Solicitud no encontrada');
            $this->redirect('solicitudes-ingreso');
        }

        $solicitud = $this->db->fetch(
            "SELECT * FROM solicitudes_ingreso_sistema WHERE id = :id AND estatus = 'pendiente'",
            ['id' => $id]
        );

        if (!$solicitud) {
            $this->setFlash('error', 'La solicitud no existe o ya fue procesada');
            $this->redirect('solicitudes-ingreso');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $notas = trim($this->sanitize($_POST['notas_admin'] ?? ''));

            try {
                $this->db->beginTransaction();

                $this->db->update('solicitudes_ingreso_sistema', [
                    'estatus'        => 'atendida',
                    'notas_admin'    => $notas,
                    'atendido_por'   => $_SESSION['user_id'],
                    'fecha_atencion' => date('Y-m-d H:i:s'),
                ], 'id = :id', ['id' => $id]);

                $this->logAction(
                    'APROBAR_SOLICITUD_INGRESO',
                    "Solicitud de ingreso aprobada. Folio: {$solicitud['folio']}",
                    'solicitudes_ingreso_sistema',
                    $id
                );

                // Generar credenciales temporales y crear socio/usuario pendiente
                $emailSolicitante = $this->obtenerCorreoSolicitud($solicitud);
                $tempPassword     = null;

                if ($emailSolicitante) {
                    $tempPassword = $this->generarPasswordTemporal();
                    $this->crearSocioYUsuarioPendiente($solicitud, $emailSolicitante, $tempPassword);
                }

                $this->db->commit();

                if ($emailSolicitante) {
                    $contenido = $this->construirContenidoCorreoAprobacion(
                        $solicitud['folio'],
                        $notas,
                        $emailSolicitante,
                        $tempPassword
                    );

                    $resultadoEmail = sendStyledEmail(
                        $emailSolicitante,
                        'Solicitud de Ingreso Aprobada - ' . $solicitud['folio'],
                        'Solicitud Aprobada',
                        $contenido,
                        'Acceder al sistema',
                        BASE_URL . '/socios/completar-perfil'
                    );

                    if ($resultadoEmail !== true) {
                        $this->logAction(
                            'ERROR_EMAIL_SOLICITUD_INGRESO',
                            "No se pudo enviar correo de aprobación para folio {$solicitud['folio']}: {$resultadoEmail}",
                            'solicitudes_ingreso_sistema',
                            $id
                        );
                    }
                }

                $this->setFlash('success', 'Solicitud aprobada exitosamente');
            } catch (Exception $e) {
                $this->db->rollBack();
                $this->setFlash('error', 'Error al aprobar la solicitud: ' . $e->getMessage());
            }
        }

        $this->redirect('solicitudes-ingreso/ver/' . $id);
    }

    public function rechazar() {
        $this->requireRole(['administrador']);

        $id = (int)($this->params['id'] ?? 0);

        if ($id <= 0) {
            $this->setFlash('error', 'Solicitud no encontrada');
            $this->redirect('solicitudes-ingreso');
        }

        $solicitud = $this->db->fetch(
            "SELECT * FROM solicitudes_ingreso_sistema WHERE id = :id AND estatus = 'pendiente'",
            ['id' => $id]
        );

        if (!$solicitud) {
            $this->setFlash('error', 'La solicitud no existe o ya fue procesada');
            $this->redirect('solicitudes-ingreso');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $notas = trim($this->sanitize($_POST['notas_admin'] ?? ''));

            if (empty($notas)) {
                $this->setFlash('error', 'Debe proporcionar un motivo de rechazo');
                $this->redirect('solicitudes-ingreso/ver/' . $id);
            }

            try {
                $this->db->update('solicitudes_ingreso_sistema', [
                    'estatus'        => 'rechazada',
                    'notas_admin'    => $notas,
                    'atendido_por'   => $_SESSION['user_id'],
                    'fecha_atencion' => date('Y-m-d H:i:s'),
                ], 'id = :id', ['id' => $id]);

                $this->logAction(
                    'RECHAZAR_SOLICITUD_INGRESO',
                    "Solicitud de ingreso rechazada. Folio: {$solicitud['folio']}",
                    'solicitudes_ingreso_sistema',
                    $id
                );

                $this->setFlash('success', 'Solicitud rechazada');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al rechazar la solicitud: ' . $e->getMessage());
            }
        }

        $this->redirect('solicitudes-ingreso/ver/' . $id);
    }

    private function obtenerCorreoSolicitud($solicitud) {
        $email = trim((string)($solicitud['email_solicitante'] ?? ''));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        }
        
        $datosDecodificados = json_decode($solicitud['datos_formulario'] ?? '[]', true);
        $datosCampos = is_array($datosDecodificados) ? $datosDecodificados : [];
        foreach ($datosCampos as $campo) {
            $valor = trim((string)($campo['valor'] ?? ''));
            if ($valor !== '' && filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                return $valor;
            }
        }
        
        return null;
    }

    private function generarPasswordTemporal($longitud = 10) {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $password = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $longitud; $i++) {
            $password .= $chars[random_int(0, $max)];
        }
        return $password;
    }

    private function crearSocioYUsuarioPendiente($solicitud, $emailSolicitante, $tempPassword) {
        // Skip if a user with this email already exists
        $usuarioExistente = $this->db->fetch(
            "SELECT id FROM usuarios WHERE email = :email",
            ['email' => $emailSolicitante]
        );
        if ($usuarioExistente) {
            return;
        }

        // Parse applicant name
        $nombreCompleto = trim((string)($solicitud['nombre_solicitante'] ?? ''));
        $partes = $this->parsearNombre($nombreCompleto);

        // Generate socio number
        $lastSocio = $this->db->fetch("SELECT numero_socio FROM socios ORDER BY id DESC LIMIT 1");
        $nextNum = 1;
        if ($lastSocio && preg_match('/SOC-(\d+)/', $lastSocio['numero_socio'], $matches)) {
            $nextNum = (int)$matches[1] + 1;
        }
        $numeroSocio = 'SOC-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        // Create pending socio
        $socioId = $this->db->insert('socios', [
            'numero_socio'     => $numeroSocio,
            'nombre'           => $partes['nombre'],
            'apellido_paterno' => $partes['apellido_paterno'],
            'apellido_materno' => $partes['apellido_materno'],
            'email'            => $emailSolicitante,
            'telefono'         => trim((string)($solicitud['telefono_solicitante'] ?? '')),
            'fecha_alta'       => date('Y-m-d'),
            'estatus'          => 'pendiente',
        ]);

        // Create savings account
        $lastCuenta = $this->db->fetch("SELECT numero_cuenta FROM cuentas_ahorro ORDER BY id DESC LIMIT 1");
        $nextCuentaNum = 1;
        if ($lastCuenta && preg_match('/AHO-(\d+)/', $lastCuenta['numero_cuenta'], $matches)) {
            $nextCuentaNum = (int)$matches[1] + 1;
        }
        $numeroCuenta = 'AHO-' . str_pad($nextCuentaNum, 4, '0', STR_PAD_LEFT);

        $this->db->insert('cuentas_ahorro', [
            'socio_id'       => $socioId,
            'numero_cuenta'  => $numeroCuenta,
            'saldo'          => 0,
            'tasa_interes'   => 0.03,
            'fecha_apertura' => date('Y-m-d'),
            'estatus'        => 'activa',
        ]);

        // Create user with 'socios' role
        $usuarioId = $this->db->insert('usuarios', [
            'nombre'                  => $nombreCompleto ?: 'Socio Pendiente',
            'email'                   => $emailSolicitante,
            'password'                => password_hash($tempPassword, PASSWORD_DEFAULT),
            'rol'                     => 'socios',
            'activo'                  => 1,
            'requiere_cambio_password' => 0,
        ]);

        // Link user to socio
        $this->db->insert('usuarios_socios', [
            'usuario_id' => $usuarioId,
            'socio_id'   => $socioId,
        ]);

        $this->logAction(
            'CREAR_SOCIO_PENDIENTE',
            "Socio pendiente creado desde solicitud de ingreso. Socio: {$numeroSocio}",
            'socios',
            $socioId
        );
    }

    private function parsearNombre($nombreCompleto) {
        $partes = array_values(array_filter(explode(' ', trim($nombreCompleto))));
        return [
            'nombre'           => $partes[0] ?? 'Socio',
            'apellido_paterno' => $partes[1] ?? 'Pendiente',
            'apellido_materno' => isset($partes[2]) ? implode(' ', array_slice($partes, 2)) : '',
        ];
    }

    private function construirContenidoCorreoAprobacion($folio, $notas, $email = null, $tempPassword = null) {
        $contenido = 'Tu solicitud de ingreso al sistema fue aprobada correctamente.<br><br>'
            . '<strong>Folio:</strong> ' . htmlspecialchars((string)$folio) . '<br>';

        if ($notas !== '') {
            $contenido .= '<br><strong>Notas del administrador:</strong><br>' . nl2br(htmlspecialchars((string)$notas)) . '<br>';
        }

        if ($email !== null && $tempPassword !== null) {
            $contenido .= '<br><div style="background-color:#f0f9ff;border-left:4px solid #3b82f6;padding:16px;border-radius:6px;margin:20px 0;">'
                . '<h3 style="margin-top:0;color:#1e40af;">🔐 Credenciales de acceso temporales</h3>'
                . '<p style="margin:4px 0;"><strong>Usuario (correo):</strong> ' . htmlspecialchars($email) . '</p>'
                . '<p style="margin:4px 0;"><strong>Contraseña temporal:</strong> <code style="background:#e0e7ff;padding:2px 6px;border-radius:4px;font-size:1.1em;">' . htmlspecialchars($tempPassword) . '</code></p>'
                . '<p style="margin-top:10px;font-size:0.9em;color:#374151;">Al ingresar al sistema deberás completar tu perfil y establecer una contraseña permanente.</p>'
                . '</div>';
        }

        return $contenido . '<br>Accede al sistema con las credenciales indicadas para completar tu registro.';
    }
}
