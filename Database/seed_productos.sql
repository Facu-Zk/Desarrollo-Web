-- ==============================================================================
-- Script: Database/seed_productos.sql
-- Descripción: Carga de 35 productos de prueba (5 por cada una de las 7 categorías),
--              diseñados en base a las 35 imágenes ubicadas en Public/Img/Productos/.
-- Requisitos: Debe ejecutarse después de final_desarrollo_web.sql y seed_admin.sql
--             (y preferentemente después de seed_usuarios.sql para variar autores).
--
-- Reglas de negocio respetadas:
-- 1. Solo usuarios con rol Administrador o Secretario pueden crear, editar o dar
--    de baja productos (creado_por, editado_por y dado_de_baja_por resuelven al
--    Admin 1, Admin 2 y Secretario 1 activos; con fallback automático a Admin 1).
-- 2. Cada producto vincula su imagen correspondiente en `url_imagen_producto`
--    con la ruta relativa `Img/Productos/<archivo>` (archivos ubicados en
--    Public/Img/Productos/), coincidiendo con el formato del panel admin.
-- 3. Los productos en oferta (en_oferta = 1) solo se habilitan por edición
--    (editado_por IS NOT NULL), están En Stock (id_estado_producto = 1) y tienen
--    porcentajes enteros exactos de descuento (10%, 15%, 20%, 25% y 30%).
-- 4. Distribución por categoría (5 productos en cada una):
--      * En Stock (id_estado_producto = 1): 3 por categoría (21 en total; 12 en oferta)
--      * Sin Stock (id_estado_producto = 2): 1 por categoría (7 en total)
--      * Dado de Baja (id_estado_producto = 3): 1 por categoría (7 en total, con dado_de_baja_por)
-- 5. Unidades de venta (tabla unidades_venta):
--      * 1 = Metro cuadrado (m²) -> Pisos, Revestimientos y Cielorrasos
--      * 2 = Metro lineal (ml)   -> Terminaciones
--      * 3 = Unidad (un)         -> Alfombras y Carpetas, Adhesivos y Varios
-- ==============================================================================

-- Resolver IDs de Staff autorizado para gestión de catálogo (Administradores y Secretario activo)
SET @admin1_id = (SELECT id FROM usuarios WHERE cuil_cuit = '11111111111' LIMIT 1);
SET @admin1_id = IFNULL(@admin1_id, (SELECT ur.id_usuario FROM usuarios_roles ur WHERE ur.id_rol = 1 AND ur.id_estado = 1 ORDER BY ur.id_usuario ASC LIMIT 1));
SET @admin1_id = IFNULL(@admin1_id, 1);

SET @admin2_id = (SELECT id FROM usuarios WHERE cuil_cuit = '20111111112' LIMIT 1);
SET @admin2_id = IFNULL(@admin2_id, @admin1_id);

SET @secretario1_id = (SELECT id FROM usuarios WHERE cuil_cuit = '20333333331' LIMIT 1);
SET @secretario1_id = IFNULL(@secretario1_id, (SELECT ur.id_usuario FROM usuarios_roles ur INNER JOIN usuarios u ON u.id = ur.id_usuario WHERE ur.id_rol = 3 AND ur.id_estado = 1 AND u.id_estado = 1 ORDER BY ur.id_usuario ASC LIMIT 1));
SET @secretario1_id = IFNULL(@secretario1_id, @admin1_id);


-- ==============================================================================
-- CATEGORÍA 1: PISOS (id_categoria = 1, unidad m² = 1)
-- ==============================================================================

-- 1.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_c79nfkc79nfkc79n.jpg
--     Estado: En Stock | Oferta: 15% | Creado por Admin 1, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    1, 1, 'PIS-LAM-01',
    'LAMIART Piso Flotante AC5 - Espiga Natural',
    'Piso flotante laminado de alto tránsito con diseño de colocación en espiga (herringbone) y textura símil madera natural clara. Aporta calidez y elegancia a livings, dormitorios y locales comerciales.',
    'Clasificación de desgaste: AC5 (tránsito comercial intenso). Espesor: 8 mm. Sistema de encastre: Click machihembrado para diseño en espiga. Acabado: Mate texturizado natural. Uso: Interior.',
    42000.00, 35700.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_c79nfkc79nfkc79n.jpg', 'DECOMADERA', @admin1_id, @secretario1_id, NULL
);

