> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciosbdavanzado.php](https://dam.easycode.es/ejerciciosbdavanzado.php)

# Ejercicios de SQL avanzado: vistas, procedimientos y triggers

Once ejercicios originales sobre la base de datos de un gimnasio. Todas las soluciones se han ejecutado en MariaDB 10.11 (funcionan igual en MySQL 8) y los resultados que ves son los reales. Los ejercicios se encadenan: hazlos en orden, porque algunos usan vistas o cambian datos de los anteriores.

Si buscas ejercicios de consultas básicas, empieza por los [ejercicios de SQL con solución](ejerciciosbdsql.php).

## Base de datos de partida

    CREATE DATABASE gimnasio CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
    USE gimnasio;

    CREATE TABLE socios (
      id        INT AUTO_INCREMENT PRIMARY KEY,
      nombre    VARCHAR(60)  NOT NULL,
      email     VARCHAR(100) NOT NULL UNIQUE,
      alta      DATE         NOT NULL,
      ciudad    VARCHAR(40)
    );
    CREATE TABLE actividades (
      id        INT AUTO_INCREMENT PRIMARY KEY,
      nombre    VARCHAR(40)  NOT NULL UNIQUE,
      cuota     DECIMAL(6,2) NOT NULL CHECK (cuota >= 0),
      plazas    INT          NOT NULL CHECK (plazas > 0)
    );
    CREATE TABLE inscripciones (
      socio_id     INT  NOT NULL,
      actividad_id INT  NOT NULL,
      fecha        DATE NOT NULL,
      PRIMARY KEY (socio_id, actividad_id),
      FOREIGN KEY (socio_id)     REFERENCES socios(id),
      FOREIGN KEY (actividad_id) REFERENCES actividades(id)
    );
    CREATE TABLE pagos (
      id       INT AUTO_INCREMENT PRIMARY KEY,
      socio_id INT          NOT NULL,
      fecha    DATE         NOT NULL,
      importe  DECIMAL(7,2) NOT NULL CHECK (importe > 0),
      FOREIGN KEY (socio_id) REFERENCES socios(id)
    );

    INSERT INTO socios (nombre, email, alta, ciudad) VALUES
      ('Nerea Campos', 'nerea@correo.es', '2021-03-10', 'Vigo'),
      ('Óscar Leal',   'oscar@correo.es', '2024-09-01', 'Pontevedra'),
      ('Iria Vidal',   'iria@correo.es',  '2019-01-15', 'Vigo'),
      ('Raúl Mena',    'raul@correo.es',  '2026-02-20', NULL);
    INSERT INTO actividades (nombre, cuota, plazas) VALUES
      ('Yoga', 25.00, 12), ('Spinning', 30.00, 2), ('Natación', 40.00, 20), ('Pilates', 28.00, 10);
    INSERT INTO inscripciones VALUES
      (1,1,'2026-01-08'), (1,3,'2026-01-08'), (2,2,'2026-02-01'),
      (3,1,'2026-01-12'), (3,2,'2026-01-12'), (3,4,'2026-03-03');
    INSERT INTO pagos (socio_id, fecha, importe) VALUES
      (1,'2026-01-08',65.00), (1,'2026-02-05',65.00), (2,'2026-02-01',30.00),
      (3,'2026-01-12',83.00), (3,'2025-12-10',55.00);

Un socio se inscribe en varias actividades y cada actividad tiene un número máximo de plazas. Los pagos se registran aparte.

## Ejercicio 1. Vista con datos de dos tablas

Crea una vista `v_inscritos` que muestre el nombre de cada socio, la actividad en la que está inscrito y su cuota. Después consúltala ordenando por socio.

**Solución:**

    CREATE VIEW v_inscritos AS
    SELECT s.nombre AS socio, a.nombre AS actividad, a.cuota
    FROM inscripciones i
    JOIN socios s      ON s.id = i.socio_id
    JOIN actividades a ON a.id = i.actividad_id;

**Prueba:**

    SELECT * FROM v_inscritos ORDER BY socio, actividad;

    +--------------+-----------+-------+
    | socio        | actividad | cuota |
    +--------------+-----------+-------+
    | Iria Vidal   | Pilates   | 28.00 |
    | Iria Vidal   | Spinning  | 30.00 |
    | Iria Vidal   | Yoga      | 25.00 |
    | Nerea Campos | Natación  | 40.00 |
    | Nerea Campos | Yoga      | 25.00 |
    | Óscar Leal   | Spinning  | 30.00 |
    +--------------+-----------+-------+

Una vista guarda la consulta, no los datos: cada vez que se consulta se ejecuta de nuevo, así que siempre muestra la información actual.

## Ejercicio 2. Vista con agregados

Crea una vista `v_resumen_socios` con el nombre de cada socio, cuántas actividades tiene y cuánto paga al mes en total. Deben aparecer también los socios sin ninguna actividad, con 0.

**Solución:**

    CREATE VIEW v_resumen_socios AS
    SELECT s.nombre,
           COUNT(i.actividad_id)      AS actividades,
           COALESCE(SUM(a.cuota), 0)  AS total_mensual
    FROM socios s
    LEFT JOIN inscripciones i ON i.socio_id = s.id
    LEFT JOIN actividades a   ON a.id = i.actividad_id
    GROUP BY s.id, s.nombre;

**Prueba:**

    SELECT * FROM v_resumen_socios ORDER BY total_mensual DESC;

    +--------------+-------------+---------------+
    | nombre       | actividades | total_mensual |
    +--------------+-------------+---------------+
    | Iria Vidal   |           3 |         83.00 |
    | Nerea Campos |           2 |         65.00 |
    | Óscar Leal   |           1 |         30.00 |
    | Raúl Mena    |           0 |          0.00 |
    +--------------+-------------+---------------+

El `LEFT JOIN` conserva a Raúl aunque no tenga inscripciones, y `COALESCE` convierte en 0 la suma vacía, que sería `NULL`.

## Ejercicio 3. Índices y EXPLAIN

Se buscan a menudo los pagos de un socio en un intervalo de fechas. Crea un índice que acelere esa búsqueda y comprueba con `EXPLAIN` que se usa.

**Solución:**

    CREATE INDEX idx_pagos_socio_fecha ON pagos (socio_id, fecha);

**Prueba:**

    EXPLAIN SELECT * FROM pagos WHERE socio_id = 1 AND fecha BETWEEN '2026-01-01' AND '2026-12-31';

    +------+-------------+-------+-------+-----------------------+-----------------------+---------+------+------+-----------------------+
    | id   | select_type | table | type  | possible_keys         | key                   | key_len | ref  | rows | Extra                 |
    +------+-------------+-------+-------+-----------------------+-----------------------+---------+------+------+-----------------------+
    |    1 | SIMPLE      | pagos | range | idx_pagos_socio_fecha | idx_pagos_socio_fecha | 7       | NULL | 2    | Using index condition |
    +------+-------------+-------+-------+-----------------------+-----------------------+---------+------+------+-----------------------+

La columna `key` muestra el índice elegido. El orden de las columnas importa: este índice sirve para buscar por socio, o por socio y fecha, pero no solo por fecha. En tablas tan pequeñas el optimizador puede preferir leerlas enteras; con miles de filas la diferencia es grande.

## Ejercicio 4. Función almacenada

Escribe una función `cuota_con_descuento(id_socio)` que devuelva lo que paga un socio al mes con un descuento por antigüedad: un 10 % a partir de 2 años y un 20 % a partir de 5, contados a fecha de hoy.

**Solución:**

    DELIMITER //
    CREATE FUNCTION cuota_con_descuento(p_socio INT)
    RETURNS DECIMAL(7,2)
    READS SQL DATA
    BEGIN
      DECLARE v_total DECIMAL(7,2);
      DECLARE v_anios INT;

      SELECT COALESCE(SUM(a.cuota), 0) INTO v_total
      FROM inscripciones i JOIN actividades a ON a.id = i.actividad_id
      WHERE i.socio_id = p_socio;

      SELECT TIMESTAMPDIFF(YEAR, alta, CURDATE()) INTO v_anios
      FROM socios WHERE id = p_socio;

      RETURN CASE
        WHEN v_anios >= 5 THEN v_total * 0.80
        WHEN v_anios >= 2 THEN v_total * 0.90
        ELSE v_total
      END;
    END //
    DELIMITER ;

**Prueba:**

    SELECT nombre, alta, cuota_con_descuento(id) AS paga FROM socios ORDER BY id;

    +--------------+------------+-------+
    | nombre       | alta       | paga  |
    +--------------+------------+-------+
    | Nerea Campos | 2021-03-10 | 52.00 |
    | Óscar Leal   | 2024-09-01 | 27.00 |
    | Iria Vidal   | 2019-01-15 | 66.40 |
    | Raúl Mena    | 2026-02-20 |  0.00 |
    +--------------+------------+-------+

`DELIMITER` cambia el separador para que los `;` internos no terminen la orden antes de tiempo. El resultado depende del día en que se ejecute, porque usa `CURDATE()`; el de arriba es del 15 de diciembre de 2026.

## Ejercicio 5. Procedimiento con control de errores

Escribe un procedimiento `inscribir(id_socio, id_actividad)` que inscriba a un socio con la fecha de hoy. Si la actividad ya no tiene plazas, o el socio ya estaba inscrito, debe lanzar un error con un mensaje claro.

**Solución:**

    DELIMITER //
    CREATE PROCEDURE inscribir(IN p_socio INT, IN p_actividad INT)
    BEGIN
      DECLARE v_ocupadas INT;
      DECLARE v_plazas INT;

      IF EXISTS (SELECT 1 FROM inscripciones
                 WHERE socio_id = p_socio AND actividad_id = p_actividad) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El socio ya está inscrito en esa actividad';
      END IF;

      SELECT plazas INTO v_plazas FROM actividades WHERE id = p_actividad;
      SELECT COUNT(*) INTO v_ocupadas FROM inscripciones WHERE actividad_id = p_actividad;

      IF v_ocupadas >= v_plazas THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No quedan plazas en esa actividad';
      END IF;

      INSERT INTO inscripciones VALUES (p_socio, p_actividad, CURDATE());
    END //
    DELIMITER ;

**Prueba:**

    CALL inscribir(4, 1);
    SELECT * FROM v_inscritos WHERE socio = 'Raúl Mena';
    CALL inscribir(4, 2);

    +------------+-----------+-------+
    | socio      | actividad | cuota |
    +------------+-----------+-------+
    | Raúl Mena  | Yoga      | 25.00 |
    +------------+-----------+-------+
    --------------
    CALL inscribir(4, 2)
    --------------

    ERROR 1644 (45000) at line 3: No quedan plazas en esa actividad

`SIGNAL` detiene el procedimiento y devuelve el error a quien lo llamó. Spinning tiene 2 plazas y ya están ocupadas por Óscar e Iria, así que la segunda llamada falla.

## Ejercicio 6. Procedimiento con parámetro de salida

Escribe un procedimiento `total_pagado(id_socio, anio, OUT total)` que devuelva en `total` lo que ha pagado un socio en un año.

**Solución:**

    DELIMITER //
    CREATE PROCEDURE total_pagado(IN p_socio INT, IN p_anio INT, OUT p_total DECIMAL(9,2))
    BEGIN
      SELECT COALESCE(SUM(importe), 0) INTO p_total
      FROM pagos
      WHERE socio_id = p_socio AND YEAR(fecha) = p_anio;
    END //
    DELIMITER ;

**Prueba:**

    CALL total_pagado(3, 2026, @t);
    SELECT @t AS iria_2026;
    CALL total_pagado(3, 2025, @t);
    SELECT @t AS iria_2025;

    +-----------+
    | iria_2026 |
    +-----------+
    |     83.00 |
    +-----------+
    +-----------+
    | iria_2025 |
    +-----------+
    |     55.00 |
    +-----------+

El valor se recoge en una variable de sesión, que en MySQL y MariaDB empieza por `@`.

## Ejercicio 7. Trigger que corrige los datos

Crea un trigger que, antes de insertar o modificar un socio, guarde el email en minúsculas y sin espacios al principio ni al final.

**Solución:**

    DELIMITER //
    CREATE TRIGGER socios_email_ins BEFORE INSERT ON socios
    FOR EACH ROW
    BEGIN
      SET NEW.email = LOWER(TRIM(NEW.email));
    END //
    CREATE TRIGGER socios_email_upd BEFORE UPDATE ON socios
    FOR EACH ROW
    BEGIN
      SET NEW.email = LOWER(TRIM(NEW.email));
    END //
    DELIMITER ;

**Prueba:**

    INSERT INTO socios (nombre, email, alta, ciudad) VALUES ('Saúl Pazos', '  Saul.Pazos@Correo.ES ', '2026-12-15', 'Vigo');
    SELECT id, nombre, email FROM socios WHERE nombre = 'Saúl Pazos';

    +----+-------------+----------------------+
    | id | nombre      | email                |
    +----+-------------+----------------------+
    |  5 | Saúl Pazos  | saul.pazos@correo.es |
    +----+-------------+----------------------+

En un trigger `BEFORE` se puede modificar `NEW`, la fila que se va a guardar. En uno `AFTER` ya no.

## Ejercicio 8. Trigger de auditoría

Crea una tabla `auditoria_pagos` y un trigger que, cada vez que se borre un pago, guarde en ella el pago borrado, la fecha y hora y el usuario que lo borró.

**Solución:**

    CREATE TABLE auditoria_pagos (
      id        INT AUTO_INCREMENT PRIMARY KEY,
      pago_id   INT,
      socio_id  INT,
      importe   DECIMAL(7,2),
      borrado   DATETIME,
      usuario   VARCHAR(100)
    );

    DELIMITER //
    CREATE TRIGGER pagos_borrado AFTER DELETE ON pagos
    FOR EACH ROW
    BEGIN
      INSERT INTO auditoria_pagos (pago_id, socio_id, importe, borrado, usuario)
      VALUES (OLD.id, OLD.socio_id, OLD.importe, NOW(), CURRENT_USER());
    END //
    DELIMITER ;

**Prueba:**

    DELETE FROM pagos WHERE id = 5;
    SELECT pago_id, socio_id, importe, usuario FROM auditoria_pagos;

    +---------+----------+---------+----------------+
    | pago_id | socio_id | importe | usuario        |
    +---------+----------+---------+----------------+
    |       5 |        3 |   55.00 | root@localhost |
    +---------+----------+---------+----------------+

En un trigger de borrado solo existe `OLD`: la fila tal como era antes de eliminarla.

## Ejercicio 9. Cursor

Escribe un procedimiento `informe_ocupacion()` que recorra las actividades con un cursor y rellene una tabla `informe` con el nombre, las plazas ocupadas y el porcentaje de ocupación.

**Solución:**

    CREATE TABLE informe (
      actividad  VARCHAR(40),
      ocupadas   INT,
      porcentaje DECIMAL(5,1)
    );

    DELIMITER //
    CREATE PROCEDURE informe_ocupacion()
    BEGIN
      DECLARE v_fin BOOLEAN DEFAULT FALSE;
      DECLARE v_id INT;
      DECLARE v_nombre VARCHAR(40);
      DECLARE v_plazas INT;
      DECLARE v_ocupadas INT;
      DECLARE c CURSOR FOR SELECT id, nombre, plazas FROM actividades;
      -- Cuando el cursor no tenga más filas, se activa v_fin
      DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_fin = TRUE;

      DELETE FROM informe;
      OPEN c;
      bucle: LOOP
        FETCH c INTO v_id, v_nombre, v_plazas;
        IF v_fin THEN LEAVE bucle; END IF;
        SELECT COUNT(*) INTO v_ocupadas FROM inscripciones WHERE actividad_id = v_id;
        INSERT INTO informe VALUES (v_nombre, v_ocupadas, v_ocupadas * 100 / v_plazas);
      END LOOP;
      CLOSE c;
    END //
    DELIMITER ;

**Prueba:**

    CALL informe_ocupacion();
    SELECT * FROM informe ORDER BY porcentaje DESC;

    +-----------+----------+------------+
    | actividad | ocupadas | porcentaje |
    +-----------+----------+------------+
    | Spinning  |        2 |      100.0 |
    | Yoga      |        3 |       25.0 |
    | Pilates   |        1 |       10.0 |
    | Natación  |        1 |        5.0 |
    +-----------+----------+------------+

Este informe también se podría obtener con una sola consulta con `GROUP BY`. Los cursores tienen sentido cuando cada fila exige una lógica que no se puede expresar en una consulta.

## Ejercicio 10. Transacción

Óscar se pasa de Spinning a Pilates. Haz el cambio en una transacción: si cualquiera de las dos operaciones falla, no debe quedar a medias. Prueba también a deshacer un cambio con `ROLLBACK`.

**Solución:**

    START TRANSACTION;
    DELETE FROM inscripciones WHERE socio_id = 2 AND actividad_id = 2;
    INSERT INTO inscripciones VALUES (2, 4, CURDATE());
    COMMIT;

**Prueba:**

    SELECT * FROM v_inscritos WHERE socio = 'Óscar Leal';
    START TRANSACTION;
    DELETE FROM pagos;
    SELECT COUNT(*) AS pagos_dentro FROM pagos;
    ROLLBACK;
    SELECT COUNT(*) AS pagos_despues FROM pagos;

    +-------------+-----------+-------+
    | socio       | actividad | cuota |
    +-------------+-----------+-------+
    | Óscar Leal  | Pilates   | 28.00 |
    +-------------+-----------+-------+
    +--------------+
    | pagos_dentro |
    +--------------+
    |            0 |
    +--------------+
    +---------------+
    | pagos_despues |
    +---------------+
    |             4 |
    +---------------+

Dentro de la transacción la tabla parece vacía, pero `ROLLBACK` deshace el borrado. Las transacciones necesitan un motor que las soporte, como InnoDB, que es el predeterminado.

## Ejercicio 11. Usuarios y permisos

Crea un usuario `recepcion` que solo pueda consultar la vista `v_inscritos` y llamar al procedimiento `inscribir`, sin acceso directo a las tablas.

**Solución:**

    CREATE USER 'recepcion'@'localhost' IDENTIFIED BY 'Cambia-esta-clave-1';
    GRANT SELECT  ON gimnasio.v_inscritos TO 'recepcion'@'localhost';
    GRANT EXECUTE ON PROCEDURE gimnasio.inscribir TO 'recepcion'@'localhost';

**Prueba:**

    SHOW GRANTS FOR 'recepcion'@'localhost';

    +------------------------------------------------------------------------------------------------------------------+
    | Grants for recepcion@localhost                                                                                   |
    +------------------------------------------------------------------------------------------------------------------+
    | GRANT USAGE ON *.* TO `recepcion`@`localhost` IDENTIFIED BY PASSWORD '*8BD49EB1DC81ED5FF5C783346D74FA44B459C70A' |
    | GRANT SELECT ON `gimnasio`.`v_inscritos` TO `recepcion`@`localhost`                                              |
    | GRANT EXECUTE ON PROCEDURE `gimnasio`.`inscribir` TO `recepcion`@`localhost`                                     |
    +------------------------------------------------------------------------------------------------------------------+

El procedimiento se ejecuta con los permisos de quien lo creó (`SQL SECURITY DEFINER`, la opción por defecto), así que el usuario puede inscribir socios aunque no tenga permiso para escribir en la tabla. Es una forma habitual de limitar lo que puede hacer cada usuario.

## Para ampliar

- [Vistas e índices](apuntesbdvistas.php)
- [Procedimientos, funciones y cursores](apuntesbdprocedimientos.php)
- [Disparadores (triggers)](apuntesbdtriggers.php)
- [Usuarios, permisos y copias de seguridad](apuntesbdseguridad.php)
- [Retos de SQL en el navegador (easycode)](https://easycode.es/retos-sql.html)
