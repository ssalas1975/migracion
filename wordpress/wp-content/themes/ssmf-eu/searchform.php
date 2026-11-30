<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label>
        <span class="screen-reader-text"><?php echo _x('Buscar:', 'label'); ?></span>
        <input type="search" class="search-field" placeholder="Buscar…" value="<?php echo get_search_query(); ?>" name="s">
    </label>
    <button type="submit" class="search-submit">Buscar</button>
</form>
