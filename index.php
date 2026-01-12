<?php get_header(); ?>
<main>
    <div class="fv">
        <video autoplay muted loop playsinline>
            <source src="<?php echo esc_url(get_template_directory_uri() . '/img/fv.mp4'); ?>" type="video/mp4">
        </video>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/logo-white.png'); ?>" alt="">
        <div class="scroll"></div>
    </div>

    <section class="concept">
        <div class="wrapper">

            <div class="middle">
                <div class="fadein">
                    ぼそぼそ寄りの食感が、好きです。<br><br>
                </div>
                <div class="fadein">
                    あえて水分を欲しがるような、<br>噛んで味わうスコーンを焼いています。<br><br>
                </div>
                <div class="fadein">
                    素材を吟味し、甘さはできるだけ控えめに。<br><br>
                </div>
                <div class="fadein">
                    おやつとしてだけでなく<br>軽食としても成立することを大切にしています。<br><br>
                </div>
                <div class="fadein">
                    毎日の中でふと手に取りたくなる。<br>コーヒーやスープと一緒に、<br>静かに寄り添う存在でありたいと考えています。<br><br>
                </div>
                <div class="fadein">
                    「食べ続けたいかどうか」。<br>
                </div>
                <div class="fadein">
                    そんな基準で作った素朴なスコーンです。
                </div>
            </div>

            <div class="button">
                <a href="<?php echo esc_url(home_url('/concept/')); ?>"><span>VIEW MORE</span></a>
            </div>
        </div>

        <div class="first-v2" id="parallax-01">
        </div>

    </section>

    <section class="product">
        <div class="wrapper">
            <h2 class="section-title">PRODUCT</h2>
            <ul>
                <li>
                    <a href="<?php echo esc_url(home_url('/product/')); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/product_1.png'); ?>" alt="">
                        <div class="text">
                            <h3 class="box-title">BASIC</h3>
                            <div class="small">いつもの、定番なスコーン</div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="<?php echo esc_url(home_url('/product/')); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/product_2.png'); ?>" alt="">
                        <div class="text">
                            <h3 class="box-title">SAVORY</h3>
                            <div class="small">軽食になる、甘さ控えめスコーン</div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="<?php echo esc_url(home_url('/product/')); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/product_3.png'); ?>" alt="">
                        <div class="text">
                            <h3 class="box-title">SEASONAL</h3>
                            <div class="small">季節の素材を使ったスコーン</div>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="middle filter">
                スコーンを焼く甘い香りをご自宅で。<br>konaのスコーンでホッとできる瞬間をいつでもどこにでも届けたい.<br>
                そんな想いから始まったkonaオンラインショップ。<br>
                スコーンはオリジナル粉や生地からご購入いただける他、厳選茶葉のティーラインナップ、<br>
                シーズナル商品をご用意しております。
            </div>
        </div>
    </section>

    <section class="onlineshop">
        <div class="wrapper">
            <a href="<?php echo esc_url(home_url('/onlineshop/')); ?>" class="section-title-online scale">
                <h2 class="section-title">ONLINE SHOP</h2>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/img/onlineshop.png'); ?>" alt="">
            </a>

            <div class="middle filter">
                スコーンを焼く甘い香りをご自宅で。<br>konaのスコーンでホッとできる瞬間をいつでもどこにでも届けたい.<br>
                そんな想いから始まったkonaオンラインショップ。<br>
                スコーンはオリジナル粉や生地からご購入いただける他、厳選茶葉のティーラインナップ、<br>
                シーズナル商品をご用意しております。
                <div class="button">
                    <a href="<?php echo esc_url(home_url('/onlineshop/')); ?>"><span>VIEW MORE</span></a>
                </div>
            </div>
        </div>
    </section>

    <section class="news">
        <div class="wrapper">
            <h2 class="section-title">NEWS</h2>
            <ul>
            <!-- メインループ -->
            <?php
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
            ?>
                <li>
                    <?php the_post_thumbnail(null, array('class' => 'post-thumb')); ?>
                    <div class="text-wrap">
                        <div class="small date">2026.12.25</div>
                        <div class="small comment"><?php the_title(); ?></div>
                        <div class="middle button-box">
                            <a href="<?php the_permalink(); ?>" class="button-more">more</a>
                        </div>
                    </div>
                </li>
                <?php
                endwhile;
            else :
                ?>
                <p>投稿データがありませんでした</p>
            <?php endif; ?>
            </ul>
        </div>
    </section>
</main>
<?php get_footer(); ?>　