-- 1.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_mhsgutmhsgutmhsg.jpg
--     Estado: En Stock | Sin Oferta | Creado por Secretario 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    1, 1, 'PIS-SOL-02',
    'SOLUM Piso Vinílico SPC - Roble Patagónico',
    'Piso vinílico rígido SPC en tablas de acabado símil madera Roble Patagónico en tono claro natural. 100% resistente al agua e ideal para cocinas, livings y ambientes de uso diario.',
    'Núcleo rígido mineral SPC (Stone Plastic Composite). Espesor total: 5 mm (incluye manta acústica IXPE). Capa de uso: 0,5 mm. Instalación: Sistema Click sin adhesivo. Apto ambientes húmedos.',
    39500.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_mhsgutmhsgutmhsg.jpg', 'DECOFLOOR', @secretario1_id, NULL, NULL
);

-- 1.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_nfzbtvnfzbtvnfzb.jpg
--     Estado: En Stock | Oferta: 20% | Creado por Admin 2, Editado por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    1, 1, 'PIS-GRE-03',
    'GRESALTO Porcelanato Rectificado - Caliza Arena',
    'Porcelanato rectificado de gran formato en tono caliza arena con suaves vetas pétreas naturales. Permite juntas mínimas logrando superficies amplias, luminosas y de fácil limpieza.',
    'Formato: 80 x 80 cm. Bordes: Rectificados (junta recomendada 1,5 mm). Acabado: Satinado natural. Absorción de agua: < 0,5%. Tránsito: Alto (PEI 4). Apto piso y pared interior/exterior cubierto.',
    38500.00, 30800.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_nfzbtvnfzbtvnfzb.jpg', 'CONSTRUGRES', @admin2_id, @admin1_id, NULL
);

-- 1.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_k60gntk60gntk60g.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Admin 1, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    1, 1, 'PIS-NOV-04',
    'NOVACEM Microcemento Alisado - Marfil Urbano',
    'Revestimiento continuo de microcemento alisado sin juntas en tonalidad marfil urbano con acabado satinado suave. Ideal para renovaciones modernas sin necesidad de remover pisos existentes.',
    'Espesor aplicado: 2 a 3 mm. Composición: Mortero cementicio modificado con resinas poliméricas. Terminación: Sellador poliuretánico satinado. Rendimiento estimado: 1,5 kg/m² por mano.',
    32000.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_k60gntk60gntk60g.jpg', 'GRUPO REVESTIR', @admin1_id, @secretario1_id, NULL
);

-- 1.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_q2e7l4q2e7l4q2e7.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Admin 2, Dado de baja por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    1, 1, 'PIS-TER-05',
    'TERRAVA Piso de Terrazo Pulido - Venecia Claro',
    'Piso de terrazo pulido de alto brillo en base crema clara con áridos pétreos naturales en tonos arena, beige y gris suave. Alta durabilidad y estética arquitectónica clásica.',
    'Formato: 60 x 60 cm. Espesor: 18 mm. Composición: Base cementicia con triturado de mármol y cuarzo natural. Acabado: Pulido brillante de fábrica. Apto tránsito intenso.',
    46000.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_q2e7l4q2e7l4q2e7.jpg', 'GRUPO PIEDRA', @admin2_id, NULL, @admin1_id
);


-- ==============================================================================
-- CATEGORÍA 2: REVESTIMIENTOS (id_categoria = 2, unidad m² = 1)
-- ==============================================================================

-- 2.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_1gaxz51gaxz51gax.jpg
--     Estado: En Stock | Oferta: 20% | Creado por Secretario 1, Editado por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    2, 1, 'REV-VOL-01',
    'VOLUMIA Revestimiento 3D - Duna',
    'Paneles decorativos de revestimiento 3D en tono blanco cálido con ondas verticales orgánicas inspiradas en dunas. Genera juegos de luz y sombra de alto impacto visual en paredes protagonistas.',
    'Material: Compuesto polimérico rígido de alta densidad (pintable). Relieve máximo: 22 mm. Acabado: Blanco mate listo para instalar. Fijación: Adhesivo de montaje o silicona neutra. Uso interior.',
    48000.00, 38400.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_1gaxz51gaxz51gax.jpg', 'GRUPO MURAL', @secretario1_id, @admin2_id, NULL
);

