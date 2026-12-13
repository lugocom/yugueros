<?php

if (! defined('WP_DEBUG')) { die( 'Direct access forbidden.' ); }

/**
* Blocksy child theme functions and definitions.
*
* Add your custom PHP in this file.
*/

// // Cargar traducciones para el tema hijo
// function load_child_theme_textdomain() {
//     load_child_theme_textdomain('blocksy-child', get_stylesheet_directory() . '/languages');
// }
// add_action('after_setup_theme', 'load_child_theme_textdomain');

// // Habilitar el modo WP_DEBUG
// define( 'WP_DEBUG', true );
// // Habilitar el registro de depuración en el archivo /wp-content/debug.log
// define( 'WP_DEBUG_LOG', true );
// // Deshabilitar la visualización de errores y advertencias
// define( 'WP_DEBUG_DISPLAY', false );
// @ini_set( 'display_errors', 0 );



// ----------------------------------------------------------------------------
//	--- Register scripts Theme

function wu_register_init_scripts () {
	// wp_register_style( 'saltw',
	// 	get_theme_file_uri('/assets/css/application.css' ));
	wp_register_style( 'saltw_contacto',
	get_theme_file_uri('/assets/css/contacto.css' ));

	// wp_register_style( 'saltw',
	// 	get_theme_file_uri('/assets/css/application.css' ));

	// wp_register_style(
	// 	// $handle [string]. Required.
	// 	// Uniq slug para registrar la hoja d estilos
	// 	'wu-page-print',
	// 	// $src [string|false]. Required,
	// 	// relative path / URL de la hoja de estilos
	// 	// get_theme_file_uri('/assets/css/wu-estatik-back.css'),
	// 	get_theme_file_uri('/assets/css/print.css'),
	// 	// $deps [array]. Optional | Default: array()
	// 	// matriz de hojas de estilo dependientes
	// 	// Necesario para cambiar $ver
	// 	false,
	// 	// $ver [string|bool|null]. Optional | Default:false
	// 	NULL
	// 	// $media [string]. Optional | Default:'all'
	// );


	// Register scripts theme
	// wp_register_script( 'saltw_inline_scripts',
	// 	get_theme_file_uri('/assets/js/saltw_inline_scripts.js' ));
}
add_action ('init', 'wu_register_init_scripts');


// ----------------------------------------------------------------------------
//	--- Enqueue scripts Theme

function wu_add_wp_enqueue_scripts() {
	if ( is_page( 'contacto' ) ) {
		wp_enqueue_style( 'saltw_contacto' );
		// wp_enqueue_script( 'ifacebook',
		//     get_theme_file_uri('/assets/js/ifacebook.js' ));
	}

	// wp_enqueue_style( 'saltw' );

	wp_enqueue_style(
		// string $handle Required
		'saltw',
		// string $src = ''
		get_theme_file_uri('/assets/css/application.css' ),
		// string[] $deps = array()
		array(),
		// string|bool|null $ver = false
		filemtime( get_theme_file_path('/assets/css/application.css' ) ),
		// string $media = 'all'
	);

	// @media print
	wp_enqueue_style(
		// string $handle Required
		'wu_print',
		// string $src = ''
		get_theme_file_uri('/assets/css/print.css' ),
		// string[] $deps = array()
		array(),
		// string|bool|null $ver = false
		filemtime( get_theme_file_path('/assets/css/print.css' ) ),
		// string $media = 'all'
		'print'
	);

	// if ( is_404() ) {
	// 	wp_enqueue_style( 'saltw_404' );
	// }

	// Load my custom scripts
}
add_action( 'wp_enqueue_scripts', 'wu_add_wp_enqueue_scripts', 100 );


/**
* Añade tamaños de imagen personalizados en WordPress usando un ratio dado.
*
* @param float $ratio  Ejemplo: 1.5 para 3:2, 1.333 para 4:3, etc.
* @param int   $medium  Ancho base para 'medium' (opcional, por defecto 300)
*/

define('WU_IMAGE_SIZES_RATIO', 502/1920);
define('WU_IMAGE_SIZE_MEDIUM_W', 248);

