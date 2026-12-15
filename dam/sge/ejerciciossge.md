> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciossge.php](https://dam.easycode.es/ejerciciossge.php)

# Ejercicios de SQL para un ERP resueltos: ventas, stock y facturas

Trece ejercicios originales sobre los datos de gestión de «La Huerta Verde», una distribuidora de productos ecológicos con clientes, comerciales, proveedores, pedidos, líneas y facturas. Son las consultas que hay detrás de los informes de cualquier ERP, Odoo incluido: qué se ha vendido, qué margen deja, qué hay que reponer y quién debe dinero.

Las soluciones están en SQL estándar y se han ejecutado en SQLite; el resultado mostrado es el real. Descarga la base de datos (<a href="huerta-verde.sql" download="">huerta-verde.sql</a>) y cárgala con `sqlite3 huerta.db < huerta-verde.sql` o en DB Browser for SQLite. Cada ejercicio parte de los datos originales. La teoría está en los apuntes del [modelo de datos de un ERP](apuntessgemodelo.php) y de [informes e indicadores con SQL](apuntessgeinformes.php).

    -- Distribuidora «La Huerta Verde»: base de datos de ejemplo
    PRAGMA foreign_keys = ON;

    CREATE TABLE comercial (
      id      INTEGER PRIMARY KEY,
      nombre  TEXT NOT NULL,
      comision REAL NOT NULL CHECK (comision BETWEEN 0 AND 0.2)
    );

    CREATE TABLE cliente (
      id      INTEGER PRIMARY KEY,
      nombre  TEXT NOT NULL,
      ciudad  TEXT NOT NULL,
      tipo    TEXT NOT NULL CHECK (tipo IN ('tienda', 'restaurante', 'particular')),
      alta    TEXT NOT NULL,
      comercial_id INTEGER REFERENCES comercial(id)
    );

    CREATE TABLE proveedor (
      id     INTEGER PRIMARY KEY,
      nombre TEXT NOT NULL
    );

    CREATE TABLE producto (
      id      INTEGER PRIMARY KEY,
      nombre  TEXT NOT NULL UNIQUE,
      categoria TEXT NOT NULL,
      coste   REAL NOT NULL CHECK (coste > 0),
      precio  REAL NOT NULL CHECK (precio > 0),
      stock   INTEGER NOT NULL CHECK (stock >= 0),
      minimo  INTEGER NOT NULL,
      proveedor_id INTEGER NOT NULL REFERENCES proveedor(id)
    );

    CREATE TABLE pedido (
      id      INTEGER PRIMARY KEY,
      cliente_id INTEGER NOT NULL REFERENCES cliente(id),
      fecha   TEXT NOT NULL,
      estado  TEXT NOT NULL CHECK (estado IN ('borrador', 'confirmado', 'facturado', 'cancelado'))
    );

    CREATE TABLE linea (
      pedido_id   INTEGER NOT NULL REFERENCES pedido(id),
      producto_id INTEGER NOT NULL REFERENCES producto(id),
      cantidad    INTEGER NOT NULL CHECK (cantidad > 0),
      precio      REAL NOT NULL,          -- precio en el momento de la venta
      descuento   REAL NOT NULL DEFAULT 0 CHECK (descuento BETWEEN 0 AND 0.5),
      PRIMARY KEY (pedido_id, producto_id)
    );

    CREATE TABLE factura (
      id        INTEGER PRIMARY KEY,
      pedido_id INTEGER NOT NULL UNIQUE REFERENCES pedido(id),
      fecha     TEXT NOT NULL,
      pagada    INTEGER NOT NULL DEFAULT 0
    );

    INSERT INTO comercial VALUES (1, 'Rocío', 0.05), (2, 'Germán', 0.04);

    INSERT INTO cliente VALUES
     (1, 'Ecotienda El Brote', 'Zaragoza', 'tienda', '2025-03-10', 1),
     (2, 'Restaurante Raíces', 'Huesca', 'restaurante', '2025-06-02', 1),
     (3, 'Mercado Natural', 'Zaragoza', 'tienda', '2025-09-15', 2),
     (4, 'Laura Gil', 'Teruel', 'particular', '2026-01-20', NULL),
     (5, 'Bar La Era', 'Huesca', 'restaurante', '2026-02-11', 2),
     (6, 'Herboristería Salvia', 'Calatayud', 'tienda', '2026-04-05', 1);

    INSERT INTO proveedor VALUES (1, 'Cooperativa del Ebro'), (2, 'Molinos Somontano'), (3, 'Apícola Moncayo');

    INSERT INTO producto VALUES
     (1, 'Aceite de oliva 1 l',   'Aceites',  6.20, 9.50, 40, 20, 1),
     (2, 'Harina integral 1 kg',  'Harinas',  1.10, 2.10, 42, 30, 2),
     (3, 'Miel de romero 500 g',  'Mieles',   4.00, 7.20, 25, 10, 3),
     (4, 'Arroz integral 1 kg',   'Cereales', 1.60, 2.90, 60, 25, 1),
     (5, 'Lentejas 1 kg',         'Legumbres',1.90, 3.40,  8, 15, 1),
     (6, 'Avena en copos 500 g',  'Cereales', 0.95, 1.95, 30, 15, 2),
     (7, 'Miel de milflores 1 kg','Mieles',   6.50, 11.00, 5,  8, 3);

    INSERT INTO pedido VALUES
     (1, 1, '2026-09-04', 'facturado'),
     (2, 2, '2026-09-18', 'facturado'),
     (3, 3, '2026-10-02', 'facturado'),
     (4, 1, '2026-10-21', 'facturado'),
     (5, 5, '2026-10-30', 'confirmado'),
     (6, 2, '2026-11-08', 'facturado'),
     (7, 3, '2026-11-19', 'confirmado'),
     (8, 4, '2026-11-25', 'cancelado'),
     (9, 1, '2026-12-03', 'confirmado'),
     (10, 5, '2026-12-09', 'borrador');

    INSERT INTO linea VALUES
     (1, 1, 12, 9.50, 0.05), (1, 3, 10, 7.20, 0), (1, 6, 20, 1.95, 0),
     (2, 1, 6, 9.50, 0),     (2, 4, 15, 2.90, 0), (2, 5, 10, 3.40, 0),
     (3, 2, 40, 2.10, 0.10), (3, 4, 30, 2.90, 0.10), (3, 6, 25, 1.95, 0),
     (4, 3, 12, 7.20, 0),    (4, 7, 6, 11.00, 0),
     (5, 1, 4, 9.50, 0),     (5, 5, 6, 3.40, 0),
     (6, 1, 8, 9.50, 0),     (6, 4, 20, 2.90, 0), (6, 2, 10, 2.10, 0),
     (7, 3, 8, 7.20, 0.05),  (7, 2, 30, 2.10, 0.10),
     (8, 7, 2, 11.00, 0),
     (9, 1, 10, 9.50, 0.05), (9, 6, 30, 1.95, 0),
     (10, 4, 10, 2.90, 0);

    INSERT INTO factura VALUES
     (1, 1, '2026-09-05', 1), (2, 2, '2026-09-19', 1), (3, 3, '2026-10-03', 1),
     (4, 4, '2026-10-22', 0), (5, 6, '2026-11-09', 0);

## Ejercicio 1. Importe de cada pedido

Calcula para cada pedido no cancelado su base imponible (suma de cantidad × precio aplicando el descuento de cada línea), el IVA del 10 % de la alimentación y el total, redondeados a dos decimales y ordenados por número de pedido.

    SELECT p.id,
           c.nombre AS cliente,
           p.estado,
           ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)), 2)        AS base,
           ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)) * 0.10, 2) AS iva,
           ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)) * 1.10, 2) AS total
    FROM pedido p
    JOIN cliente c ON c.id = p.cliente_id
    JOIN linea l   ON l.pedido_id = p.id
    WHERE p.estado <> 'cancelado'
    GROUP BY p.id
    ORDER BY p.id;