-- 2.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_3wt0ha3wt0ha3wt0.jpg
--     Estado: En Stock | Sin Oferta | Creado por Admin 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    2, 1, 'REV-LUM-02',
    'LUMEA Revestimiento Cerámico - Alabastro Artesanal',
    'Revestimiento cerámico rectangular esmaltado en tono blanco alabastro con superficie sutilmente ondulada estilo artesanal y brillo luminoso. Ideal para cocinas, baños y muros destacados.',
    'Formato: 7,5 x 30 cm (tipo subway/listón). Acabado: Esmaltado brillante con ligera destonalización artesanal (V2). Espesor: 8 mm. Colocación: Horizontal, vertical o en espiga. Uso pared interior.',
    29500.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_3wt0ha3wt0ha3wt0.jpg', 'DECO CERÁMICA', @admin1_id, NULL, NULL
);

-- 2.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_mwn8d9mwn8d9mwn8.jpg
--     Estado: En Stock | Oferta: 10% | Creado por Admin 2, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    2, 1, 'REV-MUR-03',
    'MURALEX Revestimiento WPC - Listón Roble',
    'Wall panel acanalado de WPC (Wood Plastic Composite) con listones verticales en tono roble natural cálido. Aporta textura arquitectónica, aislación acústica leve y cero mantenimiento.',
    'Dimensiones de placa: 16 cm de ancho x 2,90 m de largo x 24 mm de espesor. Material: Compuesto de fibra de madera y PVC ecológico. Resistente a la humedad y termitas. Sistema de encastre con clips.',
    54000.00, 48600.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_mwn8d9mwn8d9mwn8.jpg', 'GRUPO PARED', @admin2_id, @secretario1_id, NULL
);

-- 2.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_pxu1iopxu1iopxu1.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Secretario 1, Editado por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    2, 1, 'REV-ROC-04',
    'ROCALIA Revestimiento Símil Piedra - Sierra Marfil',
    'Placas de revestimiento símil piedra natural tipo laja rústica en tonos marfil y arena claro. Ofrece relieve tridimensional realista para fachadas, hogares, recibidores y galerías.',
    'Material: Piedra ecológica premoldeada de hormigón liviano pigmentado en masa. Espesor variable: 20 a 35 mm. Peso aproximado: 28 kg/m². Apto uso interior y exterior. Colocación con adhesivo cementicio flexible.',
    44000.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_pxu1iopxu1iopxu1.jpg', 'DECOMURO', @secretario1_id, @admin1_id, NULL
);

-- 2.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_xl5wfcxl5wfcxl5w.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Admin 1, Editado por Admin 2, Dado de baja por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    2, 1, 'REV-MAR-05',
    'MARMOLUX Revestimiento Símil Mármol - Calacatta Perla',
    'Placas de revestimiento de gran formato símil mármol Calacatta en base blanco perla con vetas grises y doradas suaves. Brinda terminación de lujo con instalación rápida y liviana.',
    'Formato placa: 122 x 244 cm. Espesor: 3,5 mm. Material: Lámina SPC/PVC mármol con recubrimiento UV de alto brillo y protección antirayaduras. Impermeable, apto baños y revestimientos de pared.',
    52000.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_xl5wfcxl5wfcxl5w.jpg', 'GRUPO DECORA', @admin1_id, @admin2_id, @secretario1_id
);


-- ==============================================================================
-- CATEGORÍA 3: CIELORRASOS (id_categoria = 3, unidad m² = 1)
-- ==============================================================================

-- 3.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_ebbz71ebbz71ebbz.jpg
--     Estado: En Stock | Oferta: 15% | Creado por Admin 1, Editado por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    3, 1, 'CIE-SON-01',
    'SONOPLAC Cielorraso Microperforado - Brisa',
    'Placas de cielorraso acústico microperforado blanco con diseño geométrico alternado de perforaciones y sectores lisos. Reduce la reverberación en oficinas, salones y livings integrados.',
    'Formato: 60 x 60 cm / 120 x 240 cm. Material: Placa de yeso laminado con perforaciones geométricas y velo fonoabsorbente trasero. Espesor: 12,5 mm. Coeficiente NRC: 0,65. Compatible con spots embutidos.',
    36000.00, 30600.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_ebbz71ebbz71ebbz.jpg', 'GRUPO EDIFICAR', @admin1_id, @admin1_id, NULL
);