function wu_custom_core_image_sizes($ratio = 1.5, $medium = 600)
{
	// Calcula las alturas según el ratio
	$medium_w = $medium;
	$medium_h = intval($medium / $ratio);

	$large_w = $medium * 2;
	// $large_h = intval($large_w / $ratio);
	$large_h = $medium_h * 2;

	$medium_large = intval( ($medium_w + $large_w) / 2 );
	$retina_1_5x = $large_w * 1.5;
	$retina_2x = $large_w * 2;

	$thumb_w = intval($medium / 2);
	$thumb_h = intval($medium_h / 2);

	// Actualiza los tamaños en Ajustes > Medios
	update_option('thumbnail_size_w', $thumb_w);
	update_option('thumbnail_size_h', $thumb_h);
	update_option('thumbnail_crop', 0);

	update_option('medium_size_w', $medium_w);
	update_option('medium_size_h', $medium_h);

	update_option('large_size_w', $large_w);
	update_option('large_size_h', $large_h);

	// medium_large (768 px por defecto) [Opcional]
	// Tamaño intermedio entre medium y large.
	update_option('medium_large_size_w', $medium_large);
	update_option('medium_large_size_h', 9999);

	// Retina 1.5x: large x 1.5
	update_option('1536x1536_size_w', $retina_1_5x);
	update_option('1536x1536_size_h', 9999);

	// Retina 2x: large x 2px
	update_option('2048x2048_size_w', $retina_2x);
	update_option('2048x2048_size_h', 9999);
}
add_action('admin_init', function() {
	wu_custom_core_image_sizes(WU_IMAGE_SIZES_RATIO, WU_IMAGE_SIZE_MEDIUM_W);
});

function wu_register_custom_image_widths ()
{
	global $_wp_additional_image_sizes;

	// Anchos basados en estadísticas 2024-2025
	// $widths = [320, 360, 375, 390, 393, 414, 428, 600, 768, 1024, 1280, 1440, 1920, 2560];
	// Anchos basados en saltos entre medidas
	$widths = [360, 400, 480, 600, 768, 900, 1024, 1280, 1440, 1680, 1920, 2560];

	// Anchos registrados como oficiales
	$core_widths = [
		get_option('thumbnail_size_w'),
		get_option('medium_size_w'),
		get_option('large_size_w'),
		get_option('medium_large_size_w'),
		get_option('1536x1536_size_w'),
		get_option('2048x2048_size_w'),
	];

	foreach ($widths as $w)
	{
		// ¿Existe ya este tamaño en los oficiales?
		if (in_array($w, $core_widths)) continue;

		// ¿Ya existe como personalizado?
		if (!empty($_wp_additional_image_sizes["device_{$w}"])) continue;

		add_image_size("device_{$w}", $w, 9999, false);
	}
}
add_action('after_setup_theme', 'wu_register_custom_image_widths');


// ----------------------------------------------------------------------------
//	--- Ajuste de orden  de listado de tarjetas de Categoríaa

add_action('pre_get_posts', function($query) {
    if (!is_admin() && $query->is_main_query() && (is_category() || is_tax()))
	{
        $query->set('orderby', 'title'); // Orden alfabético
        $query->set('order', 'ASC');

        // Incluir entradas de subcategorías también
        $query->set('include_children', true);
    }
});



// ----------------------------------------------------------------------------
//	--- Ajuste de orden  de listado de tarjetas en la página de entradas (blog))

function ordenar_blog_alfabeticamente( $query ) {
    if ( $query->is_home() && $query->is_main_query() ) {
        $query->set( 'orderby', 'title' );
        $query->set( 'order', 'ASC' );
    }
}
add_action( 'pre_get_posts', 'ordenar_blog_alfabeticamente' );







// ----------------------------------------------------------------------------

function mostrar_en_catalogo_shortcode_old( $atts )
{
	// Parámetros por defecto
	$atts = shortcode_atts( array(
		'id'    => '',
		'class' => 'en-catalogo header-a4 footer-a4',
	), $atts );

	if ( empty( $atts['id'] ) ) return '';

	$post = get_post( $atts['id'] );
	if ( ! $post ) return '';

	$content = apply_filters( 'the_content', $post->post_content );

	$class = trim( $atts['class'] );

	$classes_array = explode(' ', $class);

	libxml_use_internal_errors(true); // Evitar warnings por HTML5
	$dom = new DOMDocument();
	$dom->loadHTML('<?xml encoding="utf-8"?><div>' . $content . '</div>');

	$xpath = new DOMXPath( $dom );

	// Construir una expresión XPath que busque cualquiera de las clases indicadas
	$xpath_classes = [];
	foreach ($classes_array as $c)
	{
		$xpath_classes[] = 'contains(concat(" ", normalize-space(@class), " "), " ' . $c . ' ")';
	}
	$xpath_query = '//*[' . implode(' or ', $xpath_classes) . ']';

	$nodes = $xpath->query($xpath_query);

	$output = '';
	foreach ($nodes as $node) {
		$output .= $dom->saveHTML($node) . "\n";
	}

	return $output ?: 'No se han encontrado bloques con la clase indicada.';
}
// add_shortcode( 'catalogo', 'mostrar_en_catalogo_shortcode_old' );

