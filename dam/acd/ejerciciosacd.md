> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciosacd.php](https://dam.easycode.es/ejerciciosacd.php)

# Ejercicios de Acceso a datos en Java resueltos: ficheros, XML y JDBC

Catorce ejercicios originales, de ficheros a bases de datos. Cada solución es un programa completo de Java 21 (`Main.java`) y el resultado mostrado es el de ejecutarlo de verdad. Los de ficheros trabajan en la carpeta temporal del sistema para no ensuciar tu proyecto. Los de JDBC usan SQLite en memoria, así que no hace falta instalar ningún servidor: solo añadir el driver `org.xerial:sqlite-jdbc` al proyecto (con Maven o Gradle, o el .jar en el classpath). Con MySQL o PostgreSQL cambia solo la URL de conexión.

La teoría está en los apuntes de [ficheros con java.nio](apuntesacdficheros.php), [XML con DOM y XPath](apuntesacdxml.php) y [JDBC](apuntesacdtema1.php).

## Ficheros

### Ejercicio 1. Escribir, añadir y leer un fichero de texto

Crea en una carpeta temporal el fichero `tareas.txt` con tres tareas, añádele después una cuarta sin borrar las anteriores y muéstralo numerado junto con su tamaño en bytes.

    import java.nio.charset.StandardCharsets;
    import java.nio.file.*;
    import java.util.List;

    public class Main {
        public static void main(String[] args) throws Exception {
            Path dir = Files.createTempDirectory("acd");
            Path f = dir.resolve("tareas.txt");

            Files.write(f, List.of("Comprar papel", "Llamar al técnico", "Revisar el correo"), StandardCharsets.UTF_8);
            Files.writeString(f, "Preparar la reunión\n", StandardCharsets.UTF_8, StandardOpenOption.APPEND);

            List<String> lineas = Files.readAllLines(f, StandardCharsets.UTF_8);
            for (int i = 0; i < lineas.size(); i++) System.out.println((i + 1) + ". " + lineas.get(i));
            System.out.println(f.getFileName() + ": " + Files.size(f) + " bytes");
        }
    }

**Resultado:**

    1. Comprar papel
    2. Llamar al técnico
    3. Revisar el correo
    4. Preparar la reunión
    tareas.txt: 72 bytes

### Ejercicio 2. Procesar un CSV con streams

El fichero `ventas.csv` tiene las columnas tienda, producto y unidades. Léelo línea a línea saltando la cabecera y muestra el total de unidades por tienda, ordenado por nombre, y la tienda que más ha vendido.

    import java.nio.file.*;
    import java.util.*;
    import java.util.stream.*;

    public class Main {
        public static void main(String[] args) throws Exception {
            Path f = Files.createTempFile("ventas", ".csv");
            Files.writeString(f, """
                    tienda;producto;unidades
                    Centro;bicicleta;3
                    Norte;casco;10
                    Centro;casco;4
                    Sur;bicicleta;2
                    Norte;luces;6
                    Sur;candado;9
                    """);

            Map<String, Integer> porTienda;
            try (Stream<String> lineas = Files.lines(f)) {   // no carga todo el fichero en memoria
                porTienda = lineas.skip(1)
                        .filter(l -> !l.isBlank())
                        .map(l -> l.split(";"))
                        .collect(Collectors.groupingBy(c -> c[0], TreeMap::new,
                                 Collectors.summingInt(c -> Integer.parseInt(c[2]))));
            }
            porTienda.forEach((t, u) -> System.out.println(t + ": " + u + " unidades"));
            String mejor = Collections.max(porTienda.entrySet(), Map.Entry.comparingByValue()).getKey();
            System.out.println("Más ventas: " + mejor);
        }
    }

**Resultado:**

    Centro: 7 unidades
    Norte: 16 unidades
    Sur: 11 unidades
    Más ventas: Norte

### Ejercicio 3. Fichero binario con DataOutputStream

Guarda en un fichero binario las lecturas de un sensor (hora como `int` y temperatura como `double`). Léelo después hasta el final y calcula la media. ¿Cuántos bytes ocupa y por qué?

    import java.io.*;
    import java.nio.file.*;

    public class Main {
        public static void main(String[] args) throws IOException {
            Path f = Files.createTempFile("sensor", ".bin");
            int[] horas = {8, 12, 16, 20};
            double[] temps = {14.5, 21.0, 23.5, 17.0};

            try (DataOutputStream out = new DataOutputStream(new BufferedOutputStream(Files.newOutputStream(f)))) {
                for (int i = 0; i < horas.length; i++) {
                    out.writeInt(horas[i]);       // 4 bytes
                    out.writeDouble(temps[i]);    // 8 bytes
                }
            }

            double suma = 0; int n = 0;
            try (DataInputStream in = new DataInputStream(new BufferedInputStream(Files.newInputStream(f)))) {
                while (true) {
                    int h = in.readInt();
                    double t = in.readDouble();
                    System.out.printf("%02d:00  %.1f ºC%n", h, t);
                    suma += t; n++;
                }
            } catch (EOFException fin) { /* final del fichero */ }

            System.out.printf("Media: %.2f ºC%n", suma / n);
            System.out.println("Tamaño: " + Files.size(f) + " bytes (" + n + " registros × 12 bytes)");
        }
    }

**Resultado:**

    08:00  14.5 ºC
    12:00  21.0 ºC
    16:00  23.5 ºC
    20:00  17.0 ºC
    Media: 19.00 ºC
    Tamaño: 48 bytes (4 registros × 12 bytes)

### Ejercicio 4. Acceso directo con RandomAccessFile

Guarda cinco socios en registros de longitud fija (id de 4 bytes y nombre de 20 caracteres). Sin leer los demás, salta directamente al socio número 4, muéstralo y cambia su nombre en el sitio.

    import java.io.*;
    import java.nio.file.*;

    public class Main {
        static final int NOMBRE = 20;                  // caracteres
        static final int TAM = 4 + NOMBRE * 2;         // int + 20 char = 44 bytes

        static void escribir(RandomAccessFile f, int id, String nombre) throws IOException {
            f.writeInt(id);
            StringBuilder sb = new StringBuilder(nombre);
            sb.setLength(NOMBRE);                      // recorta o rellena con '\0'
            f.writeChars(sb.toString());
        }

        static String leer(RandomAccessFile f) throws IOException {
            int id = f.readInt();
            char[] c = new char[NOMBRE];
            for (int i = 0; i < NOMBRE; i++) c[i] = f.readChar();
            return id + " - " + new String(c).replace("\0", "");
        }

        public static void main(String[] args) throws IOException {
            Path p = Files.createTempFile("socios", ".dat");
            String[] nombres = {"Ana", "Bruno", "Carla", "David", "Elena"};
            try (RandomAccessFile f = new RandomAccessFile(p.toFile(), "rw")) {
                for (int i = 0; i < nombres.length; i++) escribir(f, i + 1, nombres[i]);
                System.out.println("Registros: " + f.length() / TAM);

                long pos = (4 - 1) * (long) TAM;       // posición del socio 4
                f.seek(pos);
                System.out.println("Antes:   " + leer(f));
                f.seek(pos);
                escribir(f, 4, "David Ruiz");
                f.seek(pos);
                System.out.println("Después: " + leer(f));
            }
        }
    }

**Resultado:**

    Registros: 5
    Antes:   4 - David
    Después: 4 - David Ruiz

### Ejercicio 5. Guardar objetos con serialización

Define un `record Producto` serializable, guarda una lista de productos en un fichero con `ObjectOutputStream` y recupérala. Comprueba que la lista leída es igual a la original pero no es el mismo objeto.

    import java.io.*;
    import java.nio.file.*;
    import java.util.*;

    public class Main {
        record Producto(String nombre, double precio, int stock) implements Serializable {}

        public static void main(String[] args) throws Exception {
            Path f = Files.createTempFile("productos", ".ser");
            List<Producto> original = new ArrayList<>(List.of(
                    new Producto("Teclado", 24.90, 12),
                    new Producto("Ratón", 9.50, 30),
                    new Producto("Monitor", 139.00, 4)));

            try (ObjectOutputStream out = new ObjectOutputStream(Files.newOutputStream(f))) {
                out.writeObject(original);
            }

            List<Producto> leida;
            try (ObjectInputStream in = new ObjectInputStream(Files.newInputStream(f))) {
                @SuppressWarnings("unchecked")
                List<Producto> l = (List<Producto>) in.readObject();
                leida = l;
            }
            leida.forEach(System.out::println);
            System.out.println("Iguales: " + original.equals(leida) + ", mismo objeto: " + (original == leida));
        }
    }

**Resultado:**

    Producto[nombre=Teclado, precio=24.9, stock=12]
    Producto[nombre=Ratón, precio=9.5, stock=30]
    Producto[nombre=Monitor, precio=139.0, stock=4]
    Iguales: true, mismo objeto: false

### Ejercicio 6. Configuración con Properties

Guarda la configuración de una aplicación (servidor, puerto e idioma) en `app.properties`. Al leerla, usa un valor por defecto para una clave que no existe y convierte el puerto a número.

    import java.io.*;
    import java.nio.file.*;
    import java.util.Properties;

    public class Main {
        public static void main(String[] args) throws IOException {
            Path f = Files.createTempFile("app", ".properties");

            Properties guardar = new Properties();
            guardar.setProperty("servidor", "localhost");
            guardar.setProperty("puerto", "8080");
            guardar.setProperty("idioma", "es");
            try (Writer w = Files.newBufferedWriter(f)) {
                guardar.store(w, "Configuración de la aplicación");
            }

            Properties conf = new Properties();
            try (Reader r = Files.newBufferedReader(f)) {
                conf.load(r);
            }
            int puerto = Integer.parseInt(conf.getProperty("puerto"));
            System.out.println("Servidor: " + conf.getProperty("servidor") + ":" + puerto);
            System.out.println("Idioma: " + conf.getProperty("idioma"));
            System.out.println("Tema: " + conf.getProperty("tema", "claro") + " (valor por defecto)");
        }
    }

**Resultado:**

    Servidor: localhost:8080
    Idioma: es
    Tema: claro (valor por defecto)

## XML

### Ejercicio 7. Leer un XML con DOM

A partir del XML de una carta de restaurante con platos (atributos `tipo` y `vegano`, y elementos `nombre` y `precio`), recorre los platos con DOM y muestra cada uno con su precio y cuántos son veganos.

    import javax.xml.parsers.DocumentBuilderFactory;
    import org.w3c.dom.*;
    import java.io.ByteArrayInputStream;
    import java.nio.charset.StandardCharsets;

    public class Main {
        static final String XML = """
                <carta>
                  <plato tipo="entrante" vegano="si"><nombre>Hummus</nombre><precio>6.50</precio></plato>
                  <plato tipo="principal" vegano="no"><nombre>Lasaña</nombre><precio>11.00</precio></plato>
                  <plato tipo="principal" vegano="si"><nombre>Curry de garbanzos</nombre><precio>10.50</precio></plato>
                  <plato tipo="postre" vegano="no"><nombre>Tarta de queso</nombre><precio>5.00</precio></plato>
                </carta>
                """;

        static String texto(Element e, String etiqueta) {
            return e.getElementsByTagName(etiqueta).item(0).getTextContent();
        }

        public static void main(String[] args) throws Exception {
            Document doc = DocumentBuilderFactory.newInstance().newDocumentBuilder()
                    .parse(new ByteArrayInputStream(XML.getBytes(StandardCharsets.UTF_8)));

            NodeList platos = doc.getElementsByTagName("plato");
            int veganos = 0;
            for (int i = 0; i < platos.getLength(); i++) {
                Element p = (Element) platos.item(i);
                System.out.printf("%-10s %-20s %6.2f €%n", p.getAttribute("tipo"), texto(p, "nombre"),
                        Double.parseDouble(texto(p, "precio")));
                if (p.getAttribute("vegano").equals("si")) veganos++;
            }
            System.out.println("Platos veganos: " + veganos + " de " + platos.getLength());
        }
    }

**Resultado:**

    entrante   Hummus                 6.50 €
    principal  Lasaña                11.00 €
    principal  Curry de garbanzos    10.50 €
    postre     Tarta de queso         5.00 €
    Platos veganos: 2 de 4

### Ejercicio 8. Consultas XPath

Sobre la misma carta, responde con expresiones XPath: nombres de los platos principales, precio medio de la carta y nombre del plato vegano más caro.

    import javax.xml.parsers.DocumentBuilderFactory;
    import javax.xml.xpath.*;
    import org.w3c.dom.*;
    import java.io.ByteArrayInputStream;
    import java.nio.charset.StandardCharsets;

    public class Main {
        static final String XML = """
                <carta>
                  <plato tipo="entrante" vegano="si"><nombre>Hummus</nombre><precio>6.50</precio></plato>
                  <plato tipo="principal" vegano="no"><nombre>Lasaña</nombre><precio>11.00</precio></plato>
                  <plato tipo="principal" vegano="si"><nombre>Curry de garbanzos</nombre><precio>10.50</precio></plato>
                  <plato tipo="postre" vegano="no"><nombre>Tarta de queso</nombre><precio>5.00</precio></plato>
                </carta>
                """;

        public static void main(String[] args) throws Exception {
            Document doc = DocumentBuilderFactory.newInstance().newDocumentBuilder()
                    .parse(new ByteArrayInputStream(XML.getBytes(StandardCharsets.UTF_8)));
            XPath xp = XPathFactory.newInstance().newXPath();

            NodeList principales = (NodeList) xp.evaluate("/carta/plato[@tipo='principal']/nombre", doc, XPathConstants.NODESET);
            for (int i = 0; i < principales.getLength(); i++) System.out.println("Principal: " + principales.item(i).getTextContent());

            double media = (Double) xp.evaluate("sum(//precio) div count(//precio)", doc, XPathConstants.NUMBER);
            System.out.printf("Precio medio: %.2f €%n", media);

            String caro = xp.evaluate("//plato[@vegano='si'][not(precio < //plato[@vegano='si']/precio)]/nombre", doc);
            System.out.println("Vegano más caro: " + caro);
        }
    }

**Resultado:**

    Principal: Lasaña
    Principal: Curry de garbanzos
    Precio medio: 8.25 €
    Vegano más caro: Curry de garbanzos

### Ejercicio 9. Crear un XML con DOM y guardarlo

Genera desde cero un documento XML con la lista de alumnos de un grupo (atributo `id` y elementos `nombre` y `nota`) y escríbelo con sangría usando un `Transformer`.

    import javax.xml.parsers.DocumentBuilderFactory;
    import javax.xml.transform.*;
    import javax.xml.transform.dom.DOMSource;
    import javax.xml.transform.stream.StreamResult;
    import org.w3c.dom.*;
    import java.io.StringWriter;

    public class Main {
        public static void main(String[] args) throws Exception {
            Document doc = DocumentBuilderFactory.newInstance().newDocumentBuilder().newDocument();
            Element grupo = doc.createElement("grupo");
            grupo.setAttribute("nombre", "2DAM");
            doc.appendChild(grupo);

            String[][] alumnos = {{"Lucía", "8.5"}, {"Marcos", "6.0"}, {"Nerea", "9.25"}};
            for (int i = 0; i < alumnos.length; i++) {
                Element a = doc.createElement("alumno");
                a.setAttribute("id", String.valueOf(i + 1));
                Element nombre = doc.createElement("nombre");
                nombre.setTextContent(alumnos[i][0]);
                Element nota = doc.createElement("nota");
                nota.setTextContent(alumnos[i][1]);
                a.appendChild(nombre);
                a.appendChild(nota);
                grupo.appendChild(a);
            }

            Transformer t = TransformerFactory.newInstance().newTransformer();
            t.setOutputProperty(OutputKeys.INDENT, "yes");
            t.setOutputProperty("{http://xml.apache.org/xslt}indent-amount", "2");
            t.setOutputProperty(OutputKeys.OMIT_XML_DECLARATION, "yes");
            StringWriter sw = new StringWriter();   // para un fichero: new StreamResult(path.toFile())
            t.transform(new DOMSource(doc), new StreamResult(sw));
            System.out.print(sw);
        }
    }

**Resultado:**

    <grupo nombre="2DAM">
      <alumno id="1">
        <nombre>Lucía</nombre>
        <nota>8.5</nota>
      </alumno>
      <alumno id="2">
        <nombre>Marcos</nombre>
        <nota>6.0</nota>
      </alumno>
      <alumno id="3">
        <nombre>Nerea</nombre>
        <nota>9.25</nota>
      </alumno>
    </grupo>

## Bases de datos con JDBC

### Ejercicio 10. Crear tablas e insertar con JDBC

Con SQLite y JDBC, crea en memoria las tablas `equipo` y `jugador` de una liga de fútbol sala (con clave ajena) e inserta los datos con `PreparedStatement` y un lote (`addBatch`). Muestra cuántas filas se han insertado.

    import java.sql.*;

    public class Main {
        public static void main(String[] args) throws SQLException {
            try (Connection con = DriverManager.getConnection("jdbc:sqlite::memory:");
                 Statement st = con.createStatement()) {
                st.execute("PRAGMA foreign_keys = ON");
                st.execute("CREATE TABLE equipo (id INTEGER PRIMARY KEY, nombre TEXT NOT NULL UNIQUE)");
                st.execute("""
                        CREATE TABLE jugador (
                          id INTEGER PRIMARY KEY,
                          nombre TEXT NOT NULL,
                          goles INTEGER NOT NULL DEFAULT 0,
                          equipo_id INTEGER NOT NULL REFERENCES equipo(id))""");

                try (PreparedStatement ps = con.prepareStatement("INSERT INTO equipo(id, nombre) VALUES (?, ?)")) {
                    String[] equipos = {"Rayo Azul", "Los Linces", "Atlético Barrio"};
                    for (int i = 0; i < equipos.length; i++) {
                        ps.setInt(1, i + 1);
                        ps.setString(2, equipos[i]);
                        ps.addBatch();
                    }
                    System.out.println("Equipos insertados: " + ps.executeBatch().length);
                }

                Object[][] jugadores = {{"Iker", 7, 1}, {"Sara", 11, 1}, {"Hugo", 4, 2}, {"Noa", 9, 2}, {"Pablo", 12, 3}, {"Vera", 3, 3}};
                try (PreparedStatement ps = con.prepareStatement("INSERT INTO jugador(nombre, goles, equipo_id) VALUES (?, ?, ?)")) {
                    for (Object[] j : jugadores) {
                        ps.setString(1, (String) j[0]);
                        ps.setInt(2, (Integer) j[1]);
                        ps.setInt(3, (Integer) j[2]);
                        ps.addBatch();
                    }
                    System.out.println("Jugadores insertados: " + ps.executeBatch().length);
                }

                try (ResultSet rs = st.executeQuery("SELECT COUNT(*) FROM jugador")) {
                    rs.next();
                    System.out.println("Filas en jugador: " + rs.getInt(1));
                }
            }
        }
    }

**Resultado:**

    Equipos insertados: 3
    Jugadores insertados: 6
    Filas en jugador: 6

### Ejercicio 11. Consultas con JOIN y parámetros

Con las tablas del ejercicio anterior, muestra la clasificación de goleadores por equipo (total de goles, de más a menos) y, con un parámetro, los jugadores de un equipo concreto que han marcado al menos 5 goles.

    import java.sql.*;

    public class Main {
        static void crearDatos(Connection con) throws SQLException {
            try (Statement st = con.createStatement()) {
                st.executeUpdate("CREATE TABLE equipo (id INTEGER PRIMARY KEY, nombre TEXT)");
                st.executeUpdate("CREATE TABLE jugador (id INTEGER PRIMARY KEY, nombre TEXT, goles INTEGER, equipo_id INTEGER REFERENCES equipo(id))");
                st.executeUpdate("INSERT INTO equipo VALUES (1,'Rayo Azul'),(2,'Los Linces'),(3,'Atlético Barrio')");
                st.executeUpdate("INSERT INTO jugador(nombre,goles,equipo_id) VALUES ('Iker',7,1),('Sara',11,1),('Hugo',4,2),('Noa',9,2),('Pablo',12,3),('Vera',3,3)");
            }
        }

        public static void main(String[] args) throws SQLException {
            try (Connection con = DriverManager.getConnection("jdbc:sqlite::memory:")) {
                crearDatos(con);

                String sql = """
                        SELECT e.nombre, SUM(j.goles) AS total
                        FROM equipo e JOIN jugador j ON j.equipo_id = e.id
                        GROUP BY e.id ORDER BY total DESC""";
                try (Statement st = con.createStatement(); ResultSet rs = st.executeQuery(sql)) {
                    while (rs.next()) System.out.printf("%-16s %2d goles%n", rs.getString("nombre"), rs.getInt("total"));
                }

                String equipo = "Los Linces";
                try (PreparedStatement ps = con.prepareStatement("""
                        SELECT j.nombre, j.goles FROM jugador j JOIN equipo e ON e.id = j.equipo_id
                        WHERE e.nombre = ? AND j.goles >= ? ORDER BY j.goles DESC""")) {
                    ps.setString(1, equipo);
                    ps.setInt(2, 5);
                    try (ResultSet rs = ps.executeQuery()) {
                        System.out.println("En " + equipo + " con 5 goles o más:");
                        while (rs.next()) System.out.println("  " + rs.getString(1) + " (" + rs.getInt(2) + ")");
                    }
                }
            }
        }
    }

**Resultado:**

    Rayo Azul        18 goles
    Atlético Barrio  15 goles
    Los Linces       13 goles
    En Los Linces con 5 goles o más:
      Noa (9)

### Ejercicio 12. Transacciones: todo o nada

Programa un traspaso de puntos entre dos cuentas de un programa de fidelización dentro de una transacción. Haz un traspaso válido y otro que deje saldo negativo; en el segundo, la restricción `CHECK` falla y hay que deshacer con `rollback`.

    import java.sql.*;

    public class Main {
        static void traspasar(Connection con, int origen, int destino, int puntos) throws SQLException {
            con.setAutoCommit(false);                 // empieza la transacción
            try (PreparedStatement quitar = con.prepareStatement("UPDATE cuenta SET puntos = puntos - ? WHERE id = ?");
                 PreparedStatement poner = con.prepareStatement("UPDATE cuenta SET puntos = puntos + ? WHERE id = ?")) {
                poner.setInt(1, puntos); poner.setInt(2, destino); poner.executeUpdate();
                quitar.setInt(1, puntos); quitar.setInt(2, origen); quitar.executeUpdate();
                con.commit();
                System.out.println("Traspaso de " + puntos + ": confirmado");
            } catch (SQLException e) {
                con.rollback();                       // se deshace también el UPDATE que sí funcionó
                System.out.println("Traspaso de " + puntos + ": deshecho (" + e.getMessage().split("\\(")[0].trim() + ")");
            } finally {
                con.setAutoCommit(true);
            }
        }

        static void mostrar(Connection con) throws SQLException {
            try (Statement st = con.createStatement(); ResultSet rs = st.executeQuery("SELECT titular, puntos FROM cuenta ORDER BY id")) {
                while (rs.next()) System.out.println("  " + rs.getString(1) + ": " + rs.getInt(2));
            }
        }

        public static void main(String[] args) throws SQLException {
            try (Connection con = DriverManager.getConnection("jdbc:sqlite::memory:"); Statement st = con.createStatement()) {
                st.execute("CREATE TABLE cuenta (id INTEGER PRIMARY KEY, titular TEXT, puntos INTEGER CHECK (puntos >= 0))");
                st.execute("INSERT INTO cuenta VALUES (1, 'Marta', 500), (2, 'Óscar', 100)");
                traspasar(con, 1, 2, 200);
                mostrar(con);
                traspasar(con, 2, 1, 1000);
                mostrar(con);
            }
        }
    }

**Resultado:**

    Traspaso de 200: confirmado
      Marta: 300
      Óscar: 300
    Traspaso de 1000: deshecho ([SQLITE_CONSTRAINT_CHECK] A CHECK constraint failed)
      Marta: 300
      Óscar: 300

### Ejercicio 13. Inyección SQL y PreparedStatement

Un formulario de acceso busca al usuario concatenando el texto en la consulta. Demuestra que con la entrada `' OR '1'='1` se entra sin conocer la contraseña y que con `PreparedStatement` el ataque deja de funcionar.

    import java.sql.*;

    public class Main {
        static boolean loginInseguro(Connection con, String usuario, String clave) throws SQLException {
            String sql = "SELECT COUNT(*) FROM usuario WHERE nombre = '" + usuario + "' AND clave = '" + clave + "'";
            try (Statement st = con.createStatement(); ResultSet rs = st.executeQuery(sql)) {
                rs.next();
                return rs.getInt(1) > 0;
            }
        }

        static boolean loginSeguro(Connection con, String usuario, String clave) throws SQLException {
            try (PreparedStatement ps = con.prepareStatement("SELECT COUNT(*) FROM usuario WHERE nombre = ? AND clave = ?")) {
                ps.setString(1, usuario);   // el valor viaja aparte: nunca se interpreta como SQL
                ps.setString(2, clave);
                try (ResultSet rs = ps.executeQuery()) {
                    rs.next();
                    return rs.getInt(1) > 0;
                }
            }
        }

        public static void main(String[] args) throws SQLException {
            try (Connection con = DriverManager.getConnection("jdbc:sqlite::memory:"); Statement st = con.createStatement()) {
                st.execute("CREATE TABLE usuario (nombre TEXT, clave TEXT)");   // en una aplicación real, la clave iría con resumen y sal
                st.execute("INSERT INTO usuario VALUES ('admin', 'x9#Lq2')");

                String ataque = "' OR '1'='1";
                System.out.println("Consulta concatenada, clave correcta: " + loginInseguro(con, "admin", "x9#Lq2"));
                System.out.println("Consulta concatenada, ataque:         " + loginInseguro(con, "admin", ataque));
                System.out.println("PreparedStatement, clave correcta:    " + loginSeguro(con, "admin", "x9#Lq2"));
                System.out.println("PreparedStatement, ataque:            " + loginSeguro(con, "admin", ataque));
            }
        }
    }

**Resultado:**

    Consulta concatenada, clave correcta: true
    Consulta concatenada, ataque:         true
    PreparedStatement, clave correcta:    true
    PreparedStatement, ataque:            false

### Ejercicio 14. Patrón DAO con un record

Encapsula el acceso a una tabla de libros en una clase `LibroDao` con los métodos `insertar`, `buscarPorId` (que devuelve un `Optional`), `listar` y `borrar`, de forma que el resto del programa no vea nada de SQL.

    import java.sql.*;
    import java.util.*;

    public class Main {
        record Libro(int id, String titulo, int paginas) {}

        static class LibroDao {
            private final Connection con;
            LibroDao(Connection con) throws SQLException {
                this.con = con;
                try (Statement st = con.createStatement()) {
                    st.execute("CREATE TABLE IF NOT EXISTS libro (id INTEGER PRIMARY KEY AUTOINCREMENT, titulo TEXT NOT NULL, paginas INTEGER)");
                }
            }

            Libro insertar(String titulo, int paginas) throws SQLException {
                // RETURNING devuelve el id generado (SQLite, PostgreSQL); en MySQL se usa getGeneratedKeys()
                try (PreparedStatement ps = con.prepareStatement("INSERT INTO libro(titulo, paginas) VALUES (?, ?) RETURNING id")) {
                    ps.setString(1, titulo);
                    ps.setInt(2, paginas);
                    try (ResultSet k = ps.executeQuery()) {
                        k.next();
                        return new Libro(k.getInt(1), titulo, paginas);
                    }
                }
            }

            Optional<Libro> buscarPorId(int id) throws SQLException {
                try (PreparedStatement ps = con.prepareStatement("SELECT id, titulo, paginas FROM libro WHERE id = ?")) {
                    ps.setInt(1, id);
                    try (ResultSet rs = ps.executeQuery()) {
                        return rs.next() ? Optional.of(leer(rs)) : Optional.empty();
                    }
                }
            }

            List<Libro> listar() throws SQLException {
                List<Libro> l = new ArrayList<>();
                try (Statement st = con.createStatement(); ResultSet rs = st.executeQuery("SELECT id, titulo, paginas FROM libro ORDER BY titulo")) {
                    while (rs.next()) l.add(leer(rs));
                }
                return l;
            }

            boolean borrar(int id) throws SQLException {
                try (PreparedStatement ps = con.prepareStatement("DELETE FROM libro WHERE id = ?")) {
                    ps.setInt(1, id);
                    return ps.executeUpdate() == 1;
                }
            }

            private static Libro leer(ResultSet rs) throws SQLException {
                return new Libro(rs.getInt("id"), rs.getString("titulo"), rs.getInt("paginas"));
            }
        }

        public static void main(String[] args) throws SQLException {
            try (Connection con = DriverManager.getConnection("jdbc:sqlite::memory:")) {
                LibroDao dao = new LibroDao(con);
                dao.insertar("Rayuela", 600);
                Libro b = dao.insertar("Nada", 320);
                dao.insertar("El camino", 250);

                System.out.println("Buscar 2: " + dao.buscarPorId(2).map(Libro::titulo).orElse("no existe"));
                System.out.println("Borrar " + b.id() + ": " + dao.borrar(b.id()));
                System.out.println("Buscar 2: " + dao.buscarPorId(2).map(Libro::titulo).orElse("no existe"));
                dao.listar().forEach(System.out::println);
            }
        }
    }

**Resultado:**

    Buscar 2: Nada
    Borrar 2: true
    Buscar 2: no existe
    Libro[id=3, titulo=El camino, paginas=250]
    Libro[id=1, titulo=Rayuela, paginas=600]

Para repasar SQL antes de los ejercicios de JDBC, tienes los [ejercicios de SQL](ejerciciosbdsql.php) y los de [SQL avanzado](ejerciciosbdavanzado.php).
