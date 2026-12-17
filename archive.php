<?php get_header(); ?>
            <main class="posts col-lg-16 col-md-16 col-sm-24">
                <section class="item">
                    <?php if ( have_posts() ) : ?>
                        <?php while ( have_posts() ) : the_post(); ?>
                            <a class="title" href="<?php the_permalink(); ?>"><h2 dir="auto"><?php the_title(); ?></h2></a>
                            <?php rebellion_featured_image(); ?>
                            <div class="context <?php echo rebellion_is_rtl( get_the_title() ) ? 'rtl' : 'ltr'; ?>" dir="auto">
                                <?php the_content( rebellion_continue_label() ); ?>
                                <?php rebellion_post_details(); ?>
                            </div>
                        <?php endwhile; ?>
                        <div class="navigation clearfix">
                            <?php posts_nav_link( ' ', __( 'Next Posts', 'rebellion' ), __( 'Previous Posts', 'rebellion' ) ); ?>
                        </div>
                     <?php else : ?>
                          <h2>404</h2>
                          <p><?php esc_html_e( "There's nothing here. Try search:", 'rebellion' ); ?></p>
                          <?php get_search_form(); ?>
                     <?php endif; ?>
                </section>
            </main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
