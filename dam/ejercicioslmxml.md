> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejercicioslmxml.php](https://dam.easycode.es/ejercicioslmxml.php)

# Ejercicios de XML, DTD, XSD, XPath y XSLT

Doce ejercicios originales sobre un mismo documento: el catálogo de una pequeña biblioteca. Todas las soluciones se han comprobado con `xmllint` (libxml2) y con un procesador XSLT 1.0, y los resultados que ves son los reales. Intenta cada ejercicio antes de mirar la solución.

Para practicar en tu equipo, instala `xmllint` (en Linux viene en el paquete `libxml2-utils`) o usa un editor como Visual Studio Code con una extensión de XML.

## Ejercicio 1. Encontrar los errores de buena formación

Este documento no es XML bien formado. Encuentra todos los errores y corrígelos.

    <?xml version="1.0" encoding="UTF-8"?>
    <agenda>
      <contacto id=1>
        <nombre>Ana</Nombre>
        <telefono>600123123
      </contacto>
      <contacto id="2">
        <nombre>Luis & Eva</nombre>
      </contacto>
    </agenda>
    <nota>Fin</nota>

El analizador se detiene en el primer error:

    roto.xml:3: parser error : AttValue: " or ' expected
      <contacto id=1>
                   ^

**Solución.** Hay cinco errores:

1.  El valor del atributo `id=1` no va entre comillas.
2.  La etiqueta `<nombre>` se cierra como `</Nombre>`: XML distingue mayúsculas de minúsculas.
3.  `<telefono>` no se cierra.
4.  El carácter `&` debe escribirse como la entidad `&amp;`.
5.  Hay dos elementos raíz (`agenda` y `nota`). Un documento solo puede tener uno, así que `nota` pasa dentro de `agenda`.

<!-- -->

    <?xml version="1.0" encoding="UTF-8"?>
    <agenda>
      <contacto id="1">
        <nombre>Ana</nombre>
        <telefono>600123123</telefono>
      </contacto>
      <contacto id="2">
        <nombre>Luis &amp; Eva</nombre>
      </contacto>
      <nota>Fin</nota>
    </agenda>

## Ejercicio 2. Diseñar el documento XML

Crea un documento XML para el catálogo de una biblioteca. De cada libro se guarda un identificador, el género (novela, informática o poesía), si está prestado, el título, uno o varios autores, el año, el número de páginas y el precio en euros.

**Solución.** Los datos que identifican o clasifican el libro (`id`, `genero`, `prestado`) van como atributos; el contenido, como elementos. Los autores son elementos repetidos porque un libro puede tener varios, algo que un atributo no permite.

    <?xml version="1.0" encoding="UTF-8"?>
    <biblioteca nombre="Biblioteca del instituto">
      <libro id="L1" genero="novela" prestado="no">
        <titulo>El faro del norte</titulo>
        <autor>Sara Llorente</autor>
        <anio>2008</anio>
        <paginas>352</paginas>
        <precio moneda="EUR">10.95</precio>
      </libro>
      <libro id="L2" genero="informatica" prestado="si">
        <titulo>Aprende Python</titulo>
        <autor>Marta Gil</autor>
        <autor>Iván Soto</autor>
        <anio>2022</anio>
        <paginas>320</paginas>
        <precio moneda="EUR">29.90</precio>
      </libro>
      <libro id="L3" genero="informatica" prestado="no">
        <titulo>Bases de datos desde cero</titulo>
        <autor>Lucía Prado</autor>
        <anio>2019</anio>
        <paginas>410</paginas>
        <precio moneda="EUR">34.50</precio>
      </libro>
      <libro id="L4" genero="poesia" prestado="si">
        <titulo>Versos de mar</titulo>
        <autor>Elena Ríos</autor>
        <anio>2015</anio>
        <paginas>96</paginas>
        <precio moneda="EUR">12.00</precio>
      </libro>
    </biblioteca>

Este es el documento que usan el resto de ejercicios.

## Ejercicio 3. Validar con una DTD

Escribe una DTD externa para el documento anterior: debe haber al menos un libro, cada libro tiene uno o más autores, el género solo puede tomar los tres valores indicados, `prestado` vale «no» si no se indica y el identificador no se puede repetir.

**Solución** (`biblioteca.dtd`):

    <!ELEMENT biblioteca (libro+)>
    <!ATTLIST biblioteca nombre CDATA #REQUIRED>
    <!ELEMENT libro (titulo, autor+, anio, paginas, precio)>
    <!ATTLIST libro
      id       ID                               #REQUIRED
      genero   (novela | informatica | poesia)  #REQUIRED
      prestado (si | no)                        "no">
    <!ELEMENT titulo  (#PCDATA)>
    <!ELEMENT autor   (#PCDATA)>
    <!ELEMENT anio    (#PCDATA)>
    <!ELEMENT paginas (#PCDATA)>
    <!ELEMENT precio  (#PCDATA)>
    <!ATTLIST precio moneda CDATA #FIXED "EUR">

Para vincularla, añade debajo de la declaración XML la línea `<!DOCTYPE biblioteca SYSTEM "biblioteca.dtd">`. Para validar sin tocar el documento:

    $ xmllint --noout --dtdvalid biblioteca.dtd biblioteca.xml
    (sin errores)

Si cambiamos el género del último libro a «teatro», la validación falla:

    malo.xml:25: element libro: validity error : Value "teatro" for attribute genero of libro is not among the enumerated set
    Document malo.xml does not validate against biblioteca.dtd

## Ejercicio 4. Validar con un esquema XSD

Escribe un esquema XSD más estricto que la DTD: el año debe ser un año válido posterior a 1450, las páginas un entero positivo, el precio un número decimal y el identificador una «L» seguida de números.

**Solución** (`biblioteca.xsd`):

    <?xml version="1.0" encoding="UTF-8"?>
    <xs:schema xmlns:xs="http://www.w3.org/2001/XMLSchema">

      <!-- Tipos propios reutilizables -->
      <xs:simpleType name="tipoGenero">
        <xs:restriction base="xs:string">
          <xs:enumeration value="novela"/>
          <xs:enumeration value="informatica"/>
          <xs:enumeration value="poesia"/>
        </xs:restriction>
      </xs:simpleType>

      <xs:simpleType name="tipoId">
        <xs:restriction base="xs:ID">
          <xs:pattern value="L[0-9]+"/>
        </xs:restriction>
      </xs:simpleType>

      <xs:complexType name="tipoPrecio">
        <xs:simpleContent>
          <xs:extension base="xs:decimal">
            <xs:attribute name="moneda" type="xs:string" fixed="EUR"/>
          </xs:extension>
        </xs:simpleContent>
      </xs:complexType>

      <xs:element name="biblioteca">
        <xs:complexType>
          <xs:sequence>
            <xs:element name="libro" maxOccurs="unbounded">
              <xs:complexType>
                <xs:sequence>
                  <xs:element name="titulo" type="xs:string"/>
                  <xs:element name="autor" type="xs:string" maxOccurs="unbounded"/>
                  <xs:element name="anio">
                    <xs:simpleType>
                      <xs:restriction base="xs:gYear">
                        <xs:minInclusive value="1450"/>
                      </xs:restriction>
                    </xs:simpleType>
                  </xs:element>
                  <xs:element name="paginas" type="xs:positiveInteger"/>
                  <xs:element name="precio" type="tipoPrecio"/>
                </xs:sequence>
                <xs:attribute name="id" type="tipoId" use="required"/>
                <xs:attribute name="genero" type="tipoGenero" use="required"/>
                <xs:attribute name="prestado" default="no">
                  <xs:simpleType>
                    <xs:restriction base="xs:string">
                      <xs:enumeration value="si"/>
                      <xs:enumeration value="no"/>
                    </xs:restriction>
                  </xs:simpleType>
                </xs:attribute>
              </xs:complexType>
            </xs:element>
          </xs:sequence>
          <xs:attribute name="nombre" type="xs:string" use="required"/>
        </xs:complexType>
      </xs:element>
    </xs:schema>

    $ xmllint --noout --schema biblioteca.xsd biblioteca.xml
    biblioteca.xml validates

Con `<paginas>-5</paginas>` en el último libro:

    malo2.xml:29: element paginas: Schemas validity error : Element 'paginas': '-5' is not a valid value of the atomic type 'xs:positiveInteger'.
    malo2.xml fails to validate

La DTD solo comprueba la estructura y no distingue tipos: para ella `-5` o `abc` son páginas válidas. El XSD sí comprueba tipos de datos y restricciones.

## Ejercicio 5. XPath: seleccionar nodos

a\) Obtén el título de todos los libros.

    /biblioteca/libro/titulo/text()

**Resultado:**

    El faro del norte
    Aprende Python
    Bases de datos desde cero
    Versos de mar

b\) Obtén el título de los libros de informática.

    //libro[@genero="informatica"]/titulo/text()

**Resultado:**

    Aprende Python
    Bases de datos desde cero

## Ejercicio 6. XPath: condiciones

a\) Títulos de los libros que cuestan más de 20 €.

    //libro[precio > 20]/titulo/text()

**Resultado:**

    Aprende Python
    Bases de datos desde cero

b\) Títulos de los libros con más de un autor.

    //libro[count(autor) > 1]/titulo/text()

**Resultado:**

    Aprende Python

c\) Títulos anteriores a 2010 que no están prestados.

    //libro[anio < 2010 and @prestado="no"]/titulo/text()

**Resultado:**

    El faro del norte

## Ejercicio 7. XPath: funciones

a\) ¿Cuántos libros están disponibles?

    count(//libro[@prestado="no"])

**Resultado:**

    2

b\) ¿Cuánto suman todos los precios?

    sum(//libro/precio)

**Resultado:**

    87.35

c\) Precio medio, redondeado a dos decimales. XPath 1.0 solo tiene `round()` para enteros, así que se multiplica y se divide entre 100.

    round(sum(//precio) div count(//libro) * 100) div 100

**Resultado:**

    21.84

d\) Títulos que contienen la palabra «datos».

    //titulo[contains(., "datos")]/text()

**Resultado:**

    Bases de datos desde cero

## Ejercicio 8. XPath: navegar por el árbol

a\) Título del libro escrito por Lucía Prado. Se busca el autor y se sube al padre con `..`.

    //autor[text()="Lucía Prado"]/../titulo/text()

