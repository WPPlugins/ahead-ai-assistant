<?php
/**
 * Plugin Name:       Ahead Assistant – AI Chatbot & Quote Assistant
 * Plugin URI:        https://aheadassistant.com/wordpress
 * Description:       Adds the Ahead Assistant 24/7 AI chat assistant to your site. It answers visitor questions from your own content and collects quote requests while you work.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Ahead Assistant
 * Author URI:        https://aheadassistant.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ahead-assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHEAD_ASSISTANT_VERSION', '1.0.1' );
define( 'AHEAD_ASSISTANT_OPTION', 'ahead_assistant_settings' );
define( 'AHEAD_ASSISTANT_SCRIPT_URL', 'https://aheadassistant.com/widget.js' );

/**
 * Saved settings, merged with defaults.
 *
 * @return array{site_key:string,show_credit:bool}
 */
function ahead_assistant_settings() {
	$saved = get_option( AHEAD_ASSISTANT_OPTION, array() );
	return wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		array(
			'site_key'    => '',
			'show_credit' => false,
		)
	);
}

/**
 * A link to aheadassistant.com, tagged so the owner can see visits came from the plugin.
 *
 * @param string $path Path on aheadassistant.com.
 * @return string
 */
function ahead_assistant_link( $path = '/' ) {
	return add_query_arg(
		array(
			'utm_source' => 'wordpress',
			'utm_medium' => 'plugin',
		),
		'https://aheadassistant.com' . $path
	);
}

/* ---------- Front end ---------- */

/**
 * Load the assistant on public pages once a valid site key is saved.
 * Nothing is loaded, and no request is made to Ahead Assistant, until then.
 */
function ahead_assistant_enqueue() {
	if ( is_admin() ) {
		return;
	}
	$settings = ahead_assistant_settings();
	if ( ! ahead_assistant_valid_key( $settings['site_key'] ) ) {
		return;
	}
	wp_enqueue_script(
		'ahead-assistant',
		AHEAD_ASSISTANT_SCRIPT_URL,
		array(),
		null, // The service versions the file itself; no ?ver= so browsers share the cached copy.
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ahead_assistant_enqueue' );

/**
 * The widget reads its site key, and whether to show its credit link, from data attributes.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function ahead_assistant_script_tag( $tag, $handle ) {
	if ( 'ahead-assistant' !== $handle ) {
		return $tag;
	}
	$settings = ahead_assistant_settings();
	$attrs    = sprintf(
		' data-key="%s" data-credit="%s"',
		esc_attr( $settings['site_key'] ),
		$settings['show_credit'] ? 'on' : 'off'
	);
	return preg_replace( '/<script\b/', '<script' . $attrs, $tag, 1 );
}
add_filter( 'script_loader_tag', 'ahead_assistant_script_tag', 10, 2 );

/**
 * @param mixed $key Candidate site key.
 * @return bool
 */
function ahead_assistant_valid_key( $key ) {
	return is_string( $key ) && 1 === preg_match( '/^pk_[0-9a-f]{24}$/', $key );
}

/* ---------- Settings ---------- */

function ahead_assistant_register_settings() {
	register_setting(
		'ahead_assistant',
		AHEAD_ASSISTANT_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ahead_assistant_sanitize',
			'default'           => array(
				'site_key'    => '',
				'show_credit' => false,
			),
		)
	);
}
add_action( 'admin_init', 'ahead_assistant_register_settings' );

/**
 * @param mixed $input Raw form input.
 * @return array
 */
function ahead_assistant_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$key   = isset( $input['site_key'] ) ? strtolower( trim( sanitize_text_field( $input['site_key'] ) ) ) : '';
	if ( '' !== $key && ! ahead_assistant_valid_key( $key ) ) {
		add_settings_error(
			AHEAD_ASSISTANT_OPTION,
			'invalid_key',
			__( 'That site key does not look right. It starts with pk_ followed by 24 letters and numbers. You will find it in your Ahead Assistant account, under Assistant.', 'ahead-assistant' )
		);
		$key = ahead_assistant_settings()['site_key'];
	}
	return array(
		'site_key'    => $key,
		'show_credit' => ! empty( $input['show_credit'] ),
	);
}

function ahead_assistant_menu() {
	add_options_page(
		__( 'Ahead Assistant', 'ahead-assistant' ),
		__( 'Ahead Assistant', 'ahead-assistant' ),
		'manage_options',
		'ahead-assistant',
		'ahead_assistant_render_settings'
	);
}
add_action( 'admin_menu', 'ahead_assistant_menu' );

