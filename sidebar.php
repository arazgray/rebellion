            <div class="sidebar col-lg-8 col-md-8 col-sm-24">
                <div class="item subscribe">
                    <a href="<?php echo esc_url( get_feed_link() ); ?>"><i class="icon-rss" aria-hidden="true"></i><?php esc_html_e( 'RSS Feed', 'rebellion' ); ?></a>
                    <p><?php esc_html_e( "Enter your email address in the box below to join my private mail list. I'll send you new posts in minimalist way.", 'rebellion' ); ?></p>
                    <form method="post" action="<?php echo esc_url( add_query_arg( 'na', 's', home_url( '/' ) ) ); ?>">
                        <div class="subscribe-fields">
                            <input class="email tnp-email" type="email" name="ne" required placeholder="<?php esc_attr_e( 'Your Email', 'rebellion' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'rebellion' ); ?>" <?php disabled( ! class_exists( 'Newsletter' ) ); ?>>
                            <input class="btn" type="submit" value="<?php esc_attr_e( 'Subscribe', 'rebellion' ); ?>" <?php disabled( ! class_exists( 'Newsletter' ) ); ?>>
                        </div>
                        <span class="nocharge"><?php esc_html_e( 'No charge. Unsubscribe anytime.', 'rebellion' ); ?></span>
                    </form>
                </div>
                <?php dynamic_sidebar( 'sidebar' ); ?>
            </div>
