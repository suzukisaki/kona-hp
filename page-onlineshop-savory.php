<?php get_header();
?>

<main class="onlineshop-page">
  <section class="nav-guide">
    <div class="wrapper">
      <a href="<?php echo esc_url(home_url()); ?>">TOP</a>
      <span>／</span>
      <a href="<?php echo esc_url(home_url('/onlineshop/')); ?>">ONLINE SHOP</a>
      <span>／</span>
      <span>SAVORY</span>
    </div>
  </section>

  <section class="onlineshop-column wrapper">
    <h1 class="page-title fadein">SAVORY</h1>
    <ul class="nav-guide-onlineshop">
      <a href="<?php echo esc_url(home_url('/onlineshop/')); ?>">
        <li class="nav-item">ALL</li>
      </a>
      <a href="<?php echo esc_url(home_url('/onlineshop-basic/')); ?>">
        <li class="nav-item">BASIC</li>
      </a>
      <a href="<?php echo esc_url(home_url('/onlineshop-savory/')); ?>">
        <li class="nav-item">SAVORY</li>
      </a>
      <a href="<?php echo esc_url(home_url('/onlineshop-seasonal/')); ?>">
        <li class="nav-item">SEASONAL</li>
      </a>
    </ul>
    <ul class="onlineshop-item">
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_plane.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">プレーン</div>
          <div class="price">¥440</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_matcha.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">抹茶</div>
          <div class="price">¥550</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_cinnamon.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">シナモンシュガー</div>
          <div class="price">¥550</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_choco.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">スパイスチョコ</div>
          <div class="price">¥550</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_blueberry.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">ブルーベリー&クリームサンド</div>
          <div class="price">¥660</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_ume.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">白あん完熟梅ジャムサンド</div>
          <div class="price">¥660</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_kurumi.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">黒糖くるみ</div>
          <div class="price">¥550</div>
        </div>
      </li>
      <li>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/onlineshop_apple.png' ); ?>" alt="">
        <div class="text-wrap small">
          <div class="title">りんごブルーチーズ</div>
          <div class="price">¥550</div>
        </div>
      </li>
    </ul>
  </section>
</main>

<?php get_footer();
?>