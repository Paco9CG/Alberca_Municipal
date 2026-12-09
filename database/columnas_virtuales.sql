-- NOMBRE COMPLETO DEL SOCIO
ALTER TABLE socios
ADD (
    soc_nombre_completo
    GENERATED ALWAYS AS (
        TRIM(
            soc_nombre || ' ' ||
            soc_apellido_paterno || ' ' ||
            NVL(soc_apellido_materno, '')
        )
    ) VIRTUAL
);


-- NOMBRE COMPLETO DEL INSTRUCTOR
ALTER TABLE instructores
ADD (
    ins_nombre_completo
    GENERATED ALWAYS AS (
        TRIM(
            ins_nombre || ' ' ||
            ins_apellido_paterno || ' ' ||
            NVL(ins_apellido_materno, '')
        )
    ) VIRTUAL
);


-- DURACIÓN REAL PROGRAMADA DE LA SESIÓN DE 
ALTER TABLE sesiones_alberca
ADD (
    sea_duracion_minutos
    GENERATED ALWAYS AS (
        (sea_hora_fin - sea_hora_inicio) * 1440
    ) VIRTUAL
);