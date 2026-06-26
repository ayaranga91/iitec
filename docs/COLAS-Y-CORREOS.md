# Colas y Correos

## Objetivo

La tienda IITEC envia notificaciones de pedidos y pagos usando colas para no bloquear el checkout ni las acciones del panel administrador.

## Configuracion actual

- `QUEUE_CONNECTION=database`
- La tabla `jobs` ya existe en las migraciones base del proyecto.
- Las notificaciones de negocio implementan `ShouldQueue`.

## Ejecutar worker

En desarrollo o produccion con Laragon:

```powershell
php artisan queue:work
```

Si deseas usar el binario exacto de Laragon:

```powershell
& 'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' artisan queue:work
```

## Revisar jobs fallidos

Desde el panel admin:

- Ir a `Admin > Colas`
- Revisar la tabla de jobs fallidos
- Abrir `Ver error` para inspeccionar la excepcion completa

Por consola:

```powershell
php artisan queue:failed
```

## Reintentar jobs fallidos

Desde el panel admin:

- Usar el boton `Reintentar` sobre el job fallido

Por consola:

```powershell
php artisan queue:retry all
```

O para un UUID especifico:

```powershell
php artisan queue:retry {uuid}
```

## Eliminar jobs fallidos

Desde el panel admin:

- Usar el boton `Eliminar` sobre el job fallido

Por consola:

```powershell
php artisan queue:forget {uuid}
```

## Recomendaciones

- Mantener el worker activo mientras se prueban pedidos, pagos y cambios de estado.
- Revisar `storage/logs/laravel.log` si un correo no sale como se espera.
- Confirmar `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME` y `MAIL_PASSWORD` segun el entorno.
- En produccion, ejecutar el worker como proceso supervisado para que reinicie automaticamente si se detiene.
- Usar varios workers si el volumen de correos y notificaciones crece.
- Monitorear jobs fallidos con una rutina operativa diaria o alertas.

## Eventos que hoy se encolan

- Pedido creado para cliente
- Nuevo pedido para admin
- Comprobante enviado para admin
- Pago aprobado para cliente
- Pago rechazado para cliente
- Cambio de estado del pedido para cliente
- Pedido cancelado para cliente
