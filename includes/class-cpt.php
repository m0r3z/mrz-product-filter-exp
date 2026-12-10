<?php
/**
 * Enregistre le Custom Post Type des jeux de filtres.
 */

namespace Mrzpfe;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class CPT {

	public function register() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_filter( 'manage_' . MRZPFE_CPT . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . MRZPFE_CPT . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
	}

	public function register_post_type() {
		$labels = array(
			'name'               => _x( 'Filter sets', 'post type general name', 'mrz-product-filter-exp' ),
			'singular_name'      => _x( 'Filter set', 'post type singular name', 'mrz-product-filter-exp' ),
			'menu_name'          => _x( 'MRZ Filter', 'admin menu', 'mrz-product-filter-exp' ),
			'name_admin_bar'     => _x( 'Filter set', 'add new on admin bar', 'mrz-product-filter-exp' ),
			'add_new'            => _x( 'Add', 'filter set', 'mrz-product-filter-exp' ),
			'add_new_item'       => __( 'Add filter set', 'mrz-product-filter-exp' ),
			'new_item'           => __( 'New filter set', 'mrz-product-filter-exp' ),
			'edit_item'          => __( 'Edit filter set', 'mrz-product-filter-exp' ),
			'view_item'          => __( 'View filter set', 'mrz-product-filter-exp' ),
			'all_items'          => __( 'All filter sets', 'mrz-product-filter-exp' ),
			'search_items'       => __( 'Search filter sets', 'mrz-product-filter-exp' ),
			'not_found'          => __( 'No filter sets found.', 'mrz-product-filter-exp' ),
			'not_found_in_trash' => __( 'No filter sets found in Trash.', 'mrz-product-filter-exp' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_admin_bar'  => false,
			'show_in_rest'       => false,
			'menu_icon'          => $this->get_menu_icon(),
			'menu_position'      => 90,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'hierarchical'       => false,
			'supports'           => array( 'title' ),
			'has_archive'        => false,
			'rewrite'            => false,
			'query_var'          => false,
		);

		register_post_type( MRZPFE_CPT, $args );
	}

	/**
	 * Icône SVG du menu en data URI : WordPress la recolore selon le schéma admin.
	 * Gris par défaut dans le fichier encodé, pour éviter un flash noir au chargement.
	 */
	private function get_menu_icon() {
		$svg = file_get_contents( MRZPFE_DIR . 'assets/menu-icon.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local du plugin.
		if ( ! $svg ) {
			return 'none';
		}
		$svg = str_replace( 'fill="black"', 'fill="#a7aaad"', $svg );
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- format attendu par menu_icon.
	}

	public function columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['mrzpfe_shortcode'] = __( 'Shortcode', 'mrz-product-filter-exp' );
			}
		}
		return $new;
	}

	public function column_content( $column, $post_id ) {
		if ( 'mrzpfe_shortcode' !== $column ) {
			return;
		}
		printf(
			'<code>[mrzpfe_product_filter id="%d"]</code>',
			(int) $post_id
		);
	}
}
