<?php
/**
 * The template for displaying all single event
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package primagest
 */

get_header();
?>
<body class="event-detail">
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
                    <span class="heading__title--en">EVENT</span>
                    <span class="heading__title--jp">イベント</span>
                </h2>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="/">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><a href="/event/">イベント</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><?php echo strip_tags(the_title('', '', false)); ?></span>
        </div>
        <!-- .content -->
        <div class="section">
            <div class="section__event-detail-ttl">
                <ul class="inner">
                    <?php
                    $status = get_the_terms( get_the_ID(), 'event_status' );
                    $status_name = '';
                    if ( $status && ! is_wp_error( $status ) ) {
                        $status_name = $status[0]->name;
                    }
                    ?>
                    <span class="category <?php primagest_get_html_class_by_status_name($status_name); ?>">
                        <?php echo $status_name;?>
                    </span>
                    <h1 class="secondary__title"><?php echo strip_tags(the_title('', '', false), '<br>'); ?></h1>
                    <ul class="hashtag">
                        <?php
                            $tags = wp_get_post_terms( get_the_ID(), 'event_tag' );
                            if ( $tags && ! is_wp_error($tags) ) {
                                foreach ( $tags as $tag ) {
                                    echo  '<li>#' . $tag->name . '</li>';
                                }
                            }
                        ?>

                </ul>
            </div>
            <div class="section__desc01 inner">
                <div class="section__desc01__cont">
                    <div class="thumb">
                        <?php the_post_thumbnail('full'); ?>
                    </div>
                    <div class="info">
                        <?php if (get_field('event_date')) : ?>
                            開催日：<?php the_field('event_date'); ?>
                            <?php
                            if (get_field('event_end_date')) :
                                ?>
                                ~
                                <?php
                                the_field('event_end_date');
                            endif;
                            ?>
                        <?php endif; ?><br>
                        <?php if (get_field('event_start_time')) : ?>
                            時間：<?php the_field('event_start_time'); ?> ~ <?php the_field('event_end_time'); ?>
                        <?php endif; ?><br>
                        <?php if (get_field('event_location')) : ?>
                            場所：<?php the_field('event_location'); ?>
                        <?php endif; ?><br>
                        <?php if (get_field('event_fee')) : ?>
                            参加費：<?php echo '¥' . number_format(get_field('event_fee')); ?>
                        <?php else: ?>
                            参加費：無料
                        <?php endif; ?><br>
                        <?php if (get_field('event_organizer')) : ?>
                            主催：<?php the_field('event_organizer'); ?>
                        <?php endif; ?><br>
                        <?php if (get_field('event_sponsor')) : ?>
                            スポンサー：<?php the_field('event_sponsor'); ?>
                        <?php endif; ?><br>
                        <?php if (get_field('event_register_date')) : ?>
                            申し込み締め切り：<?php the_field('event_register_date'); ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($status_name == '終了' || $status_name == '開催間近') : ?>
                    <div class="primary-btn primary-btn--blue disabled">
                        <?php if (get_field('event_register_link')) : ?>
                            <a href="<?php the_field('event_register_link'); ?>" target="_blank">終了</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="primary-btn primary-btn--blue">
                        <?php if (get_field('event_register_link')) : ?>
                            <a href="<?php the_field('event_register_link'); ?>" target="_blank" class="event-register-link">申し込む</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
            <div class="section__btn-fixed">
                <?php if ($status_name == '終了' || $status_name == '開催間近') : ?>
                    <div class="primary-btn primary-btn--blue disabled">
                        <?php if (get_field('event_register_link')) : ?>
                            <a href="<?php the_field('event_register_link'); ?>" target="_blank">終了</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="primary-btn primary-btn--blue">
                        <?php if (get_field('event_register_link')) : ?>
                            <a href="<?php the_field('event_register_link'); ?>" target="_blank" class="event-register-link">申し込む</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="section__desc02" data-display="show">
                <div class="inner2">
                    <div class="section__desc02__item target1">
                        <h2 class="secondary__title">セミナー概要</h2>
                        <?php
                            if (get_field('event_content')) {
                                the_field('event_content');
                            }
                        ?>
                    </div>

                    <div class="section__desc02__item target2">
                        <h2 class="secondary__title">講師紹介</h2>
                        <div class="list-author">
                            <?php if (get_field('speaker_01_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_01_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_01_group_company_name')) the_field('speaker_01_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_01_group_position')) the_field('speaker_01_group_position');?></p>
                                        <?php if ( get_field('speaker_01_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_01_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_01_group_name')) the_field('speaker_01_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_02_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_02_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_02_group_company_name')) the_field('speaker_02_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_02_group_position')) the_field('speaker_02_group_position');?></p>
                                        <?php if ( get_field('speaker_02_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_02_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_02_group_name')) the_field('speaker_02_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_03_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_03_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_03_group_company_name')) the_field('speaker_03_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_03_group_position')) the_field('speaker_03_group_position');?></p>
                                        <?php if ( get_field('speaker_03_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_03_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_03_group_name')) the_field('speaker_03_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_04_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_04_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_04_group_company_name')) the_field('speaker_04_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_04_group_position')) the_field('speaker_04_group_position');?></p>
                                        <?php if ( get_field('speaker_04_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_04_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_04_group_name')) the_field('speaker_04_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_05_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_05_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_05_group_company_name')) the_field('speaker_05_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_05_group_position')) the_field('speaker_05_group_position');?></p>
                                        <?php if ( get_field('speaker_05_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_05_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_05_group_name')) the_field('speaker_05_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_06_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_06_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_06_group_company_name')) the_field('speaker_06_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_06_group_position')) the_field('speaker_06_group_position');?></p>
                                        <?php if ( get_field('speaker_06_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_06_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_06_group_name')) the_field('speaker_06_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_07_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_07_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_07_group_company_name')) the_field('speaker_07_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_07_group_position')) the_field('speaker_07_group_position');?></p>
                                        <?php if ( get_field('speaker_07_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_07_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_07_group_name')) the_field('speaker_07_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_08_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_08_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_08_group_company_name')) the_field('speaker_08_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_08_group_position')) the_field('speaker_08_group_position');?></p>
                                        <?php if ( get_field('speaker_08_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_08_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_08_group_name')) the_field('speaker_08_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (get_field('speaker_09_group_company_name')) : ?>
                                <div class="list-author__item <?php echo get_field('speaker_09_group_image') ? '' : 'no-image'?>">
                                    <div class="list-author__item-content">
                                        <p class="company-name"><?php if (get_field('speaker_09_group_company_name')) the_field('speaker_09_group_company_name');?></p>
                                        <p class="position"><?php if (get_field('speaker_09_group_position')) the_field('speaker_09_group_position');?></p>
                                        <?php if ( get_field('speaker_09_group_image') ) : ?>
                                            <div class="thumb">
                                                <img src="<?php the_field('speaker_09_group_image'); ?>" alt="">
                                            </div>
                                        <?php endif; ?>
                                        <p class="name">
                                            <?php if (get_field('speaker_09_group_name')) the_field('speaker_09_group_name');?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>


                        </div>
                    </div>
                </div>
            </div>

            <div class="section__desc03">
                <div class="inner">
                    <?php if ($status_name == '終了' || $status_name == '開催間近') : ?>
                        <div class="primary-btn primary-btn--blue disabled">
                            <?php if (get_field('event_register_link')) : ?>
                                <a href="<?php the_field('event_register_link'); ?>" target="_blank">終了</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="primary-btn primary-btn--blue">
                            <?php if (get_field('event_register_link')) : ?>
                                <a href="<?php the_field('event_register_link'); ?>" target="_blank" class="event-register-link">申し込む</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( get_field('related_events') ) :?>
                        <h2 class="secondary__title">関連するセミナー、フォーラム、イベントはこちら</h2>
                        <div class="list-events">
                        <?php
                            $event_objects = get_field('related_events');
                            foreach ($event_objects as $event) :
                        ?>
                            <div class="list-events__item">
                                <div class="wrap">
                                    <?php
                                    $related_event_status = get_the_terms( $event->ID, 'event_status' );
                                    if ( $related_event_status && ! is_wp_error( $status ) ) :
                                        ?>
                                        <div class="label <?php primagest_get_html_class_by_status_name($related_event_status[0]->name) ?>">
                                            <?php echo $related_event_status[0]->name; ?>
                                        </div>

                                    <?php endif; ?>

                                    <div class="img">
                                        <a href="<?php echo get_post_permalink($event->ID); ?>">
                                            <?php echo get_the_post_thumbnail($event->ID, 'full'); ?>
                                        </a>
                                    </div>
                                    <div class="info">
                                        <div class="info__cate">
                                            <span class="txt">
                                                <?php
                                                $related_event_categories = get_the_terms( $event->ID, 'event_category' );
                                                if ( $related_event_categories && ! is_wp_error( $related_event_categories ) ) {
                                                    echo $related_event_categories[0]->name;
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <h4 class="info__ttl"><?php echo $event->post_title ?></h4>
                                        <div class="info__txt">
                                            <?php if (get_field('event_date', $event->ID)) : ?>
                                                <p class="date">
                                                    <span>開催日：</span>
                                                    <span><?php if (get_field('event_date', $event->ID)) the_field('event_date', $event->ID); ?></span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (get_field('event_start_time', $event->ID)) : ?>
                                                <p class="time">
                                                    <span>時間：</span>
                                                    <span>
                                                        <?php if (get_field('event_start_time', $event->ID)) the_field('event_start_time', $event->ID); ?>
                                                        ~
                                                        <?php if (get_field('event_end_time', $event->ID)) the_field('event_end_time', $event->ID); ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (get_field('event_location', $event->ID)) : ?>
                                                <p class="location">
                                                    <span>場所：</span>
                                                    <span><?php the_field('event_location', $event->ID); ?></span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (get_field('event_register_date', $event->ID)) : ?>
                                                <p class="date-time">
                                                    <span>申込締め切り：</span>
                                                    <span><?php if (get_field('event_register_date', $event->ID)) the_field('event_register_date', $event->ID); ?></span>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="info__btn">
                                            <a href="<?php echo get_the_permalink($event->ID) ?>" class="btn">詳しくみる</a>
                                            <?php if ($related_event_status[0]->name == '終了' || $related_event_status[0]->name == '開催間近') : ?>
                                                <a href="<?php if (get_field('event_register_link', $event->ID)) the_field('event_register_link', $event->ID); ?><" class="btn disabled">終了</a>
                                            <?php else: ?>
                                                <a href="<?php if (get_field('event_register_link', $event->ID)) the_field('event_register_link', $event->ID); ?><" class="btn" class="event-register-link">申し込む</a>
                                            <?php endif; ?>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>
            </div>

            <div class="back primary-btn primary-btn--iconleft">
                <a href="/event/">一覧にもどる</a>
            </div>

        </div>
    </div>

<?php
get_footer();
