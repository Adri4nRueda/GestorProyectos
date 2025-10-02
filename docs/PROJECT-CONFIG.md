# 📋 Configuraciones del Proyecto

## 🔧 Configuración Actual

### Sistema de Autenticación
- ✅ **Registro público**: DESHABILITADO (sistema cerrado)
- ✅ **Login**: Habilitado
- ✅ **Recuperación de contraseña**: Habilitada
- ✅ **2FA**: Disponible
- ✅ **Gestión de perfil**: Completa

### Idioma
- 🌍 **Idioma principal**: Español (es)
- 🌍 **Fallback**: Español (es)
- 📝 **Traducción**: Interfaz 100% en español

### Stack Tecnológico
- ⚡ **Laravel**: v12.32.5
- ⚡ **Vue.js**: v3.3.13
- ⚡ **Inertia.js**: v2.0
- ⚡ **Tailwind CSS**: v3.4.0
- ⚡ **Vite**: v7.1.7

## 👥 Usuarios Predeterminados

```
Administrador:
- Email: admin@sistema.com
- Contraseña: admin123
- Verificado: ✅

Usuario de Prueba:
- Email: test@sistema.com
- Contraseña: test123
- Verificado: ✅
```

## 🛠️ Scripts de package.json

```json
{
  "scripts": {
    "dev": "concurrently \"npm run dev:frontend\" \"npm run dev:backend\" --names \"VITE,ARTISAN\" --prefix-colors \"blue,green\"",
    "dev:frontend": "vite",
    "dev:backend": "php artisan serve",
    "dev:backend-only": "php artisan serve",
    "dev:frontend-only": "vite",
    "build": "vite build"
  }
}
```

## 📁 Archivos Importantes

### Configuración
- `.env` - Variables de entorno
- `config/app.php` - Configuración de idioma (líneas 81-83)
- `config/fortify.php` - Registro deshabilitado (línea 107)

### Base de Datos
- `database/seeders/UserSeeder.php` - Usuarios predeterminados
- `database/seeders/DatabaseSeeder.php` - Configuración de seeders

### Frontend
- `resources/js/Pages/Auth/Login.vue` - Página de login traducida
- `resources/js/Layouts/AppLayout.vue` - Layout principal traducido
- `resources/js/Components/Welcome.vue` - Dashboard traducido

## 🔒 Seguridad

### Características Deshabilitadas
- Registro público de usuarios
- Rutas de registro (`/register` retorna 404)

### Características Habilitadas
- Autenticación con email/password
- Recuperación de contraseña
- Autenticación de dos factores
- Gestión de sesiones
- API Tokens (opcional)

## 🚀 URLs del Sistema

```
Desarrollo:
- Backend: http://127.0.0.1:8000
- Frontend: http://localhost:5173

Páginas principales:
- Login: /login
- Dashboard: /dashboard
- Perfil: /user/profile
- Recuperar contraseña: /forgot-password
- API Tokens: /user/api-tokens
```

## 📦 Dependencias Instaladas

### PHP (Composer)
- laravel/jetstream
- laravel/fortify
- laravel/sanctum
- inertiajs/inertia-laravel
- tightenco/ziggy
- laravel-lang/common (traducciones)

### JavaScript (npm)
- vue@^3.3.13
- @inertiajs/vue3@^2.0
- @vitejs/plugin-vue@^5.0.0
- tailwindcss@^3.4.0
- concurrently@^9.2.1 (para desarrollo)
