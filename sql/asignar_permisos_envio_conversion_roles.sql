-- Da los permisos nuevos de conversión y envío por email a todos los roles que ya existen,
-- para que nadie pierda los botones al activar la comprobación de permisos.
-- Después, el cliente puede quitarlos a los roles que quiera desde Personal > Roles.
-- Requiere que los permisos 700, 710, 711, 712 y 713 estén dados de alta en la tabla permisos.
-- Se puede ejecutar más de una vez: INSERT IGNORE no duplica los que ya estén asignados.
INSERT IGNORE INTO roles_permisos (rol_id, permiso_id)
SELECT r.id, p.id
FROM roles r
CROSS JOIN permisos p
WHERE p.id IN (700, 710, 711, 712, 713);
