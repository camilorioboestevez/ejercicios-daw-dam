> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwesoopfechas.php](https://daw.easycode.es/ejerciciosdwesoopfechas.php)

# Ejercicios de PHP: clases, herencia y fechas

Ejercicios de programación orientada a objetos y de manejo de fechas en PHP 8. Resuélvelos antes de abrir la solución.

## Ejercicio 1. Una clase sencilla

Crea una clase `Producto` con nombre y precio, y un método que devuelva el precio con IVA.

    <?php
    class Producto {
        public function __construct(
            public string $nombre,
            public float $precio
        ) {}

        public function conIva(float $iva = 0.21): float {
            return round($this->precio * (1 + $iva), 2);
        }
    }

    $p = new Producto('Teclado', 24.5);
    echo $p->nombre, ': ', $p->conIva(), " EUR\n";

**Resultado:**

    Teclado: 29.65 EUR

Las propiedades declaradas en los parámetros del constructor (*constructor promotion*) ahorran escribir cada propiedad y su asignación.

## Ejercicio 2. Encapsulación

Crea una cuenta bancaria cuyo saldo no se pueda modificar desde fuera, con ingresos y retiradas que validen las cantidades.

    <?php
    class Cuenta {
        private float $saldo = 0;

        public function ingresar(float $c): void {
            if ($c <= 0) throw new InvalidArgumentException('Cantidad no válida');
            $this->saldo += $c;
        }

        public function retirar(float $c): void {
            if ($c > $this->saldo) throw new RuntimeException('Saldo insuficiente');
            $this->saldo -= $c;
        }

        public function saldo(): float { return $this->saldo; }
    }

    $c = new Cuenta();
    $c->ingresar(100);
    $c->retirar(30);
    echo $c->saldo(), "\n";
    try {
        $c->retirar(500);
    } catch (RuntimeException $e) {
        echo 'Error: ', $e->getMessage(), "\n";
    }

**Resultado:**

    70
    Error: Saldo insuficiente

## Ejercicio 3. Herencia

Crea una clase `Empleado` y otra `Jefe` que herede de ella y añada un plus al sueldo.

    <?php
    class Empleado {
        public function __construct(protected string $nombre, protected float $sueldo) {}

        public function sueldoMensual(): float { return $this->sueldo; }

        public function __toString(): string {
            return sprintf('%s cobra %.2f EUR', $this->nombre, $this->sueldoMensual());
        }
    }

    class Jefe extends Empleado {
        public function __construct(string $nombre, float $sueldo, private float $plus) {
            parent::__construct($nombre, $sueldo);
        }

        public function sueldoMensual(): float {
            return parent::sueldoMensual() + $this->plus;
        }
    }

    echo new Empleado('Ana', 1800), "\n";
    echo new Jefe('Luis', 1800, 400), "\n";

**Resultado:**

    Ana cobra 1800.00 EUR
    Luis cobra 2200.00 EUR

## Ejercicio 4. Interfaz y polimorfismo

Define una interfaz `Figura` con un método `area()` y calcula el área total de una lista de figuras distintas.

    <?php
    interface Figura { public function area(): float; }

    class Rectangulo implements Figura {
        public function __construct(private float $ancho, private float $alto) {}
        public function area(): float { return $this->ancho * $this->alto; }
    }

    class Circulo implements Figura {
        public function __construct(private float $radio) {}
        public function area(): float { return M_PI * $this->radio ** 2; }
    }

    $figuras = [new Rectangulo(3, 4), new Circulo(1), new Rectangulo(2, 2.5)];
    $total = array_sum(array_map(fn(Figura $f) => $f->area(), $figuras));
    printf("Área total: %.2f\n", $total);

**Resultado:**

    Área total: 20.14

## Ejercicio 5. Estáticos y constantes

Crea una clase que lleve la cuenta de cuántas instancias se han creado.

    <?php
    class Ticket {
        public const PREFIJO = 'T-';
        private static int $contador = 0;
        public readonly string $codigo;

        public function __construct() {
            self::$contador++;
            $this->codigo = self::PREFIJO . str_pad((string) self::$contador, 3, '0', STR_PAD_LEFT);
        }

        public static function total(): int { return self::$contador; }
    }

    $a = new Ticket();
    $b = new Ticket();
    echo $a->codigo, ' ', $b->codigo, ' total=', Ticket::total(), "\n";

**Resultado:**

    T-001 T-002 total=2

## Ejercicio 6. Fechas con DateTime

Dada una fecha, muestra el día de la semana, suma 30 días y calcula cuántos días faltan hasta el fin de año.

    <?php
    $f = new DateTimeImmutable('2026-12-14');
    echo $f->format('Y-m-d'), ' cae en ', ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'][(int) $f->format('w')], "\n";
    echo '+30 días: ', $f->modify('+30 days')->format('d/m/Y'), "\n";
    $fin = new DateTimeImmutable('2026-12-31');
    echo 'Faltan ', $f->diff($fin)->days, " días para fin de año\n";

**Resultado:**

    2026-12-14 cae en lunes
    +30 días: 13/01/2027
    Faltan 17 días para fin de año

`DateTimeImmutable` no cambia el objeto original: `modify` devuelve uno nuevo. Con `DateTime` el objeto sí cambia, y es una fuente típica de errores.

## Ejercicio 7. Calcular la edad

    <?php
    function edad(string $nacimiento, string $hoy): int {
        return (new DateTime($nacimiento))->diff(new DateTime($hoy))->y;
    }
    echo edad('2000-12-15', '2026-12-14'), "\n";
    echo edad('2000-12-14', '2026-12-14'), "\n";

**Resultado:**

    25
    26

Calcula la edad cumplida: el día antes del cumpleaños todavía no ha cumplido el año.

## Ejercicio 8. Calendario de un mes

Muestra los días laborables (de lunes a viernes) de febrero de 2027.

    <?php
    $dia = new DateTimeImmutable('2027-02-01');
    $fin = $dia->modify('last day of this month');
    $laborables = 0;
    for ($d = $dia; $d <= $fin; $d = $d->modify('+1 day')) {
        if ((int) $d->format('N') <= 5) $laborables++;
    }
    echo "Febrero de 2027 tiene $laborables días laborables\n";

**Resultado:**

    Febrero de 2027 tiene 20 días laborables

## Para seguir practicando

- Añade a `Cuenta` un historial de movimientos.
- Haz que `Figura` tenga también un método `perimetro()`.
- Calcula cuántos meses completos hay entre dos fechas.
- Genera la lista de los lunes de un trimestre.

## Para ampliar

- [Ejercicios resueltos de PHP](ejerciciosdwesphp.php)
- [Tema 3. Funciones](apuntesdwestema3.php)
- [Índice de DWES](indexdwes.php)

<span class="small">Ejercicios originales. Cada solución se ejecutó con PHP 8 al escribir la página; las fechas de los ejemplos son fijas para que el resultado sea siempre el mismo.</span>
