> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciosdi.php](https://dam.easycode.es/ejerciciosdi.php)

# Ejercicios de Java Swing resueltos: ventanas, eventos y tablas

Diez ejercicios originales de Desarrollo de interfaces con Swing, de menor a mayor dificultad. Cada solución es un programa completo (`Main.java`) que solo necesita el JDK, y la imagen es una captura real de la ventana después de usarla. Fíjate también en los detalles de usabilidad: etiquetas asociadas a sus campos, atajos de teclado, botones desactivados cuando no tienen sentido y mensajes de error claros.

La teoría está en los apuntes de [Swing](apuntesdiswing.php) y de [usabilidad y accesibilidad](apuntesdiusabilidad.php). Si en tu centro usáis JavaFX, los mismos ejercicios sirven de práctica: los [apuntes de JavaFX](apuntesditema1.php) explican los equivalentes.

## Ejercicio 1. Contador con tres botones

Crea una ventana con un número grande en el centro y tres botones debajo: «+1», «−1» y «Reiniciar». El número no puede bajar de cero: cuando vale 0, el botón «−1» debe estar desactivado.

    import javax.swing.*;
    import java.awt.*;

    public class Main {
        private int valor = 0;
        private final JLabel numero = new JLabel("0", SwingConstants.CENTER);
        private final JButton menos = new JButton("−1");

        private void actualizar() {
            numero.setText(String.valueOf(valor));
            menos.setEnabled(valor > 0);
        }

        private void crear() {
            JFrame f = new JFrame("Contador");
            numero.setFont(numero.getFont().deriveFont(Font.BOLD, 56f));

            JButton mas = new JButton("+1");
            JButton reiniciar = new JButton("Reiniciar");
            mas.addActionListener(e -> { valor++; actualizar(); });
            menos.addActionListener(e -> { valor--; actualizar(); });
            reiniciar.addActionListener(e -> { valor = 0; actualizar(); });

            JPanel botones = new JPanel(new FlowLayout(FlowLayout.CENTER, 8, 8));
            botones.add(menos);
            botones.add(mas);
            botones.add(reiniciar);

            f.add(numero, BorderLayout.CENTER);
            f.add(botones, BorderLayout.SOUTH);
            actualizar();
            f.setSize(320, 200);
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }

        public static void main(String[] args) {
            SwingUtilities.invokeLater(() -> new Main().crear());   // la interfaz, siempre en el hilo de eventos
        }
    }

**Resultado:**

![Ventana Contador mostrando el número 3 tras pulsar tres veces +1](imagenes/DI1.png)

## Ejercicio 2. Conversor de temperatura con validación

Un campo de texto, un desplegable con «°C a °F» y «°F a °C», un botón «Convertir» y una etiqueta para el resultado. Si el texto no es un número, la etiqueta muestra el error en rojo en lugar de lanzar una excepción. El botón debe activarse también con la tecla Intro.

    import javax.swing.*;
    import java.awt.*;

    public class Main {
        public static void main(String[] args) {
            SwingUtilities.invokeLater(Main::crear);
        }

        static void crear() {
            JFrame f = new JFrame("Conversor de temperatura");
            JTextField entrada = new JTextField(8);
            JComboBox<String> sentido = new JComboBox<>(new String[]{"°C a °F", "°F a °C"});
            JButton convertir = new JButton("Convertir");
            JLabel resultado = new JLabel(" ");

            convertir.addActionListener(e -> {
                try {
                    double v = Double.parseDouble(entrada.getText().trim().replace(',', '.'));
                    double r = sentido.getSelectedIndex() == 0 ? v * 9 / 5 + 32 : (v - 32) * 5 / 9;
                    resultado.setForeground(new Color(0, 110, 40));
                    resultado.setText(String.format("Resultado: %.1f %s", r, sentido.getSelectedIndex() == 0 ? "°F" : "°C"));
                } catch (NumberFormatException ex) {
                    resultado.setForeground(new Color(180, 0, 0));
                    resultado.setText("Escribe un número, por ejemplo 21,5");
                }
            });
            f.getRootPane().setDefaultButton(convertir);   // Intro pulsa «Convertir»

            JPanel fila = new JPanel(new FlowLayout(FlowLayout.LEFT));
            JLabel etiqueta = new JLabel("Temperatura:");
            etiqueta.setLabelFor(entrada);                 // los lectores de pantalla asocian etiqueta y campo
            fila.add(etiqueta);
            fila.add(entrada);
            fila.add(sentido);
            fila.add(convertir);

            resultado.setBorder(BorderFactory.createEmptyBorder(0, 10, 10, 10));
            f.add(fila, BorderLayout.CENTER);
            f.add(resultado, BorderLayout.SOUTH);
            f.pack();
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }
    }

**Resultado:**

![Conversor con 37 escrito y el resultado 98.6 °F en verde](imagenes/DI2.png)

## Ejercicio 3. Formulario de acceso con GridBagLayout

Diseña un formulario de acceso con usuario, contraseña (`JPasswordField`), casilla «Recordarme» y botones «Entrar» y «Cancelar», bien alineado con `GridBagLayout`. Al pulsar «Entrar» con algún campo vacío, muestra qué falta en un mensaje bajo el formulario y lleva el foco a ese campo.

    import javax.swing.*;
    import java.awt.*;

    public class Main {
        public static void main(String[] args) {
            SwingUtilities.invokeLater(Main::crear);
        }

        static void crear() {
            JFrame f = new JFrame("Acceso");
            JTextField usuario = new JTextField(16);
            JPasswordField clave = new JPasswordField(16);
            JCheckBox recordar = new JCheckBox("Recordarme");
            JButton entrar = new JButton("Entrar");
            JButton cancelar = new JButton("Cancelar");
            JLabel aviso = new JLabel(" ");
            aviso.setForeground(new Color(180, 0, 0));

            JPanel p = new JPanel(new GridBagLayout());
            p.setBorder(BorderFactory.createEmptyBorder(12, 12, 12, 12));
            GridBagConstraints c = new GridBagConstraints();
            c.insets = new Insets(4, 4, 4, 4);
            c.anchor = GridBagConstraints.LINE_END;

            JLabel lu = new JLabel("Usuario:");
            lu.setDisplayedMnemonic('U');                 // Alt+U lleva al campo
            lu.setLabelFor(usuario);
            JLabel lc = new JLabel("Contraseña:");
            lc.setDisplayedMnemonic('C');
            lc.setLabelFor(clave);

            c.gridx = 0; c.gridy = 0; p.add(lu, c);
            c.gridy = 1; p.add(lc, c);

            c.anchor = GridBagConstraints.LINE_START;
            c.fill = GridBagConstraints.HORIZONTAL;
            c.weightx = 1;
            c.gridx = 1; c.gridy = 0; p.add(usuario, c);
            c.gridy = 1; p.add(clave, c);
            c.gridy = 2; p.add(recordar, c);

            JPanel botones = new JPanel(new FlowLayout(FlowLayout.RIGHT, 6, 0));
            botones.add(cancelar);
            botones.add(entrar);
            c.gridx = 0; c.gridy = 3; c.gridwidth = 2; p.add(botones, c);
            c.gridy = 4; p.add(aviso, c);

            entrar.addActionListener(e -> {
                if (usuario.getText().isBlank()) {
                    aviso.setText("Falta el usuario.");
                    usuario.requestFocusInWindow();
                } else if (clave.getPassword().length == 0) {
                    aviso.setText("Falta la contraseña.");
                    clave.requestFocusInWindow();
                } else {
                    aviso.setForeground(new Color(0, 110, 40));
                    aviso.setText("Bienvenido, " + usuario.getText().trim() + ".");
                }
            });
            cancelar.addActionListener(e -> f.dispose());
            f.getRootPane().setDefaultButton(entrar);

            f.add(p);
            f.pack();
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }
    }

**Resultado:**

![Formulario de acceso con el usuario relleno y el aviso Falta la contraseña en rojo](imagenes/DI3.png)

## Ejercicio 4. Calculadora con GridLayout

Construye una calculadora de cuatro operaciones: una pantalla arriba (`BorderLayout.NORTH`) y un teclado de 4 × 4 botones con `GridLayout`. Todos los botones comparten un único `ActionListener` que decide qué hacer según el texto del botón. Dividir entre cero muestra «Error».

    import javax.swing.*;
    import java.awt.*;
    import java.awt.event.ActionEvent;

    public class Main {
        private final JTextField pantalla = new JTextField("0");
        private double acumulado = 0;
        private String operacion = "=";
        private boolean empezarNumero = true;

        private void pulsar(ActionEvent e) {
            String t = e.getActionCommand();
            if (t.matches("[0-9]") || t.equals(".")) {
                if (empezarNumero) { pantalla.setText(t.equals(".") ? "0." : t); empezarNumero = false; }
                else if (!(t.equals(".") && pantalla.getText().contains("."))) pantalla.setText(pantalla.getText() + t);
                return;
            }
            double x = Double.parseDouble(pantalla.getText().equals("Error") ? "0" : pantalla.getText());
            switch (operacion) {
                case "+" -> acumulado += x;
                case "−" -> acumulado -= x;
                case "×" -> acumulado *= x;
                case "÷" -> acumulado = x == 0 ? Double.NaN : acumulado / x;
                default -> acumulado = x;
            }
            pantalla.setText(Double.isNaN(acumulado) ? "Error" : formato(acumulado));
            if (Double.isNaN(acumulado)) acumulado = 0;
            operacion = t;
            empezarNumero = true;
        }

        private static String formato(double v) {
            return v == Math.rint(v) ? String.valueOf((long) v) : String.valueOf(v);
        }

        private void crear() {
            JFrame f = new JFrame("Calculadora");
            pantalla.setEditable(false);
            pantalla.setHorizontalAlignment(JTextField.RIGHT);
            pantalla.setFont(pantalla.getFont().deriveFont(Font.BOLD, 28f));

            JPanel teclado = new JPanel(new GridLayout(4, 4, 4, 4));
            for (String t : new String[]{"7", "8", "9", "÷", "4", "5", "6", "×", "1", "2", "3", "−", "0", ".", "=", "+"}) {
                JButton b = new JButton(t);
                b.setFont(b.getFont().deriveFont(18f));
                b.addActionListener(this::pulsar);   // un solo listener para todos
                teclado.add(b);
            }
            JPanel todo = new JPanel(new BorderLayout(0, 6));
            todo.setBorder(BorderFactory.createEmptyBorder(8, 8, 8, 8));
            todo.add(pantalla, BorderLayout.NORTH);
            todo.add(teclado, BorderLayout.CENTER);

            f.add(todo);
            f.setSize(280, 320);
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }

        public static void main(String[] args) {
            SwingUtilities.invokeLater(() -> new Main().crear());
        }
    }

**Resultado:**

![Calculadora mostrando 42 tras calcular 12 + 30](imagenes/DI4.png)

## Ejercicio 5. Lista de tareas con JList

Una lista de tareas con un campo de texto y los botones «Añadir» y «Borrar». Usa un `DefaultListModel`: la vista se actualiza sola al cambiar el modelo. «Borrar» solo debe estar activo cuando haya una tarea seleccionada, y no se pueden añadir tareas vacías.

    import javax.swing.*;
    import java.awt.*;

    public class Main {
        public static void main(String[] args) {
            SwingUtilities.invokeLater(Main::crear);
        }

        static void crear() {
            JFrame f = new JFrame("Tareas");
            DefaultListModel<String> modelo = new DefaultListModel<>();
            JList<String> lista = new JList<>(modelo);
            lista.setSelectionMode(ListSelectionModel.SINGLE_SELECTION);
            JTextField nueva = new JTextField(16);
            JButton anadir = new JButton("Añadir");
            JButton borrar = new JButton("Borrar");
            borrar.setEnabled(false);

            anadir.addActionListener(e -> {
                String t = nueva.getText().trim();
                if (t.isEmpty()) return;
                modelo.addElement(t);        // la JList se repinta sola
                nueva.setText("");
                nueva.requestFocusInWindow();
            });
            borrar.addActionListener(e -> {
                int i = lista.getSelectedIndex();
                if (i >= 0) modelo.remove(i);
            });
            lista.addListSelectionListener(e -> borrar.setEnabled(!lista.isSelectionEmpty()));
            f.getRootPane().setDefaultButton(anadir);

            JPanel arriba = new JPanel(new FlowLayout(FlowLayout.LEFT));
            arriba.add(nueva);
            arriba.add(anadir);
            arriba.add(borrar);

            f.add(arriba, BorderLayout.NORTH);
            f.add(new JScrollPane(lista), BorderLayout.CENTER);
            f.setSize(380, 240);
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }
    }

**Resultado:**

![Lista con tres tareas, la segunda seleccionada y el botón Borrar activo](imagenes/DI5.png)

## Ejercicio 6. Tabla con un modelo propio

Muestra un inventario en un `JTable` usando un modelo propio que extienda `AbstractTableModel` a partir de una lista de `record Producto`. Las columnas numéricas deben alinearse a la derecha y ordenarse como números al pulsar la cabecera, y bajo la tabla se muestra el valor total del inventario.

    import javax.swing.*;
    import javax.swing.table.AbstractTableModel;
    import java.awt.*;
    import java.util.List;

    public class Main {
        record Producto(String nombre, int unidades, double precio) {}

        static class ModeloInventario extends AbstractTableModel {
            private final String[] columnas = {"Producto", "Unidades", "Precio (€)"};
            private final List<Producto> datos;
            ModeloInventario(List<Producto> datos) { this.datos = datos; }

            public int getRowCount() { return datos.size(); }
            public int getColumnCount() { return columnas.length; }
            public String getColumnName(int c) { return columnas[c]; }
            public Class<?> getColumnClass(int c) {        // decide alineación y forma de ordenar
                return switch (c) { case 1 -> Integer.class; case 2 -> Double.class; default -> String.class; };
            }
            public Object getValueAt(int f, int c) {
                Producto p = datos.get(f);
                return switch (c) { case 0 -> p.nombre(); case 1 -> p.unidades(); default -> p.precio(); };
            }
            double valorTotal() { return datos.stream().mapToDouble(p -> p.unidades() * p.precio()).sum(); }
        }

        public static void main(String[] args) {
            SwingUtilities.invokeLater(() -> {
                ModeloInventario modelo = new ModeloInventario(List.of(
                        new Producto("Cuaderno A4", 120, 2.40),
                        new Producto("Bolígrafo azul", 300, 0.65),
                        new Producto("Calculadora", 15, 12.90),
                        new Producto("Mochila", 8, 24.50),
                        new Producto("Regla 30 cm", 45, 1.10)));
                JTable tabla = new JTable(modelo);
                tabla.setAutoCreateRowSorter(true);         // ordenar al pulsar la cabecera
                tabla.getRowSorter().toggleSortOrder(1);    // de inicio, por unidades

                JLabel total = new JLabel(String.format("Valor del inventario: %.2f €", modelo.valorTotal()));
                total.setBorder(BorderFactory.createEmptyBorder(6, 8, 6, 8));

                JFrame f = new JFrame("Inventario");
                f.add(new JScrollPane(tabla), BorderLayout.CENTER);
                f.add(total, BorderLayout.SOUTH);
                f.setSize(420, 200);
                f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
                f.setLocationRelativeTo(null);
                f.setVisible(true);
            });
        }
    }

**Resultado:**

![Tabla de inventario ordenada por unidades con el valor total debajo](imagenes/DI6.png)

## Ejercicio 7. Filtrar una tabla mientras se escribe

Sobre una tabla de alumnos (nombre, ciudad y nota), añade un campo de búsqueda que filtre las filas a cada tecla, sin distinguir mayúsculas, usando un `DocumentListener` y un `RowFilter`. Muestra cuántas filas quedan visibles.

    import javax.swing.*;
    import javax.swing.event.DocumentEvent;
    import javax.swing.event.DocumentListener;
    import javax.swing.table.DefaultTableModel;
    import javax.swing.table.TableRowSorter;
    import java.awt.*;
    import java.util.regex.Pattern;

    public class Main {
        public static void main(String[] args) {
            SwingUtilities.invokeLater(Main::crear);
        }

        static void crear() {
            Object[][] filas = {
                    {"Irene", "Granada", 8.5}, {"Raúl", "Sevilla", 6.0}, {"Clara", "Madrid", 9.0},
                    {"Adrián", "Granada", 7.25}, {"Sara", "Valencia", 5.5}, {"Tomás", "Madrid", 4.75}};
            DefaultTableModel modelo = new DefaultTableModel(filas, new String[]{"Nombre", "Ciudad", "Nota"}) {
                @Override public boolean isCellEditable(int f, int c) { return false; }
                @Override public Class<?> getColumnClass(int c) { return c == 2 ? Double.class : String.class; }
            };
            JTable tabla = new JTable(modelo);
            TableRowSorter<DefaultTableModel> sorter = new TableRowSorter<>(modelo);
            tabla.setRowSorter(sorter);

            JTextField buscar = new JTextField(14);
            JLabel cuenta = new JLabel();
            Runnable filtrar = () -> {
                String t = buscar.getText().trim();
                sorter.setRowFilter(t.isEmpty() ? null
                        : RowFilter.regexFilter("(?iu)" + Pattern.quote(t), 0, 1));   // nombre o ciudad
                cuenta.setText(tabla.getRowCount() + " de " + modelo.getRowCount() + " alumnos");
            };
            buscar.getDocument().addDocumentListener(new DocumentListener() {
                public void insertUpdate(DocumentEvent e) { filtrar.run(); }
                public void removeUpdate(DocumentEvent e) { filtrar.run(); }
                public void changedUpdate(DocumentEvent e) { filtrar.run(); }
            });
            filtrar.run();

            JPanel arriba = new JPanel(new FlowLayout(FlowLayout.LEFT));
            JLabel l = new JLabel("Buscar:");
            l.setLabelFor(buscar);
            arriba.add(l);
            arriba.add(buscar);
            arriba.add(cuenta);

            JFrame f = new JFrame("Alumnos");
            f.add(arriba, BorderLayout.NORTH);
            f.add(new JScrollPane(tabla), BorderLayout.CENTER);
            f.setSize(420, 220);
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }
    }

**Resultado:**

![Tabla filtrada por gra que muestra solo los dos alumnos de Granada](imagenes/DI7.png)

## Ejercicio 8. Menús, atajos de teclado y barra de estado

Añade a una ventana con un área de texto una barra de menús: «Archivo» (Nuevo con Ctrl+N, Salir) y «Ayuda» (Acerca de, que abre un `JOptionPane`). Usa objetos `Action` para que menú y barra de herramientas compartan la misma acción, y una barra de estado que cuente palabras y diga la última acción.

    import javax.swing.*;
    import javax.swing.event.DocumentEvent;
    import javax.swing.event.DocumentListener;
    import java.awt.*;
    import java.awt.event.*;

    public class Main {
        public static void main(String[] args) {
            SwingUtilities.invokeLater(Main::crear);
        }

        static void crear() {
            JFrame f = new JFrame("Notas");
            JTextArea texto = new JTextArea("Texto de ejemplo para contar palabras", 8, 36);
            texto.setLineWrap(true);
            JLabel estado = new JLabel();
            estado.setBorder(BorderFactory.createEmptyBorder(3, 6, 3, 6));

            Runnable contar = () -> {
                String t = texto.getText().trim();
                int palabras = t.isEmpty() ? 0 : t.split("\\s+").length;
                estado.setText(palabras + " palabras");
            };
            texto.getDocument().addDocumentListener(new DocumentListener() {
                public void insertUpdate(DocumentEvent e) { contar.run(); }
                public void removeUpdate(DocumentEvent e) { contar.run(); }
                public void changedUpdate(DocumentEvent e) { }
            });

            Action nuevo = new AbstractAction("Nuevo") {
                public void actionPerformed(ActionEvent e) {
                    texto.setText("");
                    estado.setText(estado.getText() + " · Documento nuevo");
                }
            };
            int ctrl = Toolkit.getDefaultToolkit().getMenuShortcutKeyMaskEx();   // Ctrl, o Cmd en macOS
            nuevo.putValue(Action.ACCELERATOR_KEY, KeyStroke.getKeyStroke(KeyEvent.VK_N, ctrl));
            nuevo.putValue(Action.MNEMONIC_KEY, KeyEvent.VK_N);
            nuevo.putValue(Action.SHORT_DESCRIPTION, "Vacía el texto");

            Action acerca = new AbstractAction("Acerca de") {
                public void actionPerformed(ActionEvent e) {
                    JOptionPane.showMessageDialog(f, "Notas 1.0\nEjercicio de menús en Swing", "Acerca de",
                            JOptionPane.INFORMATION_MESSAGE);
                }
            };

            JMenu archivo = new JMenu("Archivo");
            archivo.setMnemonic(KeyEvent.VK_A);
            archivo.add(nuevo);
            archivo.addSeparator();
            JMenuItem salir = new JMenuItem("Salir");
            salir.addActionListener(e -> f.dispose());
            archivo.add(salir);
            JMenu ayuda = new JMenu("Ayuda");
            ayuda.add(acerca);
            JMenuBar barra = new JMenuBar();
            barra.add(archivo);
            barra.add(ayuda);
            f.setJMenuBar(barra);

            JToolBar herramientas = new JToolBar();
            herramientas.add(nuevo);              // misma acción: mismo texto, atajo y estado activo
            herramientas.add(acerca);

            f.add(herramientas, BorderLayout.NORTH);
            f.add(new JScrollPane(texto), BorderLayout.CENTER);
            f.add(estado, BorderLayout.SOUTH);
            contar.run();
            f.pack();
            f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            f.setLocationRelativeTo(null);
            f.setVisible(true);
        }
    }

**Resultado:**

![Ventana Notas con menú, barra de herramientas y barra de estado tras pulsar Ctrl+N](imagenes/DI8.png)

## Ejercicio 9. Componente propio: gráfico de barras

Crea un componente reutilizable `GraficoBarras` que extienda `JComponent`, reciba un mapa de etiquetas y valores y dibuje las barras escaladas al espacio disponible en `paintComponent`, con el valor encima de cada barra. Úsalo para mostrar las visitas de una web por día de la semana.

    import javax.swing.*;
    import java.awt.*;
    import java.util.LinkedHashMap;
    import java.util.Map;

    public class Main {
        static class GraficoBarras extends JComponent {
            private Map<String, Integer> datos = Map.of();

            void setDatos(Map<String, Integer> datos) {
                this.datos = new LinkedHashMap<>(datos);
                repaint();                                    // pedir que se vuelva a dibujar
            }

            @Override public Dimension getPreferredSize() { return new Dimension(420, 240); }

            @Override protected void paintComponent(Graphics g0) {
                super.paintComponent(g0);
                Graphics2D g = (Graphics2D) g0.create();
                g.setRenderingHint(RenderingHints.KEY_ANTIALIASING, RenderingHints.VALUE_ANTIALIAS_ON);
                g.setRenderingHint(RenderingHints.KEY_TEXT_ANTIALIASING, RenderingHints.VALUE_TEXT_ANTIALIAS_ON);
                int w = getWidth(), h = getHeight(), margen = 24, abajo = 24;
                int max = datos.values().stream().max(Integer::compare).orElse(1);
                int n = Math.max(datos.size(), 1);
                int hueco = (w - 2 * margen) / n;
                FontMetrics fm = g.getFontMetrics();

                g.setColor(Color.GRAY);
                g.drawLine(margen, h - abajo, w - margen, h - abajo);
                int i = 0;
                for (var e : datos.entrySet()) {
                    int alto = (int) ((h - abajo - margen - fm.getHeight()) * (e.getValue() / (double) max));
                    int x = margen + i * hueco + hueco / 6;
                    int ancho = hueco * 2 / 3;
                    int y = h - abajo - alto;
                    g.setColor(new Color(37, 99, 235));
                    g.fillRoundRect(x, y, ancho, alto, 6, 6);
                    g.setColor(Color.DARK_GRAY);
                    String v = String.valueOf(e.getValue());
                    g.drawString(v, x + (ancho - fm.stringWidth(v)) / 2, y - 4);
                    g.drawString(e.getKey(), x + (ancho - fm.stringWidth(e.getKey())) / 2, h - abajo + fm.getAscent() + 4);
                    i++;
                }
                g.dispose();
            }
        }

        public static void main(String[] args) {
            SwingUtilities.invokeLater(() -> {
                Map<String, Integer> visitas = new LinkedHashMap<>();
                String[] dias = {"Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"};
                int[] valores = {320, 410, 385, 450, 290, 140, 175};
                for (int i = 0; i < dias.length; i++) visitas.put(dias[i], valores[i]);

                GraficoBarras grafico = new GraficoBarras();
                grafico.setDatos(visitas);

                JFrame f = new JFrame("Visitas por día");
                f.add(grafico);
                f.pack();
                f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
                f.setLocationRelativeTo(null);
                f.setVisible(true);
            });
        }
    }

**Resultado:**

![Gráfico de barras de visitas de lunes a domingo, con el jueves como día más alto](imagenes/DI9.png)

## Ejercicio 10. Separar la lógica de la vista con un modelo observable

Programa una botella que se llena de agua: la clase `Botella` (sin nada de Swing) guarda los mililitros, no deja pasar de 1500 ni bajar de 0 y avisa a quien la escuche con `PropertyChangeSupport`. Dos vistas distintas, una etiqueta y una `JProgressBar`, se actualizan solas al cambiar el modelo.

    import javax.swing.*;
    import java.awt.*;
    import java.beans.PropertyChangeListener;
    import java.beans.PropertyChangeSupport;

    public class Main {
        /** Modelo: lógica pura, se puede probar sin interfaz. */
        static class Botella {
            static final int CAPACIDAD = 1500;
            private final PropertyChangeSupport avisos = new PropertyChangeSupport(this);
            private int ml = 0;

            int getMl() { return ml; }

            void anadir(int cantidad) {
                int antes = ml;
                ml = Math.max(0, Math.min(CAPACIDAD, ml + cantidad));
                avisos.firePropertyChange("ml", antes, ml);   // solo avisa si el valor cambia
            }

            void escuchar(PropertyChangeListener l) { avisos.addPropertyChangeListener(l); }
        }

        public static void main(String[] args) {
            SwingUtilities.invokeLater(() -> {
                Botella botella = new Botella();

                JLabel texto = new JLabel("0 ml de 1500 ml", SwingConstants.CENTER);
                JProgressBar barra = new JProgressBar(0, Botella.CAPACIDAD);
                barra.setStringPainted(true);
                botella.escuchar(e -> texto.setText(e.getNewValue() + " ml de " + Botella.CAPACIDAD + " ml"));
                botella.escuchar(e -> barra.setValue((Integer) e.getNewValue()));

                JPanel botones = new JPanel();
                for (int cantidad : new int[]{250, 500, -250}) {
                    JButton b = new JButton((cantidad > 0 ? "+" : "−") + Math.abs(cantidad) + " ml");
                    b.addActionListener(ev -> botella.anadir(cantidad));   // la vista solo llama al modelo
                    botones.add(b);
                }

                JPanel centro = new JPanel(new GridLayout(2, 1, 0, 8));
                centro.setBorder(BorderFactory.createEmptyBorder(12, 12, 4, 12));
                centro.add(texto);
                centro.add(barra);

                JFrame f = new JFrame("Botella");
                f.add(centro, BorderLayout.CENTER);
                f.add(botones, BorderLayout.SOUTH);
                f.setSize(340, 160);
                f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
                f.setLocationRelativeTo(null);
                f.setVisible(true);
            });
        }
    }

**Resultado:**

![Botella con 1250 ml de 1500 y la barra de progreso al 83 %](imagenes/DI10.png)