**Resultado:**

    id | cliente            | estado     |   base |   iva |  total
    ---+--------------------+------------+--------+-------+-------
     1 | Ecotienda El Brote | facturado  | 219.30 | 21.93 | 241.23
     2 | Restaurante Raíces | facturado  | 134.50 | 13.45 | 147.95
     3 | Mercado Natural    | facturado  | 202.65 | 20.27 | 222.92
     4 | Ecotienda El Brote | facturado  | 152.40 | 15.24 | 167.64
     5 | Bar La Era         | confirmado |  58.40 |  5.84 |  64.24
     6 | Restaurante Raíces | facturado  | 155.00 | 15.50 | 170.50
     7 | Mercado Natural    | confirmado | 111.42 | 11.14 | 122.56
     9 | Ecotienda El Brote | confirmado | 148.75 | 14.88 | 163.63
    10 | Bar La Era         | borrador   |  29.00 |  2.90 |  31.90
    (9 filas)

## Ejercicio 2. Ventas por mes

Muestra, para cada mes, el número de pedidos y la facturación (base sin IVA) de los pedidos confirmados o facturados. Los borradores y los cancelados no son ventas.

    SELECT substr(p.fecha, 1, 7)                                      AS mes,
           COUNT(DISTINCT p.id)                                       AS pedidos,
           ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)), 2)   AS ventas
    FROM pedido p
    JOIN linea l ON l.pedido_id = p.id
    WHERE p.estado IN ('confirmado', 'facturado')
    GROUP BY mes
    ORDER BY mes;

