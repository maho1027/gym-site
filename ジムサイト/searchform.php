<form method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <div class="input-group">
    <input type="text" class="form-control" name="s" placeholder="SEARCH..." value="<?php echo get_search_query(); ?>">
    <div class="input-group-append">
      <button class="btn" type="submit">
        <i class="fa fa-search" aria-hidden="true"></i>
      </button>
    </div>
  </div>
</form>