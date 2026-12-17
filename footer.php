            <div class="footer clearfix col-lg-24 col-md-24 col-sm-24">
                <ul class="footer-menu">
                    <?php foreach ( rebellion_menu_items( 'bottom' ) as $item ) : ?>
                        <li><a href="<?php echo esc_url( $item->url ); ?>"><?php echo esc_html( $item->title ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <div class="copyright">
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nazar-amulet.png' ) ); ?>" alt="">
                    <?php esc_html_e( 'No Copyright.', 'rebellion' ); ?> <i><?php echo esc_html( rebellion_word_count() ); ?></i>
                </div>
            </div>
        </div>
    </div>
    <?php wp_footer(); ?>
</body>
</html>