-- 3.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_j7ul0gj7ul0gj7ul.jpg
--     Estado: En Stock | Sin Oferta | Creado por Admin 2, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    3, 1, 'CIE-LUM-02',
    'LUMITECH Cielorraso Tensado - Horizon',
    'Sistema de cielorraso tensado blanco mate completamente liso y continuo, preparado para integrar líneas de iluminación LED arquitectónica embutida sin uniones visibles.',
    'Material: Membrana de PVC arquitectónico ignífugo (clasificación B-s1,d0). Acabado: Blanco mate antirreflejo. Instalación en seco mediante perfilería perimetral de aluminio. Compatible con perfiles LED lineales.',
    58000.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_j7ul0gj7ul0gj7ul.jpg', 'GRUPO HABITAT', @admin2_id, @secretario1_id, NULL
);

-- 3.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_jyb282jyb282jyb2.jpg
--     Estado: En Stock | Sin Oferta | Creado por Secretario 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    3, 1, 'CIE-AER-03',
    'AEROPLAC Cielorraso Acústico - Albo',
    'Cielorraso acústico de diseño minimalista en blanco puro con ranurado lineal fino continuo. Mejora el confort sonoro y combina a la perfección con gargantas de iluminación LED perimetral.',
    'Material: Panel MDF/fibra mineral ignífugo con ranurado fresado longitudinal y fieltro acústico posterior. Espesor: 15 mm. Absorción acústica NRC: 0,75. Terminación: Lacado blanco mate lavable.',
    47500.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_jyb282jyb282jyb2.jpg', 'GRUPO ARQUITEC', @secretario1_id, NULL, NULL
);

-- 3.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_p250yqp250yqp250.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Admin 1, Editado por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    3, 1, 'CIE-MOD-04',
    'MODULART Cielorraso Modular - Aura',
    'Cielorraso modular desmontable de placas rectangulares con textura mineral orgánica en tono marfil claro. Brinda excelente aislación termoacústica y práctico acceso a instalaciones superiores.',
    'Formato placa: 60 x 120 cm. Espesor: 15 mm. Composición: Fibra mineral/viruta mineralizada de alta densidad. Montaje: Estructura suspendida T24. Resistencia a la humedad relativa hasta 90%.',
    31000.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_p250yqp250yqp250.jpg', 'GRUPO TECNOCONST', @admin1_id, @admin2_id, NULL
);

-- 3.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_tlonu8tlonu8tlon.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Secretario 1, Dado de baja por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    3, 1, 'CIE-CIE-05',
    'CIELOLUX Cielorraso de PVC - Fresno Nórdico',
    'Cielorraso de PVC alistonado símil madera Fresno Nórdico con buñas negras entre listones que realzan el relieve lineal. Libre de mantenimiento, inmune a la humedad y apto para dicroicas LED.',
    'Ancho de panel: 20 cm. Largo estándar: 4,00 m. Espesor: 10 mm. Material: PVC virgen foliado con textura madera fresno y junta sombra negra. Ignífugo autoextinguible. Apto interiores y galerías semicubiertas.',
    28500.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_tlonu8tlonu8tlon.jpg', 'CONSTRUPLAC', @secretario1_id, NULL, @admin2_id
);


-- ==============================================================================
-- CATEGORÍA 4: ALFOMBRAS Y CARPETAS (id_categoria = 4, unidad un = 3)
-- ==============================================================================

-- 4.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_lt053clt053clt05.jpg
--     Estado: En Stock | Oferta: 25% | Creado por Admin 1, Editado por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    4, 3, 'ALF-TES-01',
    'TESSURA Alfombra Premium - Natura 100% Confort',
    'Alfombra premium de diseño nórdico/boho en alto relieve geométrico, combinando tonos crudo, crema y gris melange suave con terminación de flecos cortos. Tacto ultra suave para livings y dormitorios.',
    'Medida: 1,60 x 2,30 m. Material: Hilado suave de algodón y polipropileno heat-set hipoalergénico. Altura de pelo: 18 mm en relieve. Base textil reforzada. Limpieza con aspiradora o lavado en seco.',
    240000.00, 180000.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_lt053clt053clt05.jpg', 'GRUPO DECOHOGAR', @admin1_id, @admin2_id, NULL
);

