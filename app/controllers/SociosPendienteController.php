<?php
/**
 * Controlador para completar el perfil de socios en estado "pendiente"
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class SociosPendienteController extends Controller {

    private $socioId = null;

    public function __construct($params = []) {
        parent::__construct($params);
        $this->requireAuth();

        // Only 'socios' role may access this controller
        if (($_SESSION['user_role'] ?? '') !== 'socios') {
            $this->setFlash('error', 'No tienes permisos para acceder a esta sección');
            $this->redirect('dashboard');
        }

        // Verify the linked socio exists and is pending
        $this->socioId = $this->getSocioIdForCurrentUser();
        if (!$this->socioId) {
            $this->setFlash('error', 'No se encontró un socio vinculado a tu cuenta');
            $this->redirect('dashboard');
        }
    }

    public function completarPerfil() {
        $socio = $this->db->fetch(
            "SELECT * FROM socios WHERE id = :id",
            ['id' => $this->socioId]
        );

        if (!$socio || $socio['estatus'] !== 'pendiente') {
            // Profile already completed
            $this->redirect('dashboard');
        }

        $unidades = $this->db->fetchAll(
            "SELECT * FROM unidades_trabajo WHERE activo = 1 ORDER BY nombre"
        );

        $errors = [];
        $data   = $socio; // Pre-populate with existing socio data

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = $this->sanitize($_POST);

            // Required field validations
            if (empty($data['nombre']))           $errors[] = 'El nombre es requerido';
            if (empty($data['apellido_paterno'])) $errors[] = 'El apellido paterno es requerido';

            // Email validation
            $newEmail = trim($data['email'] ?? '');
            if (empty($newEmail)) {
                $errors[] = 'El correo electrónico es requerido';
            } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'El correo electrónico no tiene un formato válido';
            } else {
                // Check email uniqueness in socios (excluding current socio)
                $emailEnSocios = $this->db->fetch(
                    "SELECT id FROM socios WHERE email = :email AND id != :id",
                    ['email' => $newEmail, 'id' => $this->socioId]
                );
                if ($emailEnSocios) {
                    $errors[] = 'El correo electrónico ya está asociado a otro socio';
                }

                // Check email uniqueness in usuarios (excluding current user)
                $emailEnUsuarios = $this->db->fetch(
                    "SELECT id FROM usuarios WHERE email = :email AND id != :user_id",
                    ['email' => $newEmail, 'user_id' => $_SESSION['user_id']]
                );
                if ($emailEnUsuarios) {
                    $errors[] = 'El correo electrónico ya está registrado en el sistema';
                }
            }

            // RFC uniqueness (excluding current socio)
            if (!empty($data['rfc'])) {
                $rfcExists = $this->db->fetch(
                    "SELECT id FROM socios WHERE rfc = :rfc AND id != :id",
                    ['rfc' => $data['rfc'], 'id' => $this->socioId]
                );
                if ($rfcExists) $errors[] = 'El RFC ya está registrado en el sistema';
            }

            // CURP uniqueness (excluding current socio)
            if (!empty($data['curp'])) {
                $curpExists = $this->db->fetch(
                    "SELECT id FROM socios WHERE curp = :curp AND id != :id",
                    ['curp' => $data['curp'], 'id' => $this->socioId]
                );
                if ($curpExists) $errors[] = 'El CURP ya está registrado en el sistema';
            }

            // Password validation
            $newPassword        = $_POST['new_password'] ?? '';
            $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';

            if (empty($newPassword)) {
                $errors[] = 'La nueva contraseña es requerida';
            } elseif (strlen($newPassword) < 6) {
                $errors[] = 'La contraseña debe tener al menos 6 caracteres';
            } elseif ($newPassword !== $newPasswordConfirm) {
                $errors[] = 'Las contraseñas no coinciden';
            }

            if (empty($errors)) {
                try {
                    $this->db->beginTransaction();

                    // Update socio with complete data and change status to 'activo'
                    $this->db->update('socios', [
                        'nombre'               => $data['nombre'],
                        'apellido_paterno'     => $data['apellido_paterno'] ?? '',
                        'apellido_materno'     => $data['apellido_materno'] ?? '',
                        'rfc'                  => strtoupper($data['rfc'] ?? ''),
                        'curp'                 => strtoupper($data['curp'] ?? ''),
                        'fecha_nacimiento'     => $data['fecha_nacimiento'] ?: null,
                        'genero'               => $data['genero'] ?? null,
                        'estado_civil'         => $data['estado_civil'] ?? null,
                        'bienes_separados'     => ($data['estado_civil'] ?? '') === 'casado' ? ($data['bienes_separados'] ?? null) : null,
                        'telefono'             => $data['telefono'] ?? '',
                        'celular'              => $data['celular'] ?? '',
                        'email'                => $newEmail,
                        'correo'               => $newEmail,
                        'direccion'            => $data['direccion'] ?? '',
                        'colonia'              => $data['colonia'] ?? '',
                        'municipio'            => $data['municipio'] ?? '',
                        'estado_domicilio'     => $data['estado_domicilio'] ?? $data['estado'] ?? 'Querétaro',
                        'codigo_postal'        => $data['codigo_postal'] ?? '',
                        'unidad_trabajo_id'    => $data['unidad_trabajo_id'] ?: null,
                        'puesto'               => $data['puesto'] ?? '',
                        'numero_empleado'      => $data['numero_empleado'] ?? '',
                        'fecha_ingreso_trabajo' => $data['fecha_ingreso_trabajo'] ?: null,
                        'salario_mensual'      => $data['salario_mensual'] ?: null,
                        'nivel_educativo'      => $data['nivel_educativo'] ?? null,
                        'beneficiario_nombre'  => $data['beneficiario_nombre'] ?? '',
                        'beneficiario_parentesco' => $data['beneficiario_parentesco'] ?? '',
                        'beneficiario_telefono' => $data['beneficiario_telefono'] ?? '',
                        'observaciones'        => $data['observaciones'] ?? '',
                        'estatus'              => 'activo',
                    ], 'id = :id', ['id' => $this->socioId]);

                    // Handle identification file upload
                    if (isset($_FILES['identificacion_oficial']) && $_FILES['identificacion_oficial']['error'] === UPLOAD_ERR_OK) {
                        $file        = $_FILES['identificacion_oficial'];
                        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                        $maxSize     = 5 * 1024 * 1024;
                        $fileType    = mime_content_type($file['tmp_name']);

                        if (in_array($fileType, $allowedTypes) && $file['size'] <= $maxSize) {
                            $ext          = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                            $nombreArchivo = 'id_' . $this->socioId . '_' . time() . '.' . $ext;
                            $uploadDir    = UPLOADS_PATH . '/identificaciones';
                            if (!is_dir($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                            if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $nombreArchivo)) {
                                $this->db->update('socios', [
                                    'identificacion_oficial' => $nombreArchivo,
                                ], 'id = :id', ['id' => $this->socioId]);
                            }
                        }
                    }

                    // Update user email and password
                    $this->db->update('usuarios', [
                        'nombre'   => $data['nombre'] . ' ' . $data['apellido_paterno'],
                        'email'    => $newEmail,
                        'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                    ], 'id = :id', ['id' => $_SESSION['user_id']]);

                    $this->db->commit();

                    // Update session email
                    $_SESSION['user_email']  = $newEmail;
                    $_SESSION['user_nombre'] = $data['nombre'] . ' ' . $data['apellido_paterno'];
                    unset($_SESSION['socio_pendiente']);

                    $this->logAction(
                        'COMPLETAR_PERFIL_SOCIO',
                        'Socio completó su perfil y activó su cuenta',
                        'socios',
                        $this->socioId
                    );

                    $this->setFlash('success', '¡Bienvenido! Tu perfil ha sido completado exitosamente.');
                    $this->redirect('dashboard');
                } catch (Exception $e) {
                    $this->db->rollBack();
                    $errors[] = 'Error al guardar los datos: ' . $e->getMessage();
                }
            }
        }

        $this->view('socios/completar_perfil', [
            'pageTitle' => 'Completar mi Perfil',
            'socio'     => $data,
            'unidades'  => $unidades,
            'errors'    => $errors,
            'csrf_token' => $this->csrf_token(),
        ]);
    }
}