function mostrar_en_catalogo_shortcode_class( $atts ) {
	// Parámetros por defecto
	$atts = shortcode_atts( array(
		'id'    => '',
		'class' => 'en-catalogo header-a4 footer-a4',
	), $atts );

	if ( empty( $atts['id'] ) ) return '';

	$post = get_post( $atts['id'] );
	if ( ! $post ) return '';

	// Procesa el contenido y lo convierte correctamente a HTML
	$content = apply_filters( 'the_content', $post->post_content );
	$content = mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8');

	$class = trim( $atts['class'] );
	$classes_array = explode( ' ', $class );

	libxml_use_internal_errors( true ); // Evita warnings por HTML5
	$dom = new DOMDocument();
	$dom->loadHTML( '<?xml encoding="utf-8"?><div>' . $content . '</div>' );

	$xpath = new DOMXPath( $dom );

	// Construye una expresión XPath para buscar todas las clases indicadas
	$xpath_classes = array();
	foreach ( $classes_array as $c ) {
		$xpath_classes[] = 'contains(concat(" ", normalize-space(@class), " "), " ' . $c . ' ")';
	}
	$xpath_query = '//*[' . implode( ' or ', $xpath_classes ) . ']';

	$nodes = $xpath->query( $xpath_query );

	$output = '';
	foreach ( $nodes as $node ) {
		// Extrae el HTML de cada nodo, preservando atributos como loading="lazy"
		$output .= $dom->saveHTML( $node ) . "\n";
	}

	return $output ?: 'No se han encontrado bloques con la clase indicada.';
}
// add_shortcode( 'catalogo', 'mostrar_en_catalogo_shortcode' );

function mostrar_en_catalogo_shortcode( $atts ) {
	static $rendering_ids = array();

	$atts = shortcode_atts( array(
		'id'    => '',
		'class' => 'en-catalogo header-a4 footer-a4',
	), $atts );

	// El id tiene que ser un entero positivo. get_post() con 0 o vacío devolvería la entrada global.
	$raw_id = is_scalar( $atts['id'] ) ? trim( (string) $atts['id'] ) : '';
	$post_id = filter_var( $raw_id, FILTER_VALIDATE_INT, array(
		'options' => array( 'min_range' => 1 ),
	) );
	if ( ! is_int( $post_id ) ) {
		return '';
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return '';
	}

	// El marcado de catálogo vive en entradas y páginas (article.post / article.page).
	if ( ! in_array( $post->post_type, array( 'post', 'page' ), true ) ) {
		return '';
	}

	// Publicado es visible para cualquier visitante. Borrador, privado, programado
	// y papelera solo si el usuario puede leer esa entrada.
	if ( 'publish' !== $post->post_status && ! current_user_can( 'read_post', $post->ID ) ) {
		return '';
	}

	if ( post_password_required( $post ) ) {
		return '';
	}

	$post_id = (int) $post->ID;
	$current_id = (int) get_the_ID();

	// Autoinclusión (la entrada en curso) y ciclos indirectos (A incluye B que incluye A).
	if ( $current_id === $post_id || isset( $rendering_ids[ $post_id ] ) ) {
		return '';
	}

	$pushed_ids = array();
	if ( $current_id > 0 && ! isset( $rendering_ids[ $current_id ] ) ) {
		$rendering_ids[ $current_id ] = true;
		$pushed_ids[] = $current_id;
	}
	$rendering_ids[ $post_id ] = true;
	$pushed_ids[] = $post_id;

	try {
		$content = apply_filters( 'the_content', $post->post_content );
		$content = mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8');

		$class = trim( $atts['class'] );
		$classes_array = explode( ' ', $class );

		libxml_use_internal_errors( true );
		$dom = new DOMDocument();
		$dom->loadHTML('<?xml encoding="utf-8"?>' . $content);

		$xpath = new DOMXPath( $dom );

		$xpath_classes = array();
		foreach ( $classes_array as $c ) {
			$xpath_classes[] = 'contains(concat(" ", normalize-space(@class), " "), " ' . $c . ' ")';
		}
		$xpath_query = '//*[' . implode( ' or ', $xpath_classes ) . ']';

		$nodes = $xpath->query( $xpath_query );

		$output = '';
		foreach ( $nodes as $node ) {
			// Extrae el HTML del nodo completo, incluyendo encabezados y toda la estructura interna
			$output .= $dom->saveHTML($node) . "\n";
		}

		return $output ?: 'No se han encontrado bloques con la clase indicada.';
	} finally {
		foreach ( $pushed_ids as $rendering_id ) {
			unset( $rendering_ids[ $rendering_id ] );
		}
	}
}
add_shortcode( 'catalogo', 'mostrar_en_catalogo_shortcode' );



