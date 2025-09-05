#!/bin/bash

# Crear el enlace simbólico para el almacenamiento
php artisan storage:link

# Ejecutar migraciones y seeders
php artisan migrate --seed

# Iniciar el servidor
php artisan serve --host=0.0.0.0 --port=12000