-- 4.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_1keqmn1keqmn1keq.jpg
--     Estado: En Stock | Sin Oferta | Creado por Secretario 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    4, 3, 'ALF-SUR-02',
    'SUR TEXTIL Carpeta de Piso - Patagonia (1.40 x 2.00 m)',
    'Carpeta de piso de tejido plano de alta resistencia con diseño geométrico y rayado en tonos terracota, grafito, arena y beige. Borde perimetral ribeteado reforzado para uso intensivo.',
    'Medida: 1,40 x 2,00 m. Tejido: Bouclé plano de polipropileno de alta densidad resistente a manchas y rayos UV. Espesor: 7 mm. Tránsito: Residencial intenso. Apta interior y galería techada.',
    145000.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_1keqmn1keqmn1keq.jpg', 'DECO SUR', @secretario1_id, NULL, NULL
);

-- 4.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_1wco481wco481wco.jpg
--     Estado: En Stock | Oferta: 15% | Creado por Admin 2, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    4, 3, 'ALF-NOR-03',
    'NORDISK Alfombra Fjord - Diseño Nórdico',
    'Alfombra mullida de pelo largo estilo escandinavo en color crema natural con trama de rombos en gris carbón y mostaza ocre, rematada con flecos trenzados artesanales en ambos extremos.',
    'Medida: 1,50 x 2,10 m. Composición: Fibras sintéticas efecto lana virgen de tacto suave y gran volumen. Altura de pelo: 28 mm. Propiedades: Antiestática y aislante térmico del piso.',
    210000.00, 178500.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_1wco481wco481wco.jpg', 'MÖBEL & CO', @admin2_id, @secretario1_id, NULL
);

-- 4.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_1wutpe1wutpe1wut.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Admin 1, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    4, 3, 'ALF-VIN-04',
    'VINKA Alfombra Artesanal - Diseño Natural',
    'Alfombra tejida artesanal con relieve texturizado y motivos geométricos étnicos en paleta cálida de terracota, mostaza, gris grafito y crudo, con flecos trenzados largos en los bordes.',
    'Medida: 1,40 x 2,00 m. Composición: 80% algodón natural / 20% fibra reciclada tejida en telar. Relieve combinado plano y nudo texturado. Terminación con flecos anudados a mano.',
    185000.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_1wutpe1wutpe1wut.jpg', 'CASA & ESTILO', @admin1_id, @secretario1_id, NULL
);

-- 4.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_nzcbs2nzcbs2nzcb.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Admin 2, Editado por Admin 1, Dado de baja por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    4, 3, 'ALF-KRO-05',
    'KRONOS TEXTIL Carpeta de Piso - Urbana (1.60 x 2.30 m)',
    'Carpeta de piso moderna pensada para tránsito intenso, con composición geométrica contemporánea en gris antracita, azul petróleo, crema y arena. Terminación con ribete perimetral gris.',
    'Medida: 1,60 x 2,30 m. Material: Fibra de polipropileno de pelo corto tupido resistente al aplastamiento. Espesor: 9 mm. Base antideslizante de látex sintético. Fácil mantenimiento diario.',
    172000.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_nzcbs2nzcbs2nzcb.jpg', 'GRUPO NOVO', @admin2_id, @admin1_id, @admin1_id
);


-- ==============================================================================
-- CATEGORÍA 5: TERMINACIONES (id_categoria = 5, unidad ml = 2)
-- ==============================================================================

-- 5.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_9qyekh9qyekh9qye.jpg
--     Estado: En Stock | Oferta: 10% | Creado por Secretario 1, Editado por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    5, 2, 'TER-PFT-01',
    'PERFITEC Guardacanto Redondeado - Canto Redondo Bronce',
    'Perfil guardacanto metálico de perfil curvo en elegante terminación bronce cepillado. Protege aristas exteriores de cerámicos y porcelanatos evitando cachaduras y otorgando un remate sofisticado.',
    'Material: Aluminio anodizado acabado bronce cepillado. Altura interior: 10 mm (compatible con revestimientos de 8 a 10 mm). Largo comercial por tira: 2,50 m (venta por metro lineal). Apto zonas húmedas.',
    14500.00, 13050.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_9qyekh9qyekh9qye.jpg', 'GRUPO EUROPERFIL', @secretario1_id, @admin1_id, NULL
);

