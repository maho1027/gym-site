<!DOCTYPE html>
<head>
  <title>CORE FIT | 24時間ジム</title>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="description" content="CORE FIT" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/styles/bootstrap4/bootstrap.min.css" />
  <link href="<?php echo get_template_directory_uri(); ?>/plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
  
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/styles/main_styles.css" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&family=Oswald:wght@500;700&display=swap" rel="stylesheet">
  
  <?php wp_head(); ?>
</head>


<body>
  <div class="super_container">
    <header class="header gym-header">
      <div class="header_container">
        <div class="">
          <nav class="navbar navbar-expand-lg">
            <div class="logo_container">
              <a href="<?php echo esc_url(home_url('/')); ?>">
                <div class="logo_text">
                  <span class="gym-logo-text">CORE FIT</span>
                </div>
              </a>
            </div>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
              aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <i class="fa fa-bars toggle-menu" aria-hidden="true" style="color:#fff;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav flex-row ml-md-auto d-md-flex main_nav">
                <li class="nav-item">
                  <a class="nav-link gym-nav-link" href="<?php echo home_url(); ?>/category/news">
                    INFORMATION
                    <p>お知らせ</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link gym-nav-link" href="<?php echo home_url(); ?>/category/event">
                    PROGRAM
                    <p>プログラム</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link gym-nav-link" href="<?php echo home_url(); ?>/course">
                    PLANS
                    <p>料金・コース</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link gym-nav-link" href="<?php echo home_url(); ?>/category/graduates">
                    CAMPAIGN
                    <p>キャンペーン</p>
                  </a>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header>