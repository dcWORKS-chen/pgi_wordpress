<?php
    $tag_arr = [];
    $tags = wp_get_post_terms(get_the_ID(), 'column_tag');
    if ( $tags && ! is_wp_error( $tags ) ){
        foreach ( $tags as $tag ) {
            $tag_arr[] = '#' . $tag->name;
        }
    }

    $status_name = '';
    $status = get_the_terms( get_the_ID(), 'column_status' );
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
                    $categories = get_the_terms( get_the_ID() , 'column_category' );
                    if ( ! is_wp_error( $categories ) && $categories ) {
                        echo $categories[0]->name;
                    }
                    ?>
                </span>
            </div>
            <h4 class="info__ttl"><a href="<?php echo get_permalink() ?>"><?php the_title() ?></a></h4>

        </div>
    </div>
</div>
