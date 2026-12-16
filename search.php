<?php get_header(); ?>
            <main class="posts col-lg-16 col-md-16 col-sm-24">
                <section class="item <?php echo rebellion_is_rtl( get_search_query( false ) ) ? 'right' : 'left'; ?>">
                    <?php if ( have_posts() ) : ?>
                        <?php while ( have_posts() ) : the_post(); ?>
                            <a class="title" href="<?php the_permalink(); ?>"><h2 dir="auto"><?php the_title(); ?></h2></a>
                            <div class="context" dir="auto">
                               <?php the_excerpt(); ?>
                            </div>
                        <?php endwhile; ?>
                        <div class="navigation">
                            <?php posts_nav_link( ' ', __( 'Next Posts', 'rebellion' ), __( 'Previous Posts', 'rebellion' ) ); ?>
                        </div>
                     <?php else : ?>
                          <h2><?php esc_html_e( 'Results', 'rebellion' ); ?></h2>
                          <p><?php esc_html_e( 'Not found! Try another search:', 'rebellion' ); ?></p>
                          <?php get_search_form(); ?>
                     <?php endif; ?>
                </section>
            </main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
