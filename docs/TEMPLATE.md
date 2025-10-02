# 🚀 Template: Laravel + Vue.js + Jetstream

Este es un proyecto base/template para crear aplicaciones web modernas con Laravel, Vue.js y Jetstream.

## ✨ ¿Qué está incluido?

### 🛠️ Stack Tecnológico
- **Laravel 12** - Framework PHP moderno
- **Vue.js 3** - Framework frontend reactivo
- **Jetstream** - Kit de autenticación completo
- **Inertia.js** - Conecta Laravel con Vue sin API
- **Tailwind CSS** - Framework CSS utility-first
- **Vite** - Build tool rápido y moderno

### 🌟 Funcionalidades Preconfiguradas
- ✅ **Autenticación completa** (login, password reset, 2FA)
- ✅ **Sistema cerrado** (sin registro público)
- ✅ **Interfaz en español** (100% traducida)
- ✅ **Usuarios predeterminados** (admin y test)
- ✅ **Desarrollo optimizado** (un comando ejecuta todo)
- ✅ **Responsive design** (móvil y desktop)

### 🔧 Configuraciones Incluidas
- Idioma español por defecto
- Base de datos SQLite (lista para usar)
- Seeders con usuarios administrativos
- Scripts npm optimizados
- Traducciones completas
- Documentación completa

## 🚀 Cómo usar este template

### Opción 1: Usar como Template de GitHub
1. Haz clic en "Use this template" en GitHub
2. Crea tu nuevo repositorio
3. Clona el nuevo repositorio
4. Sigue la [guía de instalación](./INSTALL.md)

### Opción 2: Clonar directamente
```bash
# Clonar el proyecto
git clone https://github.com/myzaptech/base_proyecto.git mi-nuevo-proyecto
cd mi-nuevo-proyecto

# Cambiar el origen remoto
git remote set-url origin https://github.com/tu-usuario/tu-nuevo-proyecto.git

# Seguir instalación
composer install
npm install --legacy-peer-deps
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
```

## 📝 Personalización Recomendada

### 1. Configuración Básica
```bash
# Cambiar nombre de la aplicación
# En .env
APP_NAME="Mi Nueva Aplicación"
```

### 2. Usuarios Administrativos
```bash
# Editar database/seeders/UserSeeder.php
# Cambiar email y contraseña del admin
```

### 3. Branding
- Logo: `resources/js/Components/ApplicationLogo.vue`
- Colores: `tailwind.config.js`
- Nombre: `config/app.php`

### 4. Base de Datos
- SQLite (predeterminado): Ya configurado
- MySQL/PostgreSQL: Cambiar en `.env`

## 📚 Documentación Incluida

- **[README.md](../README.md)** - Documentación principal completa
- **[docs/README.md](./README.md)** - Índice de toda la documentación
- **[INSTALL.md](./INSTALL.md)** - Guía de instalación rápida  
- **[PROJECT-CONFIG.md](./PROJECT-CONFIG.md)** - Configuraciones técnicas detalladas
- **[TEMPLATE.md](./TEMPLATE.md)** - Esta guía del template
- **[PROYECTO-COMPLETADO.md](./PROYECTO-COMPLETADO.md)** - Resumen final y casos de uso

## 🎯 Casos de Uso Ideales

- Sistemas administrativos
- Dashboards empresariales
- Aplicaciones web internas
- Sistemas de gestión
- Prototipos rápidos
- Proyectos que requieren autenticación robusta

## 🚨 Antes de Producción

1. **Cambiar credenciales por defecto**
2. **Configurar correo electrónico** (SMTP)
3. **Configurar base de datos** (MySQL/PostgreSQL)
4. **Actualizar configuraciones de seguridad**
5. **Personalizar marca y diseño**

## 🤝 Contribuir

Si encuentras mejoras para este template:

1. Fork el repositorio
2. Crea una rama para tu feature
3. Haz commit de tus cambios
4. Push a la rama
5. Abre un Pull Request

## 📄 Licencia

MIT License - Úsalo libremente en proyectos comerciales y personales.

---

**¿Necesitas ayuda?** Revisa la documentación o abre un issue en GitHub.
