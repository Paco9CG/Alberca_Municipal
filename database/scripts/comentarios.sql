-- TABLAS DE SEGURIDAD Y AUDITORÍA


COMMENT ON TABLE usuarios IS
'Usuarios registrados en la aplicación; no son cuentas del motor Oracle.';

COMMENT ON COLUMN usuarios.usr_id IS
'Identificador único del usuario de la aplicación.';

COMMENT ON COLUMN usuarios.usr_nombre IS
'Nombre de acceso del usuario.';

COMMENT ON COLUMN usuarios.usr_pwd IS
'Campo para almacenar el hash de la contraseña según el diseño de la Unidad 4.';

COMMENT ON COLUMN usuarios.usr_creado IS
'Fecha de creación del usuario.';

COMMENT ON COLUMN usuarios.ses_id IS
'Sesión de aplicación en la que se creó el usuario.';


COMMENT ON TABLE sesiones IS
'Sesiones de acceso de los usuarios a la aplicación.';

COMMENT ON COLUMN sesiones.ses_id IS
'Identificador único de la sesión de aplicación.';

COMMENT ON COLUMN sesiones.ses_token IS
'Token único que identifica la sesión de aplicación.';

COMMENT ON COLUMN sesiones.ses_inicio IS
'Fecha y hora de inicio de la sesión.';

COMMENT ON COLUMN sesiones.ses_ultima_actividad IS
'Fecha y hora de la última actividad registrada.';

COMMENT ON COLUMN sesiones.ses_fin IS
'Fecha y hora de cierre; NULL indica que la sesión continúa abierta.';

COMMENT ON COLUMN sesiones.ses_ip IS
'Dirección IP del equipo desde el que se inició la sesión.';

COMMENT ON COLUMN sesiones.usr_id IS
'Usuario de la aplicación propietario de la sesión.';


COMMENT ON TABLE usuarios_roles IS
'Historial de asignaciones de roles a usuarios de la aplicación.';

COMMENT ON COLUMN usuarios_roles.ur_id IS
'Identificador único de la asignación de rol.';

COMMENT ON COLUMN usuarios_roles.ur_asignacion IS
'Fecha en que se registró la asignación.';

COMMENT ON COLUMN usuarios_roles.ur_inicio IS
'Inicio de vigencia de la asignación del rol.';

COMMENT ON COLUMN usuarios_roles.ur_fin IS
'Fin de vigencia; NULL indica que la asignación sigue vigente.';

COMMENT ON COLUMN usuarios_roles.usr_id IS
'Usuario al que se asignó el rol.';

COMMENT ON COLUMN usuarios_roles.rol_id IS
'Rol asignado al usuario.';

COMMENT ON COLUMN usuarios_roles.ses_id IS
'Sesión de aplicación desde la que se realizó la asignación.';


COMMENT ON TABLE permisos IS
'Historial de máscaras de permisos asignadas a los roles.';

COMMENT ON COLUMN permisos.perm_id IS
'Identificador único del registro de permisos.';

COMMENT ON COLUMN permisos.perm_permisos IS
'Máscara hexadecimal de 32 caracteres que representa los permisos.';

COMMENT ON COLUMN permisos.perm_creado IS
'Fecha de creación de la máscara de permisos.';

COMMENT ON COLUMN permisos.ses_id IS
'Sesión de aplicación en la que se registró la máscara.';

COMMENT ON COLUMN permisos.rol_id IS
'Rol al que corresponde la máscara de permisos.';


-- TABLAS PROPIAS DEL SISTEMA ALBERCA_MUNICIPAL


COMMENT ON TABLE tipos_sesion IS
'Catálogo de tipos de actividades o sesiones que ofrece la alberca.';

COMMENT ON COLUMN tipos_sesion.tse_id IS
'Identificador único del tipo de sesión.';

COMMENT ON COLUMN tipos_sesion.tse_nombre IS
'Nombre del tipo de actividad.';

COMMENT ON COLUMN tipos_sesion.tse_descripcion IS
'Descripción del tipo de actividad.';

COMMENT ON COLUMN tipos_sesion.tse_duracion_min IS
'Duración prevista de la actividad en minutos.';

COMMENT ON COLUMN tipos_sesion.tse_estado IS
'Estado del tipo de sesión: ACTIVO o INACTIVO.';

COMMENT ON COLUMN tipos_sesion.ses_id IS
'Sesión de aplicación en la que se registró el tipo de sesión.';


COMMENT ON TABLE sesiones_alberca IS
'Clases y actividades programadas en las instalaciones de la alberca.';

COMMENT ON COLUMN sesiones_alberca.sea_id IS
'Identificador único de la sesión de alberca.';

COMMENT ON COLUMN sesiones_alberca.sea_fecha IS
'Fecha programada para la actividad.';

COMMENT ON COLUMN sesiones_alberca.sea_hora_inicio IS
'Fecha y hora de inicio programadas.';

COMMENT ON COLUMN sesiones_alberca.sea_hora_fin IS
'Fecha y hora de finalización programadas.';

COMMENT ON COLUMN sesiones_alberca.sea_cupo IS
'Cantidad máxima de socios que pueden inscribirse.';

COMMENT ON COLUMN sesiones_alberca.sea_costo IS
'Costo de participación en la sesión.';

COMMENT ON COLUMN sesiones_alberca.sea_estado IS
'Estado de la sesión: PROGRAMADA, EN_CURSO, FINALIZADA o CANCELADA.';

COMMENT ON COLUMN sesiones_alberca.ins_id IS
'Instructor responsable de impartir la sesión.';

COMMENT ON COLUMN sesiones_alberca.tse_id IS
'Tipo de actividad correspondiente a la sesión.';

COMMENT ON COLUMN sesiones_alberca.ses_id IS
'Sesión de aplicación en la que se registró la sesión de alberca.';


COMMENT ON TABLE inscripciones IS
'Inscripciones de socios a las sesiones programadas de la alberca.';

COMMENT ON COLUMN inscripciones.inc_id IS
'Identificador único de la inscripción.';

COMMENT ON COLUMN inscripciones.inc_fecha IS
'Fecha en que se registró la inscripción.';

COMMENT ON COLUMN inscripciones.inc_estado IS
'Estado de la inscripción: ACTIVA o CANCELADA.';

COMMENT ON COLUMN inscripciones.soc_id IS
'Socio que realiza la inscripción.';

COMMENT ON COLUMN inscripciones.sea_id IS
'Sesión de alberca a la que se inscribe el socio.';

COMMENT ON COLUMN inscripciones.ses_id IS
'Sesión de aplicación en la que se registró la inscripción.';


COMMENT ON TABLE bitacora IS
'Registro descriptivo de operaciones realizadas en el sistema.';

COMMENT ON COLUMN bitacora.bit_id IS
'Identificador único del registro de bitácora.';

COMMENT ON COLUMN bitacora.bit_fecha IS
'Fecha y hora en que se registró la operación.';

COMMENT ON COLUMN bitacora.bit_operacion IS
'Tipo de operación realizada.';

COMMENT ON COLUMN bitacora.bit_tabla IS
'Tabla del sistema sobre la que se realizó la operación.';

COMMENT ON COLUMN bitacora.bit_descripcion IS
'Descripción adicional de la operación registrada.';

COMMENT ON COLUMN bitacora.ses_id IS
'Sesión de aplicación relacionada con la operación.';
