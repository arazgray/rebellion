<?php
get_header();
$wide = is_page_template( 'page-wide.php' );
?>
            <main class="posts <?php echo $wide ? 'col-lg-24' : 'col-lg-16 col-md-16 col-sm-24'; ?>">
                <section class="item">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php rebellion_featured_image(); ?>
                        <div class="context<?php echo $wide ? ' wide' : ''; ?> <?php echo rebellion_is_rtl( get_the_title() ) ? 'rtl' : 'ltr'; ?>" dir="auto">
                            <?php the_content(); ?>
                            <?php wp_link_pages(); ?>
                            <?php edit_post_link(); ?>
                        </div>
                        <?php if ( comments_open() || get_comments_number() ) : ?>
                            <div class="comments"><?php comments_template(); ?></div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </section>
            </main>
<?php if ( ! $wide ) get_sidebar(); ?>
<?php get_footer(); ?>
