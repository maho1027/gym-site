<?php get_header(); ?>

<?php if(have_posts()) :?>
  <?php while (have_posts()) :the_post() ;?>

    <div class="home gym-page-header">
      <div class="breadcrumbs_container">
        <div class="image_header">
          <div class="header_info">
            <?php
              $cat = get_the_category();
              $catslug = $cat[0]->slug;
              $catname = $cat[0]->cat_name;
            ?>
            <div class="gym-page-title"><?php echo strtoupper($catslug); ?></div>
            <div class="gym-page-subtitle"><?php echo $catname; ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="course gym-section">
      <div class="container">
        <div class="row content-body">
          
          <div class="col-lg-8">
            <div class="gym-article-container">
              
              <div class="gym-article-header mb-4">
                <div class="gym-article-meta mb-2">
                   <span class="gym-cat-label mr-2"><?php echo $catname; ?></span>
                   <span class="gym-article-date"><i class="fa fa-clock-o"></i> <?php echo get_the_date('Y.m.d'); ?></span>
                </div>
                <h1 class="gym-article-title"><?php the_title(); ?></h1>
              </div>

              <?php if (has_post_thumbnail()) : ?>
              <div class="gym-article-thumb mb-4">
                <?php the_post_thumbnail('large', array('class' => 'img-fluid')); ?>
              </div>
              <?php endif; ?>

              <div class="gym-article-content text-white">
                <?php the_content(); ?>
              </div>

              <div class="gym-social-share mt-5 py-3 border-top border-secondary">
                <p class="text-white mb-2">SHARE</p>
                <a href="#" class="mr-2"><i class="fa fa-facebook-square fa-2x text-white"></i></a>
                <a href="#"><i class="fa fa-twitter-square fa-2x text-white"></i></a>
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
    
  <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>