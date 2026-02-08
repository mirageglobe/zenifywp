<?php
/**
 * ZenifyWP functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package zenifywp
 */

if ( ! function_exists( 'zenifywp_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function zenifywp_setup() {
		/*
		 * Make theme available for translation.
		 */
		load_theme_textdomain( 'zenifywp', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 */
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 150, 150 );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'menu-1' => esc_html__( 'Primary', 'zenifywp' ),
		) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 */
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );

		// Add support for responsive embeds.
		add_theme_support( 'responsive-embeds' );

		// Add support for wide alignment.
		add_theme_support( 'align-wide' );

		// Add WooCommerce support.
		add_theme_support( 'woocommerce' );
	}
endif;
add_action( 'after_setup_theme', 'zenifywp_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function zenifywp_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'zenifywp_content_width', 950 );
}
add_action( 'after_setup_theme', 'zenifywp_content_width', 0 );

/**
 * Register widget area.
 */
function zenifywp_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Main Sidebar', 'zenifywp' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'zenifywp' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'zenifywp_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function zenifywp_scripts() {
	// Google Fonts
	wp_enqueue_style( 'zenifywp-fonts', 'https://fonts.googleapis.com/css?family=Open+Sans|Source+Sans+Pro|Lato', array(), null );

	// Font Awesome
	wp_enqueue_style( 'font-awesome', 'https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css', array(), '4.7.0' );

	// Bootstrap
	wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/bootstrap/3.3.7/css/bootstrap.min.css', array(), '3.3.7' );
	wp_enqueue_script( 'bootstrap', 'https://cdn.jsdelivr.net/bootstrap/3.3.7/js/bootstrap.min.js', array( 'jquery' ), '3.3.7', true );

	// Main Stylesheet
	wp_enqueue_style( 'zenifywp-style', get_stylesheet_uri(), array( 'bootstrap' ), '3.2.5' );
	wp_enqueue_style( 'zenifywp-custom-style', get_template_directory_uri() . '/library/custom-style.css', array( 'zenifywp-style' ), '3.5' );

	// Dark Mode Script
	wp_enqueue_script( 'zenifywp-dark-mode', get_template_directory_uri() . '/js/dark-mode.js', array(), '1.0', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'zenifywp_scripts' );

/**
 * Add editor styles.
 */
function zenifywp_add_editor_styles() {
	add_editor_style( 'library/custom-style.css' );
}
add_action( 'admin_init', 'zenifywp_add_editor_styles' );

/**
 * Customizer additions.
 */
function zenifywp_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'zwp_section', array(
		'title'       => esc_html__( 'Zenify Settings', 'zenifywp' ),
		'priority'    => 120,
		'capability'  => 'edit_theme_options',
		'description' => esc_html__( 'Allows you to edit layout', 'zenifywp' ),
	) );

	// Menu layout setting
	$wp_customize->add_setting( 'zwp_menu_layout_setting', array(
		'default'           => 'top',
		'type'              => 'option',
		'sanitize_callback' => 'zenifywp_sanitize_radio',
	) );

	$wp_customize->add_control( 'zwp_menu_layout_control', array(
		'label'    => esc_html__( 'Menu layout', 'zenifywp' ),
		'section'  => 'zwp_section',
		'settings' => 'zwp_menu_layout_setting',
		'type'     => 'radio',
		'choices'  => array(
			'top'   => esc_html__( 'Top menu', 'zenifywp' ),
			'left'  => esc_html__( 'Left menu', 'zenifywp' ),
			'right' => esc_html__( 'Right menu', 'zenifywp' ),
		),
	) );

	// Menu show author
	$wp_customize->add_setting( 'zwp_menu_show_author_setting', array(
		'default'           => 'show',
		'type'              => 'option',
		'sanitize_callback' => 'zenifywp_sanitize_radio',
	) );

	$wp_customize->add_control( 'zwp_menu_show_author_control', array(
		'label'    => esc_html__( 'Show author', 'zenifywp' ),
		'section'  => 'zwp_section',
		'settings' => 'zwp_menu_show_author_setting',
		'type'     => 'radio',
		'choices'  => array(
			'show' => esc_html__( 'Show', 'zenifywp' ),
			'hide' => esc_html__( 'Hide', 'zenifywp' ),
		),
	) );
}
add_action( 'customize_register', 'zenifywp_customize_register' );

/**
 * Radio box sanitization function
 */
function zenifywp_sanitize_radio( $input, $setting ) {
	$input   = sanitize_key( $input );
	$choices = $setting->manager->get_control( $setting->id )->choices;
	return ( array_key_exists( $input, $choices ) ? $input : $setting->default );
}

/**
 * Menu fallback function
 */
function zenifywp_menu_fallback() {
	echo '<ul class="nav navbar-nav navbar-right">';
	wp_list_pages( array(
		'title_li' => '',
		'depth'    => 1,
		'number'   => 5,
	) );
	echo '</ul>';
}

/**
 * Custom Bootstrap Nav Walker
 */
/**
 * Custom Bootstrap Nav Walker
 */
class ZenifyWP_Bootstrap_Nav_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul class=\"dropdown-menu\">\n";
	}

	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;
		
		if ( $args->has_children ) {
			$classes[] = 'dropdown';
		}
		
		if ( in_array( 'current-menu-item', $classes ) ) {
			$classes[] = 'active';
		}

		$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names . '>';

		$atts = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';

		if ( $args->has_children && $depth === 0 ) {
			$atts['href']          = '#';
			$atts['data-toggle']   = 'dropdown';
			$atts['class']         = 'dropdown-toggle';
			$atts['aria-haspopup'] = 'true';
		}

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$item_output = $args->before;
		$item_output .= '<a' . $attributes . '>';
		$item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
		if ( $args->has_children && $depth === 0 ) {
			$item_output .= ' <b class="caret"></b>';
		}
		$item_output .= '</a>';
		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
		if ( ! $element ) {
			return;
		}
		$id_field = $this->db_fields['id'];
		if ( isset( $args[0] ) && is_array( $args[0] ) ) {
			$args[0]['has_children'] = ! empty( $children_elements[ $element->$id_field ] );
		} elseif ( is_object( $args[0] ) ) {
			$args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
		}
		parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
	}
}
