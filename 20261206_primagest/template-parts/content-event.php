<?php
    $tag_arr = [];
    $tags = wp_get_post_terms(get_the_ID(), 'event_tag');
    if ( $tags && ! is_wp_error( $tags ) ){
        foreach ( $tags as $tag ) {
            $tag_arr[] = '#' . $tag->name;
        }
    }

    $status_name = '';
    $status = get_the_terms( get_the_ID(), 'event_status' );
    if ( $status && ! is_wp_error( $status ) ) {
        $status_name = $status[0]->name;
    }
?>

<div class="event-content__item" data-tag="<?php echo implode(',', $tag_arr)?>">
    <div class="wrap">
        <div class="label <?php primagest_get_html_class_by_status_name($status_name); ?>">
            <?php echo $status_name; ?>
        </div>
        <div class="img">
            <a href="<?php echo get_permalink(); ?>">
                <?php the_post_thumbnail('full'); ?>
            </a>
        </div>

        <div class="info">
            <div class="info__cate">
                <span class="txt">
                    <?php
                    $categories = get_the_terms( get_the_ID() , 'event_category' );
                    if ( ! is_wp_error( $categories ) && $categories ) {
                        echo $categories[0]->name;
                    }
                    ?>
                </span>
            </div>
            <h4 class="info__ttl"><a href="<?php echo get_permalink() ?>"><?php the_title() ?></a></h4>
            <div class="info__txt">
                <?php if (get_field('event_date')) : ?>
                    <p class="date">
                        <span>開催日：</span>
                        <span>
                            <?php if (get_field('event_date')) the_field('event_date'); ?>
                            <?php
                                if (get_field('event_end_date')) :
                            ?>
                                ~
                            <?php
                                the_field('event_end_date');
                                endif;
                            ?>
                        </span>
                <?php endif; ?>
                <?php if (get_field('event_start_time')) : ?>
                    <p class="time">
                        <span>時間：</span>
                        <span>
                            <?php if (get_field('event_start_time')) the_field('event_start_time'); ?>
                            ~
                            <?php if (get_field('event_end_time')) the_field('event_end_time'); ?>
                        </span>
                    </p>
                <?php endif; ?>
                <?php if (get_field('event_location')) : ?>
                    <p class="location">
                        <span>場所：</span>
                        <span><?php if (get_field('event_location')) the_field('event_location'); ?></span>
                    </p>
                <?php endif; ?>
                <?php if (get_field('event_register_date')) : ?>
                    <p class="date-time">
                        <span>申込締め切り：</span>
                        <span><?php the_field('event_register_date'); ?></span>
                    </p>
                <?php endif; ?>

            </div>
            <div class="info__btn">
                <a href="<?php echo get_permalink() ?>" class="btn">詳しくみる</a>

                <?php if (get_field('event_register_link')) :?>
                    <?php if (($status_name == '終了' || $status_name == '開催間近')) : ?>
                        <a href="<?php the_field('event_register_link'); ?>" class="btn disabled">終了</a>
                    <?php else: ?>
                        <a href="<?php the_field('event_register_link'); ?>" class="btn">申し込む</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
