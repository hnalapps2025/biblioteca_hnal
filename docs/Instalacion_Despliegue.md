# GUÍA DE INSTALACIÓN Y DESPLIEGUE EN PRODUCCIÓN
## BIBLIOTECA DIGITAL INSTITUCIONAL

---

## 1. INTRODUCCIÓN Y REQUISITOS DE INFRAESTRUCTURA

El presente documento detalla la arquitectura, preparación del servidor y despliegue del sistema **Biblioteca Digital Institucional** en un entorno empresarial con sistema operativo Linux Ubuntu Server y base de datos Microsoft SQL Server.

### Especificaciones de Servidor Recomendadas

#### Servidor de Aplicaciones Web (Laravel 13 + PHP 8.4)
- **Sistema Operativo:** Ubuntu Server 22.04 LTS o 24.04 LTS (64-bit).
- **Procesador:** Mínimo 2 vCPU (recomendado 4 vCPU en alta concurrencia).
- **Memoria RAM:** Mínimo 4 GB (recomendado 8 GB).
- **Almacenamiento:** 50 GB SSD para sistema y código base, más volumen dedicado para el repositorio privado de documentos PDF (dimensionado según el volumen de publicaciones).
- **Servidor Web:** Nginx 1.24+ o Apache 2.4 con módulo `mpm_event` y PHP-FPM.

#### Servidor de Base de Datos (Microsoft SQL Server)
- **Versión:** Microsoft SQL Server 2017, 2019 o 2022 (Standard o Enterprise).
- **Protocolo de Red:** TCP/IP habilitado en el puerto estándar `1433`.
- **Modo de Autenticación:** Mixto (Autenticación de Windows y Autenticación de SQL Server).
- **Collation:** `Modern_Spanish_CI_AS` o `Latin1_General_CI_AS`.

---

## 2. INSTALACIÓN DE DEPENDENCIAS EN UBUNTU SERVER

### 2.1 Actualización del Sistema
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y curl wget git unzip zip software-properties-common ca-certificates apt-transport-https lsb-release
```

### 2.2 Instalación de PHP 8.4 y Módulos Necesarios
```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.4 php8.4-cli php8.4-fpm php8.4-common php8.4-curl php8.4-mbstring php8.4-xml php8.4-zip php8.4-bcmath php8.4-intl php8.4-gd php8.4-soap php8.4-dev unixodbc-dev
```

### 2.3 Instalación de Drivers Oficiales Microsoft ODBC y PHP SQLSRV
Microsoft proporciona controladores certificados para conectar PHP con SQL Server:

```bash
# Agregar repositorio oficial de Microsoft
curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | sudo gpg --dearmor -o /usr/share/keyrings/microsoft-prod.gpg
curl -fsSL https://packages.microsoft.com/config/ubuntu/$(lsb_release -rs)/prod.list | sudo tee /etc/apt/sources.list.d/mssql-release.list

sudo apt update
sudo ACCEPT_EULA=Y apt install -y msodbcsql18 mssql-tools18
echo 'export PATH="$PATH:/opt/mssql-tools18/bin"' >> ~/.bashrc
source ~/.bashrc

# Instalar extensiones PHP SQLSRV y PDO_SQLSRV
sudo pecl install sqlsrv
sudo pecl install pdo_sqlsrv

# Habilitar extensiones en la configuración de PHP
sudo bash -c "echo 'extension=sqlsrv.so' > /etc/php/8.4/mods-available/sqlsrv.ini"
sudo bash -c "echo 'extension=pdo_sqlsrv.so' > /etc/php/8.4/mods-available/pdo_sqlsrv.ini"

sudo phpenmod sqlsrv pdo_sqlsrv
sudo systemctl restart php8.4-fpm
```

Verifique la correcta carga de los módulos ejecutando:
```bash
php -m | grep sqlsrv
# Salida esperada:
# pdo_sqlsrv
# sqlsrv
```

### 2.4 Instalación de Composer
```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php --install-dir=/usr/local/bin --filename=composer
php -r "unlink('composer-setup.php');"
composer --version
```

---

## 3. INSTALACIÓN Y CONFIGURACIÓN DEL APLICATIVO

### 3.1 Clonación o Despliegue del Código
```bash
sudo mkdir -p /var/www/biblioteca-digital
sudo chown -R $USER:www-data /var/www/biblioteca-digital
cd /var/www/biblioteca-digital