**Resultado:**

    Bases de datos desde cero

b\) Título del último libro del catálogo.

    //libro[last()]/titulo/text()

**Resultado:**

    Versos de mar

c\) Título del libro con más páginas. XPath 1.0 no tiene `max()`: se busca el libro que no tiene ningún otro con más páginas.

    //libro[not(paginas < //libro/paginas)]/titulo/text()

**Resultado:**

    Bases de datos desde cero

## Ejercicio 9. XSLT: tabla HTML

Escribe una hoja XSLT que convierta el catálogo en una página HTML con una tabla de título, autores (separados por comas), año y precio.

    <?xml version="1.0" encoding="UTF-8"?>
    <xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
      <xsl:output method="html" encoding="UTF-8" indent="yes"/>

      <!-- Plantilla de la raíz: genera la página y la tabla -->
      <xsl:template match="/biblioteca">
        <html>
          <head><title><xsl:value-of select="@nombre"/></title></head>
          <body>
            <h1><xsl:value-of select="@nombre"/></h1>
            <table border="1">
              <tr><th>Título</th><th>Autores</th><th>Año</th><th>Precio</th></tr>
              <xsl:apply-templates select="libro"/>
            </table>
          </body>
        </html>
      </xsl:template>

      <!-- Una fila por libro -->
      <xsl:template match="libro">
        <tr>
          <td><xsl:value-of select="titulo"/></td>
          <td>
            <xsl:for-each select="autor">
              <xsl:value-of select="."/>
              <xsl:if test="position() != last()">, </xsl:if>
            </xsl:for-each>
          </td>
          <td><xsl:value-of select="anio"/></td>
          <td><xsl:value-of select="precio"/> €</td>
        </tr>
      </xsl:template>
    </xsl:stylesheet>

