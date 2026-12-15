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
