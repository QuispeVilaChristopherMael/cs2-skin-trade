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

**cs2-skin-trade** es una aplicación web full-stack desarrollada en **Laravel** y contenedorizada con **Docker (Laravel Sail)**. El sistema permite a los usuarios gestionar su inventario personal de *skins* de Counter-Strike 2, explorar un catálogo maestro poblado mediante consumo de una API externa y publicar ofertas de comercio/intercambio en un mercado interno.

---

## 🏗️ Arquitectura del Sistema

El proyecto está diseñado bajo el patrón **Modelo-Vista-Controlador (MVC)**, garantizando una clara separación de responsabilidades:

- **Modelo (`app/Models`):** Lógica de negocio e interacción con la base de datos usando Eloquent ORM (`User`, `Skin`, `UserSkin`, `Listing`).
- **Vista (`resources/views`):** Interfaz dinámica con motor de plantillas **Blade** y estilos modernos con **Tailwind CSS**.
- **Controlador (`app/Http/Controllers`):** Gestión de peticiones y flujo de datos (`InventoryController`, `ListingController`, `ProfileController`).

---

## 🛠️ Stack Tecnológico

- **Backend:** PHP 8.x | Framework Laravel
- **Base de Datos:** MySQL
- **Frontend:** Laravel Blade, Tailwind CSS, JavaScript (Vite)
- **Infraestructura:** Docker / Laravel Sail
- **Integraciones:** Consumo de API REST externa en `SkinSeeder.php` para carga automatizada del catálogo.

---

## 🗄️ Modelo de Base de Datos

La base de datos relacional administra 4 entidades principales:

1. **`users`:** Credenciales, perfil y saldo monetario del usuario.
2. **`skins`:** Catálogo maestro global de armas y raridades.
3. **`user_skins`:** Inventario personal del usuario (asocia usuario, skin, desgastes *float* y estado).
4. **`listings`:** Ofertas del mercado publicadas por vendedores.

---

## 🚀 Guía de Instalación y Despliegue Local

Sigue estos pasos para ejecutar el proyecto en tu entorno local usando **Docker (Laravel Sail)**:

### 1. Clonar el repositorio
```bash
git clone [https://github.com/QuispeVilaChristopherMael/cs2-skin-trade.git](https://github.com/QuispeVilaChristopherMael/cs2-skin-trade.git)
cd cs2-skin-trade