**Resultado:**

    <html>
    <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Biblioteca del instituto</title>
    </head>
    <body>
    <h1>Biblioteca del instituto</h1>
    <table border="1">
    <tr>
    <th>Título</th>
    <th>Autores</th>
    <th>Año</th>
    <th>Precio</th>
    </tr>
    <tr>
    <td>El faro del norte</td>
    <td>Sara Llorente</td>
    <td>2008</td>
    <td>10.95 €</td>
    </tr>
    <tr>
    <td>Aprende Python</td>
    <td>Marta Gil, Iván Soto</td>
    <td>2022</td>
    <td>29.90 €</td>
    </tr>
    <tr>
    <td>Bases de datos desde cero</td>
    <td>Lucía Prado</td>
    <td>2019</td>
    <td>34.50 €</td>
    </tr>
    <tr>
    <td>Versos de mar</td>
    <td>Elena Ríos</td>
    <td>2015</td>
    <td>12.00 €</td>
    </tr>
    </table>
    </body>
    </html>

Para que el navegador aplique la transformación al abrir el XML, añade al documento `<?xml-stylesheet type="text/xsl" href="tabla.xsl"?>`.

## Ejercicio 10. XSLT: ordenar y decidir

Genera una lista de libros ordenada por precio de menor a mayor que indique si cada uno está prestado o disponible, marque los que cuestan más de 30 € y muestre al final el total de libros.

    <?xml version="1.0" encoding="UTF-8"?>
    <xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
      <xsl:output method="html" encoding="UTF-8" indent="yes"/>

      <xsl:template match="/biblioteca">
        <h2>Libros ordenados por precio</h2>
        <ul>
          <!-- sort ordena los libros antes de recorrerlos -->
          <xsl:for-each select="libro">
            <xsl:sort select="precio" data-type="number" order="ascending"/>
            <li>
              <xsl:value-of select="titulo"/> (<xsl:value-of select="precio"/> €):
              <xsl:choose>
                <xsl:when test="@prestado = 'si'">prestado</xsl:when>
                <xsl:otherwise>disponible</xsl:otherwise>
              </xsl:choose>
              <xsl:if test="precio &gt; 30"> · precio alto</xsl:if>
            </li>
          </xsl:for-each>
        </ul>
        <p>Total de libros: <xsl:value-of select="count(libro)"/></p>
      </xsl:template>
    </xsl:stylesheet>

