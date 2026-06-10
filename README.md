# 🧾 Escáner de Gastos Inteligente con IA (Laravel 11 + Google Gemini API)

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%208.2-blue.svg)](https://php.net)
[![Gemini API](https://img.shields.io/badge/Google%20Gemini-1.5%2F2.0%2F3.5%20Flash-blueviolet.svg)](https://aistudio.google.com/)
[![Database](https://img.shields.io/badge/Database-SQLite-003B57.svg)](https://sqlite.org)

Este es un proyecto moderno desarrollado en **Laravel 11** para automatizar el registro de gastos a partir del análisis inteligente de recibos o facturas mediante la **API de Google Gemini**. 

La aplicación procesa las imágenes **completamente en memoria (al vuelo)** sin guardar archivos en el almacenamiento físico del servidor local, lo cual optimiza el rendimiento y refuerza la privacidad de la información.

---

## ⚡ Características Principales

*   **Lectura Multimodal al Vuelo:** Carga y conversión de la imagen a Base64 en memoria (sin usar el almacenamiento en disco del servidor).
*   **Integración con Gemini API (`v1beta`):** Conexión HTTP directa mediante el Facade `Http` de Laravel apuntando al alias `gemini-flash-latest` (el cual resuelve al modelo Gemini 1.5 Flash).
*   **Esquema JSON Forzado:** Utiliza la configuración `responseMimeType: application/json` nativa de la API de Gemini para asegurar una respuesta JSON pura sin bloques markdown (` ```json `).
*   **Confirmación de Datos:** Interfaz interactiva que permite al usuario revisar, editar y validar la información extraída (comercio, total, fecha, categoría) antes de guardarla.
*   **Diseño Premium y Moderno:** Interfaz de usuario responsiva maquetada con **Tailwind CSS**, tipografía **Outfit** de Google Fonts, alertas dinámicas y un spinner de carga que bloquea la pantalla con efectos de desenfoque durante el análisis.
*   **Base de Datos SQLite:** Estructura de base de datos ligera, con ordenación descendente y casting tipado para montos decimales y fechas en el modelo Eloquent `Expense`.
*   **Try-Catch y Logs Robustos:** Manejo de excepciones en caso de caída de red, fallos en la API o claves expiradas, logueando los detalles técnicos y guiando al usuario con alertas amigables en la interfaz.
*   **Suite de Pruebas Completa:** Feature tests automatizados usando la funcionalidad de simulación `Http::fake` de Laravel para validar el flujo completo sin consumir cuotas de API.

---

## ⚙️ Requisitos del Sistema

*   **PHP:** `>= 8.2` (con las extensiones `pdo_sqlite` y `sqlite3` habilitadas en tu `php.ini`).
*   **Composer:** Gestor de dependencias de PHP.
*   **Google Gemini API Key:** Clave gratuita o de pago obtenida en [Google AI Studio](https://aistudio.google.com/).

---

## 🚀 Instalación y Configuración

Sigue estos sencillos pasos para desplegar el proyecto localmente:

### 1. Clonar el repositorio
```bash
git clone https://github.com/tu-usuario/analisis-recibo.git
cd analisis-recibo
```

### 2. Instalar dependencias de Composer
```bash
composer install
```

### 3. Configurar variables de entorno
Copia el archivo de ejemplo para crear tu configuración local:
```bash
cp .env.example .env
```

Genera la clave única de encriptación de la aplicación Laravel:
```bash
php artisan key:generate
```

### 4. Configurar la API Key de Gemini
Abre tu archivo `.env` recién creado y define tus credenciales de Gemini:
```env
# Gemini API Configuration
GEMINI_API_KEY=tu_api_key_aqui
GEMINI_BASE_URL=https://generativelanguage.googleapis.com/v1beta
GEMINI_MODEL=gemini-flash-latest
```

### 5. Crear la Base de Datos y ejecutar Migraciones
Crea el archivo de base de datos SQLite (en Windows / Powershell):
```powershell
New-Item -Path database\database.sqlite -ItemType File
```
*(En Linux/macOS puedes usar: `touch database/database.sqlite`)*

Luego, ejecuta las migraciones para construir las tablas necesarias:
```bash
php artisan migrate
```

### 6. Iniciar el Servidor de Desarrollo
Inicia el servidor local de Laravel:
```bash
php artisan serve
```

Abre en tu navegador la dirección: [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 🧪 Pruebas Automatizadas

El proyecto incluye pruebas integradas para certificar la estabilidad de la lógica de procesamiento y base de datos. Para ejecutarlas ejecuta:

```bash
php artisan test
```

Estas pruebas utilizan la técnica de simulación (mocking) para emular la respuesta de Google Gemini de forma local e instantánea.

---

## 🔒 Seguridad y Confidencialidad (.gitignore)

Para evitar la subida accidental de información confidencial y credenciales sensibles a repositorios públicos como GitHub, el proyecto tiene configuradas las siguientes reglas en su archivo `.gitignore`:

*   **Credenciales Privadas (`.env`):** Nunca se subirá el archivo `.env` que almacena tu clave de API `GEMINI_API_KEY` ni tu clave de encriptación de Laravel `APP_KEY`.
*   **Bases de Datos Locales (`database/*.sqlite`):** Evita comprometer los datos de prueba u otros registros de la base de datos SQLite local (`database.sqlite`).
*   **Archivos Temporales y Cachés:** Se ignoran carpetas del sistema, dependencias (`vendor`, `node_modules`) y cachés de pruebas para mantener el repositorio limpio.
