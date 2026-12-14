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
