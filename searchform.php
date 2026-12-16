<form class="search" method="get" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Type keywords & press Enter', 'rebellion' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'rebellion' ); ?>">
</form>
