<p align="center">
  <img src="public/images/logo.svg" alt="Venalia" height="80">
</p>

# Venalia

Venalia es una aplicación web de compra-venta donde cualquier usuario registrado puede publicar productos, contactar con vendedores mediante chat en tiempo real y guardar sus favoritos.

**Stack:** Laravel 12 + Livewire + Alpine.js + Tailwind CSS, desplegada con Laravel Sail (Docker).

---

## Índice

- [Funcionalidades](#funcionalidades)
- [Instalación con Docker](#instalación-con-docker)
- [Servicios disponibles](#servicios-disponibles)
- [Roles y permisos](#roles-y-permisos)
- [Rutas principales](#rutas-principales)
- [Backup de la base de datos](#backup-de-la-base-de-datos)
- [Comandos útiles](#comandos-útiles)
- [Problemas frecuentes en Windows](#problemas-frecuentes-en-windows)
- [Despliegue en AWS Cloud9](#despliegue-en-aws-cloud9)
- [HTTPS y dominio en AWS](#https-y-dominio-en-aws)

---

## Funcionalidades

### Tienda pública

- Catálogo de productos con **filtros laterales** (drawer): ordenación, rango de precio y **categorías jerárquicas** navegables estilo Wallapop (con buscador inline si hay más de 8)
- **Scroll infinito proactivo**: carga 30 productos, precarga los siguientes cuando quedan 15 por ver
- Búsqueda en tiempo real por nombre/descripción desde el navbar (debounce 300 ms)
- URLs amigables por slug (`/producto/iphone-14-pro`) generadas con `spatie/laravel-sluggable`
- **Detalle de producto**: layout 2 columnas (galería + info) en desktop, columna única en móvil
- **Galería de imágenes** con carrusel, flechas, dots, contador, miniaturas y lightbox a pantalla completa con navegación por teclado
- Nombre del vendedor clickable en tarjetas y detalle, enlaza al perfil público

### Perfiles públicos

- Cualquier visitante puede ver el perfil de un vendedor (`/usuarios/{user}`)
- Muestra avatar, nombre, fecha de registro, productos en venta y valoración media
- Solo productos activos y reservados visibles

### Estados de producto

| Estado      | Visible en tienda | Descripción                                       |
|-------------|:-----------------:|---------------------------------------------------|
| `activo`    | Sí                | En venta                                          |
| `reservado` | Sí (con badge)    | Trato pendiente, sigue visible                    |
| `vendido`   | No                | Cerrado, página accesible con badge rojo          |
| `inactivo`  | No                | Oculto por el dueño                               |

El dueño puede cambiar entre estados libremente desde la página del producto. Todos los cambios son reactivos vía Livewire.

### Sistema de likes (favoritos)

- Corazón en cada producto (tienda y detalle)
- Página "Mis favoritos" accesible desde el menú de usuario
- Redirige al login si no está autenticado

### Chat entre usuarios

- Botón "Contactar con el vendedor" en el detalle del producto
- Conversaciones separadas por producto + comprador
- Actualización automática cada 3 s (polling), auto-scroll, separadores de fecha y hora integrada en burbujas estilo WhatsApp
- **Presencia online**: si el destinatario lleva +30 s sin el chat abierto, se le envía notificación por correo
- El vendedor puede reservar, cancelar reserva o marcar como vendido desde la cabecera del chat
- **Valoración post-venta**: al vender, ambas partes pueden valorarse (1-5 estrellas)

### Notificaciones de mensajes

- Punto rojo en el avatar del navbar (polling JS, <5 s)
- Badge numérico en el menú junto a "Mis mensajes"
- Negrita + punto azul en hilos sin leer
- Notificación por correo si el destinatario no tiene el chat abierto

### Valoraciones

- Comprador y vendedor se valoran mutuamente tras una venta (1-5 estrellas)
- Media visible en perfil público, mi perfil y panel admin
- Una valoración por transacción, opcional

### Publicar y gestionar productos

- Cualquier usuario con email verificado puede publicar productos
- Formulario con múltiples imágenes (JPEG/PNG, máx. 2 MB), categoría jerárquica, precio y descripción
- Edición y eliminación desde la página del producto (solo el dueño)
- Sección "Mis productos" con badges de estado

### Verificación de email

- Correo de verificación personalizado con estilo Venalia al registrarse
- Banner sticky ámbar con botón "Reenviar" (cooldown 60 s persistente en localStorage)
- Sin verificar no se puede publicar
- Banners de éxito/error con cierre automático a los 5 s

### Navegación móvil

- Barra inferior fija en móvil (solo usuarios autenticados): Favoritos, Mensajes (con badge), Publicar (botón central dorado), Mis productos, Mi perfil
- Respeta safe area de iOS

### Consentimiento de cookies y analítica

- Banner modal bloqueante en primera visita, decisión guardada en localStorage
- Google Analytics 4 solo se carga si el usuario acepta
- GA4 envía `user_id` y estado de sesión

### Dark mode

- Disponible en todos los layouts (tienda, admin, auth)
- Respeta la preferencia del sistema o la elección manual (guardada en localStorage)
- Sin parpadeo blanco gracias a script inline en `<head>`

### Footer legal

- Aviso Legal, Política de Privacidad, Política de Cookies y Términos y Condiciones
- Cada documento se abre en un modal sin cambiar de página

### Manejo de errores

- **404**: página personalizada en español con redirección automática al inicio (3 s)
- **403**: redirección a la página anterior con mensaje de error

### Panel de administración

Solo accesible con `is_admin = true`. Prefijo `/admin/`.

- **Dashboard**: estadísticas por estado, gráfico de barras por categoría (Chart.js), tabla comparativa, mensaje del día, últimos 5 productos
- **Productos**: buscador + filtros laterales + scroll infinito proactivo. Detalle con layout 2 columnas, enlace al vendedor
- **Categorías**: CRUD completo con jerarquía padre-hijo, cards clickables
- **Usuarios**: pestañas Clientes (tabla) y Administradores (cards), todo clickable. Perfil detallado con estadísticas, listado de conversaciones y acciones (editar, promover/degradar, eliminar)
- **Visor de conversación**: lectura de hilos entre usuarios con separadores de fecha
- **Crear/editar usuarios**: formulario con avatar, datos personales, contraseña y rol admin
- **Perfil del admin**: misma interfaz de edición que el lado cliente, dentro del layout admin

---

## Instalación con Docker

> Todos los comandos se ejecutan desde la terminal de Ubuntu/WSL2 (Windows) o terminal normal (macOS/Linux). Nunca desde CMD ni PowerShell.

### Requisitos previos

**Windows:**

1. **WSL2** — en PowerShell como administrador:
   ```powershell
   wsl --install
   ```
   Reinicia el equipo. Si Ubuntu no aparece tras la instalación, búscalo en la Microsoft Store e instálalo manualmente.

2. **Docker Desktop** — [Descargar](https://www.docker.com/products/docker-desktop/)
   - Activa "Use the WSL 2 based engine"
   - Settings > Resources > WSL Integration > activa tu distro Ubuntu
   - Espera a que el icono esté verde antes de continuar

3. **Git y Node.js** — en la terminal de Ubuntu:
   ```bash
   sudo apt update && sudo apt install git -y
   curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
   sudo apt install -y nodejs
   ```

4. **Line endings** (evita problemas con saltos de línea):
   ```bash
   git config --global core.autocrlf input
   ```

**macOS / Linux:** Docker Desktop, Git y Node.js instalados.

### 1. Clonar el repositorio

```bash
git clone https://github.com/Makiflay86/proyecto.git
cd proyecto
```

> **Windows:** clona dentro de WSL2 (`~/proyectos/proyecto`), nunca en `/mnt/c/...`. Clonar en el disco de Windows es extremadamente lento y Vite no detectará cambios.

### 2. Instalar dependencias de PHP

```bash
docker run --rm \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

### 3. Configurar el entorno

```bash
cp .env.example .env
```

El `.env.example` ya está configurado para Docker. Opcionalmente puedes ajustar:

```env
APP_TIMEZONE=Europe/Madrid        # zona horaria (ya por defecto)
GA_TRACKING_ID=G-XXXXXXXXXX       # Google Analytics 4 (opcional)
```

### 4. Levantar Docker

```bash
./vendor/bin/sail up -d
```

### 5. Preparar la aplicación

```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan storage:link
```

Para poblar con datos de prueba:

```bash
./vendor/bin/sail artisan db:seed --class=ProductDemoSeeder
```

El seeder crea categorías jerárquicas (4 niveles), 5 usuarios de prueba, el admin `francisco@gmail.com` (contraseña: `1234567890#`), ~150 productos con imágenes de Flickr, likes cruzados y conversaciones.

> **Nunca uses `migrate:fresh --seed` en un entorno con datos reales.**

### 6. Compilar assets

```bash
npm install
npm run build        # producción
npm run dev          # desarrollo con hot-reload
```

---

## Servicios disponibles

| Servicio    | URL                   |
|-------------|-----------------------|
| Aplicación  | http://localhost      |
| phpMyAdmin  | http://localhost:8080 |
| Mailpit     | http://localhost:8025 |

Mailpit captura todos los emails de la app. Configuración en `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
```

---

## Roles y permisos

El campo `is_admin` (booleano) en la tabla `users` determina el acceso al panel.

**Crear el primer admin** (Tinker):
```bash
./vendor/bin/sail artisan tinker
```
```php
User::where('email', 'correo@ejemplo.com')->update(['is_admin' => true]);
```

O desde phpMyAdmin: `is_admin = 1`.

| Sección                          | Visitante | Usuario | Admin |
|----------------------------------|:---------:|:-------:|:-----:|
| Tienda, búsqueda, perfil público | Sí        | Sí      | Sí    |
| Likes, favoritos                 | No        | Sí      | Sí    |
| Chat y mensajes                  | No        | Sí      | Sí    |
| Publicar productos               | No        | Sí      | Sí    |
| Gestionar productos propios      | No        | Sí      | Sí    |
| Valorar transacciones            | No        | Sí      | Sí    |
| Mi perfil (editar datos/avatar)  | No        | Sí      | Sí    |
| Panel de administración          | No        | No      | Sí    |

---

## Rutas principales

### Tienda y productos

| Método | Ruta                                  | Descripción                          |
|--------|---------------------------------------|--------------------------------------|
| GET    | `/`                                   | Catálogo de productos                |
| GET    | `/producto/{slug}`                    | Detalle del producto                 |
| GET    | `/producto/{product}/editar`          | Editar producto (dueño)              |
| PUT    | `/producto/{product}`                 | Actualizar producto                  |
| DELETE | `/producto/{product}`                 | Eliminar producto                    |
| PATCH  | `/producto/{product}/reservar`        | Reservar (dueño)                     |
| PATCH  | `/producto/{product}/quitar-reserva`  | Cancelar reserva (dueño)             |
| PATCH  | `/producto/{product}/vendido`         | Marcar como vendido (dueño)          |
| PATCH  | `/producto/{product}/reactivar`       | Reactivar (dueño)                    |
| GET    | `/publicar`                           | Formulario de publicación            |
| POST   | `/publicar`                           | Guardar nuevo producto               |

### Usuario

| Método | Ruta                                  | Descripción                          |
|--------|---------------------------------------|--------------------------------------|
| GET    | `/mis-favoritos`                      | Productos con like                   |
| GET    | `/mis-productos`                      | Mis productos publicados             |
| GET    | `/mi-perfil`                          | Editar perfil (datos, avatar)        |
| GET    | `/usuarios/{user}`                    | Perfil público                       |
| GET    | `/mis-mensajes`                       | Lista de conversaciones              |
| GET    | `/chat/{product}`                     | Chat comprador-vendedor              |
| GET    | `/chat/{product}/vendedor/{buyer}`    | Hilo del vendedor con un comprador   |
| GET    | `/mensajes/no-leidos`                 | API: n.º de mensajes no leídos (JSON)|

### Admin (`/admin/`)

CRUD completo para productos, categorías y usuarios. Rutas destacadas:

| Método | Ruta                                         | Descripción                        |
|--------|----------------------------------------------|------------------------------------|
| GET    | `/admin/dashboard`                           | Panel con estadísticas             |
| GET    | `/admin/productos`                           | Lista de productos                 |
| GET    | `/admin/categorias`                          | Lista de categorías                |
| GET    | `/admin/usuarios`                            | Lista de usuarios                  |
| GET    | `/admin/usuarios/{user}`                     | Perfil detallado                   |
| PATCH  | `/admin/usuarios/{user}/alternar-admin`      | Promover/degradar admin            |
| GET    | `/admin/usuarios/{user}/conversacion/{product}` | Ver conversación (solo lectura) |
| GET    | `/admin/estadisticas`                        | Gráficas de estadísticas           |
| GET    | `/admin/perfil`                              | Perfil del administrador           |

---

## Backup y restauración

La aplicación incluye comandos personalizados para gestionar copias de seguridad de la base de datos y de las imágenes subidas.

### Crear un backup

```bash
./vendor/bin/sail artisan backup:database              # solo base de datos (.sql)
./vendor/bin/sail artisan backup:database --images      # base de datos + imágenes (.zip)
```

- **Sin `--images`**: genera `backup_YYYYMMDD_HHMMSS.sql` en `storage/backups/`.
- **Con `--images`**: genera `backup_YYYYMMDD_HHMMSS.zip` incluyendo el dump SQL y todo el contenido de `storage/app/public/` (avatars, productos, categorías).

Mantiene automáticamente solo los últimos 5 backups de cada tipo.

### Restaurar un backup

```bash
./vendor/bin/sail artisan backup:restore
```

Este comando es interactivo:
1. Te mostrará una lista de los backups disponibles en `storage/backups/`.
2. Selecciona el que desees restaurar.
3. El sistema restaurará automáticamente la base de datos y, si el backup incluye imágenes (.zip), también las descomprimirá y las pondrá en su lugar.

> **Aviso:** La restauración sobrescribe los datos actuales. Asegúrate de estar en el entorno correcto antes de proceder.

---

## Comandos útiles

```bash
./vendor/bin/sail up -d                          # Levantar contenedores
./vendor/bin/sail down                           # Parar contenedores
./vendor/bin/sail logs -f                        # Logs en tiempo real
./vendor/bin/sail artisan backup:database        # Crear backup
./vendor/bin/sail artisan backup:restore         # Restaurar backup
./vendor/bin/sail artisan app:generate-daily-message  # Mensaje motivacional
./vendor/bin/sail artisan cache:clear            # Limpiar cachés
```

---

## Problemas frecuentes en Windows

| Problema | Solución |
|----------|----------|
| Docker no arranca / "Cannot connect to Docker daemon" | Abre Docker Desktop, espera icono verde. Si falla: `wsl --update` en PowerShell admin y reinicia |
| `sail` da "No such file or directory" | Ejecuta primero el paso 2 (dependencias PHP) |
| `sail` da "Permission denied" | `chmod +x vendor/bin/sail` |
| Puerto 80 ocupado (IIS, Skype...) | Cambia en `compose.yaml`: `'8000:80'` y `APP_URL=http://localhost:8000` |
| Puerto 3306 ocupado (MySQL local) | Cambia en `compose.yaml`: `'3307:3306'` |
| Vite no detecta cambios | El proyecto debe estar en WSL2 (`~/...`), no en `/mnt/c/...` |
| `npm run dev` da EACCES | Ejecuta desde terminal WSL2, no CMD/PowerShell |
| Imágenes no aparecen | `./vendor/bin/sail artisan storage:link` |
| Assets 404 | `npm run build` o tener `npm run dev` corriendo |
| "Access denied for user 'sail'" | MySQL tarda en arrancar, espera 10 s y reintenta |
| "No application encryption key" | `./vendor/bin/sail artisan key:generate` |

---

## Despliegue en AWS Cloud9

### Requisitos de la instancia

- **Tipo:** Mínimo `t3.small` (2 GB RAM)
- **Disco:** Mínimo 20 GB (10 GB por defecto es insuficiente)

### Errores comunes en Cloud9

**docker-compose: command not found**
```bash
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose
```

**buildx version incompatible**
```bash
mkdir -p ~/.docker/cli-plugins
curl -L https://github.com/docker/buildx/releases/download/v0.17.1/buildx-v0.17.1.linux-amd64 -o ~/.docker/cli-plugins/docker-buildx
chmod +x ~/.docker/cli-plugins/docker-buildx
```

**no space left on device** (tras ampliar volumen en AWS)
```bash
sudo growpart /dev/xvda 1
sudo xfs_growfs -d /
```

### Instalación rápida en Cloud9

```bash
docker run --rm -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

### Configuración .env para AWS

- `APP_URL=http://<tu-ip-publica>` y `VITE_HMR_HOST=<tu-ip-publica>`
- `APP_DEBUG=false` para liberar recursos
- `SESSION_DRIVER=file` y `CACHE_STORE=file` para mayor velocidad
- Abrir puerto **80** (HTTP) en el Security Group. Si configuras HTTPS con nginx, también el **443**

---

## HTTPS y dominio en AWS

Configuración de HTTPS con **DuckDNS** (dominio gratuito), **nginx** como proxy inverso y **Let's Encrypt** para SSL.

> Las cuentas AWS Academy no permiten Route 53 ni CloudFront. Esta guía usa alternativas gratuitas.

### 1. Dominio con DuckDNS

1. Inicia sesión en [duckdns.org](https://www.duckdns.org)
2. Crea un dominio (ej: `venalia`) y asígnale la IP pública de tu EC2

### 2. Mover Sail al puerto 8000

Añade al `.env`:

```env
APP_PORT=8000
APP_URL=https://venalia.duckdns.org
ASSET_URL=https://venalia.duckdns.org
```

```bash
./vendor/bin/sail down && ./vendor/bin/sail up -d
curl -I http://localhost:8000   # verificar
```

### 3. Instalar nginx

```bash
sudo yum update -y
sudo yum install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

### 4. Certificado SSL

```bash
sudo yum install -y certbot
sudo pip3 install certbot-nginx
sudo systemctl stop nginx
sudo certbot certonly --standalone -d venalia.duckdns.org --non-interactive --agree-tos -m tu@email.com
sudo systemctl start nginx
```

> Si falla con error CAA, actualiza el TXT record en DuckDNS:
> ```bash
> curl "https://www.duckdns.org/update?domains=venalia&token=TU_TOKEN&txt=VALOR_QUE_PIDA_CERTBOT"
> ```

### 5. Configurar nginx como proxy HTTPS

```bash
sudo tee /etc/nginx/conf.d/venalia.conf > /dev/null << 'EOF'
server {
    listen 80;
    server_name venalia.duckdns.org;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl;
    server_name venalia.duckdns.org;

    ssl_certificate /etc/letsencrypt/live/venalia.duckdns.org/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/venalia.duckdns.org/privkey.pem;

    location /mailpit {
        proxy_pass http://localhost:8025;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    location /phpmyadmin/ {
        proxy_pass http://localhost:8080/;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    location / {
        proxy_pass http://localhost:8000;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
EOF
```

```bash
sudo nginx -t && sudo systemctl reload nginx
```

Para que Laravel genere URLs HTTPS detrás del proxy, añade en `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->trustProxies(at: '*');
})
```

### 6. Acceso con HTTPS

| Servicio   | URL                                       |
|------------|-------------------------------------------|
| Aplicación | `https://venalia.duckdns.org`             |
| Mailpit    | `https://venalia.duckdns.org/mailpit`     |
| phpMyAdmin | `https://venalia.duckdns.org/phpmyadmin/` |

Para phpMyAdmin y Mailpit bajo subpath, añade en `compose.yaml`:

```yaml
phpmyadmin:
    environment:
        PMA_ABSOLUTE_URI: 'https://venalia.duckdns.org/phpmyadmin/'
mailpit:
    environment:
        MP_WEBROOT: '/mailpit'
```

### Renovación del certificado

Los certificados expiran a los 90 días:

```bash
sudo systemctl stop nginx
sudo certbot renew
sudo systemctl start nginx
```

### Cuando cambia la IP (sesiones AWS Academy)

1. Comprueba la nueva IP: `curl ifconfig.me`
2. Actualiza la IP en [duckdns.org](https://www.duckdns.org)
3. Levanta Sail y nginx:
   ```bash
   ./vendor/bin/sail up -d
   sudo systemctl start nginx
   ```

> El certificado SSL no se ve afectado — es válido por dominio, no por IP.

---

<p align="center"><strong>Creado por Francisco Aybar</strong></p>
