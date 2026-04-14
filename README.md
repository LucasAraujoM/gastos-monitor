# Gastos Monitor - Filament Mobile App

Una aplicación móvil para el seguimiento y gestión personal de gastos, construida con Laravel, Filament PHP y NativePHP.

## 🚀 Características Principales

Esta aplicación está diseñada con un enfoque prioritario en la experiencia móvil (Mobile First), ofreciendo una interfaz limpia y rápida para registrar los gastos del día a día.

- **Dashboard Interactivo:** Resumen en tiempo real de los gastos de hoy y del mes, con gráficos y comparativas mensuales.
- **Registro Rápido de Gastos:** Un botón de acceso rápido en el dashboard para registrar gastos al instante sin navegar por menús.
- **Gestión de Categorías:** Crea y administra categorías de gastos con íconos personalizados para una rápida identificación visual (utilizando `guava/filament-icon-picker`).
- **Historial Detallado:** Listado completo y filtrable de todos los gastos registrados.
- **Navegación Móvil:** Interfaz adaptada para dispositivos móviles con una barra de navegación inferior (`MobileBottomNav`) y ajustes específicos para áreas seguras (safe areas).
- **Soporte Nativo:** Construido para ser compilado y ejecutado como una aplicación móvil nativa a través de NativePHP.

## 🛠️ Tecnologías Utilizadas

- **[Laravel 13+](https://laravel.com/):** El framework de PHP backend sólido y escalable.
- **[Filament PHP 5+](https://filamentphp.com/):** Para la creación rápida de paneles de administración y formularios potentes.
- **[NativePHP 3+](https://nativephp.com/):** Para empaquetar y construir la aplicación como un ejecutable móvil (Android/iOS).
- **Tailwind CSS:** Para el diseño personalizado y adaptaciones responsivas.
- **SQLite:** Base de datos ligera y portátil por defecto.

## 📦 Plugins y Dependencias Clave

- `nativephp/mobile`: Paquete principal para la integración móvil.
- `hammadzafar05/mobile-bottom-nav`: Implementación de la barra de navegación inferior en Filament.
- `guava/filament-icon-picker`: Selector visual de íconos para las categorías.
- `endroid/qr-code`: Soporte para generación de códigos QR.

## ⚙️ Requisitos del Sistema

Para el entorno de desarrollo y compilación móvil, asegúrate de tener:

- PHP 8.3 o superior.
- Composer.
- Node.js y NPM.
- [Android Studio](https://developer.android.com/studio) y Android SDK (para compilación de Android a través de NativePHP). Asegúrate de tener las variables de entorno ADB y GRADLE_HOME configuradas correctamente.


## 📱 Desarrollo Móvil con NativePHP

- Para iniciar el servidor de desarrollo local y previsualizar la app:
  ```bash
  php artisan native:serve
  ```
- Para construir la versión de Android (APK):
  ```bash
  php artisan native:build android
  ```
  *(Nota: Requiere configuración previa del SDK de Android y NativePHP según lo definido en `config/nativephp.php`).*

## 🎨 Ajustes UI/UX (Móvil)

El archivo de configuración principal de la interfaz visual (`AdminPanelProvider.php`) cuenta con diversas inyecciones de CSS orientadas a optimizar la experiencia en pantallas reducidas:
- Eliminación del Topbar nativo de Filament en móviles.
- Inyección de padding superior para respetar el área de notificaciones (`env(safe-area-inset-top)`).
- Aumento en la zona táctil (touch target) de los elementos del menú lateral y general.