**Resultado:**

        mes | pedidos | ventas
    --------+---------+-------
    2026-09 |       2 | 353.80
    2026-10 |       3 | 413.45
    2026-11 |       2 | 266.42
    2026-12 |       1 | 148.75
    (4 filas)

## Ejercicio 3. Clientes sin compras

Para la campaña del CRM, lista los clientes que no tienen ningún pedido confirmado o facturado, con su ciudad y su comercial (o «Sin asignar»).

    SELECT c.nombre, c.ciudad, COALESCE(co.nombre, 'Sin asignar') AS comercial
    FROM cliente c
    LEFT JOIN comercial co ON co.id = c.comercial_id
    WHERE NOT EXISTS (
            SELECT 1 FROM pedido p
            WHERE p.cliente_id = c.id
              AND p.estado IN ('confirmado', 'facturado'))
    ORDER BY c.nombre;

**Resultado:**

    nombre               | ciudad    | comercial
    ---------------------+-----------+------------
    Herboristería Salvia | Calatayud | Rocío
    Laura Gil            | Teruel    | Sin asignar
    (2 filas)

## Ejercicio 4. Margen por producto

Calcula, con lo vendido en pedidos confirmados o facturados, las unidades, los ingresos, el coste y el margen de cada producto, y el porcentaje de margen sobre los ingresos. Ordena de mayor a menor margen.

    SELECT pr.nombre,
           SUM(l.cantidad)                                                    AS uds,
           ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)), 2)           AS ingresos,
           ROUND(SUM(l.cantidad * pr.coste), 2)                               AS coste,
           ROUND(SUM(l.cantidad * (l.precio * (1 - l.descuento) - pr.coste)), 2) AS margen,
           ROUND(100.0 * SUM(l.cantidad * (l.precio * (1 - l.descuento) - pr.coste))
                 / SUM(l.cantidad * l.precio * (1 - l.descuento)), 1)        AS pct
    FROM linea l
    JOIN pedido p    ON p.id = l.pedido_id
    JOIN producto pr ON pr.id = l.producto_id
    WHERE p.estado IN ('confirmado', 'facturado')
    GROUP BY pr.id
    ORDER BY margen DESC;

**Resultado:**

    nombre                 | uds | ingresos |  coste | margen |  pct
    -----------------------+-----+----------+--------+--------+-----
    Aceite de oliva 1 l    |  40 |   369.55 | 248.00 | 121.55 | 32.9
    Miel de romero 500 g   |  30 |   213.12 | 120.00 |  93.12 | 43.7
    Arroz integral 1 kg    |  65 |   179.80 | 104.00 |  75.80 | 42.2
    Avena en copos 500 g   |  75 |   146.25 |  71.25 |  75.00 | 51.3
    Harina integral 1 kg   |  80 |   153.30 |  88.00 |  65.30 | 42.6
    Miel de milflores 1 kg |   6 |    66.00 |  39.00 |  27.00 | 40.9
    Lentejas 1 kg          |  16 |    54.40 |  30.40 |  24.00 | 44.1
    (7 filas)

## Ejercicio 5. Stock disponible y propuesta de compra

