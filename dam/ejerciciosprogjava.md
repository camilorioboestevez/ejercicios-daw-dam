> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciosprogjava.php](https://dam.easycode.es/ejerciciosprogjava.php)

# Ejercicios de Programación en Java con solución

Ejercicios ordenados de menor a mayor dificultad. Primero escribe tu solución, luego compárala con la propuesta: hay muchas formas correctas de resolverlos.

## Ejercicio 1. Tabla de conversión

Muestra una tabla de grados Celsius de 0 a 40 de diez en diez con su equivalente en Fahrenheit (F = C × 9/5 + 32).

    public class Main {
        public static void main(String[] args) {
            for (int c = 0; c <= 40; c += 10) {
                System.out.printf("%3d °C = %5.1f °F%n", c, c * 9.0 / 5 + 32);
            }
        }
    }

**Resultado:**

    0 °C =  32.0 °F
     10 °C =  50.0 °F
     20 °C =  68.0 °F
     30 °C =  86.0 °F
     40 °C = 104.0 °F

## Ejercicio 2. Números primos

Escribe un método `esPrimo(int n)` y úsalo para listar los primos menores que 50.

    public class Main {
        static boolean esPrimo(int n) {
            if (n < 2) return false;
            for (int i = 2; i * i <= n; i++) {
                if (n % i == 0) return false;
            }
            return true;
        }

        public static void main(String[] args) {
            StringBuilder sb = new StringBuilder();
            for (int n = 1; n < 50; n++) {
                if (esPrimo(n)) sb.append(n).append(' ');
            }
            System.out.println(sb.toString().trim());
        }
    }

**Resultado:**

    2 3 5 7 11 13 17 19 23 29 31 37 41 43 47

## Ejercicio 3. Segundo mayor

Devuelve el segundo valor más grande de un array sin ordenarlo.

    public class Main {
        static int segundoMayor(int[] v) {
            int mayor = Integer.MIN_VALUE, segundo = Integer.MIN_VALUE;
            for (int x : v) {
                if (x > mayor) { segundo = mayor; mayor = x; }
                else if (x > segundo && x < mayor) { segundo = x; }
            }
            return segundo;
        }

        public static void main(String[] args) {
            System.out.println(segundoMayor(new int[]{4, 9, 2, 9, 7, 1}));
        }
    }

**Resultado:**

    7

## Ejercicio 4. Palíndromo

Comprueba si una frase es un palíndromo ignorando mayúsculas, espacios y tildes.

    import java.text.Normalizer;

    public class Main {
        static boolean esPalindromo(String frase) {
            String limpia = Normalizer.normalize(frase.toLowerCase(), Normalizer.Form.NFD)
                    .replaceAll("[^a-z0-9]", "");
            return new StringBuilder(limpia).reverse().toString().equals(limpia);
        }

        public static void main(String[] args) {
            System.out.println(esPalindromo("Dábale arroz a la zorra el abad"));
            System.out.println(esPalindromo("Esto no lo es"));
        }
    }

**Resultado:**

    true
    false

## Ejercicio 5. Cuenta bancaria

Crea una clase `Cuenta` con saldo privado, `ingresar` y `retirar`. Retirar más de lo disponible debe lanzar una excepción.

    class Cuenta {
        private double saldo;

        void ingresar(double c) {
            if (c <= 0) throw new IllegalArgumentException("La cantidad debe ser positiva");
            saldo += c;
        }

        void retirar(double c) {
            if (c > saldo) throw new IllegalStateException("Saldo insuficiente: " + saldo);
            saldo -= c;
        }

        double getSaldo() { return saldo; }
    }

    public class Main {
        public static void main(String[] args) {
            Cuenta c = new Cuenta();
            c.ingresar(200);
            c.retirar(50);
            System.out.println("Saldo: " + c.getSaldo());
            try {
                c.retirar(500);
            } catch (IllegalStateException e) {
                System.out.println(e.getMessage());
            }
        }
    }

**Resultado:**

    Saldo: 150.0
    Saldo insuficiente: 150.0

## Ejercicio 6. Formas geométricas

Define una interfaz `Forma` con `area()` y dos implementaciones. Muestra la forma de mayor área de una lista.

    import java.util.List;

    interface Forma { double area(); }
    record Cuadrado(double lado) implements Forma { public double area() { return lado * lado; } }
    record Circulo(double radio) implements Forma { public double area() { return Math.PI * radio * radio; } }

    public class Main {
        public static void main(String[] args) {
            List<Forma> formas = List.of(new Cuadrado(3), new Circulo(2), new Cuadrado(2.5));
            Forma mayor = formas.get(0);
            for (Forma f : formas) {
                if (f.area() > mayor.area()) mayor = f;
            }
            System.out.println(mayor + " con área " + String.format("%.2f", mayor.area()));
        }
    }

**Resultado:**

    Circulo[radio=2.0] con área 12.57

## Ejercicio 7. Frecuencia de palabras

Cuenta cuántas veces aparece cada palabra de un texto y muestra las tres más frecuentes.

    import java.util.*;

    public class Main {
        public static void main(String[] args) {
            String texto = "el gato y el perro y el pez";
            Map<String, Integer> cuenta = new HashMap<>();
            for (String p : texto.split(" ")) cuenta.merge(p, 1, Integer::sum);

            cuenta.entrySet().stream()
                .sorted(Map.Entry.<String, Integer>comparingByValue().reversed()
                        .thenComparing(Map.Entry.comparingByKey()))
                .limit(3)
                .forEach(e -> System.out.println(e.getKey() + ": " + e.getValue()));
        }
    }

**Resultado:**

    el: 3
    y: 2
    gato: 1

## Ejercicio 8. Inventario desde texto

A partir de líneas con formato `nombre;precio;unidades`, calcula el valor total e ignora las líneas mal formadas contándolas.

    import java.util.List;

    public class Main {
        public static void main(String[] args) {
            List<String> lineas = List.of("Lápiz;0.5;100", "Cuaderno;2.25;40", "dato roto", "Goma;abc;10");
            double total = 0;
            int erroneas = 0;
            for (String l : lineas) {
                try {
                    String[] c = l.split(";");
                    total += Double.parseDouble(c[1]) * Integer.parseInt(c[2]);
                } catch (NumberFormatException | ArrayIndexOutOfBoundsException e) {
                    erroneas++;
                }
            }
            System.out.printf("Total: %.2f €, líneas erróneas: %d%n", total, erroneas);
        }
    }

**Resultado:**

    Total: 140.00 €, líneas erróneas: 2

## Para seguir

- Repite los ejercicios 5 y 6 leyendo los datos con `Scanner`.
- Añade a la cuenta un historial de movimientos con `ArrayList`.
- Guarda el inventario del ejercicio 8 en un archivo y vuelve a leerlo.

## Para ampliar

- [Java: primer programa, variables, tipos y operadores](apuntesprogfundamentos.php)
- [Java: colecciones y genéricos](apuntesprogcolecciones.php)
- [Índice de Programación](indexprog.php)

<span class="small">Ejercicios originales. Cada solución se compiló y ejecutó con Java 21 al escribir la página. Intenta resolverlos antes de mirar.</span>
