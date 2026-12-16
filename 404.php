<?php get_header(); ?>
            <main class="posts col-lg-16 col-md-16 col-sm-24">
                <div class="item">
                    <h2>404</h2>
                    <p><?php esc_html_e( "There's nothing here. Try search:", 'rebellion' ); ?></p>
                    <?php get_search_form(); ?>
                </div>
            </main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
