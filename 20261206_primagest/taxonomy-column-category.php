<?php
/**
 * The template for displaying archive pages for custom post type: column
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
                    <span class="heading__title--en">COLUMN</span>
                    <span class="heading__title--jp">
                        <?php  $terms = wp_get_object_terms($post->ID,'column-category');
                    foreach($terms as $term):?>
                    <?php if (has_term('','column-category')): ?>
                            <?php $term_name = $term->name; ?>
                            <span><?php echo $term_name; ?></span>
                            <?php endif;?>
                    <?php endforeach; ?></span>
                </h1>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="<?php echo home_url('/'); ?>">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><a href="<?php echo home_url('/column/'); ?>">DXコラム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><?php  $terms = wp_get_object_terms($post->ID,'column-category');
                    foreach($terms as $term):?>
                    <?php if (has_term('','column-category')): ?>
                            <?php $term_name = $term->name; ?>
                            <span><?php echo $term_name; ?></span>
                            <?php endif;?>
                    <?php endforeach; ?></span>
        </div>

        <!-- .content -->
        <div id="column">
            <div id="column__main" class="section">

                <div class="column__main__inner">

                <?php
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
        $terms00 = wp_get_object_terms($post->ID,'column-category');
        foreach ( $terms00 as $term00 ):
        $query = new WP_Query(
        array(
            'post_type' => 'column',
            'posts_per_page' => 10,
            'tax_query' => array(
                array(
                'taxonomy' => 'column-category',
                'field' => 'slug',
                'terms' => $term00->slug,
                )
                ),
            'paged' => get_query_var('paged'),
            ));
            ?>
            <?php if( $query->have_posts() ): ?>
            <?php while( $query->have_posts() ) : $query->the_post();?>

                <a  href="<?php the_permalink(); ?>" class="column__main__inner--box">
                    <div class="column__main__inner--box--img">
                    <?php if(has_post_thumbnail()):?>
                        <?php the_post_thumbnail('medium');?>
                    <?php else:?>
                        <img src="<?php echo catch_that_image('medium'); ?>" alt="">
                <?php endif;?>
                    </div>
                    <div class="column__main__inner--box--text">
                        <div class="column__main__inner--box--text--cate">
                        <?php  $terms = wp_get_object_terms($post->ID,'column-category');
                    foreach($terms as $term):?>
                    <?php if (has_term('','column-category')): ?>
                            <?php $term_name = $term->name; ?>
                            <span><?php echo $term_name; ?></span>
                            <?php endif;?>
                    <?php endforeach; ?>
                        </div>
                        <div class="column__main__inner--box--text--day"><?php the_time('Y.m.d'); ?> </div>
                        <h2 class="column__main__inner--box--text--h2">
                        <?php
                        if(mb_strlen($post->post_title, 'UTF-8')>35){
                            $title= mb_substr($post->post_title, 0, 35, 'UTF-8');
                            echo $title.'…';
                        }else{
                            echo $post->post_title;
                        }
                        ?>
                        </h2>
                        <div class="column__main__inner--box--text--tag">
                        <?php
                        $tags = wp_get_object_terms($post->ID,'column-tag');
                    foreach($tags as $tag):?>
                    <?php if (has_term('','column-tag')): ?>
                            <?php $tag_name = $tag->name; ?>
                            <span>#<?php echo $tag_name; ?></span>
                            <?php endif;?>
                    <?php endforeach; ?>

                        </div>
                    </div>
                </a>

                <?php endwhile; ?>

                <?php else:?>
                    <p class="u-notcontent">コラムはありません。</p>
                <?php endif;?>

                </div>
                <?php if($query->have_posts()) :?>
                    <div class="pagination">
                        <?php
                            $total_pages = $query->max_num_pages;

                            if ($total_pages > 1){
                                
                                $current_page = max(1, get_query_var('paged'));
                                $big = 999999999;
                                    echo paginate_links(array(
                                        'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                                        'current' => max(1, get_query_var('paged')),
                                        'total' => $total_pages,
                                        'prev_text'    => __('&lsaquo;'),
                                        'next_text'    => __('&rsaquo;'),
                                        'type'=>'list',
                                    ));
                                    }
                                    ?>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; wp_reset_postdata();?>

                </div>
            <?php get_sidebar('column'); ?>
        </div>
        </div>
    </div>
<?php
get_footer();
