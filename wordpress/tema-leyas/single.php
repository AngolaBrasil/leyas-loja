<?php
/**
 * Modelo geral (blog, arquivos, busca de conteúdo).
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="page-hd"><h1 class="h2"><?php echo is_search() ? esc_html( sprintf( 'Resultados para "%s"', get_search_query() ) ) : esc_html( wp_strip_all_tags( get_the_archive_title() ? get_the_archive_title() : get_bloginfo( 'name' ) ) ); ?></h1></div>
<div class="sec posts">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'post-item' ); ?>>
				<h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="prose"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="prose">Nada encontrado. Tente buscar outro termo.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
