-- ÍNDICES PARA LLAVES FORÁNEAS

-- Tabla SESIONES
CREATE INDEX sesiones_usr_ix
ON sesiones (usr_id);

-- Tabla USUARIOS
CREATE INDEX usuarios_ses_ix
ON usuarios (ses_id);

-- Tabla ROLES
CREATE INDEX roles_ses_ix
ON roles (ses_id);

-- Tabla USUARIOS_ROLES
CREATE INDEX ur_usr_ix
ON usuarios_roles (usr_id);

CREATE INDEX ur_rol_ix
ON usuarios_roles (rol_id);

CREATE INDEX ur_ses_ix
ON usuarios_roles (ses_id);

-- Tabla PERMISOS
CREATE INDEX permisos_rol_ix
ON permisos (rol_id);

CREATE INDEX permisos_ses_ix
ON permisos (ses_id);

-- Tablas propias del sistema
CREATE INDEX socios_ses_ix
ON socios (ses_id);

CREATE INDEX instructores_ses_ix
ON instructores (ses_id);

CREATE INDEX tipos_sesion_ses_ix
ON tipos_sesion (ses_id);

CREATE INDEX sea_ins_ix
ON sesiones_alberca (ins_id);

CREATE INDEX sea_tse_ix
ON sesiones_alberca (tse_id);

CREATE INDEX sesiones_alberca_ses_ix
ON sesiones_alberca (ses_id);

CREATE INDEX inc_sea_ix
ON inscripciones (sea_id);

CREATE INDEX inc_ses_ix
ON inscripciones (ses_id);

CREATE INDEX bitacora_ses_ix
ON bitacora (ses_id);



-- ÍNDICES PARA CONSULTAS FRECUENTES

-- Búsqueda de socios por apellidos y nombre.
CREATE INDEX socios_apellidos_ix
ON socios (soc_apellido_paterno, soc_apellido_materno, soc_nombre);

-- Búsqueda de instructores por apellidos y nombre.
CREATE INDEX instructores_apellidos_ix
ON instructores (ins_apellido_paterno, ins_apellido_materno, ins_nombre);

-- Consulta de sesiones de alberca por fecha.
CREATE INDEX sea_fecha_ix
ON sesiones_alberca (sea_fecha);

-- Consulta de inscripciones por socio y fecha.
CREATE INDEX inc_soc_fecha_ix
ON inscripciones (soc_id, inc_fecha);

-- Consulta de bitácora por fecha.
CREATE INDEX bitacora_fecha_ix
ON bitacora (bit_fecha);