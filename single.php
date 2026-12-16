<?php get_header(); ?>
            <main class="posts col-lg-16 col-md-16 col-sm-24">
                <?php while ( have_posts() ) : the_post(); ?>
                    <section <?php post_class( rebellion_is_rtl( get_the_title() ) ? 'item right' : 'item left' ); ?>>
                        <a class="title" href="<?php the_permalink(); ?>"><h2 dir="auto"><?php the_title(); ?></h2></a>
                        <div class="context" dir="auto">
                            <?php the_content(); ?>
                            <?php wp_link_pages(); ?>
                            <?php edit_post_link(); ?>
                            <?php rebellion_post_details(); ?>
                            <?php rebellion_featured_image(); ?>
                        </div>
                    </section>
                    <?php if ( comments_open() || get_comments_number() ) : ?>
                        <div class="comments"><?php comments_template(); ?></div>
                    <?php endif; ?>
                <?php endwhile; ?>
            </main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
