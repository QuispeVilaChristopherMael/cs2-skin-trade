<div align="center">

# 🔫 cs2-skin-trade

**Plataforma Web para la Gestión, Inventario y Comercio de Skins de Counter-Strike 2**

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

</div>

---

## 📌 Descripción del Proyecto

**cs2-skin-trade** es una aplicación web full-stack desarrollada en **Laravel** y contenedorizada mediante **Docker (Laravel Sail)**. El sistema permite a los usuarios gestionar su inventario personal de *skins* de Counter-Strike 2, explorar un catálogo maestro alimentado desde una API pública externa y publicar ofertas de comercio/intercambio en un mercado interno.

---

## 👥 Equipo de Desarrollo y Roles

| Integrante | Rol Principal | Funciones Realizadas |
| :--- | :--- | :--- |
| **Christopher Quispe** | Arquitectura & Base de Datos | Diseño de arquitectura de software, modelado de la BD MySQL, ORM Eloquent, configuración de Docker/Sail y flujo de integración. |
| **Jesus Olazabal** | Desarrollo Backend | Implementación de controladores, rutas de la aplicación, lógica de negocio e integración de endpoints HTTP. |
| **Cesar Augusto Loayza** | Desarrollo Frontend | Diseño de interfaz de usuario, maquetación de vistas con Laravel Blade y estilos reactivos mediante Tailwind CSS. |

---

## 🏗️ Arquitectura del Sistema (MVC)

El proyecto está diseñado de forma estricta bajo el patrón **Modelo-Vista-Controlador (MVC)**, garantizando una clara separación de responsabilidades:

- **Modelo (`app/Models`):** Encapsula la lógica de negocio y las reglas de persistencia de datos con Eloquent ORM (`User`, `Skin`, `UserSkin`, `Listing`).
- **Vista (`resources/views`):** Interfaz dinámica desarrollada con el motor de plantillas **Blade** y estilos modernos mediante **Tailwind CSS**.
- **Controlador (`app/Http/Controllers`):** Gestión de peticiones HTTP y flujo de datos (`InventoryController`, `ListingController`, `ProfileController`).

---

## 🌐 Integración de API Externa

Para la alimentación automatizada del catálogo maestro de *skins*, el sistema consume datos en tiempo real mediante la clase `SkinSeeder.php`:

- **Fuente de Datos:** Repositorio de código abierto [ByMykel/CSGO-API](https://github.com/ByMykel/CSGO-API).
- **Endpoint Consumido:** `https://raw.githubusercontent.com/ByMykel/CSGO-API/main/public/api/en/skins.json`
- **Mecanismo de Carga:** El cliente HTTP nativo de Laravel (`Http::get`) realiza la petición al JSON remoto, procesa y filtra los ítems por tipo de arma y rareza, y los almacena directamente en la tabla `skins` mediante Eloquent ORM.

---

## 🛠️ Stack Tecnológico

- **Backend:** PHP 8.x | Framework Laravel
- **Base de Datos:** MySQL
- **Frontend:** Laravel Blade, Tailwind CSS, JavaScript (Vite)
- **Infraestructura:** Docker / Laravel Sail
- **Integraciones:** Consumo de API REST JSON vía HTTP Client.

---

## 🗄️ Modelo de Base de Datos

La base de datos relacional administra 4 entidades principales:

1. **`users`:** Credenciales, perfil y saldo monetario del usuario.
2. **`skins`:** Catálogo maestro global de armas y rarezas.
3. **`user_skins`:** Inventario personal del usuario (asocia usuario, skin, desgastes *float* y estado).
4. **`listings`:** Ofertas del mercado publicadas por vendedores.

---

## 🚀 Guía de Instalación y Despliegue Local

Sigue estos pasos para ejecutar el proyecto en tu entorno local usando **Docker (Laravel Sail)**:

### 1. Clonar el repositorio
```bash
git clone [https://github.com/QuispeVilaChristopherMael/cs2-skin-trade.git](https://github.com/QuispeVilaChristopherMael/cs2-skin-trade.git)
cd cs2-skin-trade