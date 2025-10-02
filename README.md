# 🚀 Laravel Jetstream + Vue.js - Sistema de Gestión

Sistema web moderno construido con Laravel 12, Vue.js 3, Jetstream y Tailwind CSS. Completamente traducido al español y configurado como sistema cerrado con funcionalidades de autenticación avanzadas.

## ✨ Características

- 🔐 **Sistema Cerrado**: Registro público deshabilitado por seguridad
- 👤 **Autenticación Completa**: Login, recuperación de contraseña, 2FA
- 🌍 **Interfaz en Español**: Completamente traducida
- ⚡ **Stack Moderno**: Laravel 12 + Vue.js 3 + Inertia.js + Tailwind CSS
- 🛠️ **Desarrollo Optimizado**: Un comando ejecuta backend y frontend
- 📱 **Responsive**: Diseño adaptable a dispositivos móviles

## 📋 Requisitos Previos

Asegúrate de tener instalado:

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.0 y **npm**
- **Base de datos** (SQLite incluida por defecto)

## 🚀 Instalación y Configuración

### 1️⃣ Clonar el Proyecto
```bash
git clone [URL_DEL_REPOSITORIO]
cd laravel-jetstream-vue
```

### 2️⃣ Instalar Dependencias de PHP
```bash
composer install
```

### 3️⃣ Instalar Dependencias de Node.js
```bash
npm install --legacy-peer-deps
```

### 4️⃣ Configurar Variables de Entorno
```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

### 5️⃣ Configurar Base de Datos
```bash
# Ejecutar migraciones
php artisan migrate

# Poblar con usuarios iniciales
php artisan db:seed
```

## 🎯 Iniciar el Proyecto

### Comando Único (Recomendado)
Ejecuta backend y frontend simultáneamente:
```bash
npm run dev
```

Esto iniciará:
- **Backend (Laravel)**: http://127.0.0.1:8000
- **Frontend (Vite)**: http://localhost:5173

### Comandos Individuales
Si necesitas ejecutar servicios por separado:

```bash
# Solo backend
npm run dev:backend

# Solo frontend
npm run dev:frontend

# Solo compilar para producción
npm run build
```

## 👥 Usuarios Predeterminados

El sistema viene con usuarios preconfigurados:

| Tipo | Email | Contraseña | Descripción |
|------|-------|------------|-------------|
| **Admin** | `admin@sistema.com` | `admin123` | Usuario administrador |
| **Test** | `test@sistema.com` | `test123` | Usuario de prueba |

## 📂 Estructura del Proyecto

```
laravel-jetstream-vue/
├── app/                    # Lógica de la aplicación Laravel
├── resources/js/           # Componentes Vue.js e Inertia.js
│   ├── Components/         # Componentes reutilizables
│   ├── Layouts/           # Layouts de página
│   └── Pages/             # Páginas de la aplicación
├── routes/                # Rutas de la aplicación
├── database/              # Migraciones y seeders
└── public/                # Assets compilados
```

## 🔧 Scripts Disponibles

| Comando | Descripción |
|---------|-------------|
| `npm run dev` | Inicia desarrollo completo (backend + frontend) |
| `npm run dev:backend` | Solo servidor Laravel |
| `npm run dev:frontend` | Solo servidor Vite |
| `npm run build` | Compila assets para producción |
| `php artisan serve` | Solo servidor Laravel |
| `php artisan migrate` | Ejecuta migraciones de BD |
| `php artisan db:seed` | Pobla la base de datos |

## 🌐 URLs de Acceso

- **Aplicación**: http://127.0.0.1:8000
- **Login**: http://127.0.0.1:8000/login
- **Dashboard**: http://127.0.0.1:8000/dashboard
- **Perfil**: http://127.0.0.1:8000/user/profile

## 🛠️ Funcionalidades Incluidas

### ✅ Autenticación
- Inicio de sesión
- Recuperación de contraseña
- Autenticación de dos factores (2FA)
- Gestión de sesiones de navegador

### ✅ Gestión de Perfil
- Actualización de información personal
- Cambio de contraseña
- Gestión de foto de perfil
- API Tokens

### ✅ Seguridad
- Sistema cerrado (sin registro público)
- Validaciones de seguridad
- Protección CSRF
- Encriptación de contraseñas

## 🐛 Solución de Problemas

### Error de dependencias de npm
```bash
npm install --legacy-peer-deps
```

### Base de datos no encontrada
```bash
php artisan migrate:fresh --seed
```

### Assets no se cargan
```bash
npm run build
```

### Puerto ocupado
Cambia el puerto en el archivo `.env`:
```
APP_URL=http://localhost:8001
```

## 🔧 Desarrollo

### Hot Reload
Los cambios en archivos Vue.js se reflejan automáticamente gracias a Vite.

### Agregar Nuevos Usuarios
```bash
php artisan tinker
```
```php
User::create([
    'name' => 'Nuevo Usuario',
    'email' => 'usuario@ejemplo.com',
    'password' => Hash::make('contraseña123'),
    'email_verified_at' => now(),
]);
```

## 📚 Tecnologías Utilizadas

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Vue.js 3, Inertia.js
- **Estilos**: Tailwind CSS
- **Build Tool**: Vite
- **Base de Datos**: SQLite (configurable)
- **Autenticación**: Laravel Jetstream + Fortify

## 📄 Licencia

Este proyecto está bajo la Licencia MIT.
