<?php

/**
 * Configuración de Módulos del ERP
 * 
 * Este archivo define todos los módulos del sistema ERP
 * con sus respectivos submenús, permisos e iconos
 */

return [
    
    // ============================================
    // DASHBOARD
    // ============================================
    [
        'name' => 'Dashboard',
        'route' => 'dashboard',
        'icon' => 'home',
        'permission' => null, // Accesible para todos los autenticados
        'badge' => null,
        'children' => []
    ],

    // ============================================
    // INVENTARIOS
    // ============================================
    [
        'name' => 'Inventarios',
        'icon' => 'package',
        'permission' => 'inventarios.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Productos',
                'route' => 'inventarios.index',
                'permission' => 'inventarios.view',
            ],
            [
                'name' => 'Categorías',
                'route' => 'categorias.index',
                'permission' => 'inventarios.view',
            ],
            [
                'name' => 'Movimientos',
                'route' => 'movimientos.index',
                'permission' => 'inventarios.view',
            ],
            [
                'name' => 'Ajuste de Inventario',
                'route' => 'inventarios.ajustes.index',
                'permission' => 'inventarios.edit',
            ],
            [
                'name' => 'Almacenes',
                'route' => 'almacenes.index',
                'permission' => 'inventarios.view',
            ],
            [
                'name' => 'Ubicaciones',
                'route' => 'ubicaciones.index',
                'permission' => 'inventarios.view',
            ],
        ]
    ],

    // ============================================
    // VENTAS
    // ============================================
    [
        'name' => 'Ventas',
        'icon' => 'shopping-cart',
        'permission' => 'ventas.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Órdenes de Venta',
                'route' => 'ventas.ordenes.index',
                'permission' => 'ventas.view',
            ],
            [
                'name' => 'Cotizaciones',
                'route' => 'ventas.cotizaciones.index',
                'permission' => 'ventas.view',
            ],
            [
                'name' => 'Clientes',
                'route' => 'ventas.clientes.index',
                'permission' => 'ventas.view',
            ],
            [
                'name' => 'Facturas',
                'route' => 'ventas.facturas.index',
                'permission' => 'ventas.view',
            ],
            [
                'name' => 'Equipos de Ventas',
                'route' => 'ventas.equipos.index',
                'permission' => 'ventas.view',
            ],
            [
                'name' => 'Productos',
                'route' => 'ventas.productos.index',
                'permission' => 'ventas.view',
            ],
        ]
    ],

    // ============================================
    // COMPRAS
    // ============================================
    [
        'name' => 'Compras',
        'icon' => 'shopping-bag',
        'permission' => 'compras.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Órdenes de Compra',
                'route' => 'compras.ordenes.index',
                'permission' => 'compras.view',
            ],
            [
                'name' => 'Solicitudes de Cotización',
                'route' => 'compras.solicitudes.index',
                'permission' => 'compras.view',
            ],
            [
                'name' => 'Proveedores',
                'route' => 'compras.proveedores.index',
                'permission' => 'compras.view',
            ],
            [
                'name' => 'Facturas de Proveedor',
                'route' => 'compras.facturas.index',
                'permission' => 'compras.view',
            ],
            [
                'name' => 'Acuerdos de Compra',
                'route' => 'compras.acuerdos.index',
                'permission' => 'compras.view',
            ],
            [
                'name' => 'Productos',
                'route' => 'compras.productos.index',
                'permission' => 'compras.view',
            ],
        ]
    ],

    // ============================================
    // PRODUCCIÓN
    // ============================================
    [
        'name' => 'Producción',
        'icon' => 'settings',
        'permission' => 'produccion.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Órdenes de Producción',
                'route' => 'produccion.ordenes.index',
                'permission' => 'produccion.view',
            ],
            [
                'name' => 'Lista de Materiales (BOM)',
                'route' => 'produccion.bom.index',
                'permission' => 'produccion.view',
            ],
            [
                'name' => 'Centros de Trabajo',
                'route' => 'produccion.centros.index',
                'permission' => 'produccion.view',
            ],
            [
                'name' => 'Operaciones',
                'route' => 'produccion.operaciones.index',
                'permission' => 'produccion.view',
            ],
            [
                'name' => 'Productos Manufacturados',
                'route' => 'produccion.productos.index',
                'permission' => 'produccion.view',
            ],
        ]
    ],

    // ============================================
    // CRM
    // ============================================
    [
        'name' => 'CRM',
        'icon' => 'users',
        'permission' => 'crm.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Pipeline',
                'route' => 'crm.pipeline.index',
                'permission' => 'crm.view',
            ],
            [
                'name' => 'Oportunidades',
                'route' => 'crm.oportunidades.index',
                'permission' => 'crm.view',
            ],
            [
                'name' => 'Leads',
                'route' => 'crm.leads.index',
                'permission' => 'crm.view',
            ],
            [
                'name' => 'Clientes',
                'route' => 'crm.clientes.index',
                'permission' => 'crm.view',
            ],
            [
                'name' => 'Actividades',
                'route' => 'crm.actividades.index',
                'permission' => 'crm.view',
            ],
            [
                'name' => 'Equipos de Ventas',
                'route' => 'crm.equipos.index',
                'permission' => 'crm.view',
            ],
        ]
    ],

    // ============================================
    // RECURSOS HUMANOS
    // ============================================
    [
        'name' => 'Recursos Humanos',
        'icon' => 'user-check',
        'permission' => 'rrhh.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Empleados',
                'route' => 'rrhh.empleados.index',
                'permission' => 'rrhh.view',
            ],
            [
                'name' => 'Departamentos',
                'route' => 'rrhh.departamentos.index',
                'permission' => 'rrhh.view',
            ],
            [
                'name' => 'Contratos',
                'route' => 'rrhh.contratos.index',
                'permission' => 'rrhh.view',
            ],
            [
                'name' => 'Asistencias',
                'route' => 'rrhh.asistencias.index',
                'permission' => 'rrhh.view',
            ],
            [
                'name' => 'Vacaciones',
                'route' => 'rrhh.vacaciones.index',
                'permission' => 'rrhh.view',
            ],
            [
                'name' => 'Evaluaciones',
                'route' => 'rrhh.evaluaciones.index',
                'permission' => 'rrhh.view',
            ],
        ]
    ],

    // ============================================
    // NÓMINAS
    // ============================================
    [
        'name' => 'Nóminas',
        'icon' => 'dollar-sign',
        'permission' => 'nominas.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Nóminas',
                'route' => 'nominas.index',
                'permission' => 'nominas.view',
            ],
            [
                'name' => 'Recibos de Pago',
                'route' => 'nominas.recibos.index',
                'permission' => 'nominas.view',
            ],
            [
                'name' => 'Estructura Salarial',
                'route' => 'nominas.estructura.index',
                'permission' => 'nominas.view',
            ],
            [
                'name' => 'Deducciones',
                'route' => 'nominas.deducciones.index',
                'permission' => 'nominas.view',
            ],
            [
                'name' => 'Bonificaciones',
                'route' => 'nominas.bonificaciones.index',
                'permission' => 'nominas.view',
            ],
        ]
    ],

    // ============================================
    // CONTABILIDAD
    // ============================================
    [
        'name' => 'Contabilidad',
        'icon' => 'file-text',
        'permission' => 'contabilidad.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Asientos Contables',
                'route' => 'contabilidad.asientos.index',
                'permission' => 'contabilidad.view',
            ],
            [
                'name' => 'Plan de Cuentas',
                'route' => 'contabilidad.cuentas.index',
                'permission' => 'contabilidad.view',
            ],
            [
                'name' => 'Diarios',
                'route' => 'contabilidad.diarios.index',
                'permission' => 'contabilidad.view',
            ],
            [
                'name' => 'Conciliación Bancaria',
                'route' => 'contabilidad.conciliacion.index',
                'permission' => 'contabilidad.view',
            ],
            [
                'name' => 'Impuestos',
                'route' => 'contabilidad.impuestos.index',
                'permission' => 'contabilidad.view',
            ],
        ]
    ],

    // ============================================
    // FINANZAS
    // ============================================
    [
        'name' => 'Finanzas',
        'icon' => 'trending-up',
        'permission' => 'finanzas.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Cuentas por Cobrar',
                'route' => 'finanzas.cobrar.index',
                'permission' => 'finanzas.view',
            ],
            [
                'name' => 'Cuentas por Pagar',
                'route' => 'finanzas.pagar.index',
                'permission' => 'finanzas.view',
            ],
            [
                'name' => 'Pagos',
                'route' => 'finanzas.pagos.index',
                'permission' => 'finanzas.view',
            ],
            [
                'name' => 'Bancos',
                'route' => 'finanzas.bancos.index',
                'permission' => 'finanzas.view',
            ],
            [
                'name' => 'Cajas',
                'route' => 'finanzas.cajas.index',
                'permission' => 'finanzas.view',
            ],
            [
                'name' => 'Presupuestos',
                'route' => 'finanzas.presupuestos.index',
                'permission' => 'finanzas.view',
            ],
        ]
    ],

    // ============================================
    // PROYECTOS
    // ============================================
    [
        'name' => 'Proyectos',
        'icon' => 'briefcase',
        'permission' => 'proyectos.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Proyectos',
                'route' => 'proyectos.index',
                'permission' => 'proyectos.view',
            ],
            [
                'name' => 'Tareas',
                'route' => 'proyectos.tareas.index',
                'permission' => 'proyectos.view',
            ],
            [
                'name' => 'Hitos',
                'route' => 'proyectos.hitos.index',
                'permission' => 'proyectos.view',
            ],
            [
                'name' => 'Timesheet',
                'route' => 'proyectos.timesheet.index',
                'permission' => 'proyectos.view',
            ],
        ]
    ],

    // ============================================
    // REPORTES
    // ============================================
    [
        'name' => 'Reportes',
        'icon' => 'bar-chart-2',
        'permission' => 'reportes.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Reportes de Ventas',
                'route' => 'reportes.ventas.index',
                'permission' => 'reportes.view',
            ],
            [
                'name' => 'Reportes de Compras',
                'route' => 'reportes.compras.index',
                'permission' => 'reportes.view',
            ],
            [
                'name' => 'Reportes de Inventario',
                'route' => 'reportes.inventario.index',
                'permission' => 'reportes.view',
            ],
            [
                'name' => 'Reportes Financieros',
                'route' => 'reportes.financieros.index',
                'permission' => 'reportes.view',
            ],
            [
                'name' => 'Reportes de RRHH',
                'route' => 'reportes.rrhh.index',
                'permission' => 'reportes.view',
            ],
        ]
    ],

    // ============================================
    // CONFIGURACIÓN
    // ============================================
    [
        'name' => 'Configuración',
        'icon' => 'tool',
        'permission' => 'configuracion.view',
        'badge' => null,
        'children' => [
            [
                'name' => 'Usuarios',
                'route' => 'usuarios.index',
                'permission' => 'usuarios.view',
            ],
            [
                'name' => 'Roles y Permisos',
                'route' => 'roles.index',
                'permission' => 'usuarios.view',
            ],
            [
                'name' => 'Empresa',
                'route' => 'configuracion.empresa',
                'permission' => 'configuracion.edit',
            ],
            [
                'name' => 'Configuración General',
                'route' => 'configuracion.general',
                'permission' => 'configuracion.edit',
            ],
        ]
    ],

];