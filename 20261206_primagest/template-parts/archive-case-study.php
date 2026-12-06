<?php
/**
 * The template for displaying archive pages for custom post type: Case study
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package primagest
 */

get_header();
?>

<body class="case">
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
                    <span class="heading__title--en">CASE</span>
                    <span class="heading__title--jp">導入事例</span>
                </h1>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="/">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span>導入事例</span>
        </div>
        <!-- .content -->
        <div class="section">
            <h2 class="case__ttl inner">プリマジェストのソリューションを導入いただいているお客様の声を掲載しています。</h2>
            <div class="section__tabs tabs">
                <div class="list-mega__overlay"></div>
                <ul class="tabs__btn inner">
                    <?php
                        $args = array(
                            'taxonomy' => 'case_study_category',
                            'hide_empty' => false,
                            'parent' => 0,
                            'orderby' => 'term_id',
                            'order'    => 'ASC',
                        );
                        $parent_categories = get_categories( $args );
                        if ( ! empty( $parent_categories ) ) :
                            foreach ( $parent_categories as $parent ) :
                    ?>
                        <li class="tabs__btn--item2">
                            <p><?php echo $parent->name ?><img src="/img/case/icon_arr_down.png" alt=""></p>
                            <div class="list-mega">
                                <div class="inner">
                                    <div class="list-mega__main">
                                        <?php
                                            $args = array(
                                                    'taxonomy' => 'case_study_category',
                                                    'parent' => $parent->term_id,
                                                    'hide_empty' => false,
                                                    'orderby' => 'term_id',
                                                    'order'    => 'ASC',
                                            );
                                            $children_categories = get_categories( $args );
                                            if ( ! empty( $children_categories ) ) :
                                                foreach ( $children_categories as $child ) :
                                        ?>
                                            <div class="list-mega__main__item">
                                                <a href="<?php echo get_category_link( $child->term_id ) ?>">
                                                        <?php if ( get_field('case_study_category_thumbnail', 'case_study_category' . '_' . $child->term_id) ): ?>
                                                            <div class="thumb"><img src="<?php the_field('case_study_category_thumbnail', 'case_study_category' . '_' . $child->term_id); ?>" alt=""></div>
                                                        <?php endif; ?>
                                                    <div class="desc"><?php echo $child->name; ?></div>
                                                </a>
                                            </div>
                                        <?php
                                            endforeach;
                                            endif;
                                        ?>
                                        <div class="list-mega__main__item">
                                            <a href="<?php echo get_post_type_archive_link('case-study') ?>">
                                                <div class="desc">事例一覧</div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php
                        endforeach;
                        endif;
                    ?>
                </ul>
                <div class="tabs__main section__case-list">
                    <div class="tabs__main--item inner">
                        <div class="section__case-list__ttl">
                            <?php
                                $current_category_slug = (get_query_var('case_study_category')) ? get_query_var('case_study_category') : '';
                                $current_category = get_term_by('slug', $current_category_slug, 'case_study_category');
                                if ( ! is_wp_error( $current_category ) && $current_category) {
                                    echo $current_category->name;
                                }

                                $hidden_parent_category_args = array(
                                    'taxonomy' => 'case_study_category',
                                    'parent' => 0,
                                    'name' => HIDDEN_CASE_STUDY_CATEGORIES_PARENT_NAME,
                                );
                                $hidden_parent_category_id = '';
                                $hidden_parent_category = get_terms( $hidden_parent_category_args );
                                if ( $hidden_parent_category && ! is_wp_error( $hidden_parent_category ) ) {
                                    $hidden_parent_category_id = $hidden_parent_category[0]->term_id;
                                }
                            ?>
                        </div>
                        <?php  if ( ! is_wp_error( $current_category ) && $current_category) : ?>
                            <div class="primary-btn section__case-list__back">
                                <a href="/case/">事例一覧へ戻る</a>
                            </div>
                        <?php endif; ?>
                        <div class="section__case-list__desc">
                            <?php
                                $args = array(
                                    'post_type' => 'case-study',
                                    'post_status' => 'publish',
                                    'posts_per_page' => -1,
                                    'orderby' => 'publish_date',
                                    'order' => 'DESC',
                                );
                                if ( ! is_wp_error( $current_category ) && $current_category ) {
                                    $args = array_merge( $args, array(
                                        'tax_query' => array(
                                            array (
                                                'taxonomy' => 'case_study_category',
                                                'field' => 'slug',
                                                'terms' => $current_category_slug,
                                            )
                                        ),
                                    ) );
                                }
                                $query = new WP_Query( $args );

                                if( $query->have_posts() ) : while($query->have_posts())  : $query->the_post() ;
                            ?>
                                    <a href="<?php the_permalink(); ?>" class="section__case-list__item <?php echo ($query->current_post < 3) ? 'show' : ''?>">
                                        <div class="section__case-list__item__thumb">
                                            <?php if ( get_field('top_page_image') ) :?>
                                                <img src="<?php the_field('top_page_image'); ?>" alt="">
                                            <?php endif; ?>
                                            <?php
                                            //Hide category name if parent is 課題
                                            $categories = get_the_terms( get_the_ID(), 'case_study_category' );
                                            if ( $categories && ! is_wp_error( $categories ) ) {
                                                foreach ( $categories as $category ) {
                                                    if ($category->parent != $hidden_parent_category_id) {
                                                        echo '<span>' . $category->name . '</span>';
                                                        break;
                                                    }
                                                }
                                            }
                                            ?>
                                        </div>
                                        <div class="section__case-list__item__desc">
                                            <?php if ( get_field('top_page_title') ) : ?>
                                                <p><?php the_field('top_page_title') ?></p>
                                            <?php endif; ?>
                                            <div class="logo">
                                                <?php if ( get_field('customer_logo') ): ?>
                                                    <div class="img"><img src="<?php the_field('customer_logo'); ?>" alt=""></div>
                                                <?php endif; ?>
                                                <?php if ( get_field('customer_name') ): ?>
                                                    <p><?php the_field('customer_name'); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </a>

                            <?php
                                    endwhile;
                                else :
                                    echo '<div class="not_found_text"><h2>導入事例がありません</h2></div>';
                                endif;

                            ?>
                            <?php wp_reset_postdata();?>
                        </div>
                        <?php if ($query->found_posts > 9 )  : ?>
                            <div class="primary-btn section__case-list__btn"><a class="showMore">もっと見る</a></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
get_footer();
