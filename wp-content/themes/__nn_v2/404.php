<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Nairobi_News_Re
 */
get_header();
?>
<div id="error">
	<div class="error-page">
		<div class="error-page__content">
			<div class="content-intro__text">
				<h4>Oops!</h4>
			</div>
			<div class="content-pattern"></div>
			<div class="content-text">
				<p>Looks like you’re lost!</p>
				<a href="<?php echo site_url(); ?>">Back to Home</a>
			</div>
		</div>
	</div>
</div>
