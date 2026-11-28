<?php
/**
 * Main portfolio homepage template.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content">
	<?php
	get_template_part( 'templates/hero' );
	get_template_part( 'templates/metrics-process' );
	get_template_part( 'templates/project' );
	get_template_part( 'templates/skills' );
	get_template_part( 'templates/comments' );
	get_template_part( 'templates/whyme' );
	?>
</main>
<?php
get_footer();
