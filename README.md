# 🚀 Laravel + Vue.js + Jetstream - Base Project Template

Sistema web moderno construido con **Laravel 12**, **Vue.js 3** y **Jetstream**. Completamente traducido al español y configurado como sistema cerrado con funcionalidades de autenticación avanzadas.

## ✨ Características Principales

- 🔐 **Sistema Cerrado** - Sin registro público, solo administradores crean usuarios
- �🇸 **Interfaz en Español** - 100% traducida y localizada
- ⚡ **Stack Moderno** - Laravel 12 + Vue.js 3 + Inertia.js + Tailwind CSS
- 🛠️ **Desarrollo Optimizado** - Un comando ejecuta backend y frontend simultáneamente
- 📱 **Responsive** - Diseño adaptable a todos los dispositivos
- 🎯 **Listo para usar** - Configuración completa y usuarios predefinidos

## 🚀 Instalación Rápida

```bash
# 1. Instalar dependencias
composer install
npm install --legacy-peer-deps

# 2. Configurar aplicación
cp .env.example .env
php artisan key:generate

# 3. Configurar base de datos
php artisan migrate --seed

# 4. Iniciar desarrollo
npm run dev
```

## 🎯 Acceso al Sistema

- **URL**: http://127.0.0.1:8000/login
- **Admin**: admin@sistema.com / admin123
- **Test**: test@sistema.com / test123

## 📚 Documentación Completa

Encuentra toda la documentación detallada en la carpeta [`docs/`](./docs/):

| Documento | Descripción |
|-----------|-------------|
| 📖 [**Documentación Principal**](./docs/README.md) | Índice completo de toda la documentación |
| ⚡ [**Guía de Instalación**](./docs/INSTALL.md) | Instalación paso a paso (rápida) |
| 🔧 [**Configuración Técnica**](./docs/PROJECT-CONFIG.md) | Detalles técnicos y configuraciones |
| 🎯 [**Guía de Template**](./docs/TEMPLATE.md) | Cómo usar este proyecto como template |
| ✅ [**Proyecto Completado**](./docs/PROYECTO-COMPLETADO.md) | Resumen final y casos de uso |

## 💻 Comandos Útiles

| Comando | Función |
|---------|---------|
| `npm run dev` | Inicia todo (backend + frontend) |
| `npm run build` | Compilar para producción |
| `php artisan migrate:fresh --seed` | Resetear BD y datos |

## 🛠️ Stack Tecnológico

- **Backend**: Laravel 12 + Jetstream + Fortify
- **Frontend**: Vue.js 3 + Inertia.js + Tailwind CSS
- **Build Tool**: Vite
- **Base de Datos**: SQLite (configurable a MySQL/PostgreSQL)

## 🎯 Casos de Uso Ideales

- Sistemas administrativos empresariales
- Dashboards de control y gestión
- Aplicaciones web internas
- Prototipos rápidos de alta calidad
- Proyectos que requieren autenticación robusta

## 📄 Licencia

MIT License - Úsalo libremente en proyectos comerciales y personales.