-- 5.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_ehnhbbehnhbbehnh.jpg
--     Estado: En Stock | Sin Oferta | Creado por Admin 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    5, 2, 'TER-MET-02',
    'METALTEX Listelo de Transición - Acero Cepillado',
    'Listelo metálico decorativo y de transición en acero cepillado satinado. Ideal para generar un cierre limpio entre revestimientos cerámicos a media altura y muros pintados o enlucidos.',
    'Material: Acero inoxidable AISI 304 acabado cepillado satinado. Ancho visto: 20 mm. Profundidad: 10 mm. Alta resistencia a la corrosión, humedad y productos de limpieza.',
    16800.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_ehnhbbehnhbbehnh.jpg', 'KROMO', @admin1_id, NULL, NULL
);

-- 5.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_h4nov0h4nov0h4no.jpg
--     Estado: En Stock | Sin Oferta | Creado por Admin 2, Editado por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    5, 2, 'TER-ALU-03',
    'ALUTEC Terminación de Peldaño - Nariz de Escalón Plata',
    'Perfil nariz de escalón en aluminio anodizado plata con superficie estriada antideslizante. Protege el borde de peldaños revestidos en cerámica o porcelanato y aumenta la seguridad al pisar.',
    'Material: Aluminio extruido anodizado plata mate. Superficie superior ranurada antideslizante de 35 mm. Altura de alojamiento: 10 mm. Apto escaleras interiores y exteriores de alto tránsito.',
    19200.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_h4nov0h4nov0h4no.jpg', 'ALUMUNDO', @admin2_id, @admin2_id, NULL
);

-- 5.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_ih8n3vih8n3vih8n.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Secretario 1, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    5, 2, 'TER-PFX-04',
    'PERFINOX Perfil Sanitario Interior - Media Caña Satinado',
    'Perfil sanitario cóncavo tipo media caña en acabado acero satinado para encuentros interiores entre muros o pared y mesada. Evita acumulación de suciedad y facilita la higienización profunda.',
    'Material: Acero inoxidable AISI 304 satinado. Radio de curva interior: 12 mm. Solapas perforadas para anclaje en adhesivo cementicio. Recomendado para cocinas, baños, clínicas y laboratorios.',
    17500.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_ih8n3vih8n3vih8n.jpg', 'CENTRO PERFIL', @secretario1_id, @secretario1_id, NULL
);

-- 5.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_sml92psml92psml9.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Admin 1, Dado de baja por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    5, 2, 'TER-PFL-05',
    'PERFILUX Terminación de Revestimiento - Canto Recto Champagne',
    'Perfil de terminación de arista viva canto recto en aluminio anodizado tono champagne cepillado. Brinda un remate minimalista y geométrico para esquinas exteriores de revestimientos modernos.',
    'Material: Aluminio anodizado tono champagne cepillado. Espesor compatible: 10 a 12 mm. Cara vista recta de 12 mm. Protección contra impactos y humedad en ambientes interiores.',
    15900.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_sml92psml92psml9.jpg', 'GRUPO ARQUIPERFIL', @admin1_id, NULL, @secretario1_id
);


-- ==============================================================================
-- CATEGORÍA 6: ADHESIVOS (id_categoria = 6, unidad un = 3)
-- ==============================================================================

-- 6.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_50vgrt50vgrt50vg.jpg
--     Estado: En Stock | Oferta: 15% | Creado por Admin 1, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    6, 3, 'ADH-PGL-01',
    'PEGALUX Pegamento para Revestimientos y Piedras 25 kg',
    'Adhesivo cementicio de máxima adherencia y alta flexibilidad formulado especialmente para la colocación de revestimientos cerámicos y piedras naturales, tanto en interiores como exteriores.',
    'Presentación: Bolsa de 25 kg. Clasificación: Adhesivo cementicio flexible (C2TE). Uso: Interior y exterior, paredes y pisos. Rendimiento aproximado: 4 a 6 kg/m² según llana dentada. Tiempo abierto extendido.',
    22000.00, 18700.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_50vgrt50vgrt50vg.jpg', 'PEGALUX', @admin1_id, @secretario1_id, NULL
);

