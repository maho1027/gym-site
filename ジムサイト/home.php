<?php get_header(); ?>

<div class="home gym-home-fv">
  <div class="home_slider_container">
    <div class="bd-example">
      <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel" data-interval="4000">  <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel" data-interval="4000"> <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-ride="carousel" data-interval="4000">
            <ol class="carousel-indicators">
              <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
              <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
              <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
            </ol>
            
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="gym-slide-overlay"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/images/slide1.jpg" class="d-block w-100 gym-slide-img" alt="ジム内観">
                <div class="carousel-caption gym-caption">
                  <h2 class="gym-slide-title">UNLEASH YOUR POTENTIAL</h2>
                  <p class="gym-slide-text">24時間、自分史上最高の身体へ。<br>限界を超えていけ。</p>
                    <a href="#contact" class="btn gym-btn-primary mt-3">無料体験予約</a>
                 </div>
              </div>

              <div class="carousel-item">
                <div class="gym-slide-overlay"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/images/slide2.jpg" class="d-block w-100 gym-slide-img" alt="トレーニング風景">
                <div class="carousel-caption gym-caption">
                  <h2 class="gym-slide-title">AUTUMN CAMPAIGN</h2>
                  <p class="gym-slide-text"><span class="gym-highlight">入会金 0円</span> キャンペーン実施中。<br>今なら初月会費も無料。</p>
                    <a href="<?php echo home_url(); ?>/campaign" class="btn gym-btn-primary mt-3">詳細を見る</a>                </div>
              </div>

              <div class="carousel-item">
                <div class="gym-slide-overlay"></div>
                <img src="<?php echo get_template_directory_uri(); ?>/images/slide3.jpg" class="d-block w-100 gym-slide-img" alt="ヨガクラス">
                <div class="carousel-caption gym-caption">
                  <h2 class="gym-slide-title">ORIGINAL PROGRAMS</h2>
                  <p class="gym-slide-text">ヨガ、ボクササイズ、HIIT。<br>あなたに合ったプログラムが見つかる。</p>
                    <a href="<?php echo home_url(); ?>/program" class="btn gym-btn-primary mt-3">プログラム一覧</a>                </div>
              </div>
            </div>
            
            <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="sr-only">Next</span>
            </a>
          </div>
        
        </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="news gym-section">
      <div class="container">
        <div class="row">
          
          <div class="col-lg-6 col-md-12 news_col">
            <div class="gym-section-header mb-4">
              <div class="home_title">INFORMATION</div>
              <div class="home_title_sub">お知らせ</div>
            </div>
            <?php
              $args = array(
                'post_type'     => 'post',
                'category_name' => 'news',
                'posts_per_page' => 3,
              );
              $posts = get_posts($args);
            ?>
            <?php if($posts): foreach($posts as $post): setup_postdata($post); ?>
              <div class="news_post_small gym-news-item d-flex align-items-center mb-4">
                <div class="gym-news-thumb mr-3">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('thumbnail'); ?>
                  <?php else: ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/no-image.jpg" alt="No Image">
                  <?php endif; ?>
                </div>
                <div class="gym-news-body">
                  <div class="news_post_meta">
                    <ul><li><a href ="<?php echo get_permalink(); ?>"><?php echo get_the_date('Y.m.d'); ?></a></li></ul>
                  </div>
                  <div class="news_post_small_title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </div>
                </div>
              </div>
            <?php endforeach; wp_reset_postdata(); endif; ?>

            <div class="graduates-wrapper mt-5">
              <div class="gym-section-header mb-4">
                <div class="home_title">CAMPAIGN</div>
                <div class="home_title_sub">キャンペーン・特集</div>
              </div>
              <?php
                $args = array(
                  'post_type' => 'post',
                  'category_name' => 'graduates', 
                  'posts_per_page' => 2,
                );
                $posts = get_posts($args);
              ?>
              <?php if($posts): foreach($posts as $post) : setup_postdata($post); ?>
                <div class="gym-campaign-item mb-4">
                  <div class="gym-campaign-thumb mb-2">
                    <a href="<?php the_permalink(); ?>">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium_large', array('class' => 'img-fluid')); ?>
                      <?php endif; ?>
                    </a>
                  </div>
                  <div class="graduates_post_meta">
                    <ul><li><a href="<?php echo get_permalink(); ?>"><?php echo get_the_date('Y.m.d'); ?></a></li></ul>
                  </div>
                  <div class="graduates_post_small_title">
                    <a href="<?php the_permalink(); ?>" class="gym-campaign-title"><?php the_title(); ?></a>
                  </div>
                </div>
              <?php endforeach; wp_reset_postdata(); endif; ?>
            </div>
          </div>

          <div class="col-lg-6 col-md-12 news_col">
            <div class="gym-section-header mb-4">
              <div class="home_title">PROGRAM</div>
              <div class="home_title_sub">今月のプログラム</div>
            </div>
            <?php
              $args = array(
                  'post_type'      => 'post',
                  'category_name' => 'event',
                  'posts_per_page' => 3,
              );
              $posts = get_posts($args);
            ?>
             <?php if($posts): foreach($posts as $post): setup_postdata($post); ?>
              <div class="gym-program-item mb-4">
                <div class="row no-gutters align-items-center"> <div class="col-3 col-lg-2">
                    <div class="gym-date-box">
                      <div class="gym-month"><?php echo post_custom('month'); ?></div>
                      <div class="gym-day"><?php echo post_custom('day'); ?></div>
                    </div>
                  </div> 
                  
                  <div class="col-3 col-lg-3 pl-2">
                    <div class="gym-program-thumb">
                       <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('thumbnail'); ?>
                      <?php else: ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/no-image.jpg" alt="">
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="col-6 col-lg-7 pl-3">
                    <div class="news_post_small_title">
                      <a href="<?php the_permalink(); ?>"><?php the_title() ; ?></a>
                    </div>
                    <div class="news_post_content" style="color:#bbb; font-size:0.85rem; margin-top:5px;">
                      <?php echo wp_trim_words( get_the_content() ,  16, '...'); ?>
                    </div>
                  </div>

                </div>
              </div>
            <?php endforeach; wp_reset_postdata(); endif; ?>
          </div>
        </div>
      </div>
    </div>

