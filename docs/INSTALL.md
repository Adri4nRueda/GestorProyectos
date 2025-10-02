# 🚀 Guía de Instalación Rápida

## Comandos de Instalación

```bash
# 1. Instalar dependencias
composer install
npm install --legacy-peer-deps

# 2. Configurar aplicación
cp .env.example .env
php artisan key:generate

# 3. Configurar base de datos
php artisan migrate
php artisan db:seed

# 4. Iniciar desarrollo
npm run dev
```

## ✅ Acceso al Sistema

- **URL**: http://127.0.0.1:8000/login
- **Usuario**: `admin@sistema.com`
- **Contraseña**: `admin123`

## 🔧 Comandos Útiles

| Comando | Función |
|---------|---------|
| `npm run dev` | Inicia todo (backend + frontend) |
| `npm run build` | Compilar para producción |
| `php artisan migrate:fresh --seed` | Resetear BD y datos |

¡Listo para usar! 🎉
