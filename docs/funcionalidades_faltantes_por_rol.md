# Funcionalidades Faltantes por Rol

Este documento lista las funcionalidades propuestas en la **Propuesta de Roles y Funciones** que aún no han sido implementadas en el sistema. Una vez que se implemente alguna de estas funcionalidades, debe removerse de esta lista y añadirse el control de acceso correspondiente al rol indicado.

---

## 1. Administrador del Sistema
| Funcionalidad | Descripción |
|---|---|
| Configurar nómina | Parametrización de tablas de descuento, periodicidades y conceptos de nómina desde la interfaz del sistema. |
| Reabrir periodos | Mecanismo para reabrir un periodo contable/fiscal cerrado. |
| Ajustar saldos manualmente | Herramienta de ajuste directo de saldos de cuentas de ahorro o crédito desde la interfaz. |
| Configurar permisos | Panel de administración de permisos granulares por rol o usuario. |
| Gestionar respaldos | Módulo de creación, descarga y restauración de respaldos de base de datos desde el sistema. |

---

## 2. Presidencia
| Funcionalidad | Descripción |
|---|---|
| Dashboards ejecutivos | Panel ejecutivo con indicadores clave de desempeño (KPIs), tendencias y gráficas estratégicas diferenciado del dashboard general. |
| Autorizar créditos grandes | Flujo de autorización de doble firma para créditos que superen un umbral configurado. |
| Aprobar políticas | Módulo para aprobación formal de políticas de crédito, tasas y normativas internas. |
| Consultar auditorías | Vista de resúmenes de auditoría con filtros por periodo, módulo y usuario orientada a presidencia. |
| Ver morosidad | Reporte de morosidad con semáforos y tendencias históricas. |

---

## 3. Tesorería
| Funcionalidad | Descripción |
|---|---|
| Aprobar ciertos créditos | Flujo de aprobación de créditos menores por parte de tesorería, sin requerir la firma del administrador. |
| Validar conciliaciones | Módulo de conciliación bancaria con importación de estados de cuenta externos. |
| Autorizar ajustes financieros | Flujo de autorización de ajustes de saldo antes de aplicarlos al sistema. |
| Generar estados de cuenta | Generación de estados de cuenta individuales por socio (PDF/Excel). |

---

## 4. Contabilidad
| Funcionalidad | Descripción |
|---|---|
| Exportar pólizas contables | Generación y exportación de pólizas en formato compatible con sistemas contables (CONTPAQi, SAP, etc.). |
| Ver conciliaciones | Módulo de conciliación con detalle de diferencias entre registros internos y externos. |
| Generar reportes contables | Reportes específicos de contabilidad: balance general, estado de resultados, variaciones de capital. |
| Consultar amortizaciones | Vista detallada de tablas de amortización con estatus de pago por crédito. |

---

## 5. Responsable de Socios (`socios`)
| Funcionalidad | Descripción |
|---|---|
| Subir documentos | Módulo de gestión documental por socio (identificación, CURP, RFC, comprobantes). |
| Validar CURP/RFC | Integración con RENAPO/SAT para validación automática de CURP y RFC. |
| Gestionar expedientes | Módulo de expediente digital con checklist de documentación requerida. |
| Corregir homonimias | Herramienta para detección y resolución de socios con datos similares. |
| Consultar historial del socio | Vista consolidada del historial completo del socio (ahorro, créditos, pagos, movimientos). |

---

## 6. Responsable de Créditos (`creditos`)
| Funcionalidad | Descripción |
|---|---|
| Generar pagarés | Generación automática de documentos de pagaré en PDF para firma del solicitante. |
| Marcar vencidos | Proceso automático y/o manual para cambiar el estatus de créditos vencidos. |
| Registrar reestructuras | Módulo para reestructuración de créditos (ampliación de plazo, reducción de tasa, condonación de mora). |
| Registrar pagos parciales | Aplicación de pagos que no cubren la cuota completa con desglose de capital e intereses. |

---

## 7. Responsable de Nómina (`nomina`)
| Funcionalidad | Descripción |
|---|---|
| Validar layouts | Módulo de validación automática del formato de archivos de nómina antes de procesar. |
| Resolver incidencias de nómina | Flujo de gestión de incidencias detectadas durante el procesamiento (montos incorrectos, socios no encontrados, etc.). |
| Generar archivos de salida | Generación de archivos de descuento en el formato requerido por la institución pagadora. |
| Consultar errores de procesamiento | Bitácora de errores específica del módulo de nómina con posibilidad de reproceso. |

---

## 8. Cobranza (`cobranza`)
| Funcionalidad | Descripción |
|---|---|
| Registrar gestiones de cobranza | Módulo para registrar llamadas, visitas y acuerdos de pago con socios en mora. |
| Registrar convenios de pago | Módulo para formalizar convenios de pago (quitas, planes de pagos diferidos). |
| Generar cartas de cobranza | Generación de cartas de requerimiento de pago en PDF personalizadas por socio. |
| Registrar seguimiento | Bitácora de seguimiento por caso de cobranza con historial de gestiones. |
| Ver reportes de recuperación | Reporte de recuperación de cartera vencida con métricas de efectividad. |

---

## 9. Auditoría (`auditoria`)
| Funcionalidad | Descripción |
|---|---|
| Ver ajustes manuales | Reporte específico de todos los ajustes manuales de saldo realizados, con usuario y justificación. |
| Ver autorizaciones | Historial de operaciones que requirieron autorización explícita (créditos, ajustes, reestructuras). |
| Exportar auditorías | Exportación de los registros de auditoría/bitácora filtrados en CSV/PDF para revisión externa. |

---

> **Nota:** Las funcionalidades actualmente implementadas y ya controladas por rol se describen en `database/update_v2.6.sql`.