El stock de la tabla ya descuenta lo facturado, pero los pedidos confirmados todavía no han salido del almacén. Calcula el stock disponible (stock − unidades comprometidas en pedidos confirmados) y, para los productos que queden por debajo del mínimo, propón comprar lo necesario para llegar al doble del mínimo, agrupado por proveedor.

    WITH comprometido AS (
      SELECT l.producto_id, SUM(l.cantidad) AS uds
      FROM linea l JOIN pedido p ON p.id = l.pedido_id
      WHERE p.estado = 'confirmado'
      GROUP BY l.producto_id
    )
    SELECT pv.nombre                              AS proveedor,
           pr.nombre                              AS producto,
           pr.stock,
           COALESCE(c.uds, 0)                     AS reservado,
           pr.stock - COALESCE(c.uds, 0)          AS disponible,
           pr.minimo,
           2 * pr.minimo - (pr.stock - COALESCE(c.uds, 0)) AS comprar
    FROM producto pr
    JOIN proveedor pv      ON pv.id = pr.proveedor_id
    LEFT JOIN comprometido c ON c.producto_id = pr.id
    WHERE pr.stock - COALESCE(c.uds, 0) < pr.minimo
    ORDER BY pv.nombre, pr.nombre;

**Resultado:**

    proveedor            | producto               | stock | reservado | disponible | minimo | comprar
    ---------------------+------------------------+-------+-----------+------------+--------+--------
    Apícola Moncayo      | Miel de milflores 1 kg |     5 |         0 |          5 |      8 |      11
    Cooperativa del Ebro | Lentejas 1 kg          |     8 |         6 |          2 |     15 |      28
    Molinos Somontano    | Avena en copos 500 g   |    30 |        30 |          0 |     15 |      30
    Molinos Somontano    | Harina integral 1 kg   |    42 |        30 |         12 |     30 |      48
    (4 filas)

## Ejercicio 6. Facturas pendientes de cobro

Lista las facturas sin pagar con su cliente, el total con IVA y los días que llevan pendientes a fecha 15 de diciembre de 2026. Marca como «Reclamar» las que superan los 30 días.

    SELECT f.id                                   AS factura,
           c.nombre                               AS cliente,
           f.fecha,
           ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)) * 1.10, 2) AS total,
           CAST(julianday('2026-12-15') - julianday(f.fecha) AS INTEGER)    AS dias,
           CASE WHEN julianday('2026-12-15') - julianday(f.fecha) > 30
                THEN 'Reclamar' ELSE 'En plazo' END                         AS aviso
    FROM factura f
    JOIN pedido p  ON p.id = f.pedido_id
    JOIN cliente c ON c.id = p.cliente_id
    JOIN linea l   ON l.pedido_id = p.id
    WHERE f.pagada = 0
    GROUP BY f.id
    ORDER BY dias DESC;

**Resultado:**

    factura | cliente            | fecha      |  total | dias | aviso
    --------+--------------------+------------+--------+------+---------
          4 | Ecotienda El Brote | 2026-10-22 | 167.64 |   54 | Reclamar
          5 | Restaurante Raíces | 2026-11-09 | 170.50 |   36 | Reclamar
    (2 filas)

## Ejercicio 7. Ranking de clientes con funciones de ventana

Clasifica a los clientes por lo que han comprado (pedidos confirmados o facturados) mostrando su puesto con `RANK()`, su porcentaje sobre el total de ventas y el porcentaje acumulado.

    WITH compras AS (
      SELECT c.nombre, SUM(l.cantidad * l.precio * (1 - l.descuento)) AS importe
      FROM cliente c
      JOIN pedido p ON p.cliente_id = c.id AND p.estado IN ('confirmado', 'facturado')
      JOIN linea l  ON l.pedido_id = p.id
      GROUP BY c.id
    )
    SELECT RANK() OVER (ORDER BY importe DESC)                                  AS puesto,
           nombre,
           ROUND(importe, 2)                                                     AS importe,
           ROUND(100 * importe / SUM(importe) OVER (), 1)                        AS pct,
           ROUND(100 * SUM(importe) OVER (ORDER BY importe DESC) / SUM(importe) OVER (), 1) AS acumulado
    FROM compras
    ORDER BY puesto;

**Resultado:**

    puesto | nombre             | importe |  pct | acumulado
    -------+--------------------+---------+------+----------
         1 | Ecotienda El Brote |  520.45 | 44.0 |      44.0
         2 | Mercado Natural    |  314.07 | 26.6 |      70.6
         3 | Restaurante Raíces |  289.50 | 24.5 |      95.1
         4 | Bar La Era         |   58.40 |  4.9 |     100.0
    (4 filas)

## Ejercicio 8. Análisis ABC de productos

