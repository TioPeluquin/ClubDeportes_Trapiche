<?php
/**
 * Matriz de permisos: módulo => etiqueta, icono y qué acciones puede hacer cada rol.
 * Acciones: ver, crear, editar, eliminar.
 * Los módulos que aún no tienen controlador aparecen en el menú como "pronto".
 */
declare(strict_types=1);

$todo = ['ver', 'crear', 'editar', 'eliminar'];
$ver  = ['ver'];

return [
    'dashboard'    => ['label' => 'Inicio',               'icon' => '🏠', 'roles' => ['presidente' => $ver, 'tesorero' => $ver, 'secretaria' => $ver]],
    'jugadores'    => ['label' => 'Jugadores',            'icon' => '⚽', 'roles' => ['presidente' => $todo, 'secretaria' => $todo]],
    'trabajadores' => ['label' => 'Trabajadores',         'icon' => '👷', 'roles' => ['presidente' => $todo, 'secretaria' => $todo]],
    'directiva'    => ['label' => 'Directiva',            'icon' => '🏛️', 'roles' => ['presidente' => $todo]],
    'asociaciones' => ['label' => 'Asociaciones',         'icon' => '🤝', 'roles' => ['presidente' => $todo, 'secretaria' => $todo]],
    'calendario'   => ['label' => 'Calendario y asistencia', 'icon' => '📅', 'roles' => ['presidente' => $todo, 'secretaria' => $todo]],
    'planilla'     => ['label' => 'Planilla de asistencia', 'icon' => '✅', 'roles' => ['presidente' => $todo, 'secretaria' => $todo, 'tesorero' => ['ver', 'crear', 'editar']]],
    'usuarios'     => ['label' => 'Usuarios',             'icon' => '🔑', 'roles' => ['presidente' => $todo]],
    'asistencias'  => ['label' => 'Asistencia trabajadores', 'icon' => '📋', 'roles' => ['presidente' => $todo, 'secretaria' => $todo]],
    'simpatizantes'=> ['label' => 'Simpatizantes',        'icon' => '❤️', 'roles' => ['presidente' => $todo, 'secretaria' => $todo, 'tesorero' => $ver]],
    'clientes'     => ['label' => 'Clientes',             'icon' => '🧑‍🤝‍🧑', 'roles' => ['presidente' => $todo, 'tesorero' => $todo, 'secretaria' => $ver]],
    'productos'    => ['label' => 'Productos',            'icon' => '📦', 'roles' => ['presidente' => $todo, 'tesorero' => $todo]],
    'ventas'       => ['label' => 'Ventas',               'icon' => '🧾', 'roles' => ['presidente' => $todo, 'tesorero' => $todo]],
    'donaciones'   => ['label' => 'Donaciones',           'icon' => '🎁', 'roles' => ['presidente' => $todo, 'tesorero' => $todo]],
    'pagos'        => ['label' => 'Pago de sueldos',      'icon' => '💸', 'roles' => ['presidente' => $todo, 'tesorero' => $todo]],
    'tesoreria'    => ['label' => 'Tesorería',            'icon' => '💰', 'roles' => ['presidente' => $todo, 'tesorero' => $todo]],
    'informes'     => ['label' => 'Informes',             'icon' => '📊', 'roles' => ['presidente' => $ver, 'tesorero' => $ver]],
    'auditoria'    => ['label' => 'Auditoría',            'icon' => '🕵️', 'roles' => ['presidente' => $ver]],
];
