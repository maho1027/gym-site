<?php get_header(); ?>

<div class="home gym-page-header">
  <div class="breadcrumbs_container">
    <div class="image_header">
      <div class="header_info">
        <div class="gym-page-title">PLANS</div>
        <div class="gym-page-subtitle">料金プラン・コース</div>
      </div>
    </div>
  </div>
</div>

<div class="courses gym-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="courses_container">
          <div class="row courses_row">
            
            <?php if (have_posts()) : ?>
              <?php while (have_posts()) :the_post() ?>
              <div class="col-lg-4 course_col">
                <div class="course gym-course-card">
                  <div class="course_image">
                    <?php 
                      if (has_post_thumbnail()) {
                        the_post_thumbnail('medium_large', array('class' => 'img-fluid'));
                      } else {
                        echo '<img src="' . get_template_directory_uri() . '/images/no-image.jpg" class="img-fluid">';
                      }
                    ?>
                  </div>
                  <div class="course_body">
                    <h3 class="course_title">
                      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <div class="course_text">
                      <p>
                       <?php echo wp_trim_words(get_the_content(), 50, '...'); ?>
                      </p>
                    </div>
                  </div>
                  <div class="course_footer">
                    <div class="course_footer_content d-flex flex-row align-items-center justify-content-center">
                      <div class="course_price"><a href="<?php the_permalink(); ?>" class="gym-link-arrow">VIEW MORE</a></div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>