// ----------------------------------------------------------------------------
// 	--- Contact Form 7  ---

//	--- Quitar <p> y <br/> de Contact Form 7 ---

// add_filter('wpcf7_autop_or_not', '__return_false');


/*************************************/
/* --- Métodos comunes front-end --- */
/*************************************/

/**
* the_back_tfno()
* Muda por patrones un string($phone)
* a formato html5 href="tel+:{$phone}" para o backend
* @param string
* @return string
*/

function the_back_tfno($phone) {
	preg_match( '/\(.+\)/', $phone, $prefix );
	if ( !empty ($prefix[0]) ) {
		$sufix = str_replace( $prefix[0], '', $phone );
		$nacional = intval(preg_replace('/[^0-9]+/', '', $sufix));
		$internacional = intval( preg_replace( '/[^0-9]+/', '', $prefix[0] ) );

		return '+' . $internacional  . $nacional;

	} else {
		$tfno = intval(preg_replace('/[^0-9]+/', '', $phone ));

		return '+34' . $tfno;    // Else set +34 (Spain)
	}
}

/**
* the_front_tfno()
* Muda por patrones un string($phone)
* a formato espaciado para html
* @param string
* @return string
*/

function the_front_tfno ($tfno) {
	$string = substr( $tfno, 0, 3 );
	$string .= ' ';
	$string .= substr( $tfno, 3, 3 );
	$string .= ' ';
	$string .= substr( $tfno, 6, 3 );

	return $string;
}

// -------------------------------------------------------------
// 		--- Cargar todas las imágenes antes de imprimir ---
// -------------------------------------------------------------

function cargar_script_impresion_lazy_fix() {
	?>
	<script>
	(function () {
		function prepararImpresion() {
			// LazySizes o similares
			document.querySelectorAll('img.lazyload, img.lazyloading, img.lazyautosizes, img.lazyloaded').forEach(img => {
				// Si tienen data-src o data-srcset, aplicarlos manualmente
				if (img.dataset.src) {
					img.src = img.dataset.src;
				}
				if (img.dataset.srcset) {
					img.srcset = img.dataset.srcset;
				}

				// También desactivar lazy por si acaso
				img.classList.remove('lazyload', 'lazyautosizes', 'lazyloading', 'lazyloaded');
				img.loading = 'eager';
			});

			// Reforzar con `loading="eager"` para otros navegadores
			document.querySelectorAll('img').forEach(img => {
				img.setAttribute('loading', 'eager');
			});

			// Forzar un pequeño retraso antes de imprimir para asegurarse de que todo el contenido se haya cargado
			setTimeout(() => {
				window.print();
			}, 500);  // 500ms de retraso para asegurarse que las imágenes han cargado
		}

		// Evento estándar
		window.addEventListener('beforeprint', prepararImpresion);

		// Fallback para Safari
		if (window.matchMedia) {
			var mql = window.matchMedia('print');
			mql.addListener(function(e) {
				if (e.matches) prepararImpresion();
			});
		}
	})();
	</script>
	<?php
}
add_action('wp_footer', 'cargar_script_impresion_lazy_fix');


// ----------------------------------------------------------------------------
// --- Habilitar la columna de post-id en en WordPress ---
// 		Mostrar columna ID en Entradas

// add_filter('manage_posts_columns', 'add_post_id_column', 5);
// add_action('manage_posts_custom_column', 'show_post_id_column', 5, 2);
//
// function add_post_id_column($columns) {
//     $columns['post_id'] = 'ID';
//     return $columns;
// }
//
// function show_post_id_column($column, $post_id) {
//     if ($column === 'post_id') {
//         echo $post_id;
//     }
// }
//
// // Mostrar columna ID en Páginas
// add_filter('manage_pages_columns', 'add_page_id_column', 5);
// add_action('manage_pages_custom_column', 'show_page_id_column', 5, 2);
//
// function add_page_id_column($columns) {
//     $columns['page_id'] = 'ID';
//     return $columns;
// }
//
// function show_page_id_column($column, $post_id) {
//     if ($column === 'page_id') {
//         echo $post_id;
//     }
// }

// ----------------------------------------------------------------------------
// --- Habilitar la subida de imágenes en formato SVG en WordPress ---

// function wu_custom_upload_mimes( $existing_mimes = array() )
// {
// 	$existing_mimes['svg'] = 'image/svg+xml';
// 	return $existing_mimes;
// }
// add_filter( 'upload_mimes', 'wu_custom_upload_mimes' );
