<footer>
    <div class="wrapper">
        <div class="footer-left">
            <h1><img src="<?php echo esc_url(get_template_directory_uri() . '/img/logo-white.png'); ?>" alt="ロゴ"></h1>
            <ul class="navi">
                <li><a href="<?php echo esc_url(home_url('/concept/')); ?>">CONCEPT</a></li>
                <li><a href="http://kona.local/product/">PRODUCT</a></li>
                <li><a href="<?php echo esc_url(home_url('/onlineshop/')); ?>">ONLINE SHOP</a></li>
                <li><a href="<?php echo esc_url(home_url()); ?>">NEWS</a></li>
            </ul>

            <ul class="link">
                <a href=""><img src="<?php echo esc_url(get_template_directory_uri() . '/img/instagram.png'); ?>"
                        alt=""></a>
                <a href=""><img src="<?php echo esc_url(get_template_directory_uri() . '/img/facebook.png'); ?>"
                        alt=""></a>
            </ul>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>

<!-- js -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="main.js"></script>
</body>

</html>