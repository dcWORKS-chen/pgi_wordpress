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

    <div class="main">
        <!-- .heading -->
        <div class="heading">
            <div class="inner3">
                <h2 class="heading__title">
                    <span class="heading__title--en">NEWS</span>
                    <span class="heading__title--jp">ニュース</span>
                </h2>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="/">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><a href="/news/">ニュース</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span><?php echo strip_tags(the_title('', '', false)); ?></span>
        </div>
        <!-- .content -->
        <div class="section">
            <div class="inner">
                <div class="section__news-detail-ttl">
                    <span><?php the_date('Y.m.d'); ?></span>
                    <?php
                        $categories = get_the_terms( get_the_ID(), 'category' );
                        if ( $categories && ! is_wp_error( $categories ) ) {
                            echo '<span class="category category--style-' . $categories[0]->slug . '">' . $categories[0]->name . '</span>';
                        }
                    ?>
                    <h1 class="secondary__title"><?php echo strip_tags(the_title('', '', false), '<br>'); ?></h1>
                </div>
                <div class="section__news-detail-desc">
                    <?php the_content(); ?>
                </div>
            </div>
            <div class="primary-btn primary-btn--iconleft"><a href="/news/">ニュース一覧へ戻る</a></div>

        </div>
    </div>

<?php
get_footer();
