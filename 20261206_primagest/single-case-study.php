<?php

/**
 * The template for displaying single case study
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package primagest
 */

get_header();
?>

<body class="case__detail">
    <?php include('inc/ggl-tag-body.php'); ?>
    <div class="container">
        <?php
        require get_template_directory() . '/inc/custom-header.php';
        ?>
        <div class="main">
            <!-- .heading -->
            <div class="heading">
                <div class="inner3">
                    <h2 class="heading__title">
                        <span class="heading__title--en">CASE</span><br>
                    </h2>
                    <h1 class="heading__title--jp">
                        <?php if (get_field('customer_name')): ?>
                            <span class="heading__title--company-name"><?php echo strip_tags(get_field('customer_name'), '<br>'); ?></span>
                        <?php endif; ?><br>
                        <?php echo strip_tags(the_title('', '', false), '<br>'); ?>
                    </h1>
                </div>
                <?php if (get_field('sub_title')) : ?>
                    <p class="heading__txt"><?php the_field('sub_title'); ?></p>
                <?php endif; ?>
                <div class="heading__btn"><a href="/contact/brochure.html" target="_blank"><img src="/img/common/heading_btn.svg" alt=""></a></div>
            </div>
            <!-- .breadcrumb -->
            <div class="breadcrumb">
                <span><a href="/">ホーム</a></span>
                <span class="breadcrumb__delimiter">/</span>
                <span><a href="/case/">導入事例</a></span>
                <span class="breadcrumb__delimiter">/</span>
                <?php if (get_field('customer_name')): ?>
                    <span><?php echo strip_tags(get_field('customer_name')); ?></span>
                <?php endif; ?>
            </div>
            <!-- .content -->
            <div class="section">
                <div class="section__top inner">
                    <div class="section__top--logo">
                        <?php if (get_field('customer_logo')): ?>
                            <img src="<?php the_field('customer_logo'); ?>" alt="">
                        <?php endif; ?>
                    </div>
                    <div class="section__top--img">
                        <?php if (get_field('person_in_charge_image')): ?>
                            <img src="<?php the_field('person_in_charge_image'); ?>" alt="">
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (get_field('content_01_is_displayed') == 1) : ?>
                    <div class="section__issues">
                        <div class="inner">
                            <h2 class="secondary__title">背景・課題</h2>
                            <ul class="section__issues--list">
                                <?php if (get_field('background_01')): ?>
                                    <li>
                                        <span>01</span>
                                        <p><?php the_field('background_01'); ?></p>
                                    </li>
                                <?php endif; ?>
                                <?php if (get_field('background_02')): ?>
                                    <li>
                                        <span>02</span>
                                        <p><?php the_field('background_02'); ?></p>
                                    </li>
                                <?php endif; ?>
                                <?php if (get_field('background_03')): ?>
                                    <li>
                                        <span>03</span>
                                        <p><?php the_field('background_03'); ?></p>
                                    </li>
                                <?php endif; ?>
                                <?php if (get_field('background_04')): ?>
                                    <li>
                                        <span>04</span>
                                        <p><?php the_field('background_04'); ?></p>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="section__author">
                    <!-- author item -->
                    <?php if (get_field('content_01_is_displayed') == 1) : ?>
                        <div class="section__author--item <?php echo get_field('content_01_author_image') ? '' : 'no-img' ?>">
                            <?php if (get_field('content_01_quote') || get_field('content_01_author_group_name_01')) : ?>
                                <div class="section__author--item-info">
                                    <div class="inner">
                                        <?php if (get_field('content_01_quote_title')): ?>
                                            <p class="section__author--item-txt"><?php the_field('content_01_quote_title'); ?></p>
                                        <?php endif; ?>
                                        <?php if (get_field('content_01_quote')): ?>
                                            <h3><?php the_field('content_01_quote'); ?></h3>
                                        <?php endif; ?>
                                    </div>
                                    <div class="section__author--item-avatar">
                                        <?php if (get_field('content_01_author_image')): ?>
                                            <div class="img">
                                                <img src="<?php the_field('content_01_author_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <?php if (get_field('content_01_author_group_name_01')): ?>
                                            <p class="name">
                                                <?php if (get_field('content_01_author_group_position_01')): ?>
                                                    <span><?php the_field('content_01_author_group_position_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_name_01')): ?>
                                                    <span><?php the_field('content_01_author_group_name_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_position_02')): ?>
                                                    <span><?php the_field('content_01_author_group_position_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_name_02')): ?>
                                                    <span><?php the_field('content_01_author_group_name_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_position_03')): ?>
                                                    <span><?php the_field('content_01_author_group_position_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_name_03')): ?>
                                                    <span><?php the_field('content_01_author_group_name_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_position_04')): ?>
                                                    <span><?php the_field('content_01_author_group_position_04'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_01_author_group_name_04')): ?>
                                                    <span><?php the_field('content_01_author_group_name_04'); ?></span>
                                                <?php endif; ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="section__author--item-desc inner">
                                <?php if (get_field('content_01_description')): ?>
                                    <?php the_field('content_01_description'); ?>
                                <?php endif; ?>
                            </div>
                            <?php if (get_field('content_01_image')): ?>
                                <div class="section__author--item-thumb inner">
                                    <img src="<?php the_field('content_01_image'); ?>" alt="">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- author item  -->
                    <?php if (get_field('content_02_is_displayed') == 1) : ?>
                        <div class="section__author--item <?php echo get_field('content_02_author_image') ? '' : 'no-img' ?>">
                            <div class="inner">
                                <h2 class="secondary__title">導入効果</h2>
                            </div>
                            <?php if (get_field('content_02_quote') || get_field('content_02_author_group_name_01')) : ?>
                                <div class="section__author--item-info">
                                    <div class="inner">
                                        <?php if (get_field('content_02_quote_title')): ?>
                                            <p class="section__author--item-txt"><?php the_field('content_02_quote_title'); ?></p>
                                        <?php endif; ?>
                                        <?php if (get_field('content_02_quote')): ?>
                                            <h3><?php the_field('content_02_quote'); ?></h3>
                                        <?php endif; ?>
                                    </div>
                                    <div class="section__author--item-avatar">
                                        <?php if (get_field('content_02_author_image')): ?>
                                            <div class="img">
                                                <img src="<?php the_field('content_02_author_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>

                                        <?php if (get_field('content_02_author_group_name_01')): ?>
                                            <p class="name">
                                                <?php if (get_field('content_02_author_group_position_01')): ?>
                                                    <span><?php the_field('content_02_author_group_position_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_name_01')): ?>
                                                    <span><?php the_field('content_02_author_group_name_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_position_02')): ?>
                                                    <span><?php the_field('content_02_author_group_position_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_name_02')): ?>
                                                    <span><?php the_field('content_02_author_group_name_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_position_03')): ?>
                                                    <span><?php the_field('content_02_author_group_position_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_name_03')): ?>
                                                    <span><?php the_field('content_02_author_group_name_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_position_04')): ?>
                                                    <span><?php the_field('content_02_author_group_position_04'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_02_author_group_name_04')): ?>
                                                    <span><?php the_field('content_02_author_group_name_04'); ?></span>
                                                <?php endif; ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (get_field('content_02_description')): ?>
                                <div class="section__author--item-desc inner">
                                    <?php the_field('content_02_description'); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (get_field('content_02_image')): ?>
                                <div class="section__author--item-thumb inner">
                                    <img src="<?php the_field('content_02_image'); ?>" alt="">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- author item -->
                    <div class="section__author--item <?php echo get_field('content_03_author_image') ? '' : 'no-img' ?>">
                        <?php if (get_field('content_03_is_displayed') == 1) : ?>
                            <div class="inner">
                                <h2 class="secondary__title">改善内容</h2>
                            </div>

                            <?php if (get_field('content_03_quote') || get_field('content_03_author_group_name_01')) : ?>
                                <div class="section__author--item-info">
                                    <div class="inner">
                                        <?php if (get_field('content_03_quote_title')): ?>
                                            <p class="section__author--item-txt"><?php the_field('content_03_quote_title'); ?></p>
                                        <?php endif; ?>
                                        <?php if (get_field('content_03_quote')): ?>
                                            <h3><?php the_field('content_03_quote'); ?></h3>
                                        <?php endif; ?>
                                    </div>
                                    <div class="section__author--item-avatar">
                                        <?php if (get_field('content_03_author_image')): ?>
                                            <div class="img">
                                                <img src="<?php the_field('content_03_author_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>

                                        <?php if (get_field('content_03_author_group_name_01')): ?>
                                            <p class="name">
                                                <?php if (get_field('content_03_author_group_position_01')): ?>
                                                    <span><?php the_field('content_03_author_group_position_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_name_01')): ?>
                                                    <span><?php the_field('content_03_author_group_name_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_position_02')): ?>
                                                    <span><?php the_field('content_03_author_group_position_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_name_02')): ?>
                                                    <span><?php the_field('content_03_author_group_name_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_position_03')): ?>
                                                    <span><?php the_field('content_03_author_group_position_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_name_03')): ?>
                                                    <span><?php the_field('content_03_author_group_name_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_position_04')): ?>
                                                    <span><?php the_field('content_01_author_group_position_04'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_03_author_group_name_04')): ?>
                                                    <span><?php the_field('content_01_author_group_name_04'); ?></span>
                                                <?php endif; ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="section__author--item-desc inner">
                                <?php if (get_field('content_03_description')): ?>
                                    <?php the_field('content_03_description'); ?>
                                <?php endif; ?>
                            </div>
                            <?php if (get_field('content_03_image')): ?>
                                <div class="section__author--item-thumb inner">
                                    <img src="<?php the_field('content_03_image'); ?>" alt="">
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- reason -->

                        <?php if (get_field('content_04_is_displayed') == 1) : ?>
                            <div class="reason">
                                <div class="inner">
                                    <h2 class="primary__title">
                                        <span class="primary__title--en">Reason</span>
                                        <span class="primary__title--jp">プリマジェスト選定理由</span>
                                    </h2>
                                    <div class="reason__info">
                                        <?php if (get_field('content_04_title')): ?>
                                            <p class="reason__info--txt1"><?php the_field('content_04_title'); ?></p>
                                        <?php endif; ?>
                                        <?php if (get_field('content_04_description')): ?>
                                            <h3><?php the_field('content_04_description'); ?></h3>
                                        <?php endif; ?>
                                        <?php if (get_field('content_04_detail')): ?>
                                            <div class="reason__info--txt2"><?php the_field('content_04_detail'); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- author item  -->
                    <?php if (get_field('content_05_is_displayed') == 1) : ?>
                        <div class="section__author--item <?php echo get_field('content_05_author_image') ? '' : 'no-img' ?>">
                            <div class="inner">
                                <h2 class="secondary__title">将来に向けて</h2>
                            </div>

                            <?php if (get_field('content_05_quote') || get_field('content_05_author_group_name_01')) : ?>
                                <div class="section__author--item-info">
                                    <div class="inner">
                                        <?php if (get_field('content_05_quote_title')): ?>
                                            <p class="section__author--item-txt"><?php the_field('content_05_quote_title'); ?></p>
                                        <?php endif; ?>
                                        <?php if (get_field('content_05_quote')): ?>
                                            <h3><?php the_field('content_05_quote'); ?></h3>
                                        <?php endif; ?>
                                    </div>
                                    <div class="section__author--item-avatar">
                                        <?php if (get_field('content_05_author_image')): ?>
                                            <div class="img">
                                                <img src="<?php the_field('content_05_author_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>

                                        <?php if (get_field('content_05_author_group_name_01')): ?>
                                            <p class="name">
                                                <?php if (get_field('content_05_author_group_position_01')): ?>
                                                    <span><?php the_field('content_05_author_group_position_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_name_01')): ?>
                                                    <span><?php the_field('content_05_author_group_name_01'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_position_02')): ?>
                                                    <span><?php the_field('content_05_author_group_position_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_name_02')): ?>
                                                    <span><?php the_field('content_05_author_group_name_02'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_position_03')): ?>
                                                    <span><?php the_field('content_05_author_group_position_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_name_03')): ?>
                                                    <span><?php the_field('content_05_author_group_name_03'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_position_04')): ?>
                                                    <span><?php the_field('content_05_author_group_position_04'); ?></span>
                                                <?php endif; ?>
                                                <?php if (get_field('content_05_author_group_name_04')): ?>
                                                    <span><?php the_field('content_05_author_group_name_04'); ?></span>
                                                <?php endif; ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="section__author--item-desc inner">
                                <?php if (get_field('content_05_description')): ?>
                                    <?php the_field('content_05_description'); ?>
                                <?php endif; ?>
                            </div>
                            <?php if (get_field('content_05_image')): ?>
                                <div class="section__author--item-thumb inner">
                                    <img src="<?php the_field('content_05_image'); ?>" alt="">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="section__bottom inner">
                    <div class="section__bottom--info">
                        <?php if (get_field('customer_logo')): ?>
                            <div class="section__bottom--info-logo">
                                <img src="<?php the_field('customer_logo'); ?>" alt="">
                            </div>
                        <?php endif; ?>
                        <?php if (get_field('customer_description')): ?>
                            <p class="section__bottom--info-txt"><?php the_field('customer_description'); ?><br>
                                <?php if (get_field('customer_url')): ?>
                                    ホームページ：<a href="<?php the_field('customer_url'); ?>" target="_blank"><?php the_field('customer_url'); ?></a></p>
                        <?php endif; ?>
                    <?php endif; ?>

                    </div>
                    <div class="primary-btn"><a href="/case/">導入事例　TOPへもどる</a></div>
                </div>




                <?php
                $solution_group = get_field('related_solution_list');

                if (!empty($solution_group)): ?>
                <div class="solution-related-list-outer">
                <div class="inner">
                <h2 class="secondary__title">関連するソリューション</h2>
                    <ul class="solution-related-list">
                        <?php foreach ($solution_group as $item):
                            // リンクとタイトルが両方存在する場合のみ出力
                            if (!empty($item['link']) && !empty($item['title'])): ?>
                                <li class="item">
                                    <a href="<?php echo esc_url($item['link']); ?>" target="_blank">
                                        <span><?php echo esc_html($item['title']); ?></span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
                </div>
                <?php endif; ?>








            </div>
        </div>
        <?php
        get_footer();