function ahead_assistant_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = ahead_assistant_settings();
	$host     = wp_parse_url( home_url(), PHP_URL_HOST );
	$field    = AHEAD_ASSISTANT_OPTION;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Ahead Assistant', 'ahead-assistant' ); ?></h1>
		<p><?php esc_html_e( 'Your 24/7 AI assistant answers visitor questions from your own site and sends you their quote requests.', 'ahead-assistant' ); ?></p>

		<?php if ( ! ahead_assistant_valid_key( $settings['site_key'] ) ) : ?>
			<div class="notice notice-info inline">
				<p>
					<strong><?php esc_html_e( 'No account yet?', 'ahead-assistant' ); ?></strong>
					<?php esc_html_e( 'Ask for a free preview of an assistant trained on your website. When you are happy, you will get a site key to paste below.', 'ahead-assistant' ); ?>
				</p>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( ahead_assistant_link( '/' ) . '#contact' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get your free preview', 'ahead-assistant' ); ?></a>
					<a class="button" href="<?php echo esc_url( ahead_assistant_link( '/account/assistant' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'I have an account: find my key', 'ahead-assistant' ); ?></a>
				</p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'ahead_assistant' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ahead-assistant-key"><?php esc_html_e( 'Site key', 'ahead-assistant' ); ?></label></th>
					<td>
						<input type="text" id="ahead-assistant-key" class="regular-text code" name="<?php echo esc_attr( $field ); ?>[site_key]" value="<?php echo esc_attr( $settings['site_key'] ); ?>" placeholder="pk_..." autocomplete="off" spellcheck="false" />
						<p class="description">
							<?php
							printf(
								/* translators: %s: this site's domain name */
								esc_html__( 'Find it in your Ahead Assistant account under Assistant. The assistant only appears on websites listed in your account, so make sure %s is one of them.', 'ahead-assistant' ),
								'<code>' . esc_html( (string) $host ) . '</code>'
							);
							?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Credit link', 'ahead-assistant' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( $field ); ?>[show_credit]" value="1" <?php checked( $settings['show_credit'] ); ?> />
							<?php esc_html_e( 'Show a small "Powered by Ahead Assistant" link at the bottom of the chat window', 'ahead-assistant' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'Optional and off by default. Thank you if you switch it on.', 'ahead-assistant' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Privacy', 'ahead-assistant' ); ?></h2>
		<p>
			<?php esc_html_e( 'When a visitor opens the chat and types a message, the message is sent to Ahead Assistant to write a reply. The chat is kept in the visitor\'s browser storage so it survives a page change. No cookies are set and nothing is used for advertising.', 'ahead-assistant' ); ?>
			<a href="<?php echo esc_url( 'https://aheadassistant.com/privacy' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy notice', 'ahead-assistant' ); ?></a> ·
			<a href="<?php echo esc_url( 'https://aheadassistant.com/terms' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Terms of service', 'ahead-assistant' ); ?></a>
		</p>
	</div>
	<?php
}

/**
 * "Settings" link on the Plugins screen.
 *
 * @param string[] $links Existing links.
 * @return string[]
 */
function ahead_assistant_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=ahead-assistant' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'ahead-assistant' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'ahead_assistant_action_links' );

/**
 * Remind admins to finish setup, only on the Plugins screen.
 */
function ahead_assistant_setup_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'plugins' !== $screen->id || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ahead_assistant_valid_key( ahead_assistant_settings()['site_key'] ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Ahead Assistant is installed. Add your site key to switch on your assistant.', 'ahead-assistant' ),
		esc_url( admin_url( 'options-general.php?page=ahead-assistant' ) ),
		esc_html__( 'Open settings', 'ahead-assistant' )
	);
}
add_action( 'admin_notices', 'ahead_assistant_setup_notice' );

/**
 * Suggested text for the site's privacy policy (Settings > Privacy).
 */
function ahead_assistant_privacy_text() {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}
	$content = '<p>' . esc_html__( 'This site uses Ahead Assistant, an AI chat assistant. If you use the chat, the messages you type, and any contact details you choose to share in it, are sent to Ahead Assistant (aheadassistant.com) to write replies and to pass your enquiry to us. Your IP address is recorded with the chat to limit abuse. Replies are written with an AI model from Anthropic. Recent chat messages are kept in your browser\'s local storage so the conversation survives a page change; no cookies are set.', 'ahead-assistant' ) . '</p>'
		. '<p><a href="https://aheadassistant.com/privacy">' . esc_html__( 'Ahead Assistant privacy notice', 'ahead-assistant' ) . '</a></p>';
	wp_add_privacy_policy_content( 'Ahead Assistant', wp_kses_post( $content ) );
}
add_action( 'admin_init', 'ahead_assistant_privacy_text' );
