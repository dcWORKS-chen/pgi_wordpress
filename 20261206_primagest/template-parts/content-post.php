<?php
    $is_new_meta = get_metadata( 'post', get_the_ID(), 'is_new', true );
    $is_new_class = (!empty($is_new_meta) && $is_new_meta[0]) == 1 ? 'new' : '';
?>
<a class="news-list__item news__data <?php echo $is_new_class ?>" href="<?php the_permalink(); ?>">
    <span class="date"><?php echo get_the_date('Y.m.d'); ?></span>
        <?php
            $categories = get_the_terms( get_the_ID(), 'category' );
            if ( $categories && ! is_wp_error( $categories ) ) {
                echo '<span class="category category--style-' . $categories[0]->slug . '">' . $categories[0]->name . '</span>';
            }
        ?>
    <span class="desc">
        <span class="text">
            <?php echo primagest_trim_title(get_the_title());
                $pdf = get_attached_media( 'application/pdf', get_the_ID() );
                if ( $pdf ) {
                    echo '<img src="/img/case/icon_pdf.svg" alt="">';
                }
            ?>
        </span>
    </span>
</a>