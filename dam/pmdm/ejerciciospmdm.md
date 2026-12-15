> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciospmdm.php](https://dam.easycode.es/ejerciciospmdm.php)

# Ejercicios de Kotlin para Android resueltos

Diez ejercicios originales con la lógica que hay detrás de las pantallas de una app Android: validar un formulario, decidir qué se muestra según el estado, sobrevivir a un giro de pantalla, filtrar una lista o gestionar el botón Atrás. Están escritos en Kotlin puro, sin las librerías de Android, para que se puedan ejecutar en cualquier ordenador o en <a href="https://play.kotlinlang.org/" rel="noopener">Kotlin Playground</a>; el resultado mostrado es el de ejecutarlos de verdad.

En una app real, este código vive en un `ViewModel` o en una clase de datos, y la actividad solo lo llama y pinta el resultado: separarlo así es lo que permite probarlo sin emulador. La teoría está en la [introducción al desarrollo Android](apuntespmdmtema1.php); si te falta base del lenguaje, empieza por los [ejercicios de Programación](ejerciciosprogjava.php).

## Ejercicio 1. Validar un formulario de registro

Una pantalla de registro tiene nombre, correo y contraseña. Escribe una función que reciba un `data class Registro` y devuelva la lista de errores que se mostrarían bajo cada campo: nombre vacío, correo sin formato válido y contraseña de menos de 8 caracteres o sin ningún número. Pruébala con un registro incorrecto y con uno correcto.

    data class Registro(val nombre: String, val correo: String, val clave: String)

    val FORMATO_CORREO = Regex("^[^@\\s]+@[^@\\s]+\\.[a-z]{2,}$", RegexOption.IGNORE_CASE)

    fun validar(r: Registro): Map<String, String> {
        val errores = linkedMapOf<String, String>()
        if (r.nombre.isBlank()) errores["nombre"] = "Escribe tu nombre"
        if (!FORMATO_CORREO.matches(r.correo.trim())) errores["correo"] = "El correo no es válido"
        when {
            r.clave.length < 8 -> errores["clave"] = "Mínimo 8 caracteres"
            r.clave.none { it.isDigit() } -> errores["clave"] = "Incluye al menos un número"
        }
        return errores
    }

    fun main() {
        val mal = Registro(nombre = " ", correo = "ana@correo", clave = "secreto")
        validar(mal).forEach { (campo, error) -> println("$campo: $error") }

        val bien = Registro("Ana", "ana@correo.es", "secreto12")
        println(if (validar(bien).isEmpty()) "Formulario correcto" else "Hay errores")
    }

**Resultado:**

    nombre: Escribe tu nombre
    correo: El correo no es válido
    clave: Mínimo 8 caracteres
    Formulario correcto

## Ejercicio 2. Estados de una pantalla con sealed class

Una pantalla que descarga noticias puede estar cargando, mostrar una lista, no tener resultados o haber fallado. Represéntalo con una `sealed class` y escribe una función que, con un `when`, diga qué se ve en cada caso. Comprueba que el compilador te obliga a tratar todos los estados.

    sealed class EstadoNoticias {
        object Cargando : EstadoNoticias()
        data class Datos(val titulares: List<String>) : EstadoNoticias()
        object Vacio : EstadoNoticias()
        data class Error(val mensaje: String, val reintentable: Boolean) : EstadoNoticias()
    }

    fun pintar(estado: EstadoNoticias): String = when (estado) {   // sin else: si falta un caso, no compila
        is EstadoNoticias.Cargando -> "[barra de progreso]"
        is EstadoNoticias.Datos -> estado.titulares.joinToString("\n") { "• $it" }
        is EstadoNoticias.Vacio -> "No hay noticias por ahora"
        is EstadoNoticias.Error ->
            "Error: ${estado.mensaje}" + if (estado.reintentable) " [Reintentar]" else ""
    }

    fun main() {
        val estados = listOf(
            EstadoNoticias.Cargando,
            EstadoNoticias.Datos(listOf("Abre la nueva biblioteca", "Mañana, lluvia")),
            EstadoNoticias.Vacio,
            EstadoNoticias.Error("sin conexión", reintentable = true)
        )
        estados.forEach { println(pintar(it)); println("---") }
    }

**Resultado:**

    [barra de progreso]
    ---
    • Abre la nueva biblioteca
    • Mañana, lluvia
    ---
    No hay noticias por ahora
    ---
    Error: sin conexión [Reintentar]
    ---

## Ejercicio 3. El ciclo de vida al girar la pantalla

Simula una actividad con los métodos del ciclo de vida que escriben en un registro. Muestra qué métodos se llaman al abrirla, al girar el móvil (Android destruye la actividad y la crea de nuevo) y al pulsar Atrás. Guarda el texto escrito en un campo en `onSaveInstanceState` y recupéralo al recrearla.

    class Bundle { val datos = mutableMapOf<String, String>() }

    class ActividadNotas(private val registro: MutableList<String>) {
        var textoCampo = ""

        fun onCreate(estadoGuardado: Bundle?) {
            textoCampo = estadoGuardado?.datos?.get("texto") ?: ""
            registro += "onCreate (texto: \"$textoCampo\")"
        }
        fun onStart() { registro += "onStart" }
        fun onResume() { registro += "onResume" }
        fun onPause() { registro += "onPause" }
        fun onStop() { registro += "onStop" }
        fun onSaveInstanceState(salida: Bundle) {
            salida.datos["texto"] = textoCampo
            registro += "onSaveInstanceState"
        }
        fun onDestroy() { registro += "onDestroy" }
    }

    fun main() {
        val log = mutableListOf<String>()
        println("== Abrir")
        var a = ActividadNotas(log)
        a.onCreate(null); a.onStart(); a.onResume()
        a.textoCampo = "Comprar pan"
        log.forEach(::println); log.clear()

        println("== Girar el móvil")
        val guardado = Bundle()
        a.onPause(); a.onStop(); a.onSaveInstanceState(guardado); a.onDestroy()
        a = ActividadNotas(log)                     // una instancia nueva
        a.onCreate(guardado); a.onStart(); a.onResume()
        log.forEach(::println); log.clear()

        println("== Pulsar Atrás")
        a.onPause(); a.onStop(); a.onDestroy()      // sin guardar estado: el usuario se ha ido
        log.forEach(::println)
    }

**Resultado:**

    == Abrir
    onCreate (texto: "")
    onStart
    onResume
    == Girar el móvil
    onPause
    onStop
    onSaveInstanceState
    onDestroy
    onCreate (texto: "Comprar pan")
    onStart
    onResume
    == Pulsar Atrás
    onPause
    onStop
    onDestroy

## Ejercicio 4. Buscar y ordenar una lista de contactos

Una `RecyclerView` muestra una lista de contactos con un buscador. Escribe la función que recibe la lista y el texto escrito y devuelve los contactos cuyo nombre o teléfono contienen ese texto, sin distinguir mayúsculas, con los favoritos primero y después por orden alfabético.

    data class Contacto(val nombre: String, val telefono: String, val favorito: Boolean = false)

    fun filtrar(contactos: List<Contacto>, consulta: String): List<Contacto> {
        val q = consulta.trim()
        return contactos
            .filter { q == "" || it.nombre.contains(q, ignoreCase = true) || it.telefono.contains(q) }
            .sortedWith(compareBy<Contacto>({ !it.favorito }, { it.nombre }))
    }

    fun main() {
        val agenda = listOf(
            Contacto("Marta Ruiz", "612 345 678"),
            Contacto("Mario Gil", "699 111 222", favorito = true),
            Contacto("Lucía Mar", "655 000 111"),
            Contacto("Óscar Martín", "612 999 000", favorito = true),
            Contacto("Pablo Sanz", "644 123 123")
        )
        println("Buscar \"mar\":")
        filtrar(agenda, "mar").forEach { println("  ${if (it.favorito) "★" else " "} ${it.nombre}") }
        println("Buscar \"612\":")
        filtrar(agenda, "612").forEach { println("    ${it.nombre} (${it.telefono})") }
    }

**Resultado:**

    Buscar "mar":
      ★ Mario Gil
      ★ Óscar Martín
        Lucía Mar
        Marta Ruiz
    Buscar "612":
        Óscar Martín (612 999 000)
        Marta Ruiz (612 345 678)

## Ejercicio 5. Lista con cabeceras por letra

Para mostrar la agenda con una cabecera por cada letra inicial (como en la app de Contactos), convierte la lista en una lista de elementos de dos tipos: `Cabecera` y `Fila`. Añade una función de extensión `iniciales()` que dé las iniciales del nombre para el círculo de la foto.

    data class Contacto(val nombre: String)

    sealed class Elemento {
        data class Cabecera(val letra: Char) : Elemento()
        data class Fila(val contacto: Contacto) : Elemento()
    }

    fun Contacto.iniciales(): String =
        nombre.split(" ").filter { it.isNotEmpty() }.take(2).map { it.first() }.joinToString("")

    fun conCabeceras(contactos: List<Contacto>): List<Elemento> {
        val resultado = mutableListOf<Elemento>()
        contactos.sortedBy { it.nombre }
            .groupBy { it.nombre.first() }
            .forEach { (letra, grupo) ->
                resultado += Elemento.Cabecera(letra)
                grupo.forEach { resultado += Elemento.Fila(it) }
            }
        return resultado
    }

    fun main() {
        val agenda = listOf("Carlos Peña", "Ana Torres", "Bea Lago", "Alba Ríos", "Carla Vidal").map { Contacto(it) }
        for (e in conCabeceras(agenda)) {
            when (e) {
                is Elemento.Cabecera -> println(e.letra)
                is Elemento.Fila -> println("   (${e.contacto.iniciales()}) ${e.contacto.nombre}")
            }
        }
    }

**Resultado:**

    A
       (AR) Alba Ríos
       (AT) Ana Torres
    B
       (BL) Bea Lago
    C
       (CV) Carla Vidal
       (CP) Carlos Peña

## Ejercicio 6. Leer datos de otra pantalla sin errores de nulos

Al abrir la pantalla de detalle, llegan unos «extras» en un mapa de tipo `Map<String, Any?>`: el id del producto (entero), su nombre (texto) y si es una oferta (opcional). Léelos sin que la app se cierre si falta alguno o tiene otro tipo, usando `as?`, `?.` y `?:`.

    data class Detalle(val id: Int, val nombre: String, val oferta: Boolean)

    fun leerExtras(extras: Map<String, Any?>): Detalle? {
        val id = extras["id"] as? Int ?: return null              // sin id no hay nada que mostrar
        val nombre = (extras["nombre"] as? String)?.takeIf { it.isNotBlank() } ?: "Producto $id"
        val oferta = extras["oferta"] as? Boolean ?: false
        return Detalle(id, nombre, oferta)
    }

    fun main() {
        val pruebas = listOf(
            mapOf("id" to 7, "nombre" to "Auriculares", "oferta" to true),
            mapOf("id" to 8, "nombre" to ""),
            mapOf("id" to "9", "nombre" to "Cargador"),            // id con tipo equivocado
            mapOf<String, Any?>("nombre" to null)
        )
        for (extras in pruebas) {
            val d = leerExtras(extras)
            println(d?.let { "${it.nombre} (id ${it.id})${if (it.oferta) " en oferta" else ""}" }
                ?: "Faltan datos: volver a la lista")
        }
    }

**Resultado:**

    Auriculares (id 7) en oferta
    Producto 8 (id 8)
    Faltan datos: volver a la lista
    Faltan datos: volver a la lista

## Ejercicio 7. Un carrito con estado inmutable

En una arquitectura con `ViewModel`, el estado de la pantalla no se modifica: se sustituye por uno nuevo. Programa el carrito de una tienda con un `data class Carrito` inmutable y una función `reducir(estado, accion)` que trate las acciones Añadir, Quitar y Vaciar, y calcula el total.

    data class Linea(val producto: String, val precio: Double, val unidades: Int)
    data class Carrito(val lineas: List<Linea> = emptyList()) {
        val total: Double get() = lineas.map { it.precio * it.unidades }.sum()
        val articulos: Int get() = lineas.map { it.unidades }.sum()
    }

    sealed class Accion {
        data class Anadir(val producto: String, val precio: Double) : Accion()
        data class Quitar(val producto: String) : Accion()
        object Vaciar : Accion()
    }

    fun reducir(c: Carrito, a: Accion): Carrito = when (a) {
        is Accion.Anadir -> {
            val existe = c.lineas.any { it.producto == a.producto }
            if (existe) c.copy(lineas = c.lineas.map {
                if (it.producto == a.producto) it.copy(unidades = it.unidades + 1) else it })
            else c.copy(lineas = c.lineas + Linea(a.producto, a.precio, 1))
        }
        is Accion.Quitar -> c.copy(lineas = c.lineas
            .map { if (it.producto == a.producto) it.copy(unidades = it.unidades - 1) else it }
            .filter { it.unidades > 0 })
        is Accion.Vaciar -> Carrito()
    }

    fun main() {
        val acciones = listOf(
            Accion.Anadir("Funda", 12.5), Accion.Anadir("Cable USB-C", 8.0),
            Accion.Anadir("Funda", 12.5), Accion.Quitar("Cable USB-C"))
        var carrito = Carrito()
        for (a in acciones + Accion.Vaciar) {
            carrito = reducir(carrito, a)
            println("%-16s artículos: %d   total: %6.2f €".format(describir(a), carrito.articulos, carrito.total))
        }
    }

    fun describir(a: Accion) = when (a) {
        is Accion.Anadir -> "+ ${a.producto}"
        is Accion.Quitar -> "- ${a.producto}"
        is Accion.Vaciar -> "Vaciar"
    }

**Resultado:**

    + Funda          artículos: 1   total:  12,50 €
    + Cable USB-C    artículos: 2   total:  20,50 €
    + Funda          artículos: 3   total:  33,00 €
    - Cable USB-C    artículos: 2   total:  25,00 €
    Vaciar           artículos: 0   total:   0,00 €

## Ejercicio 8. Un valor observable como LiveData

Programa una clase genérica `Observable<T>` que guarde un valor y avise a sus observadores cada vez que cambia, como hace `LiveData` o `StateFlow`. Un observador que se suscribe recibe enseguida el valor actual. Úsala para que una etiqueta y una barra de progreso sigan el avance de una descarga.

    class Observable<T>(inicial: T) {
        private val observadores = mutableListOf<(T) -> Unit>()
        var valor: T = inicial
            set(nuevo) {
                if (nuevo == field) return                 // sin cambios, sin avisos
                field = nuevo
                observadores.forEach { it(nuevo) }
            }

        fun observar(observador: (T) -> Unit) {
            observadores += observador
            observador(valor)                              // recibe el valor actual al suscribirse
        }
    }

    fun main() {
        val progreso = Observable(0)

        progreso.observar { println("Etiqueta: descargado $it %") }
        progreso.observar { p ->
            val llenos = p / 10
            println("Barra:    [" + "#".repeat(llenos) + "-".repeat(10 - llenos) + "]")
        }

        for (p in listOf(30, 30, 75, 100)) progreso.valor = p   // el segundo 30 no avisa
    }

**Resultado:**

    Etiqueta: descargado 0 %
    Barra:    [----------]
    Etiqueta: descargado 30 %
    Barra:    [###-------]
    Etiqueta: descargado 75 %
    Barra:    [#######---]
    Etiqueta: descargado 100 %
    Barra:    [##########]

## Ejercicio 9. Guardar los ajustes del usuario

Imita `SharedPreferences`: una clase `Ajustes` que guarde pares clave-valor en un fichero `.properties`, con métodos para leer y escribir un booleano, un entero y un texto, y valores por defecto. Comprueba que los ajustes siguen ahí al crear otra instancia, como si se hubiera cerrado y abierto la app.

    import java.io.File
    import java.util.Properties

    class Ajustes(private val fichero: File) {
        private val props = Properties().apply {
            if (fichero.exists()) fichero.inputStream().use { load(it) }
        }

        fun getBoolean(clave: String, defecto: Boolean) = props.getProperty(clave)?.toBoolean() ?: defecto
        fun getInt(clave: String, defecto: Int) = props.getProperty(clave)?.toIntOrNull() ?: defecto
        fun getString(clave: String, defecto: String): String = props.getProperty(clave) ?: defecto

        fun editar(cambios: MutableMap<String, Any>.() -> Unit) {
            mutableMapOf<String, Any>().apply(cambios).forEach { (k, v) -> props.setProperty(k, v.toString()) }
            fichero.outputStream().use { props.store(it, null) }
        }
    }

    fun main() {
        val f = File.createTempFile("ajustes", ".properties")
        f.delete()                                    // empezamos sin ajustes guardados

        val primera = Ajustes(f)
        println("Al instalar: tema oscuro = ${primera.getBoolean("tema_oscuro", false)}, " +
                "tamaño = ${primera.getInt("tamano_letra", 16)}")
        primera.editar {
            put("tema_oscuro", true)
            put("tamano_letra", 18)
            put("idioma", "es")
        }

        val trasReiniciar = Ajustes(f)               // otra instancia, como al volver a abrir la app
        println("Al volver: tema oscuro = ${trasReiniciar.getBoolean("tema_oscuro", false)}, " +
                "tamaño = ${trasReiniciar.getInt("tamano_letra", 16)}, idioma = ${trasReiniciar.getString("idioma", "?")}")
    }

**Resultado:**

    Al instalar: tema oscuro = false, tamaño = 16
    Al volver: tema oscuro = true, tamaño = 18, idioma = es

## Ejercicio 10. La pila de navegación y el botón Atrás

Una app tiene las pantallas Inicio, Lista, Detalle y Ajustes. Programa la pila de navegación: `navegar` añade una pantalla, `atras` vuelve a la anterior (y desde Inicio cierra la app), e `irA(pantalla, limpiarHasta)` vuelve a una pantalla que ya estaba en la pila quitando las que tiene encima, como `popUpTo` en Navigation.

    import java.util.ArrayDeque

    class Navegador(inicio: String) {
        private val pila = ArrayDeque<String>().apply { push(inicio) }
        val actual: String get() = pila.peek()

        fun navegar(destino: String) { pila.push(destino) }

        /** Devuelve false si no quedan pantallas: la app se cierra. */
        fun atras(): Boolean {
            if (pila.size == 1) return false
            pila.pop()
            return true
        }

        fun irA(destino: String) {
            if (destino !in pila) { navegar(destino); return }
            while (actual != destino) pila.pop()       // popUpTo: quita las de encima
        }

        override fun toString() = pila.reversed().joinToString(" > ")
    }

    fun main() {
        val nav = Navegador("Inicio")
        nav.navegar("Lista"); nav.navegar("Detalle"); nav.navegar("Ajustes")
        println(nav)
        nav.atras();  println("Atrás:       $nav")
        nav.navegar("Ajustes")
        nav.irA("Lista"); println("Ir a Lista:  $nav")
        nav.atras();  println("Atrás:       $nav")
        println(if (nav.atras()) nav else "Atrás en ${nav.actual}: se cierra la app")
    }

**Resultado:**

    Inicio > Lista > Detalle > Ajustes
    Atrás:       Inicio > Lista > Detalle
    Ir a Lista:  Inicio > Lista
    Atrás:       Inicio
    Atrás en Inicio: se cierra la app