-- 6.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_9544pi9544pi9544.jpg
--     Estado: En Stock | Oferta: 20% | Creado por Admin 2, Editado por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    6, 3, 'ADH-FOR-02',
    'FORTEBOND Pegamento Extra Fuerte para Revestimientos 25 kg',
    'Pegamento cementicio extra fuerte de máxima adherencia y flexibilidad, desarrollado para porcelanatos, piedras naturales y placas de grandes formatos en obras exigentes.',
    'Presentación: Bolsa de 25 kg. Clasificación: C2TES1 deformable. Apto losa radiante, fachadas, porcelanatos de baja absorción y grandes formatos (hasta 120 x 120 cm). Consumo: 5 a 7 kg/m² con doble encolado.',
    28000.00, 22400.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_9544pi9544pi9544.jpg', 'CONSTRUMUNDO', @admin2_id, @admin1_id, NULL
);

-- 6.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_97u99m97u99m97u9.jpg
--     Estado: En Stock | Sin Oferta | Creado por Secretario 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    6, 3, 'ADH-PGM-03',
    'PEGAMAX Pegamento para Revestimientos 25 kg',
    'Pegamento multipropósito de máxima adherencia para colocación de piedra, cerámica y porcelanato. Excelente trabajabilidad y resistencia mecánica para uso interior y exterior.',
    'Presentación: Bolsa de 25 kg. Base: Cemento Portland, áridos seleccionados y aditivos poliméricos de retención hídrica. Uso: Pisos y muros interiores/exteriores. Fraguado transitable: 24 horas.',
    21500.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_97u99m97u99m97u9.jpg', 'GRUPO CONSTRUMAT', @secretario1_id, NULL, NULL
);

-- 6.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_qdx27nqdx27nqdx2.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Admin 2, Editado por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    6, 3, 'ADH-SUP-04',
    'SUPRAGRIP Pegamento para Revestimientos y Porcelanato 25 kg',
    'Adhesivo impermeable de máxima adherencia formulado para revestimientos cerámicos, piedras y porcelanatos. Previene el deslizamiento vertical en paredes y soporta cambios térmicos en exteriores.',
    'Presentación: Bolsa de 25 kg. Clasificación: C2T antideslizante. Agua de amasado: 6 a 6,5 litros por bolsa. Apto interior y exterior sobre revoques cementicios y carpetas niveladas.',
    24500.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_qdx27nqdx27nqdx2.jpg', 'GRUPO CONSTRUEXPRESS', @admin2_id, @admin2_id, NULL
);

-- 6.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_vts2pqvts2pqvts2.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Admin 1, Dado de baja por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    6, 3, 'ADH-REV-05',
    'REVESTIFIX Pegamento para Revestimientos 25 kg',
    'Pegamento cementicio de alta adherencia para colocación de revestimientos de pared, cerámicos y piezas pétreas en ambientes interiores y exteriores.',
    'Presentación: Bolsa de 25 kg. Rendimiento promedio: 4 a 5 kg/m² según rugosidad del sustrato. Aplicación con llana dentada de 8 a 10 mm. Secado completo para pastinado: 24 horas.',
    19800.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_vts2pqvts2pqvts2.jpg', 'REVESTIFIX', @admin1_id, NULL, @admin2_id
);


-- ==============================================================================
-- CATEGORÍA 7: VARIOS (id_categoria = 7, unidad un = 3)
-- ==============================================================================

-- 7.1 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_1ka7w01ka7w01ka7.jpg
--     Estado: En Stock | Oferta: 20% | Creado por Secretario 1, Editado por Admin 2
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    7, 3, 'VAR-LUM-01',
    'LUME Lámpara de Mesa - Origami Terra',
    'Lámpara de mesa decorativa con base cilíndrica de cerámica texturizada en tono ocre terracota y pantalla plisada estilo origami color natural. Genera una luz ambiental cálida y acogedora.',
    'Altura total: 42 cm. Diámetro pantalla: 30 cm. Base: Cerámica artesanal mate. Pantalla: Papel textil plisado ignífugo. Portalámpara: Rosca E27 (apta LED hasta 15W). Cable textil trenzado de 1,5 m con interruptor.',
    85000.00, 68000.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_1ka7w01ka7w01ka7.jpg', 'CASA LUZ', @secretario1_id, @admin2_id, NULL
);

