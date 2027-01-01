<?php
/**
 * Slipstream Cache: the name and the links shown to the user.
 *
 * Slipstream Cache is based on WP Rocket and keeps its text domain and its
 * translation files, so that the translations and the updates of the original
 * project stay usable. The texts are therefore adjusted when they are
 * displayed, instead of being rewritten in hundreds of files:
 *
 * - the product name is replaced in every text of the "rocket" text domain;
 * - a translatable text that is only an address on the vendor's site (a link
 *   to the vendor's documentation) becomes empty;
 * - links left without an address are removed from the settings screens and
 *   from the notices, because Slipstream Cache has no online help centre.
 *
 * The header of another plugin is left as it is: the original WP Rocket uses
 * the same text domain, and it must keep its own name and links on the Plugins
 * screen when it is installed next to Slipstream Cache.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 *
 * @package Slipstream_Cache
 */

defined( 'ABSPATH' ) || exit;

/**
 * Replaces the name of the original product in a text shown to the user.
 *
 * @param mixed $text Text to display.
 *
 * @return mixed
 */
function slipstream_cache_rebrand_text( $text ) {
	if ( ! is_string( $text ) || false === strpos( $text, 'Rocket' ) ) {
		return $text;
	}

	// Some translations use a non-breaking space inside the name.
	$result = preg_replace( '/WP(?: |\x{00A0})Rocket/u', WP_ROCKET_PLUGIN_NAME, $text );

	return is_string( $result ) ? $result : str_replace( 'WP Rocket', WP_ROCKET_PLUGIN_NAME, $text );
}

/**
 * Tells if WordPress is translating the header (name, description, links) of another plugin.
 *
 * @return bool
 */
function slipstream_cache_is_other_plugin_header() {
	// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_debug_backtrace -- finds which plugin the header belongs to.
	foreach ( debug_backtrace( 0, 8 ) as $frame ) {
		if ( isset( $frame['function'], $frame['args'][0] ) && '_get_plugin_data_markup_translate' === $frame['function'] && is_string( $frame['args'][0] ) ) {
			return plugin_basename( $frame['args'][0] ) !== plugin_basename( WP_ROCKET_FILE );
		}
	}

	return false;
}

/**
 * Adjusts a translated text of the plugin before it is displayed.
 *
 * @param mixed $translation Translated text.
 * @param mixed $text        Original text (the singular form for plurals).
 *
 * @return mixed
 */
function slipstream_cache_filter_translation( $translation, $text = '' ) {
	if ( ! is_string( $translation ) || '' === $translation ) {
		return $translation;
	}

	// A text that names Slipstream Cache, or that credits the original plugin, is one of ours: it names WP Rocket on purpose.
	if ( is_string( $text ) && ( false !== strpos( $text, 'Slipstream Cache' ) || false !== stripos( $text, 'based on WP Rocket' ) ) ) {
		return $translation;
	}

	// A text that is only a link to the vendor's site: no link.
	if (
		0 === strpos( $translation, 'http' )
		&& false === strpos( $translation, ' ' )
		&& slipstream_cache_is_vendor_host( (string) wp_parse_url( $translation, PHP_URL_HOST ) )
	) {
		return slipstream_cache_is_other_plugin_header() ? $translation : '';
	}

	$rebranded = slipstream_cache_rebrand_text( $translation );

	if ( $rebranded !== $translation && slipstream_cache_is_other_plugin_header() ) {
		return $translation;
	}

	return $rebranded;
}
add_filter( 'gettext_rocket', 'slipstream_cache_filter_translation', PHP_INT_MAX, 2 );
add_filter( 'gettext_with_context_rocket', 'slipstream_cache_filter_translation', PHP_INT_MAX, 2 );
add_filter( 'ngettext_rocket', 'slipstream_cache_filter_translation', PHP_INT_MAX, 2 );
add_filter( 'ngettext_with_context_rocket', 'slipstream_cache_filter_translation', PHP_INT_MAX, 2 );

/**
 * Empties the address of the links that point to a vendor host.
 *
 * @param string $html HTML to display.
 *
 * @return string
 */
