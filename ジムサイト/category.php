<?php get_header(); ?>

<div class="home gym-page-header">
  <div class="breadcrumbs_container">
    <div class="image_header">
      <div class="header_info">
        <?php
          $cat = get_the_category();
          $catslug = $cat[0]->slug;
          $catname = $cat[0]->cat_name;
        ?>
        <div class="gym-page-title">
          <?php 
            if($catslug == 'news') echo 'INFORMATION';
            elseif($catslug == 'event') echo 'PROGRAM';
            elseif($catslug == 'graduates') echo 'CAMPAIGN';
            else echo 'ARCHIVE';
          ?>
        </div>
        <div class="gym-page-subtitle"><?php echo $catname; ?></div>
      </div>
    </div>
  </div>
</div>

<div class="course gym-section">
  <div class="container">
    <div class="row content-body">
      
      <div class="col-lg-8">
        <div class="gym-archive-container">
          <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
            <div class="news_posts_small gym-news-card mb-4">
              <div class="row">
                <div class="col-lg-2 col-md-2 text-center">
                  <div class="gym-date-box-small">
                    <div class="gym-year-small"><?php echo get_the_date('Y'); ?></div>
                    <div class="gym-day-small"><?php echo get_the_date('m.d'); ?></div>
                  </div>
                </div>
                <div class="col-lg-10 col-md-10">
                  <div class="news_post_small_header">
                    <span class="gym-cat-label">
                        <?php 
                            $cat = get_the_category(); 
                            echo $cat[0]->cat_name; 
                        ?>
                    </span>
                  </div>
                  <div class="news_detail_title">
                    <a href="<?php the_permalink(); ?>" class="gym-archive-link"><?php the_title(); ?></a>
                  </div>
                  <div class="news_post_meta text-white mt-2">
                    <?php echo wp_trim_words( get_the_content() , 50, '...'); ?>
                  </div>
                  <div class="mt-3">
                     <a href="<?php the_permalink(); ?>" class="gym-link-arrow-small">VIEW MORE</a>
                  </div>
                </div>
              </div>
            </div>
            <hr class="gym-divider">
            <?php endwhile; ?>
          <?php endif; ?>
          
          <div class="gym-pagination">
              <?php echo paginate_links(); ?>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="gym-sidebar">
          <?php get_sidebar(); ?>
        </div>
      </div>
      
    </div>
  </div>
</div>

<?php get_footer(); ?>