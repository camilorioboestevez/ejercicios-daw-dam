> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejercicioseduso.php](https://dam.easycode.es/ejercicioseduso.php)

# Ejercicios de Entornos de desarrollo con solución

Intenta resolver cada ejercicio antes de mirar la solución. Los de código se pueden ejecutar en cualquier IDE con Java 17 o superior.

## Ejercicio 1. Casos de prueba con valores límite

Una contraseña es válida si tiene entre 8 y 20 caracteres. Diseña los casos de prueba y compruébalos con un programa.

Solución: las clases de equivalencia son «demasiado corta», «válida» y «demasiado larga». Los valores límite son 7, 8, 20 y 21 caracteres, y conviene añadir la cadena vacía.

    public class Main {
        static boolean esValida(String c) {
            return c != null && c.length() >= 8 && c.length() <= 20;
        }

        static void probar(String c, boolean esperado) {
            int n = c == null ? -1 : c.length();
            System.out.println((esValida(c) == esperado ? "OK    " : "FALLO ") + "longitud " + n);
        }

        public static void main(String[] args) {
            probar(null, false);
            probar("", false);
            probar("a".repeat(7), false);
            probar("a".repeat(8), true);
            probar("a".repeat(14), true);
            probar("a".repeat(20), true);
            probar("a".repeat(21), false);
        }
    }

**Resultado:**

    OK    longitud -1
    OK    longitud 0
    OK    longitud 7
    OK    longitud 8
    OK    longitud 14
    OK    longitud 20
    OK    longitud 21

## Ejercicio 2. Años bisiestos

Un año es bisiesto si es divisible entre 4, salvo los divisibles entre 100 que no lo son entre 400. Escribe los casos de prueba que cubran todas las ramas.

Solución: cuatro casos, uno por cada regla: 2024 (divisible entre 4), 2100 (entre 100 pero no entre 400), 2000 (entre 400) y 2026 (no divisible entre 4).

    public class Main {
        static boolean bisiesto(int a) {
            return (a % 4 == 0 && a % 100 != 0) || a % 400 == 0;
        }

        public static void main(String[] args) {
            int[] anios = {2024, 2100, 2000, 2026};
            boolean[] esperado = {true, false, true, false};
            for (int i = 0; i < anios.length; i++) {
                System.out.println(anios[i] + " -> " + bisiesto(anios[i]) + (bisiesto(anios[i]) == esperado[i] ? "  OK" : "  FALLO"));
            }
        }
    }

**Resultado:**

    2024 -> true  OK
    2100 -> false  OK
    2000 -> true  OK
    2026 -> false  OK

## Ejercicio 3. Encontrar el error

Este método debería devolver el mayor de un array, pero falla con algunos datos. Descubre cuáles y corrígelo.

    public class Main {
        static int mayor(int[] v) {
            int max = 0;                  // ¿y si todos son negativos?
            for (int x : v) {
                if (x > max) max = x;
            }
            return max;
        }

        public static void main(String[] args) {
            System.out.println(mayor(new int[]{3, 9, 4}));
            System.out.println(mayor(new int[]{-5, -2, -8}));
        }
    }

**Resultado:**

    9
    0

Solución: con números negativos devuelve 0, que ni siquiera está en el array. El depurador lo muestra al ver que `max` nunca cambia. La corrección es inicializar con el primer elemento:

    public class Main {
        static int mayor(int[] v) {
            if (v.length == 0) throw new IllegalArgumentException("Array vacío");
            int max = v[0];
            for (int x : v) {
                if (x > max) max = x;
            }
            return max;
        }

        public static void main(String[] args) {
            System.out.println(mayor(new int[]{3, 9, 4}));
            System.out.println(mayor(new int[]{-5, -2, -8}));
        }
    }

**Resultado:**

    9
    -2

## Ejercicio 4. Refactorizar

Mejora este código sin cambiar lo que muestra: hay código repetido y números sin explicar.

    public class Main {
        public static void main(String[] args) {
            double a = 80, b = 120, c = 45;
            double ta = a - a * 0.15;
            if (a > 100) ta = ta - 5;
            double tb = b - b * 0.15;
            if (b > 100) tb = tb - 5;
            double tc = c - c * 0.15;
            if (c > 100) tc = tc - 5;
            System.out.println(ta + " " + tb + " " + tc);
        }
    }

**Resultado:**

    68.0 97.0 38.25

Solución: un método para el cálculo, constantes con nombre y una lista de precios.

    public class Main {
        static final double DESCUENTO = 0.15;
        static final double UMBRAL = 100;
        static final double BONO = 5;

        static double precioFinal(double precio) {
            double total = precio - precio * DESCUENTO;
            return precio > UMBRAL ? total - BONO : total;
        }

        public static void main(String[] args) {
            double[] precios = {80, 120, 45};
            StringBuilder sb = new StringBuilder();
            for (double p : precios) sb.append(precioFinal(p)).append(' ');
            System.out.println(sb.toString().trim());
        }
    }

**Resultado:**

    68.0 97.0 38.25

## Ejercicio 5. Casos de uso

Un restaurante quiere una aplicación para reservar mesas. Identifica los actores y los casos de uso principales.

Solución:

| Actor                             | Casos de uso                                                         |
|-----------------------------------|----------------------------------------------------------------------|
| Cliente                           | Consultar disponibilidad, Reservar mesa, Cancelar reserva            |
| Camarero                          | Ver reservas del día, Marcar llegada del cliente                     |
| Gerente                           | Gestionar mesas (altas y bajas), Consultar estadísticas de ocupación |
| Sistema de correo (actor externo) | Recibe el aviso que se envía al confirmar o cancelar                 |

Detalles que conviene añadir: *Reservar mesa* incluye *Consultar disponibilidad* (relación `include`) y se amplía con *Enviar confirmación por correo* (`extend`). Un flujo alternativo: si no hay mesa a esa hora, el sistema propone horas cercanas.

## Ejercicio 6. Diagrama de clases

Con los datos del ejercicio anterior, propón las clases, sus atributos y las relaciones, y escribe las clases en Java.

Solución: `Cliente` (nombre, teléfono) hace de 0 a muchas `Reserva`; cada `Reserva` (fecha y hora, personas) pertenece a un cliente y ocupa una `Mesa` (número, capacidad). Una mesa puede tener muchas reservas a lo largo del tiempo, pero una sola a la misma hora.

    import java.time.LocalDateTime;
    import java.util.ArrayList;
    import java.util.List;

    class Mesa {
        private final int numero;
        private final int capacidad;
        Mesa(int numero, int capacidad) { this.numero = numero; this.capacidad = capacidad; }
        int getNumero() { return numero; }
        int getCapacidad() { return capacidad; }
    }

    class Cliente {
        private final String nombre;
        private final List<Reserva> reservas = new ArrayList<>();
        Cliente(String nombre) { this.nombre = nombre; }
        String getNombre() { return nombre; }
        List<Reserva> getReservas() { return reservas; }
    }

    class Reserva {
        private final Cliente cliente;
        private final Mesa mesa;
        private final LocalDateTime cuando;
        private final int personas;

        Reserva(Cliente cliente, Mesa mesa, LocalDateTime cuando, int personas) {
            if (personas > mesa.getCapacidad()) {
                throw new IllegalArgumentException("La mesa " + mesa.getNumero() + " no admite " + personas + " personas");
            }
            this.cliente = cliente;
            this.mesa = mesa;
            this.cuando = cuando;
            this.personas = personas;
            cliente.getReservas().add(this);
        }
        LocalDateTime getCuando() { return cuando; }
        Mesa getMesa() { return mesa; }
    }

    public class Main {
        public static void main(String[] args) {
            Cliente ana = new Cliente("Ana");
            Mesa m4 = new Mesa(4, 4);
            new Reserva(ana, m4, LocalDateTime.of(2026, 12, 24, 21, 0), 4);
            System.out.println(ana.getNombre() + " tiene " + ana.getReservas().size() + " reserva(s), mesa " + ana.getReservas().get(0).getMesa().getNumero());
            try {
                new Reserva(ana, m4, LocalDateTime.of(2026, 12, 31, 21, 0), 6);
            } catch (IllegalArgumentException e) {
                System.out.println("Error: " + e.getMessage());
            }
        }
    }

**Resultado:**

    Ana tiene 1 reserva(s), mesa 4
    Error: La mesa 4 no admite 6 personas

## Ejercicio 7. Git: un flujo completo

Describe los comandos para: crear un repositorio, hacer un primer commit, crear una rama `mejora-menu`, hacer un cambio, fusionarlo en `main` y subir el resultado a un remoto ya configurado.

Solución:

    git init
    git add .
    git commit -m "Primera versión del programa"

    git switch -c mejora-menu
    # ... se edita el código ...
    git add Menu.java
    git commit -m "Añade la opción Salir al menú"

    git switch main
    git merge mejora-menu
    git branch -d mejora-menu

    git push origin main

- Si `main` hubiera cambiado mientras trabajabas en la rama y se editaron las mismas líneas, el `merge` marcaría un conflicto que se resuelve editando el archivo y haciendo `git add` y `git commit`.
- Si el remoto tiene commits que no tienes, `git push` será rechazado: haz antes `git pull`.
- Comprueba el resultado con `git log --oneline --graph`.

## Para seguir

- Escribe los casos de prueba de una función que calcula el precio de una entrada según la edad y el día de la semana.
- Practica la depuración con tu propio proyecto: pon un punto de ruptura dentro de un bucle y observa cómo cambian las variables.
- Dibuja el diagrama de secuencia de «Reservar mesa» con un caso en que no hay disponibilidad.

## Para ampliar

- [Pruebas, depuración y refactorización](apuntesedpruebas.php)
- [Control de versiones con Git](apuntesedgit.php)
- [Índice de Entornos de desarrollo](indexed.php)

<span class="small">Ejercicios originales. Los programas Java con «Resultado» se compilaron y ejecutaron con Java 21; los comandos de Git y los diagramas se explican sin ejecutar.</span>