# Copiar el código del repositorio
git clone <url-del-repositorio> .
```

### 3.2 Instalación de Dependencias de Producción
```bash
composer install --no-dev --optimize-autoloader --no-interaction
```

### 3.3 Configuración de Variables de Entorno (`.env`)
Copie la plantilla de configuración e ingrese los parámetros de su entorno institucional:
```bash
cp .env.example .env
nano .env
```

Parámetros clave para producción:
```env
APP_NAME="Biblioteca Digital Institucional"
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=America/Lima
APP_URL=https://biblioteca.institucion.gob.pe

# Conexión a Microsoft SQL Server
DB_CONNECTION=sqlsrv
DB_HOST=192.168.36.166
DB_PORT=1433
DB_DATABASE=biblioteca_digital
DB_USERNAME=sa
DB_PASSWORD="TuPasswordSeguro123!"
DB_ENCRYPT=no
DB_TRUST_SERVER_CERTIFICATE=true

# Almacenamiento y Colas
FILESYSTEM_DISK=private
QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database

# Parámetros Institucionales
AUTH_MAX_LOGIN_ATTEMPTS=5
AUTH_LOCKOUT_MINUTES=15
MAX_DOCUMENT_SIZE_MB=50
```

### 3.4 Generación de Llave Criptográfica y Migraciones
```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
```

### 3.5 Permisos y Estructura de Almacenamiento Privado
El sistema almacena portadas públicas en `storage/app/public` y documentos PDF confidenciales en `storage/app/private`:
```bash
php artisan storage:link

sudo chown -R www-data:www-data /var/www/biblioteca-digital/storage
sudo chown -R www-data:www-data /var/www/biblioteca-digital/bootstrap/cache
sudo chmod -R 775 /var/www/biblioteca-digital/storage
sudo chmod -R 775 /var/www/biblioteca-digital/bootstrap/cache
```

---

## 4. CONFIGURACIÓN DEL SERVIDOR WEB (NGINX + HTTPS)

Cree el archivo de configuración de Nginx:
```bash
sudo nano /etc/nginx/sites-available/biblioteca-digital
```

Contenido recomendado:
```nginx
server {
    listen 80;
    server_name biblioteca.institucion.gob.pe;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name biblioteca.institucion.gob.pe;

    root /var/www/biblioteca-digital/public;
    index index.php index.html;

    # Certificados SSL / TLS
    ssl_certificate /etc/ssl/certs/biblioteca_institucion.crt;
    ssl_certificate_key /etc/ssl/private/biblioteca_institucion.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Tamaño máximo de subida para documentos PDF institucionales
    client_max_body_size 60M;

    # Encabezados de Seguridad
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Proteger archivos ocultos y sensibles
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Habilite el sitio y reinicie Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/biblioteca-digital /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 5. COLAS DE PROCESAMIENTO EN SEGUNDO PLANO (SUPERVISOR)

Para procesar correos electrónicos, generación de marcas de agua e indexación sin bloquear a los usuarios:

```bash
sudo apt install -y supervisor
sudo nano /etc/supervisor/conf.d/biblioteca-worker.conf
```

Contenido del archivo:
```ini
[program:biblioteca-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/biblioteca-digital/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/biblioteca-digital/storage/logs/worker.log
stopwaitsecs=3600
```

Habilitar el proceso:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start biblioteca-worker:*
```

---

## 6. PROGRAMADOR DE TAREAS (CRON)

Configure la ejecución programada de Laravel:
```bash
sudo crontab -u www-data -e
```

Agregue la siguiente línea:
```cron
* * * * * cd /var/www/biblioteca-digital && php artisan schedule:run >> /dev/null 2>&1
```

---

## 7. OPTIMIZACIÓN FINAL DE PRODUCCIÓN

Antes de abrir el acceso a los usuarios, compile las rutas, vistas y configuraciones en memoria:
```bash
cd /var/www/biblioteca-digital
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

---

## 8. CREDENCIALES POR DEFECTO PARA AMBIENTES DE DESARROLLO Y PRUEBAS

> **ADVERTENCIA:** Estas cuentas se crean automáticamente con el seeder `BibliotecaDigitalSeeder` para verificación inicial. En ambientes de producción definitiva, modifique las contraseñas o genere administradores únicos mediante Artisan.

| Perfil | Correo Electrónico | Contraseña Inicial | Rol | Estado |
| :--- | :--- | :--- | :--- | :--- |
| **Administrador** | `admin@institucion.gob.pe` | `Password123!` | ADMINISTRADOR | Activo y Verificado |
| **Lector de Pruebas** | `lector@institucion.gob.pe` | `Password123!` | LECTOR | Activo y Verificado |
| **Lector No Verificado**| `lector.nuevo@institucion.gob.pe` | `Password123!` | LECTOR | Pendiente de Verificación |
