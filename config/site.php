<?php

return [

    'brand' => 'Farmacia Vital',
    'tagline' => 'Software de facturación e inventario para tu farmacia',
    'currency' => 'Bs',
    'usd_rate' => 6.96,

    'sales' => [
        'tax_rate' => 0,
        'payment_methods' => ['cash', 'card', 'transfer', 'credit'],
    ],

    'contact' => [
        'address' => 'Av. Camacho esq. Bueno, La Paz, Bolivia',
        'phone' => '+591 2 244 1234',
        'phone_href' => 'tel:+59122441234',
        'email' => 'soporte@farmacia-vital.com',
        'email_href' => 'mailto:soporte@farmacia-vital.com',
        'social' => [
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'linkedin' => 'https://linkedin.com',
            'x' => 'https://x.com',
        ],
    ],

    'nav' => [
        ['label' => 'Inicio', 'route' => 'home'],
        ['label' => 'Catálogo', 'route' => 'catalogo.index'],
        ['label' => 'Funciones', 'route' => 'web.features'],
        ['label' => 'Precios', 'route' => 'web.pricing'],
        ['label' => 'Nosotros', 'route' => 'web.about'],
        ['label' => 'Socio', 'route' => 'web.partner'],
        ['label' => 'Contacto', 'route' => 'web.contact'],
        ['label' => 'FAQ', 'route' => 'web.faqs'],
        ['label' => 'Blog', 'route' => 'blog.index'],
    ],

    'stats' => [
        ['label' => 'Medicamentos', 'value' => 275, 'suffix' => 'k+'],
        ['label' => 'Lotes trazados', 'value' => 815, 'suffix' => 'k+'],
        ['label' => 'Categorías', 'value' => 120, 'suffix' => '+'],
        ['label' => 'Ventas al día', 'value' => 186, 'suffix' => 'k+'],
    ],

    'home_features' => [
        [
            'title' => 'Punto de venta ágil',
            'description' => 'Crea la venta al instante, asocia un cliente y el sistema descuenta el inventario automáticamente por lote (FEFO).',
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Punto de venta', 'FEFO'],
        ],
        [
            'title' => 'Inventario por lotes y vencimientos',
            'description' => 'Evita pérdidas por medicamentos vencidos con trazabilidad por lote, alertas de caducidad y valor real de tu inventario.',
            'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Inventario', 'Lotes'],
        ],
        [
            'title' => 'Entradas y salidas trazadas',
            'description' => 'Registra entradas y salidas de mercancía; cada movimiento queda en el historial y ajusta tu stock al momento.',
            'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Movimientos', 'Trazabilidad'],
        ],
        [
            'title' => 'Catálogo de medicamentos completo',
            'description' => 'Ficha por medicamento con SKU, categoría, precio, stock mínimo, foto y control de venta con receta.',
            'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Catálogo', 'Categorías'],
        ],
        [
            'title' => 'Alertas de stock bajo y caducidad',
            'description' => 'El sistema te avisa antes de que falte un producto o se venza un lote, para que nunca pierdas ventas ni dinero.',
            'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Alertas', 'Stock mínimo'],
        ],
        [
            'title' => 'Clientes con historial',
            'description' => 'Cada cliente con sus datos y el historial de compras: sabrás qué compra y cuándo volvió.',
            'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Clientes', 'Historial'],
        ],
        [
            'title' => 'Usuarios con roles',
            'description' => 'Administrador y vendedor con permisos por módulo: define quién ve inventario, clientes y quién solo atiende ventas.',
            'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Roles', 'Accesos'],
        ],
        [
            'title' => 'Panel de control en vivo',
            'description' => 'Resumen del día al instante: ventas, stock bajo, lote próximo a vencer y accesos rápidos para cada tarea.',
            'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=75',
            'badge' => ['Panel', 'Métricas'],
        ],
    ],

    'showcase' => [
        [
            'title' => 'Panel de control en vivo',
            'description' => 'Tu día al llegar: ventas del mes, stock bajo, lotes próximos a vencer y accesos rápidos para cada tarea.',
            'points' => ['Métricas en tiempo real', 'Alertas de stock y vencimientos', 'Accesos rápidos'],
        ],
        [
            'title' => 'Punto de venta ágil',
            'description' => 'Crea la venta en segundos, asigna el cliente y el sistema descuenta el stock por lote (FEFO). También puedes crear un medicamento nuevo desde la venta.',
            'points' => ['Ventas rápidas', 'Cliente en cada venta', 'Stock descontado FEFO'],
        ],
        [
            'title' => 'Inventario por lotes',
            'description' => 'Entradas por lote, salidas por política FEFO y un historial de movimientos completo para conocer el valor real de tu inventario.',
            'points' => ['Control por lote (FEFO)', 'Movimientos trazados', 'Valor del inventario'],
        ],
        [
            'title' => 'Medicamentos con vencimientos',
            'description' => 'Ficha completa: SKU, categoría, precio, stock mínimo y alertas cuando un lote está por vencer o el stock está bajo.',
            'points' => ['SKU y categorías', 'Alertas de stock bajo', 'Caducidades vigiladas'],
        ],
        [
            'title' => 'Clientes con historial',
            'description' => 'Ficha por cliente con sus compras anteriores, para atender mejor y conocer a tu clientela.',
            'points' => ['Ficha por cliente', 'Historial de compras', 'Ventas vinculadas'],
        ],
    ],

    'features' => [
        ['title' => 'Escaneo de facturas', 'description' => 'Carga tus compras sin escribir a mano.', 'icon' => 'scan'],
        ['title' => 'App móvil', 'description' => 'Tu farmacia a donde vayas.', 'icon' => 'phone'],
        ['title' => 'Alertas inteligentes', 'description' => 'Nunca te pierdas un vencimiento.', 'icon' => 'bell'],
        ['title' => 'Listo para impuestos', 'description' => 'Facturación alineada con tu régimen fiscal.', 'icon' => 'receipt'],
        ['title' => 'Insights de ventas', 'description' => 'Datos para crecer cada día.', 'icon' => 'chart'],
        ['title' => 'Control de stock', 'description' => 'Presencia exacta de tu inventario.', 'icon' => 'boxes'],
        ['title' => 'Libros contables', 'description' => 'Contabilidad sencilla para tu negocio.', 'icon' => 'book'],
        ['title' => 'Facturas por WhatsApp', 'description' => 'Comparte tus recibos en un clic.', 'icon' => 'whatsapp'],
        ['title' => 'Chat de equipo', 'description' => 'Tu equipo conectado sin salir del sistema.', 'icon' => 'chat'],
        ['title' => 'Soporte en vivo', 'description' => 'Ayuda real, cuando la necesitas.', 'icon' => 'headset'],
        ['title' => 'Compra rápida', 'description' => 'Pedidos a proveedores en segundos.', 'icon' => 'cart'],
        ['title' => 'Guardián de vencimientos', 'description' => 'Alertas antes de que expire algo.', 'icon' => 'alert'],
        ['title' => 'Pro de lotes', 'description' => 'Lotes trazados con política FEFO.', 'icon' => 'layers'],
        ['title' => 'Reportes fiscales', 'description' => 'Listos para tu auditoría.', 'icon' => 'file'],
        ['title' => 'Análisis de ganancias', 'description' => 'Conoce tu margen real.', 'icon' => 'coins'],
        ['title' => 'Control de roles', 'description' => 'Cada quien con su acceso.', 'icon' => 'shield'],
        ['title' => 'Cofre de datos', 'description' => 'Seguridad de nivel bancario.', 'icon' => 'vault'],
        ['title' => 'Respaldo automático', 'description' => 'Tus datos nunca se pierden.', 'icon' => 'cloud'],
        ['title' => 'Escaneo inteligente', 'description' => 'Cero errores de captura.', 'icon' => 'barcode'],
        ['title' => 'Pulso de ventas', 'description' => 'Ventas en tiempo real.', 'icon' => 'activity'],
        ['title' => 'Devoluciones fáciles', 'description' => 'Procesa devoluciones al instante.', 'icon' => 'return'],
        ['title' => 'Traslado de stock', 'description' => 'Mueve inventario entre puntos.', 'icon' => 'transfer'],
        ['title' => 'Impresión de facturas', 'description' => 'Formato limpio y profesional.', 'icon' => 'printer'],
        ['title' => 'Sincronización de datos', 'description' => 'Todo sincronizado en la nube.', 'icon' => 'sync'],
    ],

    'core_features' => [
        'ventas' => [
            ['title' => 'Facturas por WhatsApp', 'description' => 'Envía facturas al instante a tus clientes.'],
            ['title' => 'Devoluciones y fiado', 'description' => 'Controla devoluciones y pagos pendientes.'],
            ['title' => 'Descuentos y promociones', 'description' => 'Aplica ofertas flexibles en tu punto de venta.'],
            ['title' => 'Formatos de factura', 'description' => 'Minorista, mayorista y hospitalario.'],
            ['title' => 'Multi-tarifa y multi-unidad', 'description' => 'Soporta distintos precios y unidades.'],
            ['title' => 'Facturación con impuestos', 'description' => 'Recibos listos para tus obligaciones fiscales.'],
        ],
        'inventario' => [
            ['title' => 'Control por lotes', 'description' => 'Trazabilidad total de tus existencias.'],
            ['title' => 'Alertas de vencimiento', 'description' => 'Nunca pierdas dinero por vencidos.'],
            ['title' => 'Stock en tiempo real', 'description' => 'Existencia siempre al día, por sucursal.'],
            ['title' => 'Compras y recepción', 'description' => 'Registra el ingreso de mercancía al instante.'],
            ['title' => 'Stock mínimo', 'description' => 'Recibe aviso antes de quedarte sin producto.'],
            ['title' => 'Traslados', 'description' => 'Mueve stock entre tu bodega y el mostrador.'],
        ],
        'reportes' => [
            ['title' => 'Ventas diarias', 'description' => 'Conoce tu ingreso de hoy en segundos.'],
            ['title' => 'Productos top', 'description' => 'Descubre lo que más se vende.'],
            ['title' => 'Ganancia por producto', 'description' => 'Identifica tus artículos de mayor margen.'],
            ['title' => 'Tendencias de temporada', 'description' => 'Anticípate a la demanda estacional.'],
            ['title' => 'Reportes fiscales', 'description' => 'Listos para tu contador.'],
            ['title' => 'Resumen mensual', 'description' => 'El estado completo de tu negocio.'],
        ],
        'integraciones' => [
            ['title' => 'WhatsApp', 'description' => 'Comparte facturas y notificaciones.'],
            ['title' => 'Nube y sincronización', 'description' => 'Accede desde cualquier dispositivo.'],
            ['title' => 'Código de barras', 'description' => 'Escaneo high-speed para tu mostrador.'],
            ['title' => 'Respaldos automáticos', 'description' => 'Protección continua de tus datos.'],
            ['title' => 'Exportación de datos', 'description' => 'Lleva tu información a Excel o PDF.'],
            ['title' => 'Imprenta térmica', 'description' => 'Imprime recibos a la velocidad de tu venta.'],
        ],
        'equipo' => [
            ['title' => 'Roles y permisos', 'description' => 'Administrador, cajero y más.'],
            ['title' => 'Acceso por usuario', 'description' => 'Cada quien ve lo que le corresponde.'],
            ['title' => 'Historial de actividad', 'description' => 'Auditoría clara de cada movimiento.'],
            ['title' => 'Múltiples dispositivos', 'description' => 'Todos los miembros de tu equipo logueados.'],
            ['title' => 'Soporte prioritario', 'description' => 'Ayuda directa por teléfono y WhatsApp.'],
            ['title' => 'Entrenamiento incluido', 'description' => 'Te acompañamos en la puesta en marcha.'],
        ],
    ],

    'pricing' => [
        'plans' => [
            ['label' => '1 año', 'annual_price' => 3500, 'billed' => 'Billed por 1 año', 'tag' => null],
            ['label' => '2 años', 'annual_price' => 3333, 'billed_for' => 'Billed por 2 años', 'total' => 6666, 'save' => 334, 'tag' => 'Mejor valor'],
            ['label' => '3 años', 'annual_price' => 3166, 'billed_for' => 'Billed por 3 años', 'total' => 9499, 'save' => 1001, 'tag' => null],
            ['label' => '5 años', 'annual_price' => 3000, 'billed_for' => 'Billed por 5 años', 'total' => 14999, 'save' => 2501, 'tag' => null],
        ],
        'included' => [
            'Accesos ilimitados',
            'Sincronización en la nube',
            'Respaldos sin límite',
            'Facturación ilimitada',
            'Compartir factura por WhatsApp',
            'Inventario y control de vencimientos',
            'Facturación lista para impuestos',
            'Reportes completos',
            'Soporte en tiempo real',
        ],
        'comparison' => [
            'columns' => ['Característica', 'Farmacia Vital', 'Software tradicional', 'Software moderno'],
            'rows' => [
                ['Precio fijo y transparente', '✓', '✗', '✗'],
                ['Usuarios ilimitados', '✓', 'Cobra por usuario', 'Usuarios limitados'],
                ['Dispositivos ilimitados', '✓', 'Un solo equipo', 'Dispositivos limitados'],
                ['Facturación ilimitada', '✓', 'Limitada', 'Cobra por factura'],
                ['Respaldo en la nube', '✓', 'Solo local', '✓'],
                ['Soporte en tiempo real', 'Instantáneo', 'Lento', 'Variable'],
                ['Costo anual', 'Bs 3,500', 'Bs 8,000+', 'Bs 6,000+'],
            ],
        ],
        'savings' => [
            'traditional' => [
                ['Software base', 'Bs 6,000 - 8,000'],
                ['Módulos adicionales', 'Bs 1,500 - 2,500'],
                ['Paquete de soporte', 'Bs 1,000 - 2,000'],
                ['Total promedio', 'Bs 8,500 - 12,500/año'],
            ],
            'common' => [
                ['Costo total', 'Bs 3,500/año'],
                ['Todas las funciones', 'Bs 0'],
                ['Soporte incluido', 'Bs 0'],
                ['Ahorro promedio', 'Bs 5,000 - 9,000/año'],
            ],
        ],
    ],

    'faqs' => [
        ['pregunta' => '¿Qué hace Farmacia Vital?', 'respuesta' => 'Es un sistema de gestión para tu farmacia: punto de venta, inventario por lotes (FEFO), medicamentos con vencimientos, clientes con historial y usuarios con roles.'],
        ['pregunta' => '¿Cómo controlo el inventario y los lotes?', 'respuesta' => 'Registras entradas por lote y las salidas (incluidas las ventas) se descuentan con política FEFO: primero sale lo que vence antes.'],
        ['pregunta' => '¿Qué pasa cuando registro una venta?', 'respuesta' => 'El sistema descuenta automáticamente el stock por lote y deja el registro de la venta con su cliente. Si el stock no alcanza, la venta no se guarda.'],
        ['pregunta' => '¿Puedo limitar lo que ve cada usuario?', 'respuesta' => 'Sí. Existen roles de Administrador y Vendedor: el vendedor atiende ventas y panel, mientras que el administrador gestiona inventario, clientes, categorías y anulación de ventas.'],
        ['pregunta' => '¿Puedo anular una venta?', 'respuesta' => 'Sí. El administrador puede anular una venta y el sistema restaura el stock en los lotes correspondientes.'],
        ['pregunta' => '¿Cómo manejo los vencimientos?', 'respuesta' => 'Cada lote tiene fecha de caducidad. El sistema marca los medicamentos caducados y avisa los lotes próximos a vencer para darles salida primero.'],
        ['pregunta' => '¿El stock mínimo es configurable?', 'respuesta' => 'Sí. Cada medicamento tiene su stock mínimo; al alcanzarlo o bajarlo, aparece en la alerta de stock bajo del panel.'],
        ['pregunta' => '¿Puedo registrar clientes?', 'respuesta' => 'Sí. Cada venta puede asociarse a un cliente y verás el historial de compras de cada uno.'],
        ['pregunta' => '¿Cómo empiezo a usarlo?', 'respuesta' => 'Ingresa al catálogo, inicia sesión y comienza: dale de alta tus medicamentos, categorías y clientes, y ya puedes registrar ventas y entradas.'],
        ['pregunta' => '¿Sirve para farmacias minoristas y mayoristas?', 'respuesta' => 'Sí. Es una solución de gestión de farmacia que se adapta a punto de venta minorista y operación mayorista: inventario por lotes, entradas y salidas de mercancía.'],
        ['pregunta' => '¿Mis datos están seguros?', 'respuesta' => 'El acceso es por usuario y contraseña con roles, y la información de tu farmacia se guarda en tu propia base de datos local.'],
    ],

    'testimonials' => [
        ['quote' => 'Las alertas de vencimiento me salvaron de pérdidas enormes. El programa anterior nunca me avisaba cuando un lote estaba por vencer.', 'name' => 'Laura', 'place' => 'La Paz', 'feature' => 'Control de vencimientos'],
        ['quote' => 'Registrar la venta y ver el stock descontarse al instante nos cambió el día a día del mostrador.', 'name' => 'Carlos', 'place' => 'Santa Cruz', 'feature' => 'Punto de venta'],
        ['quote' => 'Cada vendedor ve solo lo suyo: yo administro inventario y clientes, y el mostrador atiende ventas. Cero líos.', 'name' => 'María', 'place' => 'Cochabamba', 'feature' => 'Usuarios con roles'],
    ],

    'regions' => [
        ['slug' => 'la-paz', 'name' => 'La Paz'],
        ['slug' => 'santa-cruz', 'name' => 'Santa Cruz'],
        ['slug' => 'cochabamba', 'name' => 'Cochabamba'],
        ['slug' => 'sucre', 'name' => 'Sucre'],
        ['slug' => 'el-alto', 'name' => 'El Alto'],
        ['slug' => 'tarija', 'name' => 'Tarija'],
        ['slug' => 'potosi', 'name' => 'Potosí'],
        ['slug' => 'oruro', 'name' => 'Oruro'],
        ['slug' => 'trinidad-ben', 'name' => 'Trinidad'],
        ['slug' => 'cobija', 'name' => 'Cobija'],
        ['slug' => 'montevideo', 'name' => 'Montevideo'],
        ['slug' => 'madrid', 'name' => 'Madrid'],
    ],

    'promise' => [
        'title' => 'Creado para farmacias',
        'description' => 'Únete a la red de farmacias que simplifican su operación, reducen errores y crecen con nuestra plataforma todo-en-uno.',
    ],
];
