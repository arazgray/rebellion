<?php get_header(); ?>
            <main class="posts col-lg-24 col-md-24 col-sm-24">
                <section class="item">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php
                        $image = wp_get_attachment_image_src( get_the_ID(), 'large' );
                        $portrait = $image && $image[1] <= $image[2];
                        ?>
                        <div class="context book" dir="auto">
                            <div class="row">
                                <?php if ( $image ) : ?>
                                    <div class="<?php echo $portrait ? 'col-lg-12 col-md-10' : 'col-lg-24'; ?>">
                                        <?php echo wp_get_attachment_image( get_the_ID(), 'large', false, array( 'class' => 'img-responsive' ) ); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="<?php echo $portrait ? 'col-lg-12 col-md-14' : 'col-lg-24'; ?>">
                                    <div class="details">
                                        <h3><?php the_title(); ?></h3>
                                        <?php the_content(); ?>
                                        <?php if ( $image ) : ?>
                                            <nav class="navigation image-navigation" aria-label="<?php esc_attr_e( 'Image navigation', 'rebellion' ); ?>">
                                                <div class="nav-links">
                                                    <div class="nav-previous"><?php previous_image_link( false, __( 'Prev', 'rebellion' ) ); ?></div>
                                                    <div class="nav-next"><?php next_image_link( false, __( 'Next', 'rebellion' ) ); ?></div>
                                                </div>
                                            </nav>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </section>
            </main>
<?php get_footer(); ?>
