> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciospsp.php](https://dam.easycode.es/ejerciciospsp.php)

# Ejercicios de hilos, sockets y criptografía en Java resueltos

Doce ejercicios originales de Programación de servicios y procesos, de menor a mayor dificultad. Cada solución es un programa completo de Java 21 (`Main.java`) y el resultado mostrado es el de ejecutarlo de verdad. En los ejercicios con hilos, las soluciones están pensadas para que el resultado sea siempre el mismo aunque el orden de ejecución cambie. La teoría está en los apuntes de [hilos](apuntespsptema1.php), [Executors y CompletableFuture](apuntespspexecutor.php), [procesos](apuntespspprocesos.php) y [sockets](apuntespspsockets.php).

## Ejercicio 1. Dos hilos que se reparten el trabajo

Suma los números del 1 al 1.000.000 usando dos hilos: uno suma la primera mitad y otro la segunda. El hilo principal espera a ambos con `join()` y muestra las dos sumas parciales y el total.

    public class Main {
        static long sumar(int desde, int hasta) {
            long s = 0;
            for (int i = desde; i <= hasta; i++) s += i;
            return s;
        }

        public static void main(String[] args) throws InterruptedException {
            long[] parcial = new long[2];
            Thread a = new Thread(() -> parcial[0] = sumar(1, 500_000));
            Thread b = new Thread(() -> parcial[1] = sumar(500_001, 1_000_000));
            a.start();
            b.start();
            a.join();   // sin join, el main podría leer el array antes de que terminen
            b.join();
            System.out.println("Primera mitad: " + parcial[0]);
            System.out.println("Segunda mitad: " + parcial[1]);
            System.out.println("Total: " + (parcial[0] + parcial[1]));
        }
    }

**Resultado:**

    Primera mitad: 125000250000
    Segunda mitad: 375000250000
    Total: 500000500000

## Ejercicio 2. Condición de carrera

Cuatro hilos incrementan 50.000 veces cada uno un contador compartido. Compara un contador sin protección, uno con `synchronized` y uno con `AtomicInteger`. ¿Por qué el primero casi nunca llega a 200.000?

    import java.util.concurrent.atomic.AtomicInteger;

    public class Main {
        static int inseguro = 0;
        static int seguro = 0;
        static final Object cerrojo = new Object();
        static final AtomicInteger atomico = new AtomicInteger();

        public static void main(String[] args) throws InterruptedException {
            Thread[] hilos = new Thread[4];
            for (int h = 0; h < hilos.length; h++) {
                hilos[h] = new Thread(() -> {
                    for (int i = 0; i < 50_000; i++) {
                        inseguro++;                        // leer, sumar y escribir: tres pasos que se pueden mezclar
                        synchronized (cerrojo) { seguro++; }
                        atomico.incrementAndGet();
                    }
                });
                hilos[h].start();
            }
            for (Thread t : hilos) t.join();
            System.out.println("Sin protección llega a 200000: " + (inseguro == 200_000) + " (suele quedarse corto)");
            System.out.println("Con synchronized: " + seguro);
            System.out.println("Con AtomicInteger: " + atomico.get());
        }
    }

**Resultado:**

    Sin protección llega a 200000: false (suele quedarse corto)
    Con synchronized: 200000
    Con AtomicInteger: 200000

## Ejercicio 3. Productor y consumidor con BlockingQueue

Un hilo productor genera pedidos numerados del 1 al 5 y los mete en una cola de capacidad 2; un hilo consumidor los saca y los procesa. Cuando el productor termina, envía un valor especial (−1) para avisar al consumidor de que pare.

    import java.util.concurrent.ArrayBlockingQueue;
    import java.util.concurrent.BlockingQueue;

    public class Main {
        static final int FIN = -1;

        public static void main(String[] args) throws InterruptedException {
            BlockingQueue<Integer> cola = new ArrayBlockingQueue<>(2);
            StringBuilder registro = new StringBuilder();

            Thread productor = new Thread(() -> {
                try {
                    for (int i = 1; i <= 5; i++) cola.put(i);   // put espera si la cola está llena
                    cola.put(FIN);
                } catch (InterruptedException ex) { Thread.currentThread().interrupt(); }
            });

            Thread consumidor = new Thread(() -> {
                try {
                    int total = 0;
                    while (true) {
                        int pedido = cola.take();                // take espera si la cola está vacía
                        if (pedido == FIN) break;
                        total += pedido * 10;
                        registro.append("Procesado pedido ").append(pedido).append('\n');
                    }
                    registro.append("Importe total: ").append(total).append(" €");
                } catch (InterruptedException ex) { Thread.currentThread().interrupt(); }
            });

            productor.start();
            consumidor.start();
            productor.join();
            consumidor.join();
            System.out.println(registro);
        }
    }

**Resultado:**

    Procesado pedido 1
    Procesado pedido 2
    Procesado pedido 3
    Procesado pedido 4
    Procesado pedido 5
    Importe total: 150 €

## Ejercicio 4. Turnos alternos con wait y notify

Dos hilos, «PING» y «PONG», deben escribir alternándose exactamente cuatro veces cada uno, empezando por PING. Resuélvelo con un monitor que guarde de quién es el turno y use `wait()` y `notifyAll()`.

    public class Main {
        static class Mesa {
            private boolean turnoPing = true;

            synchronized void jugar(boolean soyPing, String texto) throws InterruptedException {
                while (turnoPing != soyPing) wait();   // siempre en un while: puede despertar sin que sea su turno
                System.out.println(texto);
                turnoPing = !turnoPing;
                notifyAll();
            }
        }

        public static void main(String[] args) throws InterruptedException {
            Mesa mesa = new Mesa();
            Thread ping = new Thread(() -> {
                try { for (int i = 1; i <= 4; i++) mesa.jugar(true, "PING " + i); }
                catch (InterruptedException ex) { Thread.currentThread().interrupt(); }
            });
            Thread pong = new Thread(() -> {
                try { for (int i = 1; i <= 4; i++) mesa.jugar(false, "      PONG " + i); }
                catch (InterruptedException ex) { Thread.currentThread().interrupt(); }
            });
            pong.start();   // aunque PONG arranque antes, tiene que esperar su turno
            ping.start();
            ping.join();
            pong.join();
        }
    }

**Resultado:**

    PING 1
          PONG 1
    PING 2
          PONG 2
    PING 3
          PONG 3
    PING 4
          PONG 4

## Ejercicio 5. Contar primos en paralelo con ExecutorService

Cuenta los números primos menores que 200.000 dividiendo el rango en cuatro tramos. Cada tramo es una tarea `Callable` enviada a un pool de cuatro hilos; recoge los resultados con `Future` y muéstralos en orden.

    import java.util.ArrayList;
    import java.util.List;
    import java.util.concurrent.*;

    public class Main {
        static boolean esPrimo(int n) {
            if (n < 2) return false;
            for (int d = 2; (long) d * d <= n; d++) if (n % d == 0) return false;
            return true;
        }

        public static void main(String[] args) throws Exception {
            int limite = 200_000, tramos = 4, ancho = limite / tramos;
            ExecutorService pool = Executors.newFixedThreadPool(tramos);
            List<Future<Integer>> futuros = new ArrayList<>();

            for (int t = 0; t < tramos; t++) {
                int desde = t * ancho, hasta = desde + ancho;
                futuros.add(pool.submit(() -> {
                    int c = 0;
                    for (int n = desde; n < hasta; n++) if (esPrimo(n)) c++;
                    return c;
                }));
            }

            int total = 0;
            for (int t = 0; t < tramos; t++) {
                int c = futuros.get(t).get();   // get() espera a que esa tarea acabe
                System.out.printf("Tramo %d [%6d, %6d): %5d primos%n", t + 1, t * ancho, (t + 1) * ancho, c);
                total += c;
            }
            pool.shutdown();
            System.out.println("Total: " + total);
        }
    }

**Resultado:**

    Tramo 1 [     0,  50000):  5133 primos
    Tramo 2 [ 50000, 100000):  4459 primos
    Tramo 3 [100000, 150000):  4256 primos
    Tramo 4 [150000, 200000):  4136 primos
    Total: 17984

## Ejercicio 6. Encadenar tareas con CompletableFuture

Simula una tienda: en paralelo se obtiene el precio de un producto (49,90 €) y el descuento del cliente (15 %). Cuando ambos estén, calcula el precio final, añádele el IVA del 21 % y muéstralo con dos decimales, sin bloquear hasta el final.

    import java.util.concurrent.CompletableFuture;

    public class Main {
        static void esperar(int ms) {
            try { Thread.sleep(ms); } catch (InterruptedException e) { Thread.currentThread().interrupt(); }
        }

        public static void main(String[] args) {
            CompletableFuture<Double> precio = CompletableFuture.supplyAsync(() -> { esperar(300); return 49.90; });
            CompletableFuture<Double> descuento = CompletableFuture.supplyAsync(() -> { esperar(200); return 0.15; });

            CompletableFuture<String> factura = precio
                    .thenCombine(descuento, (p, d) -> p * (1 - d))   // cuando estén los dos
                    .thenApply(base -> base * 1.21)
                    .thenApply(total -> String.format("Total con IVA: %.2f €", total));

            System.out.println("Pedido en marcha...");
            System.out.println(factura.join());   // solo aquí se espera al resultado
        }
    }

**Resultado:**

    Pedido en marcha...
    Total con IVA: 51.32 €

## Ejercicio 7. Esperar a varios trabajadores con CountDownLatch

Tres hilos descargan (simulado) ficheros de tamaños distintos y guardan cuántos bytes han recibido. El hilo principal espera con un `CountDownLatch` a que terminen los tres y muestra el resumen ordenado por nombre.

    import java.util.Map;
    import java.util.TreeMap;
    import java.util.concurrent.ConcurrentHashMap;
    import java.util.concurrent.CountDownLatch;

    public class Main {
        public static void main(String[] args) throws InterruptedException {
            Map<String, Integer> ficheros = Map.of("fotos.zip", 4200, "notas.pdf", 380, "video.mp4", 15600);
            Map<String, Integer> recibido = new ConcurrentHashMap<>();
            CountDownLatch pendientes = new CountDownLatch(ficheros.size());

            ficheros.forEach((nombre, tamano) -> new Thread(() -> {
                int bytes = 0;
                while (bytes < tamano) bytes += Math.min(1000, tamano - bytes);   // bloques de 1000
                recibido.put(nombre, bytes);
                pendientes.countDown();
            }).start());

            pendientes.await();   // se desbloquea cuando el contador llega a 0
            int total = 0;
            for (var e : new TreeMap<>(recibido).entrySet()) {
                System.out.printf("%-10s %6d bytes%n", e.getKey(), e.getValue());
                total += e.getValue();
            }
            System.out.println("Descargas completas: " + total + " bytes");
        }
    }

**Resultado:**

    fotos.zip    4200 bytes
    notas.pdf     380 bytes
    video.mp4   15600 bytes
    Descargas completas: 20180 bytes

## Ejercicio 8. Lanzar un proceso con ProcessBuilder

Desde un programa Java, lanza otro proceso: la propia máquina virtual con la opción `-version`. Junta la salida de error con la estándar, lee todas las líneas, espera a que acabe y muestra si su salida menciona la versión y con qué código terminó.

    import java.io.BufferedReader;
    import java.io.InputStreamReader;
    import java.nio.file.Path;
    import java.util.List;

    public class Main {
        public static void main(String[] args) throws Exception {
            String java = Path.of(System.getProperty("java.home"), "bin", "java").toString();
            ProcessBuilder pb = new ProcessBuilder(java, "-version");
            pb.redirectErrorStream(true);   // java -version escribe en la salida de error

            Process p = pb.start();
            List<String> lineas;
            try (BufferedReader in = new BufferedReader(new InputStreamReader(p.getInputStream()))) {
                lineas = in.lines().toList();   // leer antes de waitFor para no llenar el búfer
            }
            int codigo = p.waitFor();

            System.out.println("Líneas leídas: " + (lineas.size() > 0));
            System.out.println("Menciona la versión: " + lineas.stream().anyMatch(l -> l.contains("version")));
            System.out.println("Código de salida: " + codigo);
        }
    }

**Resultado:**

    Líneas leídas: true
    Menciona la versión: true
    Código de salida: 0

## Ejercicio 9. Servidor y cliente de eco por TCP

Crea en el mismo programa un servidor TCP que atienda a un cliente en un hilo aparte y le devuelva cada línea en mayúsculas, y un cliente que le envíe tres mensajes y la palabra «FIN». Usa el puerto 0 para que el sistema elija uno libre.

    import java.io.*;
    import java.net.ServerSocket;
    import java.net.Socket;

    public class Main {
        public static void main(String[] args) throws Exception {
            try (ServerSocket servidor = new ServerSocket(0)) {   // 0 = cualquier puerto libre
                int puerto = servidor.getLocalPort();

                Thread hiloServidor = new Thread(() -> {
                    try (Socket s = servidor.accept();
                         BufferedReader in = new BufferedReader(new InputStreamReader(s.getInputStream()));
                         PrintWriter out = new PrintWriter(s.getOutputStream(), true)) {
                        String linea;
                        while ((linea = in.readLine()) != null && !linea.equals("FIN")) {
                            out.println(linea.toUpperCase());
                        }
                    } catch (IOException e) { e.printStackTrace(); }
                });
                hiloServidor.start();

                try (Socket cliente = new Socket("localhost", puerto);
                     PrintWriter out = new PrintWriter(cliente.getOutputStream(), true);
                     BufferedReader in = new BufferedReader(new InputStreamReader(cliente.getInputStream()))) {
                    for (String m : new String[]{"hola", "sockets en java", "adiós"}) {
                        out.println(m);
                        System.out.println("Enviado: " + m + "  ->  Recibido: " + in.readLine());
                    }
                    out.println("FIN");
                }
                hiloServidor.join();
                System.out.println("Conexión cerrada");
            }
        }
    }

**Resultado:**

    Enviado: hola  ->  Recibido: HOLA
    Enviado: sockets en java  ->  Recibido: SOCKETS EN JAVA
    Enviado: adiós  ->  Recibido: ADIÓS
    Conexión cerrada

## Ejercicio 10. Servidor para varios clientes con un pool de hilos

Un servidor TCP atiende a cada cliente en un hilo de un pool. Cada cliente envía un número y el servidor responde con su factorial. Lanza cinco clientes a la vez (números del 5 al 9) y muestra las respuestas en orden.

    import java.io.*;
    import java.math.BigInteger;
    import java.net.ServerSocket;
    import java.net.Socket;
    import java.util.ArrayList;
    import java.util.List;
    import java.util.concurrent.*;

    public class Main {
        static BigInteger factorial(int n) {
            BigInteger r = BigInteger.ONE;
            for (int i = 2; i <= n; i++) r = r.multiply(BigInteger.valueOf(i));
            return r;
        }

        static void atender(Socket s) {
            try (s; BufferedReader in = new BufferedReader(new InputStreamReader(s.getInputStream()));
                 PrintWriter out = new PrintWriter(s.getOutputStream(), true)) {
                out.println(factorial(Integer.parseInt(in.readLine().trim())));
            } catch (IOException | NumberFormatException e) { System.err.println("Cliente con error: " + e); }
        }

        public static void main(String[] args) throws Exception {
            ExecutorService pool = Executors.newFixedThreadPool(3);
            ServerSocket servidor = new ServerSocket(0);
            int puerto = servidor.getLocalPort();
            Thread aceptador = new Thread(() -> {
                try { while (true) { Socket s = servidor.accept(); pool.execute(() -> atender(s)); } }
                catch (IOException fin) { /* el servidor se ha cerrado */ }
            });
            aceptador.start();

            ExecutorService clientes = Executors.newCachedThreadPool();
            List<Future<String>> respuestas = new ArrayList<>();
            for (int n = 5; n <= 9; n++) {
                int num = n;
                respuestas.add(clientes.submit(() -> {
                    try (Socket c = new Socket("localhost", puerto);
                         PrintWriter out = new PrintWriter(c.getOutputStream(), true);
                         BufferedReader in = new BufferedReader(new InputStreamReader(c.getInputStream()))) {
                        out.println(num);
                        return num + "! = " + in.readLine();
                    }
                }));
            }
            for (Future<String> r : respuestas) System.out.println(r.get());

            clientes.shutdown();
            servidor.close();   // hace que accept() lance excepción y el aceptador termine
            aceptador.join();
            pool.shutdown();
        }
    }

**Resultado:**

    5! = 120
    6! = 720
    7! = 5040
    8! = 40320
    9! = 362880

## Ejercicio 11. Resumen SHA-256 y comprobación de contraseñas

Calcula el resumen SHA-256 en hexadecimal de la cadena «easycode». Después, guarda una contraseña como sal aleatoria + resumen y comprueba si dos intentos («secreto123» y «Secreto123») coinciden. Compara los resúmenes con `MessageDigest.isEqual`.

    import java.nio.charset.StandardCharsets;
    import java.security.MessageDigest;
    import java.security.SecureRandom;
    import java.util.HexFormat;

    public class Main {
        static byte[] sha256(byte[] sal, String texto) throws Exception {
            MessageDigest md = MessageDigest.getInstance("SHA-256");
            md.update(sal);
            return md.digest(texto.getBytes(StandardCharsets.UTF_8));
        }

        public static void main(String[] args) throws Exception {
            System.out.println("SHA-256(easycode) = " + HexFormat.of().formatHex(sha256(new byte[0], "easycode")));

            byte[] sal = new byte[16];
            new SecureRandom().nextBytes(sal);              // sal distinta para cada usuario
            byte[] guardado = sha256(sal, "secreto123");   // en la base de datos: sal + resumen

            for (String intento : new String[]{"secreto123", "Secreto123"}) {
                boolean ok = MessageDigest.isEqual(guardado, sha256(sal, intento));   // comparación en tiempo constante
                System.out.println(intento + " -> " + (ok ? "correcta" : "incorrecta"));
            }
        }
    }

**Resultado:**

    SHA-256(easycode) = 10a196b61b9892c10cc81c195c2b3d234ced918626cd06f07f7c2116ba42c3fb
    secreto123 -> correcta
    Secreto123 -> incorrecta

## Ejercicio 12. Cifrar y descifrar con AES-GCM

Genera una clave AES de 256 bits, cifra el mensaje «Reunión a las 10 en el aula 2» con AES/GCM y un vector de inicialización aleatorio de 12 bytes, y descífralo. Comprueba también qué pasa si se altera un solo byte del texto cifrado.

    import javax.crypto.*;
    import javax.crypto.spec.GCMParameterSpec;
    import java.nio.charset.StandardCharsets;
    import java.security.SecureRandom;

    public class Main {
        public static void main(String[] args) throws Exception {
            KeyGenerator gen = KeyGenerator.getInstance("AES");
            gen.init(256);
            SecretKey clave = gen.generateKey();

            byte[] iv = new byte[12];                       // nunca repetir el IV con la misma clave
            new SecureRandom().nextBytes(iv);
            String mensaje = "Reunión a las 10 en el aula 2";

            Cipher c = Cipher.getInstance("AES/GCM/NoPadding");
            c.init(Cipher.ENCRYPT_MODE, clave, new GCMParameterSpec(128, iv));
            byte[] cifrado = c.doFinal(mensaje.getBytes(StandardCharsets.UTF_8));
            System.out.println("Bytes del mensaje: " + mensaje.getBytes(StandardCharsets.UTF_8).length
                    + ", bytes cifrados: " + cifrado.length + " (16 son la etiqueta de autenticación)");

            c.init(Cipher.DECRYPT_MODE, clave, new GCMParameterSpec(128, iv));
            System.out.println("Descifrado: " + new String(c.doFinal(cifrado), StandardCharsets.UTF_8));

            cifrado[0] ^= 1;                                // alguien cambia un bit por el camino
            try {
                c.init(Cipher.DECRYPT_MODE, clave, new GCMParameterSpec(128, iv));
                c.doFinal(cifrado);
            } catch (AEADBadTagException e) {
                System.out.println("Mensaje alterado: el descifrado se rechaza");
            }
        }
    }

**Resultado:**

    Bytes del mensaje: 30, bytes cifrados: 46 (16 son la etiqueta de autenticación)
    Descifrado: Reunión a las 10 en el aula 2
    Mensaje alterado: el descifrado se rechaza

Si te falta base de Java, empieza por los [ejercicios de Programación en Java](ejerciciosprogjava.php).
