> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciosbdsql.php](https://dam.easycode.es/ejerciciosbdsql.php)

# Ejercicios de SQL con solución

Todos los ejercicios usan la misma base de datos de una tienda con cuatro tablas. Copia el script en tu SGBD (MySQL, MariaDB, PostgreSQL o SQLite) y resuelve cada ejercicio antes de mirar la solución.

## Base de datos de partida

    CREATE TABLE clientes (id INTEGER PRIMARY KEY, nombre TEXT NOT NULL, ciudad TEXT);
    CREATE TABLE productos (id INTEGER PRIMARY KEY, nombre TEXT NOT NULL, precio REAL NOT NULL CHECK (precio >= 0), stock INTEGER NOT NULL DEFAULT 0);
    CREATE TABLE pedidos (id INTEGER PRIMARY KEY, cliente_id INTEGER NOT NULL REFERENCES clientes(id), fecha TEXT NOT NULL);
    CREATE TABLE lineas (pedido_id INTEGER NOT NULL REFERENCES pedidos(id), producto_id INTEGER NOT NULL REFERENCES productos(id), unidades INTEGER NOT NULL CHECK (unidades > 0), PRIMARY KEY (pedido_id, producto_id));
    INSERT INTO clientes VALUES (1,'Ana','Vigo'),(2,'Luis','Lugo'),(3,'Marta','Vigo'),(4,'Pablo',NULL);
    INSERT INTO productos VALUES (1,'Teclado',24.5,10),(2,'Ratón',12.9,0),(3,'Monitor',139,4),(4,'Cable HDMI',6.5,50);
    INSERT INTO pedidos VALUES (1,1,'2026-11-03'),(2,1,'2026-11-20'),(3,2,'2026-12-01'),(4,3,'2026-12-05');
    INSERT INTO lineas VALUES (1,1,1),(1,4,2),(2,3,1),(3,1,2),(3,2,1),(4,4,5);

Relaciones: un cliente hace varios pedidos; un pedido tiene varias líneas; cada línea apunta a un producto. La clave de `lineas` es compuesta (pedido y producto).

## Ejercicio 1. Filtrar y ordenar

Muestra el nombre y el precio de los productos que cuestan más de 10 €, del más caro al más barato.

    SELECT nombre, precio FROM productos WHERE precio > 10 ORDER BY precio DESC;

**Resultado:**

    nombre  | precio
    --------+-------
    Monitor | 139   
    Teclado | 24.5  
    Ratón   | 12.9  
    (3 filas)

## Ejercicio 2. Valores nulos

Lista los clientes de los que no se conoce la ciudad.

    SELECT nombre FROM clientes WHERE ciudad IS NULL;

**Resultado:**

    nombre
    ------
    Pablo 
    (1 fila)

Se usa `IS NULL`, no `= NULL`: comparar con NULL nunca da verdadero.

## Ejercicio 3. Unir dos tablas

Muestra cada pedido con el nombre del cliente y la fecha.

    SELECT p.id, c.nombre, p.fecha FROM pedidos p JOIN clientes c ON c.id = p.cliente_id ORDER BY p.id;

**Resultado:**

    id | nombre | fecha     
    ---+--------+-----------
    1  | Ana    | 2026-11-03
    2  | Ana    | 2026-11-20
    3  | Luis   | 2026-12-01
    4  | Marta  | 2026-12-05
    (4 filas)

## Ejercicio 4. Unir cuatro tablas

Muestra el detalle de las compras de Ana: pedido, producto, unidades y subtotal.

    SELECT p.id AS pedido, pr.nombre AS producto, l.unidades, l.unidades * pr.precio AS subtotal
    FROM clientes c
    JOIN pedidos p ON p.cliente_id = c.id
    JOIN lineas l ON l.pedido_id = p.id
    JOIN productos pr ON pr.id = l.producto_id
    WHERE c.nombre = 'Ana'
    ORDER BY p.id, pr.nombre;

**Resultado:**

    pedido | producto   | unidades | subtotal
    -------+------------+----------+---------
    1      | Cable HDMI | 2        | 13      
    1      | Teclado    | 1        | 24.5    
    2      | Monitor    | 1        | 139     
    (3 filas)

## Ejercicio 5. Agrupar

Calcula el importe total de cada pedido, ordenando de mayor a menor.

    SELECT l.pedido_id, SUM(l.unidades * pr.precio) AS total
    FROM lineas l JOIN productos pr ON pr.id = l.producto_id
    GROUP BY l.pedido_id
    ORDER BY total DESC;

**Resultado:**

    pedido_id | total
    ----------+------
    2         | 139  
    3         | 61.9 
    1         | 37.5 
    4         | 32.5 
    (4 filas)

## Ejercicio 6. Incluir a quien no tiene datos

Muestra todos los clientes con el número de pedidos que han hecho, incluidos los que no han hecho ninguno.

    SELECT c.nombre, COUNT(p.id) AS pedidos
    FROM clientes c LEFT JOIN pedidos p ON p.cliente_id = c.id
    GROUP BY c.id, c.nombre
    ORDER BY pedidos DESC, c.nombre;

**Resultado:**

    nombre | pedidos
    -------+--------
    Ana    | 2      
    Luis   | 1      
    Marta  | 1      
    Pablo  | 0      
    (4 filas)

Con `LEFT JOIN` y `COUNT(p.id)` los clientes sin pedidos salen con 0. Con `COUNT(*)` saldrían con 1, porque se cuenta la fila del cliente.

## Ejercicio 7. Filtrar grupos

Muestra las ciudades con más de un cliente.

    SELECT ciudad, COUNT(*) AS clientes FROM clientes WHERE ciudad IS NOT NULL GROUP BY ciudad HAVING COUNT(*) > 1;

**Resultado:**

    ciudad | clientes
    -------+---------
    Vigo   | 2       
    (1 fila)

## Ejercicio 8. Subconsulta

Muestra los productos que no aparecen en ningún pedido de diciembre de 2026.

    SELECT nombre FROM productos
    WHERE id NOT IN (
      SELECT l.producto_id FROM lineas l
      JOIN pedidos p ON p.id = l.pedido_id
      WHERE p.fecha >= '2026-12-01' AND p.fecha < '2027-01-01'
    );

**Resultado:**

    nombre 
    -------
    Monitor
    (1 fila)

Variante con agrupación: productos con menos de 3 unidades vendidas en total.

    SELECT pr.nombre, SUM(l.unidades) AS vendidas
    FROM productos pr JOIN lineas l ON l.producto_id = pr.id
    GROUP BY pr.id, pr.nombre
    HAVING SUM(l.unidades) < 3
    ORDER BY pr.nombre;

**Resultado:**

    nombre  | vendidas
    --------+---------
    Monitor | 1       
    Ratón   | 1       
    (2 filas)

## Ejercicio 9. Modificar datos

Sube un 10 % el precio de los productos de menos de 10 €, borra los productos sin stock que no estén en ningún pedido y comprueba el resultado.

    UPDATE productos SET precio = ROUND(precio * 1.10, 2) WHERE precio < 10;
    DELETE FROM productos WHERE stock = 0 AND id NOT IN (SELECT producto_id FROM lineas);
    SELECT nombre, precio, stock FROM productos ORDER BY id;

**Resultado:**

    nombre     | precio | stock
    -----------+--------+------
    Teclado    | 24.5   | 10   
    Ratón      | 12.9   | 0    
    Monitor    | 139    | 4    
    Cable HDMI | 7.15   | 50   
    (4 filas)

El `DELETE` no borra ninguna fila: el único producto sin stock, el «Ratón», aparece en el pedido 3. Si intentas borrarlo directamente, la clave foránea lo impide:

    DELETE FROM productos WHERE nombre = 'Ratón';

**Resultado:**

    Error: FOREIGN KEY constraint failed

## Ejercicio 10. Vista y transacción

Crea una vista con el total gastado por cada cliente y úsala. Después registra un pedido nuevo de forma atómica restando el stock.

    CREATE VIEW gasto_cliente AS
    SELECT c.nombre, SUM(l.unidades * pr.precio) AS gastado
    FROM clientes c
    JOIN pedidos p ON p.cliente_id = c.id
    JOIN lineas l ON l.pedido_id = p.id
    JOIN productos pr ON pr.id = l.producto_id
    GROUP BY c.id, c.nombre;

    SELECT * FROM gasto_cliente ORDER BY gastado DESC;

    BEGIN;
    INSERT INTO pedidos VALUES (5, 4, '2026-12-14');
    INSERT INTO lineas VALUES (5, 3, 1);
    UPDATE productos SET stock = stock - 1 WHERE id = 3;
    COMMIT;

    SELECT nombre, stock FROM productos WHERE id = 3;
    SELECT * FROM gasto_cliente ORDER BY gastado DESC;

**Resultado:**

    nombre | gastado
    -------+--------
    Ana    | 176.5  
    Luis   | 61.9   
    Marta  | 32.5   
    (3 filas)

    nombre  | stock
    --------+------
    Monitor | 3    
    (1 fila)

    nombre | gastado
    -------+--------
    Ana    | 176.5  
    Pablo  | 139    
    Luis   | 61.9   
    Marta  | 32.5   
    (4 filas)

## Para seguir

- Muestra el producto más vendido en unidades.
- Escribe una consulta que devuelva, para cada ciudad, el importe total vendido.
- Añade un índice sobre `pedidos(cliente_id)` y comprueba el plan con `EXPLAIN`.
- Diseña una tabla de `proveedores` y relaciónala con `productos`.

## Para ampliar

- [Consultas avanzadas](apuntesbdconsultas.php)
- [Insertar, modificar y borrar datos (DML)](apuntesbddml.php)
- [Índice de Bases de datos](indexbd.php)

<span class="small">Ejercicios originales. Cada solución se ejecutó en SQLite 3 al escribir la página; en MySQL o MariaDB la sintaxis estándar funciona igual.</span>
