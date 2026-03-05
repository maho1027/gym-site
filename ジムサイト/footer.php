<footer class="footer gym-footer">
  <div class="container">
    <div class="row">
      
      <div class="col-lg-5 mb-5 mb-lg-0">
        <div class="footer_col">
          <div class="gym-logo-text mb-3">CORE FIT</div>
          <div class="footer_about_text" style="color:#ccc; font-size:0.9rem; line-height:1.8;">
            <p>24時間365日、あなたのライフスタイルに合わせて使えるフィットネスジム。<br>
            最新のマシンと充実のプログラムで、理想の身体づくりをサポートします。</p>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="footer_col">
          <div class="footer_title gym-text-yellow mb-3">CONTACT & ACCESS</div>
          
          <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
              <ul style="padding:0; list-style:none;">
                <li class="d-flex flex-row align-items-start justify-content-start mb-3">
                  <div class="gym-icon-small mr-2"><i class="fa fa-map-marker" style="color:#eaff00;"></i></div>
                  <div style="color:#fff;">〒150-0041<br>東京都渋谷区神南1-1-1 ジムビル2F</div>
                </li>
                <li class="d-flex flex-row align-items-center justify-content-start mb-3">
                  <div class="gym-icon-small mr-2"><i class="fa fa-phone" style="color:#eaff00;"></i></div>
                  <div style="color:#fff;">03-1234-5678</div>
                </li>
                <li class="d-flex flex-row align-items-center justify-content-start mb-3">
                  <div class="gym-icon-small mr-2"><i class="fa fa-envelope" style="color:#eaff00;"></i></div>
                  <div style="color:#fff;">info@core-fit-gym.com</div>
                </li>
              </ul>
            </div>
            
            <div class="col-md-6">
              <div class="gym-map-container" style="border: 1px solid #333; height: 180px; width: 100%;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3241.7479754683745!2d139.7016358!3d35.6585805!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188ca7c6247759%3A0x6336e4745a769833!2z5riL6LC36aeF!5e0!3m2!1sja!2sjp!4v1700000000000!5m2!1sja!2sjp" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="row copyright_row mt-5">
      <div class="col">
        <div class="copyright text-center" style="border-top:1px solid #333; padding-top:20px; color:#666;">
          Copyright &copy; CORE FIT All rights reserved.
        </div>
      </div>
    </div>
  </div>
</footer>

<div id="back-to-top" class="back-to-top"><i class="fa fa-angle-up"></i></div>

<?php wp_footer(); ?>
<script>
jQuery(document).ready(function($) {
  var topBtn = $('#back-to-top');
  topBtn.hide();
  $(window).scroll(function () {
    if ($(this).scrollTop() > 100) {
      topBtn.fadeIn();
    } else {
      topBtn.fadeOut();
    }
  });
  topBtn.click(function () {
    $('body,html').animate({
      scrollTop: 0
    }, 500);
    return false;
  });
  // 1. タイトルたちにアニメーション用のクラスをつける
  $('.home_title, .section_subtitle, .gym-section-header').addClass('gym-animate-title');

  // 2. スクロールして画面に入ったら表示させる
  $(window).scroll(function (){
    $('.gym-animate-title').each(function(){
      var elemPos = $(this).offset().top;
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      
      // 画面の下の方に入ったら発火
      if (scroll > elemPos - windowHeight + 150){
        $(this).addClass('is-visible');
      }
    });
  });
  
  // ロード時にも一度チェック（FVにあるタイトルのため）
  $(window).trigger('scroll');
});
</script>
</body>
</html>