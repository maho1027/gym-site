<div class="sidebar gym-sidebar-content">
  
  <div class="gym-sidebar-item">
    <h3 class="gym-sidebar-title">SEARCH</h3>
    <div class="sidebar_search">
      <?php get_search_form(); ?>
    </div>
  </div>

  <div class="gym-sidebar-item">
    <h3 class="gym-sidebar-title">CATEGORY</h3>
    <div class="sidebar_categories">
      <ul>
        <?php 
          $args = array(
            'hide_empty' => 1,
            'title_li' => '',
          );
          wp_list_categories( $args );
        ?>
      </ul>
    </div>
  </div>

  <div class="gym-sidebar-item">
    <h3 class="gym-sidebar-title">LATEST POSTS</h3>
    <div class="sidebar_categories">
      <ul>
        <?php
          $args = array(
            'posts_per_page' => 3
          );
          $posts = get_posts( $args );
          foreach ( $posts as $post):
          setup_postdata( $post );
        ?>
        <li>
          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </li>
        <?php
          endforeach;
          wp_reset_postdata();
        ?>
      </ul>
    </div>
  </div>

</div>