<div class="courses gym-section gym-bg-dark">
  <div class="container">
    <div class="row">
      <div class="col">
        <div class="section_title_container text-center mb-5">
          <h2 class="home_title gym-text-yellow">PLANS</h2>
          <div class="section_subtitle gym-text-white">料金プラン・コース</div>
        </div>
      </div>
    </div>
    <?php 
    $args = array(
      'post_type' => 'course',
      'posts_per_page' => 3,
    );
    $posts = get_posts($args);
    ?>
    <div class="row courses_row">
      <?php if($posts): foreach ($posts as $post) : setup_postdata($post); ?>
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
                <?php echo wp_trim_words(get_the_content(), 22, '...'); ?>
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
      <?php endforeach; wp_reset_postdata(); endif; ?>
    </div>
  </div>
</div>

<div class="counter gym-section">
  <div class="counter gym-section gym-section-counter">
  <div class="counter_background" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/gym_pattern.png); opacity: 0.1;"></div>
  
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="counter_content">
          <div class="milestones row justify-content-center"> <div class="milestone col-md-3 col-lg-3">
              <div class="milestone_counter">
                <p>所属トレーナー</p>
                <i class="fa fa-users gym-icon" aria-hidden="true"></i>
                <span class="milestone_number">12</span><span class="milestone_count">名</span>
              </div>
            </div>

            <div class="milestone col-md-3 col-lg-3">
              <div class="milestone_counter">
                <p>会員数</p>
                <i class="fa fa-id-card gym-icon" aria-hidden="true"></i>
                <span class="milestone_number">4526</span><span class="milestone_count">名</span>
              </div>
            </div>

            <div class="milestone col-md-3 col-lg-3">
              <div class="milestone_counter">
                <p>プログラム数</p>
                <i class="fa fa-heartbeat gym-icon" aria-hidden="true"></i>
                <span class="milestone_number">24</span><span class="milestone_count">種類</span>
              </div>
            </div>

            <div class="milestone col-md-3 col-lg-3">
              <div class="milestone_counter">
                <p>マシン台数</p>
                <i class="fa fa-cogs gym-icon" aria-hidden="true"></i>
                <span class="milestone_number">80</span><span class="milestone_count">台</span>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="contact" class="contact gym-section gym-bg-dark">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="section_title_container text-center mb-5">
              <h2 class="home_title gym-text-yellow">CONTACT</h2>
              <div class="section_subtitle gym-text-white">体験予約・お問い合わせ</div>
            </div>
          </div>
        </div>
        
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="gym-contact-form">
              <?php echo do_shortcode('[contact-form-7 id="99c2b38" title="コンタクトフォーム 1"]'); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php get_footer(); ?>