-- 7.2 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_ek9b01ek9b01ek9b.jpg
--     Estado: En Stock | Sin Oferta | Creado por Admin 1, Sin ediciones
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    7, 3, 'VAR-ALM-02',
    'ALMA Vasijas Escultóricas - Tierra (Set x 3)',
    'Set decorativo de 3 vasijas escultóricas artesanales de formas orgánicas en cerámica porosa texturizada, combinando tonos terracota, mostaza ocre y gris piedra para estanterías o mesas.',
    'Incluye: 3 piezas de alturas variadas (18 cm, 22 cm y 29 cm). Material: Cerámica gres de acabado rústico mate texturizado. Uso recomendado: Decorativo interior o flores secas.',
    64000.00, 0.00, 0, 1,
    'Img/Productos/Gemini_Generated_Image_ek9b01ek9b01ek9b.jpg', 'GRUPO OBJETO', @admin1_id, NULL, NULL
);

-- 7.3 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_k6vbkwk6vbkwk6vb.jpg
--     Estado: En Stock | Oferta: 30% | Creado por Admin 2, Editado por Secretario 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    7, 3, 'VAR-ADH-03',
    'ADHERIA Plancha de Stickers de Vinilo - Mosaico Colonial (15x15 cm)',
    'Plancha de stickers autoadhesivos de vinilo lavable con diseño de mosaico calcáreo colonial en tonos celeste grisáceo, terracota y crema. Renovación inmediata de azulejos sin obra ni polvo.',
    'Contenido: Plancha con 12 azulejos vinílicos precortados de 15 x 15 cm cada uno. Material: Vinilo autoadhesivo PVC laminado mate resistente al agua, vapor y limpieza con paño húmedo. Fácil recorte con tijera.',
    18000.00, 12600.00, 1, 1,
    'Img/Productos/Gemini_Generated_Image_k6vbkwk6vbkwk6vb.jpg', 'GRUPO DECOPARED', @admin2_id, @secretario1_id, NULL
);

-- 7.4 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_mpu60rmpu60rmpu6.jpg
--     Estado: Sin Stock | Sin Oferta | Creado por Admin 1, Editado por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    7, 3, 'VAR-SIL-04',
    'SILUETA Espejo Decorativo Orgánico - Guijarro Latón',
    'Espejo decorativo de pared con silueta orgánica asimétrica estilo guijarro y marco metálico fino en terminación latón dorado cepillado. Aporta amplitud y luz natural a recibidores y baños.',
    'Medidas: 70 x 85 cm. Cristal: Espejo float de 4 mm libre de distorsión. Marco: Perfil metálico de aluminio anodizado acabado latón cepillado. Incluye kit de fijación posterior para colgado vertical u horizontal.',
    118000.00, 0.00, 0, 2,
    'Img/Productos/Gemini_Generated_Image_mpu60rmpu60rmpu6.jpg', 'GRUPO AMBIENTE', @admin1_id, @admin1_id, NULL
);

-- 7.5 Imagen de referencia: Public/Img/Productos/Gemini_Generated_Image_tn3akntn3akntn3a.jpg
--     Estado: Dado de Baja | Sin Oferta | Creado por Secretario 1, Editado por Admin 2, Dado de baja por Admin 1
INSERT INTO productos (
    id_categoria, id_unidad_venta, codigo_local, nombre_producto, descripcion,
    detalles_tecnicos, precio, precio_oferta, en_oferta, id_estado_producto,
    url_imagen_producto, proveedor, creado_por, editado_por, dado_de_baja_por
) VALUES (
    7, 3, 'VAR-FOR-05',
    'FORMA Escultura Decorativa - Arco Travertino',
    'Escultura arquitectónica de doble arco concéntrico tallada en piedra travertino natural porosa en tono arena crema. Pieza minimalista de gran presencia para consolas, mesas ratonas o bibliotecas.',
    'Dimensiones: 24 cm alto x 19 cm ancho x 7 cm profundidad. Material: Piedra natural travertino sin empastar con veta y porosidad orgánica única en cada pieza. Peso aproximado: 2,4 kg.',
    56000.00, 0.00, 0, 3,
    'Img/Productos/Gemini_Generated_Image_tn3akntn3akntn3a.jpg', 'ATELIER CASA', @secretario1_id, @admin2_id, @admin1_id
);
