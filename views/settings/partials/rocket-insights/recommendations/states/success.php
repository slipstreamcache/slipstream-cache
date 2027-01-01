<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the link to the vendor documentation was removed.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */
/**
 * Recommendations Success State template.
 *
 * Shown when all recommendations have been applied (no recommendations returned).
 * Shared by the dashboard and the sidebar widget.
 *
 * @since 3.21
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wpr-recommendations__success">
	<div class="wpr-recommendations__success-content">
		<p class="wpr-recommendations__success-title">
			<?php esc_html_e( 'Your website is doing great! 🥳', 'rocket' ); ?>
		</p>
		<p class="wpr-recommendations__success-message">
			<?php esc_html_e( 'All recommended settings are enabled! For more advanced recommendations, you can:', 'rocket' ); ?>
		</p>
	</div>
	<ul class="wpr-recommendations__success-links">
		<li>
			<a href="#rocket_insights" class="wpr-recommendations__success-link">
				<?php esc_html_e( 'Explore GTmetrix reports', 'rocket' ); ?>
			</a>
		</li>
		<li>
			<a href="<?php echo esc_url( '' ); ?>" class="wpr-recommendations__success-link" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Read our documentation', 'rocket' ); ?>
			</a>
		</li>
	</ul>
</div>
