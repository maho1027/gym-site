<?php
/*
Template Name: プログラム特設ページ
*/
get_header(); ?>

<div class="home gym-page-header">
  <div class="breadcrumbs_container">
    <div class="image_header">
      <div class="header_info">
        <div class="gym-page-title">PROGRAM</div>
        <div class="gym-page-subtitle">プログラム・スケジュール</div>
      </div>
    </div>
  </div>
</div>

<div class="gym-lp-section">
  <div class="container">
    
    <div class="row justify-content-center mb-5">
      <div class="col-lg-10 text-center">
        <h2 class="gym-lp-title">FIND YOUR <span class="gym-text-yellow">PASSION</span></h2>
        <p class="gym-lp-text mt-3">
          CORE FITでは、初心者から上級者まで楽しめる多彩なプログラムをご用意。<br>
          あなたに合ったクラスを見つけて、楽しく汗を流しましょう。
        </p>
      </div>
    </div>

    <div class="gym-program-list mb-5">
      
      <div class="row align-items-center mb-5 gym-program-row">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gym_top3.jpg" alt="Yoga" class="img-fluid rounded shadow">
        </div>
        <div class="col-lg-6">
          <div class="gym-program-content pl-lg-4">
            <h3 class="gym-program-title">RELAX YOGA</h3>
            <div class="gym-program-cat">ヨガ・調整系</div>
            <p class="gym-program-desc">
              深い呼吸に合わせてゆっくりと体を動かし、心身のバランスを整えます。<br>
              激しい動きが苦手な方や、柔軟性を高めたい方におすすめです。
            </p>
            <ul class="gym-program-points">
              <li><i class="fa fa-check text-warning mr-2"></i>ストレス解消</li>
              <li><i class="fa fa-check text-warning mr-2"></i>柔軟性アップ</li>
              <li><i class="fa fa-check text-warning mr-2"></i>初心者歓迎</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="row align-items-center mb-5 gym-program-row flex-lg-row-reverse">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gym_top2.jpg" alt="Training" class="img-fluid rounded shadow">
        </div>
        <div class="col-lg-6">
          <div class="gym-program-content pr-lg-4">
            <h3 class="gym-program-title">BODY PUMP</h3>
            <div class="gym-program-cat">筋力トレーニング系</div>
            <p class="gym-program-desc">
              バーベルを使って全身の筋肉を刺激するグループトレーニング。<br>
              音楽に合わせて楽しく、効率的にシェイプアップを目指します。
            </p>
            <ul class="gym-program-points">
              <li><i class="fa fa-check text-warning mr-2"></i>脂肪燃焼</li>
              <li><i class="fa fa-check text-warning mr-2"></i>筋力アップ</li>
              <li><i class="fa fa-check text-warning mr-2"></i>短時間で効果大</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="row align-items-center mb-5 gym-program-row">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gym_top1.jpg" alt="Kick Boxing" class="img-fluid rounded shadow">
        </div>
        <div class="col-lg-6">
          <div class="gym-program-content pl-lg-4">
            <h3 class="gym-program-title">KICK BOXING</h3>
            <div class="gym-program-cat">燃焼系・格闘技</div>
            <p class="gym-program-desc">
              サンドバッグやミットに向かってパンチやキックを繰り出します。<br>
              最高の爽快感と共に、大量のカロリーを消費できる人気クラスです。
            </p>
            <ul class="gym-program-points">
              <li><i class="fa fa-check text-warning mr-2"></i>ストレス発散</li>
              <li><i class="fa fa-check text-warning mr-2"></i>全身運動</li>
              <li><i class="fa fa-check text-warning mr-2"></i>心肺機能向上</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

    <div class="row justify-content-center mb-5">
      <div class="col-lg-10">
        <h3 class="text-center text-white mb-4" style="font-family:'Oswald',sans-serif; font-size:2rem;">WEEKLY SCHEDULE</h3>
        <div class="table-responsive">
          <table class="table table-dark table-bordered text-center gym-schedule-table">
            <thead>
              <tr class="bg-warning text-dark">
                <th>TIME</th>
                <th>MON</th>
                <th>WED</th>
                <th>FRI</th>
                <th>SAT/SUN</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="align-middle font-weight-bold">10:00</td>
                <td>YOGA<br><span class="text-muted text-small">Mika</span></td>
                <td>PILATES<br><span class="text-muted text-small">Yui</span></td>
                <td>YOGA<br><span class="text-muted text-small">Mika</span></td>
                <td>ZUMBA<br><span class="text-muted text-small">Ken</span></td>
              </tr>
              <tr>
                <td class="align-middle font-weight-bold">14:00</td>
                <td>BODY PUMP<br><span class="text-muted text-small">Ryo</span></td>
                <td>-</td>
                <td>AEROBICS<br><span class="text-muted text-small">Saki</span></td>
                <td>KICK BOX<br><span class="text-muted text-small">Jin</span></td>
              </tr>
              <tr>
                <td class="align-middle font-weight-bold">19:00</td>
                <td>KICK BOX<br><span class="text-muted text-small">Jin</span></td>
                <td>YOGA<br><span class="text-muted text-small">Mika</span></td>
                <td>BODY PUMP<br><span class="text-muted text-small">Ryo</span></td>
                <td>-</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <a href="#contact" class="btn gym-btn-submit btn-lg" style="width:100%;">
          プログラムを体験予約する
        </a>
      </div>
    </div>

  </div>
</div>

<?php get_footer(); ?>