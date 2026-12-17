<?php get_header(); ?>
            <main class="posts col-lg-16 col-md-16 col-sm-24">
                    <?php if ( have_posts() ) : ?>
                        <?php while ( have_posts() ) : the_post(); ?>
                        <section <?php post_class( rebellion_is_rtl( get_the_title() ) ? 'item right' : 'item left' ); ?>>
                            <a class="title" href="<?php the_permalink(); ?>"><h2 dir="auto"><?php the_title(); ?></h2></a>
                            <div class="context" dir="auto">
                                <?php the_content( rebellion_continue_label() ); ?>
                                <?php wp_link_pages(); ?>
                                <?php edit_post_link(); ?>
                                <?php rebellion_post_details( true ); ?>
                                <?php rebellion_featured_image(); ?>
                            </div>
                        </section>
                        <?php endwhile; ?>
                        <div class="navigation clearfix">
                            <?php posts_nav_link( ' ', __( 'Next Posts', 'rebellion' ), __( 'Previous Posts', 'rebellion' ) ); ?>
                        </div>
                     <?php else : ?>
                          <h2>404</h2>
                          <p><?php esc_html_e( "There's nothing here. Try search:", 'rebellion' ); ?></p>
                          <?php get_search_form(); ?>
                     <?php endif; ?>
            </main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
