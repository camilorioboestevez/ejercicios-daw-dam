> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdespliegue.php](https://daw.easycode.es/ejerciciosdespliegue.php)

# Ejercicios de Nginx, HTTPS, DNS y despliegue resueltos

Doce ejercicios originales de Despliegue de Aplicaciones Web. Cada solución es una secuencia de órdenes para un servidor Ubuntu con Nginx, y el resultado mostrado es el de ejecutarla de verdad (Ubuntu 24.04, Nginx 1.24). Los nombres terminados en `.test` están reservados para pruebas, así que no chocan con dominios reales; con la opción `--resolve` de curl se prueban sin tocar el DNS.

Hazlos en una máquina virtual o un contenedor, no en un servidor en producción: varios ejercicios cambian la configuración de Nginx. Algunos datos (huellas, identificadores de commit) cambian en cada ejecución. La teoría está en los apuntes de [HTTP](apuntesdawarquitecturas.php), [servidores web](apuntesdawtema2.php), [DNS](apuntesdawtema3.php), [HTTPS](apuntesdawtema4.php) y [despliegue con Git](apuntesdawtema5.php).

## Ejercicio 1. Ver una conversación HTTP con curl

Arranca un servidor web de prueba con PHP en el puerto 8000 que sirva una página `index.html`. Con `curl`, haz una petición mostrando solo las cabeceras de la respuesta, después pide una página que no existe y por último muestra únicamente el código de estado y el tipo de contenido.

    mkdir -p ~/prueba && cd ~/prueba
    echo '<h1>Hola desde el servidor</h1>' > index.html
    php -S 127.0.0.1:8000 > /dev/null 2>&1 &     # servidor de desarrollo en segundo plano
    sleep 1

    echo "== Cabeceras de la respuesta"
    curl -sI http://127.0.0.1:8000/ | grep -E '^(HTTP|Content-Type|Content-Length)'

    echo "== Una página que no existe"
    curl -s -o /dev/null -w 'Código: %{http_code}\n' http://127.0.0.1:8000/no-existe.html

    echo "== Solo código y tipo"
    curl -s -o /dev/null -w '%{http_code} %{content_type}\n' http://127.0.0.1:8000/

    kill %1                                        # parar el servidor

**Resultado:**

    == Cabeceras de la respuesta
    HTTP/1.1 200 OK
    Content-Type: text/html; charset=UTF-8
    Content-Length: 32
    == Una página que no existe
    Código: 404
    == Solo código y tipo
    200 text/html; charset=UTF-8

## Ejercicio 2. Publicar una web estática con Nginx

En un servidor Ubuntu con Nginx, publica una web estática que está en `/var/www/miweb`. Crea el sitio en `sites-available`, actívalo con un enlace en `sites-enabled`, desactiva el sitio por defecto, comprueba la sintaxis y recarga Nginx. Verifica que se sirve la página y su hoja de estilos con el tipo correcto.

    sudo mkdir -p /var/www/miweb/css
    echo '<!DOCTYPE html><title>Mi web</title><link rel="stylesheet" href="css/estilo.css"><h1>Mi web</h1>' | sudo tee /var/www/miweb/index.html > /dev/null
    echo 'h1 { color: teal; }' | sudo tee /var/www/miweb/css/estilo.css > /dev/null

    sudo tee /etc/nginx/sites-available/miweb > /dev/null <<'EOF'
    server {
        listen 80;
        server_name localhost;
        root /var/www/miweb;
        index index.html;

        location / {
            try_files $uri $uri/ =404;
        }
    }
    EOF

    sudo ln -sf /etc/nginx/sites-available/miweb /etc/nginx/sites-enabled/miweb
    sudo rm -f /etc/nginx/sites-enabled/default
    sudo nginx -t 2>&1 | tail -1           # comprobar antes de recargar
    sudo systemctl reload nginx

    curl -s http://localhost/ | grep -o '<h1>.*</h1>'
    curl -sI http://localhost/css/estilo.css | grep -E '^(HTTP|Content-Type)'

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    <h1>Mi web</h1>
    HTTP/1.1 200 OK
    Content-Type: text/css

## Ejercicio 3. Dos sitios en el mismo servidor con virtual hosts

Un mismo Nginx debe servir dos webs distintas según el nombre con el que se le llame: `tienda.test` y `blog.test`. Configura un virtual host para cada una y un tercero, marcado como `default_server`, que responda con un 444 (cerrar sin respuesta) a cualquier otro nombre. Pruébalo sin tocar el DNS usando la opción `--resolve` de curl.

    for sitio in tienda blog; do
      sudo mkdir -p /var/www/$sitio
      echo "<h1>Esta es la web de $sitio</h1>" | sudo tee /var/www/$sitio/index.html > /dev/null
      sudo tee /etc/nginx/sites-available/$sitio > /dev/null <<EOF
    server {
        listen 80;
        server_name $sitio.test www.$sitio.test;
        root /var/www/$sitio;
        index index.html;
    }
    EOF
      sudo ln -sf /etc/nginx/sites-available/$sitio /etc/nginx/sites-enabled/$sitio
    done

    sudo tee /etc/nginx/sites-available/rechazar > /dev/null <<'EOF'
    server {
        listen 80 default_server;
        server_name _;
        return 444;                 # nombres que no son nuestros: cerrar la conexión
    }
    EOF
    sudo ln -sf /etc/nginx/sites-available/rechazar /etc/nginx/sites-enabled/rechazar
    sudo nginx -t 2>&1 | tail -1 && sudo systemctl reload nginx

    curl -s --resolve tienda.test:80:127.0.0.1 http://tienda.test/
    curl -s --resolve blog.test:80:127.0.0.1 http://blog.test/
    curl -s --resolve www.blog.test:80:127.0.0.1 http://www.blog.test/
    curl -s -o /dev/null -w 'Otro nombre: %{http_code} (sin respuesta)\n' --resolve otro.test:80:127.0.0.1 http://otro.test/

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    <h1>Esta es la web de tienda</h1>
    <h1>Esta es la web de blog</h1>
    <h1>Esta es la web de blog</h1>
    Otro nombre: 000 (sin respuesta)

## Ejercicio 4. Página de error propia y redirecciones

En el sitio `miweb`, muestra una página `404.html` propia cuando no exista una URL (manteniendo el código 404), redirige permanentemente `/contacto.php` a `/contacto/` y la carpeta antigua `/noticias/` a `/blog/` conservando el resto de la ruta.

    echo '<h1>Vaya, esta página no existe</h1>' | sudo tee /var/www/miweb/404.html > /dev/null

    sudo tee /etc/nginx/sites-available/miweb > /dev/null <<'EOF'
    server {
        listen 80;
        server_name localhost;
        root /var/www/miweb;
        index index.html;

        error_page 404 /404.html;
        location = /404.html { internal; }          # no se puede pedir directamente

        location = /contacto.php { return 301 /contacto/; }
        location /noticias/ {
            rewrite ^/noticias/(.*)$ /blog/$1 permanent;
        }

        location / { try_files $uri $uri/ =404; }
    }
    EOF
    sudo nginx -t 2>&1 | tail -1 && sudo systemctl reload nginx

    curl -s -w '  [%{http_code}]\n' http://localhost/no-existe
    curl -s -o /dev/null -w '/contacto.php -> %{http_code} %{redirect_url}\n' http://localhost/contacto.php
    curl -s -o /dev/null -w '/noticias/2026/fiesta.html -> %{http_code} %{redirect_url}\n' http://localhost/noticias/2026/fiesta.html

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    <h1>Vaya, esta página no existe</h1>
      [404]
    /contacto.php -> 301 http://localhost/contacto/
    /noticias/2026/fiesta.html -> 301 http://localhost/blog/2026/fiesta.html

## Ejercicio 5. Caché del navegador, compresión y cabeceras de seguridad

Mejora el sitio `miweb`: que el navegador guarde 30 días los CSS, JS e imágenes; que el HTML no se guarde en caché; que las respuestas de texto viajen comprimidas con gzip; y que todas las respuestas incluyan cabeceras básicas de seguridad. Comprueba cada punto con curl.

    sudo tee /etc/nginx/sites-available/miweb > /dev/null <<'EOF'
    server {
        listen 80;
        server_name localhost;
        root /var/www/miweb;
        index index.html;

        gzip on;
        gzip_types text/css application/javascript image/svg+xml;   # text/html se comprime siempre
        gzip_min_length 256;

        add_header X-Content-Type-Options "nosniff" always;
        add_header X-Frame-Options "SAMEORIGIN" always;
        add_header Referrer-Policy "strict-origin-when-cross-origin" always;

        location ~* \.(css|js|png|jpg|webp|svg)$ {
            expires 30d;
            add_header X-Content-Type-Options "nosniff" always;  # add_header no se hereda si el bloque añade alguna
        }
        location / {
            add_header Cache-Control "no-cache" always;
            add_header X-Content-Type-Options "nosniff" always;
            add_header X-Frame-Options "SAMEORIGIN" always;
            add_header Referrer-Policy "strict-origin-when-cross-origin" always;
            try_files $uri $uri/ =404;
        }
    }
    EOF
    # un CSS lo bastante grande para que merezca la pena comprimirlo
    for i in $(seq 1 60); do echo ".c$i { margin: ${i}px; padding: 0; }"; done | sudo tee /var/www/miweb/css/estilo.css > /dev/null
    sudo nginx -t 2>&1 | tail -1 && sudo systemctl reload nginx

    echo "== HTML"
    curl -sI http://localhost/ | grep -iE '^(cache-control|x-frame-options|referrer-policy)'
    echo "== CSS"
    curl -sI http://localhost/css/estilo.css | grep -iE '^(cache-control|x-content-type)'
    echo "== Compresión del CSS"
    curl -s -H 'Accept-Encoding: gzip' -D - -o /dev/null http://localhost/css/estilo.css | grep -i '^content-encoding'
    sin=$(curl -s http://localhost/css/estilo.css | wc -c)
    con=$(curl -s -H 'Accept-Encoding: gzip' http://localhost/css/estilo.css | wc -c)
    echo "Tamaño: $sin bytes sin comprimir, $con bytes con gzip"

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    == HTML
    Cache-Control: no-cache
    X-Frame-Options: SAMEORIGIN
    Referrer-Policy: strict-origin-when-cross-origin
    == CSS
    Cache-Control: max-age=2592000
    X-Content-Type-Options: nosniff
    == Compresión del CSS
    Content-Encoding: gzip
    Tamaño: 2082 bytes sin comprimir, 309 bytes con gzip

## Ejercicio 6. Proteger una carpeta con usuario y contraseña

La carpeta `/admin/` de `miweb` solo debe abrirse con usuario y contraseña. Crea el fichero de contraseñas fuera de la carpeta pública con `htpasswd` y configura la autenticación básica. Comprueba la respuesta sin credenciales, con una contraseña incorrecta y con la buena.

    sudo mkdir -p /var/www/miweb/admin
    echo '<h1>Panel de administración</h1>' | sudo tee /var/www/miweb/admin/index.html > /dev/null

    # -c crea el fichero, -b toma la contraseña de la línea de comandos (solo en pruebas)
    sudo htpasswd -cbB /etc/nginx/.htpasswd-miweb editora 'Cl4ve-de-prueba'

    sudo tee /etc/nginx/sites-available/miweb > /dev/null <<'EOF'
    server {
        listen 80;
        server_name localhost;
        root /var/www/miweb;
        index index.html;

        location /admin/ {
            auth_basic "Zona privada";
            auth_basic_user_file /etc/nginx/.htpasswd-miweb;
        }
        location / { try_files $uri $uri/ =404; }
    }
    EOF
    sudo nginx -t 2>&1 | tail -1 && sudo systemctl reload nginx

    curl -s -o /dev/null -w 'Sin credenciales: %{http_code}\n' http://localhost/admin/
    curl -s -o /dev/null -w 'Clave incorrecta: %{http_code}\n' -u editora:otra http://localhost/admin/
    curl -s -w '  [%{http_code}]\n' -u 'editora:Cl4ve-de-prueba' http://localhost/admin/

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    Sin credenciales: 401
    Clave incorrecta: 401
    <h1>Panel de administración</h1>
      [200]

## Ejercicio 7. Nginx como proxy inverso de una aplicación

Una aplicación escucha solo en `127.0.0.1:9000` (aquí, un pequeño programa en PHP que muestra qué cabeceras recibe). Configura `app.test` para que Nginx le pase las peticiones e indique la IP real del cliente y el protocolo, y sirva él mismo los ficheros de `/static/` sin molestar a la aplicación.

    mkdir -p ~/app && cd ~/app
    cat > index.php <<'EOF'
    <?php
    header('Content-Type: text/plain; charset=utf-8');
    echo "Respuesta de la aplicación\n";
    echo "Ruta pedida: " . $_SERVER['REQUEST_URI'] . "\n";
    echo "Host: " . $_SERVER['HTTP_HOST'] . "\n";
    echo "X-Real-IP: " . ($_SERVER['HTTP_X_REAL_IP'] ?? '(no llega)') . "\n";
    echo "X-Forwarded-Proto: " . ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '(no llega)') . "\n";
    EOF
    php -S 127.0.0.1:9000 index.php > /dev/null 2>&1 &
    sleep 1

    sudo mkdir -p /var/www/app/static
    echo 'console.log("servido por Nginx");' | sudo tee /var/www/app/static/app.js > /dev/null

    sudo tee /etc/nginx/sites-available/app > /dev/null <<'EOF'
    server {
        listen 80;
        server_name app.test;

        location /static/ {
            root /var/www/app;             # /static/app.js -> /var/www/app/static/app.js
        }
        location / {
            proxy_pass http://127.0.0.1:9000;
            proxy_set_header Host $host;
            proxy_set_header X-Real-IP $remote_addr;
            proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
            proxy_set_header X-Forwarded-Proto $scheme;
        }
    }
    EOF
    sudo ln -sf /etc/nginx/sites-available/app /etc/nginx/sites-enabled/app
    sudo nginx -t 2>&1 | tail -1 && sudo systemctl reload nginx

    curl -s --resolve app.test:80:127.0.0.1 http://app.test/pedidos?id=7
    echo "== Fichero estático"
    curl -s --resolve app.test:80:127.0.0.1 http://app.test/static/app.js
    kill %1

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    Respuesta de la aplicación
    Ruta pedida: /pedidos?id=7
    Host: app.test
    X-Real-IP: 127.0.0.1
    X-Forwarded-Proto: http
    == Fichero estático
    console.log("servido por Nginx");

## Ejercicio 8. Crear y leer un certificado de prueba

Genera con OpenSSL una clave privada y un certificado autofirmado válido 365 días para `miweb.test` que también cubra `www.miweb.test` (extensión *subjectAltName*). Después, lee del certificado su titular, sus nombres alternativos, sus fechas y su huella SHA-256, y comprueba que la clave y el certificado van juntos.

    mkdir -p ~/certs && cd ~/certs
    openssl req -x509 -newkey rsa:2048 -nodes -days 365 \
      -keyout miweb.key -out miweb.crt \
      -subj "/C=ES/O=Pruebas DAW/CN=miweb.test" \
      -addext "subjectAltName=DNS:miweb.test,DNS:www.miweb.test" 2>/dev/null
    chmod 600 miweb.key                         # la clave privada, solo para su dueño

    openssl x509 -in miweb.crt -noout -subject -issuer
    openssl x509 -in miweb.crt -noout -ext subjectAltName | tail -1 | sed 's/^ */Nombres: /'
    dias=$(( ( $(date -d "$(openssl x509 -in miweb.crt -noout -enddate | cut -d= -f2)" +%s) - $(date +%s) ) / 86400 ))
    echo "Caduca dentro de $dias días"
    openssl x509 -in miweb.crt -noout -fingerprint -sha256 | cut -c1-30 | sed 's/$/…/'

    # misma clave pública en los dos ficheros = son pareja
    a=$(openssl x509 -in miweb.crt -noout -pubkey | sha256sum)
    b=$(openssl pkey -in miweb.key -pubout | sha256sum)
    [ "$a" = "$b" ] && echo "La clave privada corresponde al certificado"

**Resultado:**

    subject=C = ES, O = Pruebas DAW, CN = miweb.test
    issuer=C = ES, O = Pruebas DAW, CN = miweb.test
    Nombres: DNS:miweb.test, DNS:www.miweb.test
    Caduca dentro de 365 días
    sha256 Fingerprint=A7:2A:F9:4A…
    La clave privada corresponde al certificado

## Ejercicio 9. HTTPS, redirección y HSTS en Nginx

Con el certificado del ejercicio anterior, sirve `miweb.test` por HTTPS solo con TLS 1.2 y 1.3. Todo el tráfico HTTP debe redirigirse con un 301 a HTTPS y las respuestas seguras deben llevar la cabecera HSTS. Pruébalo con curl confiando en tu certificado con `--cacert`.

    sudo mkdir -p /etc/nginx/ssl
    sudo cp ~/certs/miweb.crt ~/certs/miweb.key /etc/nginx/ssl/
    echo '<h1>miweb.test por HTTPS</h1>' | sudo tee /var/www/miweb/index.html > /dev/null

    sudo tee /etc/nginx/sites-available/miweb-https > /dev/null <<'EOF'
    server {
        listen 80;
        server_name miweb.test www.miweb.test;
        return 301 https://miweb.test$request_uri;
    }
    server {
        listen 443 ssl;
        server_name miweb.test www.miweb.test;
        ssl_certificate     /etc/nginx/ssl/miweb.crt;
        ssl_certificate_key /etc/nginx/ssl/miweb.key;
        ssl_protocols TLSv1.2 TLSv1.3;

        add_header Strict-Transport-Security "max-age=31536000" always;
        root /var/www/miweb;
        index index.html;
    }
    EOF
    sudo ln -sf /etc/nginx/sites-available/miweb-https /etc/nginx/sites-enabled/miweb-https
    sudo nginx -t 2>&1 | tail -1 && sudo systemctl reload nginx

    R="--resolve miweb.test:80:127.0.0.1 --resolve miweb.test:443:127.0.0.1 --resolve www.miweb.test:80:127.0.0.1"
    curl -s -o /dev/null -w 'http://www.miweb.test/precios -> %{http_code} %{redirect_url}\n' $R http://www.miweb.test/precios
    curl -s $R --cacert ~/certs/miweb.crt https://miweb.test/
    curl -sI $R --cacert ~/certs/miweb.crt https://miweb.test/ | grep -i '^strict-transport'
    curl -s -o /dev/null -w 'Certificado verificado: %{ssl_verify_result} (0 = correcto)\n' $R --cacert ~/certs/miweb.crt https://miweb.test/
    curl -s -o /dev/null $R --cacert ~/certs/miweb.crt --tlsv1.1 --tls-max 1.1 https://miweb.test/ || echo "Con TLS 1.1 el servidor rechaza la conexión (error $?)"
    curl -s -o /dev/null $R https://miweb.test/ || echo "Sin --cacert, curl rechaza el certificado autofirmado (error $?)"

**Resultado:**

    nginx: configuration file /etc/nginx/nginx.conf test is successful
    http://www.miweb.test/precios -> 301 https://miweb.test/precios
    <h1>miweb.test por HTTPS</h1>
    Strict-Transport-Security: max-age=31536000
    Certificado verificado: 0 (0 = correcto)
    Con TLS 1.1 el servidor rechaza la conexión (error 35)
    Sin --cacert, curl rechaza el certificado autofirmado (error 60)

## Ejercicio 10. Escribir una zona DNS

Escribe el fichero de zona del dominio `miempresa.test`: servidor de nombres, la web en `203.0.113.10` (también por IPv6), `www` como alias, el subdominio `tienda` en otra IP, el correo con dos servidores MX de distinta prioridad y un registro SPF. Valídalo con `named-checkzone` y consulta registros concretos en el fichero.

    mkdir -p ~/dns && cd ~/dns
    cat > db.miempresa.test <<'EOF'
    $TTL 3600
    @       IN  SOA ns1.miempresa.test. admin.miempresa.test. (
                    2026121501 ; serie: fecha + número de cambio
                    3600       ; refresco
                    900        ; reintento
                    1209600    ; caducidad
                    300 )      ; TTL de respuestas negativas
            IN  NS     ns1.miempresa.test.
    ns1     IN  A      203.0.113.2
    @       IN  A      203.0.113.10
    @       IN  AAAA   2001:db8::10
    www     IN  CNAME  miempresa.test.
    tienda  IN  A      203.0.113.20
    @       IN  MX 10  correo1.miempresa.test.
    @       IN  MX 20  correo2.miempresa.test.
    correo1 IN  A      203.0.113.30
    correo2 IN  A      203.0.113.31
    @       IN  TXT    "v=spf1 mx -all"
    EOF

    named-checkzone miempresa.test db.miempresa.test

    echo "== Registros en forma canónica"
    named-checkzone -q -D -o - miempresa.test db.miempresa.test 2>/dev/null \
      | grep -E '\s(A|AAAA|CNAME|MX|TXT)\s' | awk '{ $2=""; print }' | sed 's/  */ /g'

**Resultado:**

    zone miempresa.test/IN: loaded serial 2026121501
    OK
    == Registros en forma canónica
    miempresa.test. IN A 203.0.113.10
    miempresa.test. IN MX 10 correo1.miempresa.test.
    miempresa.test. IN MX 20 correo2.miempresa.test.
    miempresa.test. IN TXT "v=spf1 mx -all"
    miempresa.test. IN AAAA 2001:db8::10
    correo1.miempresa.test. IN A 203.0.113.30
    correo2.miempresa.test. IN A 203.0.113.31
    ns1.miempresa.test. IN A 203.0.113.2
    tienda.miempresa.test. IN A 203.0.113.20
    www.miempresa.test. IN CNAME miempresa.test.

## Ejercicio 11. Despliegue automático con un hook de Git

Prepara en el servidor un repositorio Git «desnudo» (`--bare`) con un hook `post-receive` que, cada vez que se haga push a `main`, copie el código en `/var/www/proyecto`. Desde un clon de desarrollo, sube dos versiones seguidas y comprueba que la web siempre tiene la última, y que un push a otra rama no publica nada.

    # --- En el servidor ---
    git init -q --bare ~/proyecto.git
    sudo mkdir -p /var/www/proyecto && sudo chown "$USER" /var/www/proyecto
    cat > ~/proyecto.git/hooks/post-receive <<'EOF'
    #!/bin/sh
    DESTINO=/var/www/proyecto
    while read antiguo nuevo rama; do
      if [ "$rama" = "refs/heads/main" ]; then
        git --work-tree="$DESTINO" --git-dir="$HOME/proyecto.git" checkout -q -f main
        echo "Publicado $(git --git-dir="$HOME/proyecto.git" rev-parse --short main) en $DESTINO"
      else
        echo "Rama ${rama#refs/heads/}: no se publica"
      fi
    done
    EOF
    chmod +x ~/proyecto.git/hooks/post-receive

    # --- En el equipo de desarrollo ---
    git clone -q ~/proyecto.git ~/dev-proyecto 2>/dev/null && cd ~/dev-proyecto
    git config user.name "Alumna"; git config user.email "alumna@ejemplo.test"
    git checkout -q -b main
    echo '<h1>Versión 1</h1>' > index.html
    git add . && git commit -qm "Primera versión"
    git push -q origin main 2>&1 | sed 's/^remote: //'
    cat /var/www/proyecto/index.html

    echo '<h1>Versión 2</h1>' > index.html
    git commit -qam "Segunda versión"
    git push -q origin main 2>&1 | sed 's/^remote: //'
    cat /var/www/proyecto/index.html

    git checkout -q -b pruebas
    echo '<h1>Experimento</h1>' > index.html
    git commit -qam "Experimento"
    git push -q origin pruebas 2>&1 | sed 's/^remote: //'
    cat /var/www/proyecto/index.html

**Resultado:**

    Publicado 22e9649 en /var/www/proyecto
    <h1>Versión 1</h1>
    Publicado 78f22d9 en /var/www/proyecto
    <h1>Versión 2</h1>
    Rama pruebas: no se publica
    <h1>Versión 2</h1>

## Ejercicio 12. Copias de seguridad con fecha y rotación

Escribe el script `copia-web.sh` que comprima `/var/www/miweb` en `/var/backups/web/miweb-AAAA-MM-DD_HHMMSS.tar.gz`, compruebe que el fichero se puede leer y conserve solo las 3 copias más recientes. Ejecútalo cinco veces seguidas, lista lo que queda y restaura la última copia en una carpeta aparte para comprobarla.

    sudo tee /usr/local/bin/copia-web.sh > /dev/null <<'EOF'
    #!/bin/bash
    set -euo pipefail
    ORIGEN=/var/www/miweb
    DESTINO=/var/backups/web
    CONSERVAR=3

    mkdir -p "$DESTINO"
    fichero="$DESTINO/miweb-$(date +%F_%H%M%S).tar.gz"
    tar -czf "$fichero" -C "$(dirname "$ORIGEN")" "$(basename "$ORIGEN")"
    tar -tzf "$fichero" > /dev/null                    # si está dañado, set -e para aquí
    echo "Copia creada: $(basename "$fichero") ($(du -h "$fichero" | cut -f1))"

    # borrar todas menos las más recientes
    ls -1t "$DESTINO"/miweb-*.tar.gz | tail -n +$((CONSERVAR + 1)) | xargs -r rm --
    EOF
    sudo chmod +x /usr/local/bin/copia-web.sh

    for i in 1 2 3 4 5; do sudo /usr/local/bin/copia-web.sh > /dev/null; sleep 1; done
    echo "Copias guardadas: $(ls /var/backups/web | wc -l)"

    ultima=$(ls -1t /var/backups/web/miweb-*.tar.gz | head -1)
    mkdir -p /tmp/restaurar && tar -xzf "$ultima" -C /tmp/restaurar
    diff -r /var/www/miweb /tmp/restaurar/miweb && echo "La copia restaurada es idéntica al original"

    # para programarla cada noche a las 3:30, en «sudo crontab -e»:
    # 30 3 * * * /usr/local/bin/copia-web.sh >> /var/log/copia-web.log 2>&1

**Resultado:**

    Copias guardadas: 3
    La copia restaurada es idéntica al original
