<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.


# RetroGames

Proyecto realizado en Laravel para mostrar una lista de videojuegos retro y el detalle de cada uno, usando datos estáticos en el backend.

## Tecnologías utilizadas
- PHP 8+
- Laravel 10+
- Blade (motor de plantillas)
- Composer

## ¿Cómo ejecutar el proyecto en local?

1. **Clona el repositorio:**
	```bash
	git clone https://github.com/tuusuario/RetroGames.git
	cd RetroGames
	```
2. **Instala dependencias:**
	```bash
	composer install
	```
3. **Configura el entorno:**
	- Copia `.env.example` a `.env` y configura la clave `APP_KEY`:
	  ```bash
	  cp .env.example .env
	  php artisan key:generate
	  ```
4. **Arranca el servidor de desarrollo:**
	```bash
	php artisan serve
	```
5. **Accede a la app:**
	- Abre [http://localhost:8000/games](http://localhost:8000/games) para ver la lista de juegos.

## Estructura de ramas
- `backend`: desarrollo de la lógica y rutas (tú)
- `frontend`: desarrollo de la interfaz y estilos (compañero)

## Créditos
Trabajo realizado en parejas para la materia de Desarrollo Web.
## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