Clasifica los productos según su facturación: son A los que, ordenados de más a menos, suman hasta el 70 % de las ventas; B hasta el 90 %; y C el resto. Los productos sin ventas también deben aparecer, como C.

    WITH ventas AS (
      SELECT pr.nombre,
             COALESCE(SUM(CASE WHEN p.estado IN ('confirmado', 'facturado')
                               THEN l.cantidad * l.precio * (1 - l.descuento) END), 0) AS importe
      FROM producto pr
      LEFT JOIN linea l  ON l.producto_id = pr.id
      LEFT JOIN pedido p ON p.id = l.pedido_id
      GROUP BY pr.id
    ),
    acum AS (
      SELECT nombre, importe,
             100 * SUM(importe) OVER (ORDER BY importe DESC ROWS UNBOUNDED PRECEDING)
                 / SUM(importe) OVER () AS pct_acum
      FROM ventas
    )
    SELECT nombre, ROUND(importe, 2) AS importe, ROUND(pct_acum, 1) AS acumulado,
           CASE WHEN pct_acum <= 70 THEN 'A'
                WHEN pct_acum <= 90 THEN 'B'
                ELSE 'C' END AS clase
    FROM acum
    ORDER BY importe DESC;

**Resultado:**

    nombre                 | importe | acumulado | clase
    -----------------------+---------+-----------+------
    Aceite de oliva 1 l    |  369.55 |      31.3 | A
    Miel de romero 500 g   |  213.12 |      49.3 | A
    Arroz integral 1 kg    |  179.80 |      64.5 | A
    Harina integral 1 kg   |  153.30 |      77.4 | B
    Avena en copos 500 g   |  146.25 |      89.8 | B
    Miel de milflores 1 kg |   66.00 |      95.4 | C
    Lentejas 1 kg          |   54.40 |     100.0 | C
    (7 filas)

## Ejercicio 9. Comisiones de los comerciales

Crea una vista `v_ventas_comercial` con las ventas facturadas por comercial y mes. Úsala después para calcular la comisión de cada comercial en noviembre de 2026 y en todo el periodo.

    CREATE VIEW v_ventas_comercial AS
    SELECT co.id   AS comercial_id,
           co.nombre,
           co.comision,
           substr(p.fecha, 1, 7) AS mes,
           SUM(l.cantidad * l.precio * (1 - l.descuento)) AS ventas
    FROM comercial co
    JOIN cliente c ON c.comercial_id = co.id
    JOIN pedido p  ON p.cliente_id = c.id AND p.estado = 'facturado'
    JOIN linea l   ON l.pedido_id = p.id
    GROUP BY co.id, mes;

    SELECT nombre,
           ROUND(SUM(CASE WHEN mes = '2026-11' THEN ventas ELSE 0 END), 2)            AS ventas_nov,
           ROUND(SUM(CASE WHEN mes = '2026-11' THEN ventas ELSE 0 END) * comision, 2) AS comision_nov,
           ROUND(SUM(ventas), 2)                                                     AS ventas_total,
           ROUND(SUM(ventas) * comision, 2)                                          AS comision_total
    FROM v_ventas_comercial
    GROUP BY comercial_id
    ORDER BY nombre;

**Resultado:**

    nombre | ventas_nov | comision_nov | ventas_total | comision_total
    -------+------------+--------------+--------------+---------------
    Germán |       0.00 |         0.00 |       202.65 |           8.11
    Rocío  |     155.00 |         7.75 |       661.20 |          33.06
    (2 filas)

## Ejercicio 10. Las reglas del negocio en el esquema

Comprueba que la base de datos protege sus datos por sí sola: intenta, una por una, insertar un producto con precio negativo, un pedido con un estado inventado, una línea de un producto que no existe y una segunda factura para el pedido 1. Las cuatro deben fallar.

    INSERT INTO producto VALUES (8, 'Sal marina', 'Condimentos', 0.40, -1, 10, 5, 1);
    INSERT INTO pedido VALUES (11, 1, '2026-12-15', 'enviado');
    INSERT INTO linea VALUES (9, 99, 1, 2.00, 0);
    INSERT INTO factura VALUES (6, 1, '2026-12-15', 0);

**Resultado:**

    Error: CHECK constraint failed: precio > 0

    Error: CHECK constraint failed: estado IN ('borrador', 'confirmado', 'facturado', 'cancelado')

    Error: FOREIGN KEY constraint failed

    Error: UNIQUE constraint failed: factura.pedido_id

