<?php
/**
 * Setup, styles and pattern categories of Kerbit.
 *
 * @package Kerbit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The stylesheets that every page needs, from general to specific.
 *
 * @return string[] Names of the files in assets/css.
 */
function kerbit_base_styles() {
	return array( 'generic', 'elements', 'objects' );
}

/**
 * Loads the base stylesheets in the editor.
 */
function kerbit_setup() {
	foreach ( kerbit_base_styles() as $name ) {
		add_editor_style( "assets/css/$name.css" );
	}
}
add_action( 'after_setup_theme', 'kerbit_setup' );

/**
 * Loads the base stylesheets on the website.
 */
function kerbit_enqueue_styles() {
	$version = wp_get_theme( get_template() )->get( 'Version' );

	foreach ( kerbit_base_styles() as $name ) {
		$handle = "kerbit-$name";
		wp_enqueue_style( $handle, get_theme_file_uri( "assets/css/$name.css" ), array(), $version );
		wp_style_add_data( $handle, 'path', get_theme_file_path( "assets/css/$name.css" ) );
	}

	// Browsers that draw the arrows of a slider read these names aloud.
	wp_add_inline_style(
		'kerbit-objects',
		sprintf(
			':root{--kerbit-previous:%1$s;--kerbit-next:%2$s}',
			wp_json_encode( wp_strip_all_tags( __( 'Previous', 'kerbit' ) ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ),
			wp_json_encode( wp_strip_all_tags( __( 'Next', 'kerbit' ) ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE )
		)
	);
}
add_action( 'wp_enqueue_scripts', 'kerbit_enqueue_styles' );

/**
 * Loads the scripts for the movement of the page. Everything can be used without them.
 */
function kerbit_enqueue_scripts() {
	$version = wp_get_theme( get_template() )->get( 'Version' );

	foreach ( array( 'header', 'reveal', 'masonry', 'search', 'toc' ) as $name ) {
		wp_enqueue_script(
			"kerbit-$name",
			get_theme_file_uri( "assets/js/$name.js" ),
			array(),
			$version,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	$words = array(
		'close' => __( 'Close search', 'kerbit' ),
		'send'  => __( 'Search', 'kerbit' ),
	);
	wp_add_inline_script( 'kerbit-search', 'const kerbitSearch = ' . wp_json_encode( $words ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'kerbit_enqueue_scripts' );

/**
 * Loads each stylesheet only together with the block it belongs to.
 */
function kerbit_block_styles() {
	$files = array(
		'core/accordion'            => array( 'blocks/core-accordion' ),
		'core/archives'             => array( 'blocks/core-lists' ),
		'core/audio'                => array( 'blocks/core-media' ),
		'core/avatar'               => array( 'blocks/core-author' ),
		'core/breadcrumbs'          => array( 'blocks/core-breadcrumbs' ),
		'core/button'               => array( 'blocks/core-button' ),
		'core/calendar'             => array( 'blocks/core-calendar' ),
		'core/categories'           => array( 'blocks/core-lists' ),
		'core/code'                 => array( 'blocks/core-text' ),
		'core/columns'              => array( 'components/features', 'components/dish', 'components/post' ),
		'core/comments'             => array( 'blocks/core-comments' ),
		'core/comments-pagination'  => array( 'blocks/core-query-pagination' ),
		'core/cover'                => array( 'blocks/core-cover' ),
		'core/details'              => array( 'blocks/core-details' ),
		'core/embed'                => array( 'blocks/core-media' ),
		'core/file'                 => array( 'blocks/core-file' ),
		'core/footnotes'            => array( 'blocks/core-footnotes' ),
		'core/gallery'              => array( 'blocks/core-gallery', 'blocks/core-media' ),
		'core/group'                => array( 'components/header', 'components/footer', 'components/opening', 'components/features', 'components/people', 'components/courses', 'components/dish', 'components/post', 'components/sidebar', 'components/article' ),
		'core/icon'                 => array( 'blocks/core-icon' ),
		'core/image'                => array( 'blocks/core-image', 'blocks/core-media' ),
		'core/latest-comments'      => array( 'blocks/core-lists' ),
		'core/latest-posts'         => array( 'blocks/core-lists' ),
		'core/list'                 => array( 'blocks/core-text' ),
		'core/loginout'             => array( 'blocks/core-loginout' ),
		'core/media-text'           => array( 'blocks/core-media-text' ),
		'core/navigation'           => array( 'blocks/core-navigation' ),
		'core/page-list'            => array( 'blocks/core-lists' ),
		'core/paragraph'            => array( 'blocks/core-text' ),
		'core/post-author'          => array( 'blocks/core-author' ),
		'core/post-comments-form'   => array( 'blocks/core-comments' ),
		'core/post-excerpt'         => array( 'blocks/core-post-excerpt' ),
		'core/post-featured-image'  => array( 'blocks/core-image' ),
		'core/post-navigation-link' => array( 'components/post' ),
		'core/post-template'        => array( 'blocks/core-post-template' ),
		'core/post-terms'           => array( 'components/post' ),
		'core/preformatted'         => array( 'blocks/core-text' ),
		'core/pullquote'            => array( 'blocks/core-text' ),
		'core/query-pagination'     => array( 'blocks/core-query-pagination' ),
		'core/quote'                => array( 'blocks/core-text' ),
		'core/read-more'            => array( 'blocks/core-post-excerpt' ),
		'core/rss'                  => array( 'blocks/core-lists' ),
		'core/search'               => array( 'blocks/core-search' ),
		'core/separator'            => array( 'blocks/core-separator' ),
		'core/site-title'           => array( 'blocks/core-site-title' ),
		'core/social-links'         => array( 'blocks/core-social-links' ),
		'core/table'                => array( 'blocks/core-media', 'blocks/core-table' ),
		'core/terms-query'          => array( 'components/topics' ),
		'core/tabs'                 => array( 'blocks/core-tabs' ),
		'core/tag-cloud'            => array( 'blocks/core-tag-cloud' ),
		'core/verse'                => array( 'blocks/core-text' ),
		'core/video'                => array( 'blocks/core-media' ),
	);

	foreach ( $files as $block => $names ) {
		foreach ( $names as $name ) {
			wp_enqueue_block_style(
				$block,
				array(
					'handle' => 'kerbit-' . basename( $name ),
					'src'    => get_theme_file_uri( "assets/css/$name.css" ),
					'path'   => get_theme_file_path( "assets/css/$name.css" ),
				)
			);
		}
	}
}
add_action( 'init', 'kerbit_block_styles' );

/**
 * Registers the block styles that need a stylesheet. The others are in styles/blocks.
 */
function kerbit_register_block_styles() {
	$styles = array(
		'core/button'        => array( 'text' => __( 'Text with a line', 'kerbit' ) ),
		'core/categories'    => array( 'row' => __( 'Row', 'kerbit' ) ),
		'core/cover'         => array( 'fade' => __( 'Fades into the page', 'kerbit' ) ),
		'core/gallery'       => array(
			'mosaic' => __( 'Mosaic', 'kerbit' ),
			'slider' => __( 'Slider', 'kerbit' ),
		),
		'core/group'         => array( 'slider' => __( 'Slider', 'kerbit' ) ),
		'core/icon'          => array(
			'flame'   => __( 'Flame', 'kerbit' ),
			'fish'    => __( 'Fish', 'kerbit' ),
			'glass'   => __( 'Wine glass', 'kerbit' ),
			'cloche'  => __( 'Cloche', 'kerbit' ),
			'candle'  => __( 'Candle', 'kerbit' ),
			'cutlery' => __( 'Cutlery', 'kerbit' ),
			'bread'   => __( 'Bread', 'kerbit' ),
			'herbs'   => __( 'Herbs', 'kerbit' ),
			'leaf'    => __( 'Oak leaf', 'kerbit' ),
		),
		'core/post-template' => array(
			'masonry' => __( 'Masonry', 'kerbit' ),
			'journal' => __( 'First post large', 'kerbit' ),
			'rows'    => __( 'Rows', 'kerbit' ),
			'slider'  => __( 'Slider', 'kerbit' ),
		),
		'core/post-terms'    => array( 'tags' => __( 'Tags', 'kerbit' ) ),
		'core/site-title'    => array( 'leaf' => __( 'With an oak leaf', 'kerbit' ) ),
		'core/social-links'  => array( 'plain' => __( 'Plain', 'kerbit' ) ),
		'core/table'         => array( 'hours' => __( 'Opening hours', 'kerbit' ) ),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'kerbit_register_block_styles' );

/**
 * Registers the categories in which the patterns are listed.
 */
function kerbit_pattern_categories() {
	register_block_pattern_category( 'kerbit-pages', array( 'label' => __( 'Kerbit pages', 'kerbit' ) ) );
	register_block_pattern_category( 'kerbit-sections', array( 'label' => __( 'Kerbit sections', 'kerbit' ) ) );
}
add_action( 'init', 'kerbit_pattern_categories' );

/**
 * Names every search after its label. A page with two of them stays clear in a screen reader.
 *
 * @param string $content The rendered search block.
 * @param array  $block   The parsed block.
 * @return string
 */
function kerbit_name_search( $content, $block ) {
	$form  = new WP_HTML_Tag_Processor( $content );
	$label = $block['attrs']['label'] ?? __( 'Search', 'kerbit' );
	if ( '' === $label || ! $form->next_tag( 'form' ) || null !== $form->get_attribute( 'aria-label' ) ) {
		return $content;
	}
	// Labels are stored escaped, and the processor escapes again.
	$form->set_attribute( 'aria-label', html_entity_decode( wp_strip_all_tags( $label ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	return $form->get_updated_html();
}
add_filter( 'render_block_core/search', 'kerbit_name_search', 10, 2 );
