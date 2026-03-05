<?php get_header(); ?>

<div class="gym-404-container">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        
        <h1 class="gym-404-title">404</h1>
        
        <h2 class="gym-404-subtitle">PAGE NOT FOUND</h2>
        <p class="gym-404-text">
          お探しのページは見つかりませんでした。<br>
          削除されたか、URLが間違っている可能性があります。
        </p>
        
        <a href="<?php echo home_url(); ?>" class="btn gym-btn-primary mt-4">
          TOPページへ戻る
        </a>
        
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>