<?php
/**
 * Plugin Name: Comment Popularity
 * Plugin URI: https://github.com/humanmade/comment-popularity
 * Description: Allow visitors to vote on comments.
 * Version: 1.5
 * Author: Human Made Limited
 * Author URI: http://humanmade.co.uk
 * Text Domain: comment-popularity
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Domain Path: /languages
 *
 * @package CommentPopularity
 */

defined( 'ABSPATH' ) || exit;

// Check PHP version. We need at least 5.3.2.
if ( version_compare( PHP_VERSION, '5.3.2', '<' ) ) {
	deactivate_plugins( plugin_basename( __FILE__ ) );
	/* translators: %s: PHP version */
	wp_die( esc_html( sprintf( __( 'This plugin requires PHP Version %s. Sorry about that.', 'comment-popularity' ), '5.3.2' ) ), 'Comment Popularity', array( 'back_link' => true ) );
}

// Main plugin class.
require_once plugin_dir_path( __FILE__ ) . 'inc/class-comment-popularity.php';

register_activation_hook( __FILE__, array( 'CommentPopularity\HMN_Comment_Popularity', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'CommentPopularity\HMN_Comment_Popularity', 'deactivate' ) );

/**
 * Initialize the plugin.
 */
function hmn_cp_init() {
	global $comment_popularity;

	$comment_popularity = CommentPopularity\HMN_Comment_Popularity::get_instance();

	if ( is_user_logged_in() ) {
		$visitor = new CommentPopularity\HMN_CP_Visitor_Member( get_current_user_id() );
	} elseif ( $comment_popularity->is_guest_voting_allowed() ) {
		$remote_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$visitor     = new CommentPopularity\HMN_CP_Visitor_Guest( $remote_addr );
	} else {
		return;
	}

	if ( ! ( $comment_popularity->get_visitor() instanceof CommentPopularity\HMN_CP_Visitor ) ) {
		$comment_popularity->set_visitor( $visitor );
	}
}
add_action( 'plugins_loaded', 'hmn_cp_init' );

// Admin class.
if ( is_admin() && ( ! defined( 'DOING_AJAX' ) || ! DOING_AJAX ) ) {

	require_once plugin_dir_path( __FILE__ ) . 'admin/class-comment-popularity-admin.php';
	add_action( 'plugins_loaded', array( 'CommentPopularity\HMN_Comment_Popularity_Admin', 'get_instance' ) );

}

// Template tags.
require_once plugin_dir_path( __FILE__ ) . 'inc/helpers.php';

require_once plugin_dir_path( __FILE__ ) . 'inc/upgrade.php';
