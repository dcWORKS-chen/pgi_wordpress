<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package primagest
 */

get_header();
?>
<body class="news-detail">
<?php include('inc/ggl-tag-body.php'); ?>
<div class="container">
    <?php
        require get_template_directory() . '/inc/custom-header.php';
    ?>

<?php if (!is_user_logged_in() && !is_robots()) {
    setPostViews(get_the_ID());
    }?>

    <div class="main">
        <!-- .heading -->
        <div class="heading">
            <div class="inner3">
                <h2 class="heading__title">
                    <span class="heading__title--en">COLUMN</span>
                    <span class="heading__title--jp">DXコラム</span>
                </h2>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="<?php echo home_url('/'); ?>">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><a href="<?php echo home_url('/column/'); ?>">DXコラム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><?php echo strip_tags(the_title('', '', false)); ?></span>
        </div>
        <!-- .content -->
        <div id="column">
            <div id="page_column" class="section">
                <div class="page_column__inner column_mokuji">
                    <div class="page_column__inner--ttl">
                        <div class="page_column__inner--ttl--flex">
                            <span class="page_column__inner--ttl--flex--day"><?php the_date('Y.m.d'); ?></span>
                            <?php
                                $categories = get_the_terms( get_the_ID(), 'column-category' );
                                if ( $categories && ! is_wp_error( $categories ) ) {
                                    echo '<span class="page_column__inner--ttl--flex--cate">' . $categories[0]->name . '</span>';
                                }
                            ?>
                        </div>
                        <h1 class="page_column__inner--ttl--h1"><?php echo strip_tags(the_title('', '', false), '<br>'); ?></h1>
                        <?php
                        $tags = wp_get_object_terms($post->ID,'column-tag');
                    foreach($tags as $tag):?>
                    <?php if (has_term('','column-tag')): ?>
                            <?php $tag_name = $tag->name; ?>
                            <span class="page_column__inner--ttl--tag">#<?php echo $tag_name; ?></span>
                            <?php endif;?>
                    <?php endforeach; ?>
                    </div>
                    <div class="section__news-detail-desc">
                        <?php the_content(); ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                </div>

                <!-- 最新記事 -->
        
    <div id="column_saishin">
        <div class="column_saishin__title">
            <p class="column_saishin__title--p">最新記事</p>
            <span class="column_saishin__title--ruby">LATEST</span>
        </div>

                <?php
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

        $the_query = new WP_Query(
        array(
            'post_type' => 'column',
            'posts_per_page' => 4,
            'paged' => get_query_var('paged'),
            ));?>
            <?php if( $the_query->have_posts() ): ?>

                    <div class="column__main__inner">
                                <?php while( $the_query->have_posts() ) : $the_query->the_post();?>
                    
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
                        <?php wp_reset_postdata(); ?>
                    </div>
    </div>

            </div>
            <?php get_sidebar('column'); ?>
        </div>
    </div>

<?php
get_footer();