function slipstream_cache_blank_vendor_links( $html ) {
	if ( false === stripos( $html, 'http' ) ) {
		return $html;
	}

	$result = preg_replace_callback(
		'#(\shref=)(["\'])(https?://[^"\'\s>]+)\2#i',
		static function ( $link ) {
			$host = (string) wp_parse_url( html_entity_decode( $link[3], ENT_QUOTES ), PHP_URL_HOST );

			return slipstream_cache_is_vendor_host( $host ) ? $link[1] . $link[2] . $link[2] : $link[0];
		},
		$html
	);

	return is_string( $result ) ? $result : $html;
}

/**
 * Removes the links that have no address from a piece of HTML.
 *
 * The help links of the original plugin pointed to the vendor's help centre.
 * They are now printed with an empty address. A link that stands on its own
 * after a sentence ("More info"), or that is a button, is removed; a link
 * inside a sentence keeps its text and loses the link. A link whose address
 * is written in the code and points to a vendor host is treated the same way.
 *
 * @param mixed $html HTML to display.
 *
 * @return mixed
 */
function slipstream_cache_clean_markup( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'href=' ) ) {
		return $html;
	}

	$html = slipstream_cache_blank_vendor_links( $html );

	if ( false === strpos( $html, 'href=""' ) && false === strpos( $html, "href=''" ) ) {
		return $html;
	}

	if ( ! preg_match_all( '#<a\b([^>]*\shref=(["\'])\2[^>]*)>(.*?)</a>#is', $html, $links, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}

	$output   = '';
	$position = 0;

	foreach ( $links as $link ) {
		$start  = $link[0][1];
		$end    = $start + strlen( $link[0][0] );
		$before = substr( $html, $position, $start - $position );
		$after  = ltrim( substr( $html, $end ) );

		$previous    = rtrim( $output . $before );
		$starts_text = '' === $previous || 1 === preg_match( '/(?:[.!?:>]|。|！|？)$/u', $previous );
		$ends_text   = '' === $after || '<' === $after[0];
		$is_button   = 1 === preg_match( '/\sclass=(["\'])[^"\']*button[^"\']*\1/i', $link[1][0] );

		if ( $is_button || ( $starts_text && $ends_text ) ) {
			$output .= rtrim( $before );
		} else {
			$output .= $before . $link[3][0];
		}

		$position = $end;
	}

	return $output . substr( $html, $position );
}

/**
 * Prepares the text of an admin notice: product name and links without address.
 *
 * Notices have no form fields, so the name can safely be replaced in the
 * whole text, including the parts that are not translatable.
 *
 * @param mixed $text Notice text.
 *
 * @return mixed
 */
function slipstream_cache_notice_text( $text ) {
	return slipstream_cache_clean_markup( slipstream_cache_rebrand_text( $text ) );
}

/**
 * Adds a short presentation of the project to the dashboard of the settings page.
 *
 * @return void
 */
function slipstream_cache_about_box() {
	?>
	<div class="wpr-optionHeader">
		<h3 class="wpr-title2"><?php echo esc_html( WP_ROCKET_PLUGIN_NAME ); ?></h3>
	</div>
	<div class="wpr-field">
		<p>
			<?php
			printf(
				// translators: %1$s = this plugin's name, %2$s = opening <a> tag, %3$s = name of the original plugin, %4$s = closing </a> tag, %5$s = name of the original vendor.
				esc_html__( '%1$s is based on the GPL code of %2$s%3$s%4$s. It is an independent project, not affiliated with, endorsed by or supported by %5$s.', 'rocket' ),
				esc_html( WP_ROCKET_PLUGIN_NAME ),
				'<a href="https://github.com/wp-media/wp-rocket" target="_blank" rel="noopener noreferrer">',
				'WP Rocket',
				'</a>',
				'WP Media'
			);
			?>
		</p>
		<p>
			<?php
			printf(
				// translators: %1$s = opening <a> tag, %2$s = closing </a> tag.
				esc_html__( 'Caching and file optimization run on this site only. The features of the original plugin that depend on the vendor\'s servers are switched off. %1$sProject page%2$s', 'rocket' ),
				'<a href="' . esc_url( SLIPSTREAM_CACHE_URL ) . '" target="_blank" rel="noopener noreferrer">',
				'</a>'
			);
			?>
		</p>
	</div>
	<?php
}
add_action( 'rocket_dashboard_content', 'slipstream_cache_about_box', 5 );
