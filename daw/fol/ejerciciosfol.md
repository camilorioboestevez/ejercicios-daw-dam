> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosfol.php](https://daw.easycode.es/ejerciciosfol.php)

# Ejercicios de FOL resueltos 2026: nómina, despido, finiquito y paro

Once ejercicios originales de Formación y Orientación Laboral con casos de personas que trabajan en informática, resueltos paso a paso. Usan las cifras de 2026: salario mínimo de 1.221 € al mes en 14 pagas (Real Decreto 126/2026) y tipos de cotización de la Orden PJC/297/2026 (trabajador: 4,70 % contingencias comunes, 1,55 % desempleo en contrato indefinido, 0,10 % formación y 0,15 % MEI). La retención de IRPF y el tipo de accidentes de trabajo dependen de cada caso y se dan como supuestos. Todos los cálculos se han comprobado con un programa.

Las cifras cambian cada año, y el convenio colectivo puede mejorar lo que dice la ley: compruébalo siempre en las fuentes oficiales que enlazan los apuntes de [jornada, salario y nómina](apuntesfolnomina.php), [Seguridad Social](apuntesfolseguridadsocial.php) y [extinción del contrato](apuntesfolextincion.php).

## Ejercicio 1. ¿Es legal este horario?

Un programador junior tiene este horario semanal (las pausas son para comer y no cuentan como trabajo). Comprueba la jornada semanal, la jornada diaria máxima y el descanso entre la salida del miércoles y la entrada del jueves.

| Día       |     Horario |  Pausa | Trabajo efectivo |
|-----------|------------:|-------:|-----------------:|
| Lunes     | 08:00–17:30 | 60 min |            8,5 h |
| Martes    | 08:00–14:00 |  0 min |            6,0 h |
| Miércoles | 08:00–18:30 | 60 min |            9,5 h |
| Jueves    | 08:00–16:00 | 30 min |            7,5 h |
| Viernes   | 08:00–14:00 |  0 min |            6,0 h |

**Jornada semanal:** 37,5 horas, dentro del máximo legal de 40 horas semanales de promedio en cómputo anual.

**Jornada diaria:** el miércoles trabaja 9,5 horas efectivas, más de las 9 diarias que permite el Estatuto salvo que el convenio o un acuerdo de empresa lo amplíen.

**Descanso entre jornadas:** del miércoles a las 18:30 al jueves a las 8:00 hay 13,5 horas, más de las 12 obligatorias.

Conclusión: el horario no es correcto tal como está. Habría que repartir mejor las horas del miércoles o comprobar si el convenio permite jornadas más largas.

## Ejercicio 2. Vacaciones de un contrato que empieza a mitad de año

Una técnica de sistemas empieza a trabajar el 15 de abril de 2026 y su contrato sigue el año siguiente. Su convenio da los 30 días naturales de vacaciones del Estatuto. ¿Cuántos días de vacaciones le corresponden en 2026?

Las vacaciones se generan en proporción al tiempo trabajado en el año. Del 15 de abril al 31 de diciembre hay **261 días**.

30 días × 261 / 365 = 21,45 días. Lo habitual es redondear a favor de la trabajadora: **22 días naturales**.

Recuerda que las vacaciones no pueden cambiarse por dinero mientras el contrato sigue vivo; solo se pagan si el contrato termina sin haberlas disfrutado (ejercicio 10).

## Ejercicio 3. Salario anual, pagas extra y salario mínimo

Una empresa ofrece a un desarrollador 19.600 € brutos al año repartidos en 14 pagas. Calcula cuánto cobraría en una mensualidad ordinaria, cuánto si las pagas extra se prorratean en 12 meses y comprueba que respeta el salario mínimo de 2026 (1.221 € al mes en 14 pagas).

En 14 pagas: 19.600 / 14 = **1.400,00 €** brutos cada mes, y dos meses al año (normalmente junio y diciembre) cobra el doble.

Prorrateado en 12: 19.600 / 12 = **1.633,33 €** brutos al mes. El total anual es el mismo; solo cambia el reparto.

El salario mínimo anual en 2026 es 1.221 € × 14 = 17.094 € para jornada completa. La oferta lo supera en 2.506 €, así que es legal. Con media jornada, el mínimo se reduce a la mitad.

## Ejercicio 4. Una nómina completa paso a paso

Un técnico con contrato indefinido a jornada completa cobra en marzo: salario base 1.150,00 €, plus de convenio 120,00 €, plus de idiomas 80,00 € y 52,00 € de dietas por un viaje (exentas de cotizar por estar dentro de los límites legales). Tiene dos pagas extra al año de salario base más plus de convenio, que cobra en junio y diciembre. La retención de IRPF que le aplica la empresa es del 9 % (supuesto: depende de su situación personal). Calcula la base de cotización, las deducciones y el líquido a percibir.

**1. Total devengado** (lo que cobra este mes en bruto): 1.150,00 + 120,00 + 80,00 + 52,00 = **1.402,00 €**.

**2. Base de cotización por contingencias comunes:** salario de este mes sin las dietas exentas, más la parte proporcional de las pagas extra, que cotizan todos los meses aunque se cobren dos veces al año.

Prorrata de pagas = (1.270,00 × 2) / 12 = 211,67 €. Base = 1.350,00 + 211,67 = **1.561,67 €**.

| Deducción                      |      Importe |
|--------------------------------|-------------:|
| Contingencias comunes (4,70 %) |      73,40 € |
| Desempleo (1,55 %)             |      24,21 € |
| Formación profesional (0,10 %) |       1,56 € |
| MEI (0,15 %)                   |       2,34 € |
| Total Seguridad Social         | **101,51 €** |
| IRPF (9 % sobre 1.350,00 €)    |     121,50 € |
| **Total a deducir**            | **223,01 €** |

**3. Líquido a percibir** = 1.402,00 − 223,01 = **1.178,99 €**.

Las dietas exentas se cobran pero no cotizan ni tributan, por eso no están en la base ni en el cálculo del IRPF.

## Ejercicio 5. Cuánto le cuesta a la empresa ese trabajador

Con la base de cotización del ejercicio anterior (1.561,67 €), calcula lo que paga la empresa a la Seguridad Social ese mes y el coste total del trabajador. El tipo de accidentes de trabajo depende de la actividad; usa un 1,50 % como supuesto.

| Cotización a cargo de la empresa        |      Importe |
|-----------------------------------------|-------------:|
| Contingencias comunes (23,60 %)         |     368,55 € |
| Desempleo, contrato indefinido (5,50 %) |      85,89 € |
| FOGASA (0,20 %)                         |       3,12 € |
| Formación profesional (0,60 %)          |       9,37 € |
| MEI (0,75 %)                            |      11,71 € |
| Accidentes de trabajo (supuesto 1,50 %) |      23,43 € |
| **Total empresa**                       | **502,07 €** |

Coste mensual del trabajador = salario de este mes (1.402,00 €) + parte proporcional de pagas extra que se van acumulando (211,67 €) + Seguridad Social a cargo de la empresa (502,07 €) = **2.115,74 €**.

La empresa paga a la Seguridad Social un 32 % de la base, mucho más que el trabajador (6,5 %). Sin contar las dietas, que solo compensan gastos del viaje, un salario de 1.561,67 € al mes con pagas prorrateadas le cuesta a la empresa 2.063,74 €.

## Ejercicio 6. Horas extraordinarias

Por una entrega urgente, una desarrolladora hace 6 horas extra este mes. Su convenio las paga con un recargo del 25 % sobre la hora ordinaria (11,20 €). Calcula lo que cobra por ellas y lo que cotiza por ellas, y di si puede hacerlas teniendo en cuenta que este año ya lleva 74, ninguna compensada con descanso.

Precio de la hora extra = 11,20 × 1,25 = 14,00 €. Por 6 horas: **84,00 €** brutos.

Las horas extra (que no son por fuerza mayor) cotizan aparte: la trabajadora paga un 4,70 % = **3,95 €**; la empresa, un 23,60 %. No entran en la base de contingencias comunes del mes, pero cuentan para la de desempleo y accidentes.

Límite: el Estatuto permite como máximo **80 horas extra al año**, sin contar las compensadas con descanso en los cuatro meses siguientes. Con 74 + 6 = 80 llegaría justo al límite: a partir de ahí, las que haga habrá que compensarlas con descanso. Además, salvo que el contrato o el convenio lo prevean, hacerlas es voluntario.

## Ejercicio 7. Una baja por enfermedad común

Un administrador de sistemas cogió una gripe complicada y estuvo de baja 26 días. Su base de cotización por contingencias comunes del mes anterior fue de 1.650 € y su convenio no mejora la prestación. Calcula cuánto cobra por la baja y quién lo paga.

Base reguladora diaria = base del mes anterior / 30 = 1.650 / 30 = 55,00 €.

| Días    | Porcentaje | Quién paga                                   |  Importe |
|---------|------------|----------------------------------------------|---------:|
| 1 a 3   | 0 %        | Nadie (salvo mejora del convenio)            |   0,00 € |
| 4 a 15  | 60 %       | La empresa                                   | 396,00 € |
| 16 a 20 | 60 %       | La Seguridad Social (la empresa lo adelanta) | 165,00 € |
| 21 a 26 | 75 %       | La Seguridad Social (la empresa lo adelanta) | 247,50 € |

Total de la prestación: **808,50 €**. Si la baja fuera por accidente de trabajo, cobraría el 75 % desde el día siguiente a la baja. Muchos convenios completan hasta el 100 %: hay que mirarlo siempre.

## Ejercicio 8. ¿Cuánto dura y cuánto es el paro?

Una programadora pierde su empleo después de haber cotizado 1.300 días por desempleo en los últimos seis años, sin haber cobrado antes el paro con esas cotizaciones. Su base de cotización media de los últimos 180 días es de 1.800 € al mes. ¿Durante cuánto tiempo puede cobrar la prestación y qué porcentaje de su base cobrará en cada tramo?

La duración depende de lo cotizado en los últimos 6 años: con 1.300 días (tramo de 1.260 a 1.439) le corresponden **420 días** de prestación, es decir, 14 meses.

Base reguladora diaria = 1.800 / 30 = 60,00 €. La cuantía es un porcentaje de esa base:

| Días de prestación | Porcentaje | Importe diario | Al mes (30 días) |
|--------------------|------------|---------------:|-----------------:|
| 1 a 180            | 70 %       |        42,00 € |       1.260,00 € |
| 181 a 360          | 60 %       |        36,00 € |       1.080,00 € |
| 361 a 420          | 50 %       |        30,00 € |         900,00 € |

Estas cantidades están sujetas a un mínimo y un máximo que dependen del IPREM y de los hijos a cargo, y a ellas se les descuenta su parte de cotización. Antes de pedirla, haz la simulación en la web del SEPE.

## Ejercicio 9. Despido improcedente y despido objetivo

Una analista con contrato indefinido desde el 2 de septiembre de 2019 es despedida el 15 de diciembre de 2026. Su salario bruto anual, incluidas las pagas extra, es de 25.200 €. Calcula la indemnización si el despido es objetivo y procedente y si un juez lo declara improcedente.

Salario diario = 25.200 / 365 = 69,04 €.

Antigüedad: del 2/9/2019 al 15/12/2026 son 7 años y 4 meses. Se prorratea por meses y la fracción de mes cuenta como mes completo: **88 meses** (7,3333 años).

| Tipo                | Días por año | Cálculo            | Indemnización | Tope             |
|---------------------|--------------|--------------------|--------------:|------------------|
| Objetivo procedente | 20           | 69,04 × 20 × 88/12 |   10.126,03 € | 12 mensualidades |
| Improcedente        | 33           | 69,04 × 33 × 88/12 |   16.707,95 € | 24 mensualidades |

Ninguna llega a su tope (25.200 € y 50.400 €). En el despido objetivo, además, la empresa debe preavisar con 15 días o pagarlos. Si es improcedente, la empresa elige entre readmitir a la trabajadora o pagar la indemnización; si es nulo, la readmisión es obligatoria. Para contratos anteriores a febrero de 2012, la parte de antigüedad hasta esa fecha se calcula a 45 días por año.

## Ejercicio 10. El finiquito de un contrato temporal

Un técnico con contrato por circunstancias de la producción desde el 1 de julio de 2026 termina el 15 de diciembre de 2026, fecha prevista. Cobra 21.000 € brutos al año en 14 pagas; la paga de diciembre se genera de julio a diciembre. Ha disfrutado 5 días de vacaciones. Calcula su finiquito bruto.

Salario mensual = 21.000 / 14 = 1.500,00 €; salario diario (mes de 30 días) = 50,00 €.

Vacaciones generadas del 1/7 al 15/12 (168 días): 30 × 168 / 365 = 13,81 días; menos los 5 disfrutados quedan 8,81.

| Concepto                                                     |        Importe |
|--------------------------------------------------------------|---------------:|
| Salario de diciembre (15 días)                               |       750,00 € |
| Vacaciones no disfrutadas (8,81 días)                        |       440,41 € |
| Paga extra de diciembre proporcional (168 de 184 días)       |     1.369,57 € |
| Indemnización por fin de contrato temporal (12 días por año) |       317,78 € |
| **Total bruto**                                              | **2.877,75 €** |

La indemnización de fin de contrato se calcula sobre el salario diario anual (salario anual / 365) por el tiempo trabajado. A los conceptos salariales se les aplican después las cotizaciones y el IRPF; la indemnización, dentro de los límites legales, no cotiza ni tributa. Al firmar, puedes añadir «no conforme» si no estás de acuerdo con alguna cantidad.

## Ejercicio 11. Evaluar los riesgos de un puesto de desarrollo

Con el método general de evaluación del INSST, que combina la probabilidad (baja, media, alta) con la gravedad de las consecuencias (ligeramente dañino, dañino, extremadamente dañino), estima el nivel de estos riesgos de una oficina de desarrollo y propón medidas, empezando por los más graves.

|       | Ligeramente dañino |     Dañino | Extremadamente dañino |
|-------|-------------------:|-----------:|----------------------:|
| Baja  |            Trivial |  Tolerable |              Moderado |
| Media |          Tolerable |   Moderado |            Importante |
| Alta  |           Moderado | Importante |           Intolerable |

| Riesgo                                         | Probabilidad |         Consecuencias |          Nivel |                                                                                       Medidas |
|------------------------------------------------|-------------:|----------------------:|---------------:|----------------------------------------------------------------------------------------------:|
| Dolor de espalda por silla sin regulación      |         Alta |                Dañino | **Importante** |                               Silla regulable, reposapiés si hace falta, formación en postura |
| Fatiga visual por 8 h ante la pantalla         |         Alta |    Ligeramente dañino |   **Moderado** | Pausas o cambios de tarea, pantalla a la distancia y altura correctas, revisión oftalmológica |
| Caída al tropezar con cables en el suelo       |        Media |                Dañino |   **Moderado** |                                                    Canaletas o pasacables, orden en el puesto |
| Contacto eléctrico en un armario de servidores |         Baja | Extremadamente dañino |   **Moderado** |       Solo personal formado, procedimiento de trabajo sin tensión, revisión de la instalación |

Los niveles importantes exigen actuar enseguida y no empezar o seguir el trabajo hasta reducir el riesgo; los moderados, planificar medidas con plazo. Las medidas colectivas (una buena silla, canaletas) van antes que las individuales, y la evaluación se repite cuando cambia el puesto.