**Resultado:**

    <h2>Libros ordenados por precio</h2><ul>
    <li>El faro del norte (10.95 €):
              disponible</li>
    <li>Versos de mar (12.00 €):
              prestado</li>
    <li>Aprende Python (29.90 €):
              prestado</li>
    <li>Bases de datos desde cero (34.50 €):
              disponible · precio alto</li>
    </ul><p>Total de libros: 4</p>

Sin `data-type="number"`, `xsl:sort` ordenaría como texto y «100» quedaría antes que «20».

## Ejercicio 11. De XML a JSON

Escribe en JSON el libro L2 y explica qué cambia respecto al XML.

    {
      "id": "L2",
      "genero": "informatica",
      "prestado": true,
      "titulo": "Aprende Python",
      "autores": [
        "Marta Gil",
        "Iván Soto"
      ],
      "anio": 2022,
      "paginas": 320,
      "precio": {
        "cantidad": 29.9,
        "moneda": "EUR"
      }
    }

- JSON no distingue atributos de elementos: todo son propiedades.
- Los autores repetidos pasan a ser un array.
- Los números y los valores lógicos tienen tipo propio: `2022` sin comillas y `true` en vez del texto «si».
- El precio, que en XML tenía un atributo, pasa a ser un objeto con dos propiedades.

## Ejercicio 12. XSLT que genera JSON

Usa XSLT para obtener, en formato JSON, el identificador, el título y las páginas de los libros de informática.

    <?xml version="1.0" encoding="UTF-8"?>
    <xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
      <xsl:output method="text" encoding="UTF-8"/>
      <xsl:template match="/biblioteca">
        <xsl:text>[&#10;</xsl:text>
        <xsl:for-each select="libro[@genero='informatica']">
          <xsl:text>  {"id": "</xsl:text><xsl:value-of select="@id"/>
          <xsl:text>", "titulo": "</xsl:text><xsl:value-of select="titulo"/>
          <xsl:text>", "paginas": </xsl:text><xsl:value-of select="paginas"/>
          <xsl:text>}</xsl:text>
          <xsl:if test="position() != last()">,</xsl:if>
          <xsl:text>&#10;</xsl:text>
        </xsl:for-each>
        <xsl:text>]&#10;</xsl:text>
      </xsl:template>
    </xsl:stylesheet>

**Resultado** (es JSON válido):

    [
      {"id": "L2", "titulo": "Aprende Python", "paginas": 320},
      {"id": "L3", "titulo": "Bases de datos desde cero", "paginas": 410}
    ]

Con `method="text"` la salida no lleva etiquetas, y `xsl:text` controla exactamente los espacios y saltos de línea (`&#10;`).

## Para ampliar

- [XML: documentos bien formados, DTD y esquemas XSD](apunteslmxml.php)
- [XPath y XSLT](apunteslmxpath.php)
- [JSON y formatos de datos](apunteslmjson.php)
