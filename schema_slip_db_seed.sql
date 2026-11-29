-- Datos mínimos de desarrollo para el módulo SlipProduction.
-- Ejecutar después de schema_slip_db.sql.
USE `slip_production_control_db`;

INSERT INTO `cat_body` (`id`, `codigo`, `descripcion`, `activo`)
VALUES
    (1, '304', 'Body 304', 1),
    (2, '530', 'Body 530', 1),
    (3, 'C6A', 'Body C6A', 1)
ON DUPLICATE KEY UPDATE
    `codigo` = VALUES(`codigo`),
    `descripcion` = VALUES(`descripcion`),
    `activo` = VALUES(`activo`);

INSERT INTO `lotes_zephrym`
    (`lote_zephrym`, `lote_bcpm`, `lote_hypermer_mp`, `lod`, `visc_44`, `visc_800`, `fecha`, `usuario`, `badge`)
VALUES
    ('Z-2026-001', 'BCPM-001', 'HM-001', 1.25, 320.00, 850.00, '2026-10-20', 'dev', 'DEV001'),
    ('Z-2026-002', 'BCPM-002', 'HM-002', 1.30, 315.00, 840.00, '2026-10-21', 'dev', 'DEV001'),
    ('Z-2026-003', 'BCPM-003', 'HM-003', 1.28, 318.00, 845.00, '2026-10-22', 'dev', 'DEV001')
ON DUPLICATE KEY UPDATE `lote_bcpm` = VALUES(`lote_bcpm`);
