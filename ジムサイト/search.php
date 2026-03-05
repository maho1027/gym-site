<?php get_header(); ?>

<div class="home gym-page-header">
  <div class="breadcrumbs_container">
    <div class="image_header">
      <div class="header_info">
        <div class="gym-page-title">SEARCH RESULT</div>
        <div class="gym-page-subtitle">
            「<?php the_search_query(); ?>」の検索結果
        </div>
      </div>
    </div>
  </div>
</div>

<div class="course gym-section">
  <div class="container">
    <div class="row content-body">
      
      <div class="col-lg-8">
        <div class="gym-archive-container">
          
          <?php if (have_posts() && get_search_query()) : ?>
            <?php while (have_posts()) : the_post(); ?>
            
            <div class="news_posts_small gym-news-card mb-4">
              <div class="row align-items-center">
                
                <div class="col-lg-2 col-md-2 col-3 text-center">
                  <div class="gym-date-box-small">
                     <?php if(has_category('event')): ?>
                        <div class="gym-year-small"><?php echo post_custom('month'); ?></div>
                        <div class="gym-day-small"><?php echo post_custom('day'); ?></div>
                    <?php else: ?>
                        <div class="gym-year-small"><?php echo get_the_date('Y'); ?></div>
                        <div class="gym-day-small"><?php echo get_the_date('m.d'); ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="col-lg-10 col-md-10 col-9">
                  <div class="news_post_small_header">
                    <span class="gym-cat-label">
                        <?php 
                            $cat = get_the_category(); 
                            if($cat) echo $cat[0]->cat_name; 
                        ?>
                    </span>
                  </div>
                  <div class="news_detail_title">
                    <a href="<?php the_permalink(); ?>" class="gym-archive-link"><?php the_title(); ?></a>
                  </div>
                  <div class="news_post_meta text-white mt-2 d-none d-md-block">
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
            
            <div class="gym-pagination">
                <?php echo paginate_links(); ?>
            </div>

          <?php else : ?>
            <div class="text-center py-5">
                <h3 class="text-white">該当する記事が見つかりませんでした。</h3>
                <p class="text-white mt-3">別のキーワードで検索してみてください。</p>
            </div>
          <?php endif; ?>
          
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