<?php
/**
 * The template for displaying archive pages for custom post type: Case study
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package primagest
 */

get_header();

$tag_list_html = '';
$tag_args = array(
    'taxonomy' => 'event_tag',
    'hide_empty' => false,
    'orderby' => 'term_id',
    'order'    => 'DESC',
    'meta_query' => array(
        array(
            'key'     => 'is_displayed',
            'value'   => 1,
            'compare' => 'LIKE',
        ),
    ),
);
$tags = get_tags($tag_args);
if ( $tags && ! is_wp_error($tags) ) {
    foreach ( $tags as $key => $value ) {
        if ( $key > 3 ) {
            break;
        }
        $tag_list_html .= '<li class="hastag__list--item" data-filter="#' . $value->name . '">#' . $value->name . '</li>';
    }
}
?>

<body class="event">
<?php include('inc/ggl-tag-body.php'); ?>
<div class="container">
    <?php
        require get_template_directory() . '/inc/custom-header.php';
    ?>
    <div class="main">
        <!-- .heading -->
        <div class="heading">
            <div class="inner3">
                <h1 class="heading__title">
                    <span class="heading__title--en">EVENT</span>
                    <span class="heading__title--jp">イベント</span>
                </h1>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="/">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span>イベント</span>
        </div>
        <!-- .content -->
        <div class="section">
            <div class="section__tabs">
                <div class="hastag">
                    <span class="hastag__txt">テーマでソートする</span>
                    <ul class="hastag__list">
<!--                        <li class="is-active hastag__list--item" data-filter="all">ALL</li>-->
                        <?php echo $tag_list_html; ?>
                    </ul>
                </div>
                <div class="tabs">
                    <ul class="tabs__btn inner">
                        <li class="tabs__btn--item"><a class="event-link" href="#tab1" data-active="tab1">すべて見る</a></li>
                        <?php
                            $category_args = array(
                                'taxonomy' => 'event_category',
                                'hide_empty' => false,
                                'orderby' => 'term_id',
                                'order'    => 'ASC',
                            );
                            $categories = get_categories( $category_args );
                            if ( ! empty( $categories ) ) {
                                foreach ( $categories as $category ) {
                                    echo '<li class="tabs__btn--item"><a class="event-link" href="#tab-' . $category->slug . '" data-active="tab-' . $category->slug . '">' . $category->name . '</a></li>';
                                }
                            }
                        ?>
                    </ul>
                    <div class="tabs__main">
                        <div id="tab1" class="tabs__main--item inner">
                            <div class="heading-event no-hashtag">
                                <h2 class="heading-event__ttl">プリマジェスト主催のすべてのイベント</h2>
                                <div class="heading-event__txt">プリマジェスト主催で行う、ウェビナーやイベントの一覧です。<br>社内外の講師を招いて様々なテーマで開催していますので、ご興味をお持ちでしたらぜひご参加ください。</div>
                            </div>
                            <div class="event-content">
                                <?php
                                    $args = array(
                                        'post_type' => 'event',
                                        'post_status' => 'publish',
                                        'posts_per_page' => -1,
                                        'orderby' => 'publish_date',
                                        'order' => 'DESC',
                                    );
                                    $query = new WP_Query( $args );

                                    if( $query->have_posts() ){
                                        while($query->have_posts())  : $query->the_post();
                                            get_template_part( 'template-parts/content', 'event');
                                        endwhile;
                                    }
                                    wp_reset_postdata()
                                ?>
                                <div class="event-content__item-hidden"></div>
                            </div>
                        </div>
                        <?php
                        if ( ! empty( $categories ) ) :
                            foreach ( $categories as $category ) :
                        ?>
                            <div id="<?php echo 'tab-'. $category->slug ?>" class="tabs__main--item inner">
                                <div class="heading-event no-hashtag">
                                    <h2 class="heading-event__ttl">

                                        <?php
                                            if ( get_field('category_title', 'event_category_' . $category->term_id ) ) {
                                                the_field('category_title', 'event_category_' . $category->term_id);
                                            }

                                        ?>
                                    </h2>
                                    <div class="heading-event__txt">
                                        <?php
                                            if ( get_field('category_subtitle', 'event_category_' . $category->term_id ) ) {
                                                the_field('category_subtitle', 'event_category_' . $category->term_id);
                                            }
                                        ?>
                                    </div>
                                </div>

                                <div class="event-content">
                                    <?php
                                    $args = array(
                                        'post_type' => 'event',
                                        'post_status' => 'publish',
                                        'posts_per_page' => -1,
                                        'orderby' => 'publish_date',
                                        'order' => 'DESC',
                                        'tax_query' => array(
                                            array (
                                                'taxonomy' => 'event_category',
                                                'field' => 'slug',
                                                'terms' => $category->slug,
                                            )
                                        ),
                                    );
                                    $query = new WP_Query( $args );

                                    if( $query->have_posts() ){
                                        while($query->have_posts())  : $query->the_post();
                                            get_template_part( 'template-parts/content', 'event');
                                        endwhile;
                                    }
                                    wp_reset_postdata()
                                    ?>
                                    <div class="event-content__item-hidden"></div>
                                </div>
                            </div>
                        <?php
                            endforeach;
                            endif;
                        ?>
                    </div>

                </div>
            </div>

        </div>
    </div>

<?php
get_footer();