## Ejercicio 11. Facturar un pedido en una transacción

Facturar el pedido 9 supone tres cambios que deben hacerse juntos: crear la factura, descontar del stock las unidades de cada línea y cambiar el estado del pedido. Hazlo en una transacción y comprueba el stock antes y después.

    SELECT id, nombre, stock FROM producto WHERE id IN (1, 6);

    BEGIN;
    INSERT INTO factura (id, pedido_id, fecha) VALUES (6, 9, '2026-12-15');
    UPDATE producto
    SET stock = stock - (SELECT l.cantidad FROM linea l
                         WHERE l.pedido_id = 9 AND l.producto_id = producto.id)
    WHERE id IN (SELECT producto_id FROM linea WHERE pedido_id = 9);
    UPDATE pedido SET estado = 'facturado' WHERE id = 9 AND estado = 'confirmado';
    COMMIT;

    SELECT id, nombre, stock FROM producto WHERE id IN (1, 6);
    SELECT id, estado FROM pedido WHERE id = 9;

**Resultado:**

    id | nombre               | stock
    ---+----------------------+------
     1 | Aceite de oliva 1 l  |    40
     6 | Avena en copos 500 g |    30
    (2 filas)

    id | nombre               | stock
    ---+----------------------+------
     1 | Aceite de oliva 1 l  |    30
     6 | Avena en copos 500 g |     0
    (2 filas)

    id | estado
    ---+----------
     9 | facturado
    (1 fila)

## Ejercicio 12. Un trigger que impide vender sin stock

Crea un trigger que, al añadir una línea a un pedido, compruebe si hay stock suficiente del producto y, si no lo hay, cancele la inserción con un mensaje claro. Pruébalo con una línea válida y con otra que pida más miel de milflores de la que hay.

    CREATE TRIGGER comprobar_stock
    BEFORE INSERT ON linea
    WHEN NEW.cantidad > (SELECT stock FROM producto WHERE id = NEW.producto_id)
    BEGIN
      SELECT RAISE(ABORT, 'No hay stock suficiente de ese producto');
    END;

    INSERT INTO linea VALUES (10, 3, 5, 7.20, 0);     -- miel de romero: hay 25
    INSERT INTO linea VALUES (10, 7, 12, 11.00, 0);   -- miel de milflores: hay 5

**Resultado:**

    Trigger creado: comprobar_stock

    OK: INSERT INTO linea (miel de romero: hay 25)

    Error: No hay stock suficiente de ese producto

## Ejercicio 13. Exportar un informe a CSV con Python

Los datos de un ERP suelen acabar en una hoja de cálculo. Escribe un programa en Python que consulte la base de datos, genere `ventas_por_categoria.csv` (separado por punto y coma y con coma decimal, como lo espera Excel en español) y muestre el contenido del fichero.

    import csv
    import sqlite3

    con = sqlite3.connect("huerta.db")
    filas = con.execute("""
        SELECT pr.categoria,
               SUM(l.cantidad) AS unidades,
               ROUND(SUM(l.cantidad * l.precio * (1 - l.descuento)), 2) AS ventas
        FROM linea l
        JOIN pedido p    ON p.id = l.pedido_id
        JOIN producto pr ON pr.id = l.producto_id
        WHERE p.estado IN ('confirmado', 'facturado')
        GROUP BY pr.categoria
        ORDER BY ventas DESC
    """).fetchall()
    con.close()

    with open("ventas_por_categoria.csv", "w", newline="", encoding="utf-8-sig") as f:
        w = csv.writer(f, delimiter=";")
        w.writerow(["Categoría", "Unidades", "Ventas (€)"])
        for categoria, unidades, ventas in filas:
            w.writerow([categoria, unidades, f"{ventas:.2f}".replace(".", ",")])

    with open("ventas_por_categoria.csv", encoding="utf-8-sig") as f:
        print(f.read(), end="")

**Resultado:**

    Categoría;Unidades;Ventas (€)
    Aceites;40;369,55
    Cereales;140;326,05
    Mieles;36;279,12
    Harinas;80;153,30
    Legumbres;16;54,40

Para practicar más SQL, tienes los [ejercicios de SQL](ejerciciosbdsql.php) y los de [SQL avanzado](ejerciciosbdavanzado.php) de Bases de datos.
