-- LLAVES FORÁNEAS DE SEGURIDAD Y AUDITORÍA

-- SESIONES
ALTER TABLE sesiones
ADD CONSTRAINT sesiones_usr_fk
FOREIGN KEY (usr_id) REFERENCES usuarios (usr_id);

-- USUARIOS
ALTER TABLE usuarios
ADD CONSTRAINT usuarios_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- ROLES
ALTER TABLE roles
ADD CONSTRAINT roles_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- USUARIOS_ROLES
ALTER TABLE usuarios_roles
ADD CONSTRAINT ur_usr_fk
FOREIGN KEY (usr_id) REFERENCES usuarios (usr_id);

ALTER TABLE usuarios_roles
ADD CONSTRAINT ur_rol_fk
FOREIGN KEY (rol_id) REFERENCES roles (rol_id);

ALTER TABLE usuarios_roles
ADD CONSTRAINT ur_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- PERMISOS
ALTER TABLE permisos
ADD CONSTRAINT permisos_rol_fk
FOREIGN KEY (rol_id) REFERENCES roles (rol_id);

ALTER TABLE permisos
ADD CONSTRAINT permisos_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);



-- LLAVES FORÁNEAS DE ALBERCA_MUNICIPAL

-- SOCIOS
ALTER TABLE socios
ADD CONSTRAINT socios_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- INSTRUCTORES
ALTER TABLE instructores
ADD CONSTRAINT instructores_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- TIPO_SESION
ALTER TABLE tipos_sesion
ADD CONSTRAINT tipos_sesion_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- SESIONES_ALBERCA
ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_ins_fk
FOREIGN KEY (ins_id) REFERENCES instructores (ins_id);

ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_tse_fk
FOREIGN KEY (tse_id) REFERENCES tipos_sesion (tse_id);

ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- INSCRIPCIONES
ALTER TABLE inscripciones
ADD CONSTRAINT inc_soc_fk
FOREIGN KEY (soc_id) REFERENCES socios (soc_id);

ALTER TABLE inscripciones
ADD CONSTRAINT inc_sea_fk
FOREIGN KEY (sea_id) REFERENCES sesiones_alberca (sea_id);

ALTER TABLE inscripciones
ADD CONSTRAINT inc_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);

-- BITACORA
ALTER TABLE bitacora
ADD CONSTRAINT bitacora_ses_fk
FOREIGN KEY (ses_id) REFERENCES sesiones (ses_id);


-- RESTRICCIONES UNIQUE

-- Una CURP no puede pertenecer a dos socios.
ALTER TABLE socios
ADD CONSTRAINT socios_curp_uq UNIQUE (soc_curp);

-- Un socio no puede tener dos inscripciones para la misma sesión de alberca.
ALTER TABLE inscripciones
ADD CONSTRAINT inc_soc_sea_uq UNIQUE (soc_id, sea_id);


-- RESTRICCIONES CHECK

-- Estados permitidos para los socios.
ALTER TABLE socios
ADD CONSTRAINT socios_estado_ck
CHECK (soc_estado IN ('ACTIVO', 'INACTIVO'));

-- Estados permitidos para los instructores.
ALTER TABLE instructores
ADD CONSTRAINT instructores_estado_ck
CHECK (ins_estado IN ('ACTIVO', 'INACTIVO'));

-- Duración positiva para cada tipo de sesión.
ALTER TABLE tipos_sesion
ADD CONSTRAINT tipos_sesion_duracion_ck
CHECK (tse_duracion_min > 0);

-- Estados permitidos para los tipos de sesión.
ALTER TABLE tipos_sesion
ADD CONSTRAINT tipos_sesion_estado_ck
CHECK (tse_estado IN ('ACTIVO', 'INACTIVO'));

-- Cupo positivo y costo no negativo.
ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_cupo_ck
CHECK (sea_cupo > 0);

ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_costo_ck
CHECK (sea_costo >= 0);

-- La hora final debe ser posterior a la hora inicial.
ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_horario_ck
CHECK (sea_hora_fin > sea_hora_inicio);

-- Estados permitidos para una sesión de alberca.
ALTER TABLE sesiones_alberca
ADD CONSTRAINT sea_estado_ck
CHECK (sea_estado IN ('PROGRAMADA', 'EN CURSO', 'FINALIZADA', 'CANCELADA'));

-- Estados permitidos para una inscripción.
ALTER TABLE inscripciones
ADD CONSTRAINT inc_estado_ck
CHECK (inc_estado IN ('ACTIVA', 'CANCELADA'));

-- La fecha final de una asignación de rol, si existe, debe ser posterior
-- a su fecha de inicio.
ALTER TABLE usuarios_roles
ADD CONSTRAINT ur_vigencia_ck
CHECK (ur_fin IS NULL OR ur_fin > ur_inicio);
