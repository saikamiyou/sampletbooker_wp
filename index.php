<?php get_header() ?>

<div id="kv">
    <div class="in_kv">
        <picture class="kv_bg">
            <source media="(max-width: 767px)" srcset="<?= get_template_directory_uri() ?>/img/sample_heroimage1.png">
            <img class="hero_image" src="<?= get_template_directory_uri() ?>/img/sample_heroimage1.png">
        </picture>
    </div>

</div>
<div class="container_hermes" id="index_hermes"></div>
</div>
<!-- <p class="notice"> <span class="highweight">重要</span>&nbsp;&nbsp;<a
        href="<?php //echo home_url('/ticket_typec/'); 
                ?>">⚪︎⚪︎⚪︎⚪︎⚪︎について</a> </p> -->
<!-- ▼新着情報 -->
<div id="info">
    <div class="in_bdy">
        <h2>■お知らせ</h2>
        <div class="info_list">
            <?php
            // 最新の投稿を1件だけ取得
            $args = array(
                'post_type'      => 'post',   // 投稿タイプを指定 (通常の投稿)
                'posts_per_page' => 1,       // 最新の投稿を1件のみ表示
                'category_name'  => 'news',  // カテゴリー「news」を指定
                'orderby'        => 'date',  // 日付で並び替え
                'order'          => 'DESC'   // 降順 (新しいものが上)
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post(); ?>
                    <dl>
                        <dt><?php echo get_the_date('Y.m.d'); ?></dt> <!-- 日付を表示 -->
                        <dd>
                            <strong><?php the_title(); ?></strong><br><br> <!-- 投稿タイトル -->
                            <?php the_content(); ?> <!-- 投稿の本文をすべて表示 -->
                        </dd>
                    </dl>
                <?php endwhile;
            endif;
            wp_reset_postdata(); ?>
        </div>
    </div>
</div>


<!-- ▲新着情報 -->
<!-- ▼トピックス -->
<!-- <div id="topic">
    <div class="in_bdy">
        <h2>■トピックス</h2>
        <ul>
            <li><a href="<?= home_url('/mailing_cost/') ?>"><img
                        src="<?= get_template_directory_uri() ?>/img/topic01.png" alt="地域別送料一覧表はこちら"></a></li>
            <li><a href="<?= home_url('/payment/') ?>"><img src="<?= get_template_directory_uri() ?>/img/topic02.png"
                        alt="配置チケットサービス" style="height: 99%;"></a></li>
            <li><a href="<?= home_url('/domain/') ?>"><img src="<?= get_template_directory_uri() ?>/img/topic03.png"
                        alt="受信拒否設定を解除"></a></li>
        </ul>
    </div>
</div> -->
<!-- ▲トピックス -->
</div>
<?php get_footer() ?>