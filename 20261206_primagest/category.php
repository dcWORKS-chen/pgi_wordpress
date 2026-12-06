<?php
/**
 * The template for displaying index post
 *
 * @package primagest
 */

$year = (get_query_var('year')) ? get_query_var('year') : '';
echo '<title>ニュース ' . $year . '｜プリマジェスト</title>
    <meta name="description" content="プリマジェストのニュース紹介ページです。トピックやプレスリリース情報を掲載しています。">
    <meta name="keywords" content="ニュース,トピック,プレスリリース,プリマジェスト,株式会社プリマジェスト,DX,BPR,digital,BPO,AI,自動化,ペーパレス,金融,業務改革,リモートワーク支援,DXソリューション,業務内用フロー,組織の構造見直し,業務再設計,業務システム">';

get_header();
$current_category = get_queried_object();
?>
<body class="news">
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
                    <span class="heading__title--en">NEWS</span>
                    <span class="heading__title--jp">ニュース</span>
                </h1>
            </div>
        </div>
        <!-- .breadcrumb -->
        <div class="breadcrumb">
            <span><a href="/">ホーム</a></span>
            <span class="breadcrumb__delimiter">/</span>
            <span>ニュース</span>
        </div>
        <!-- .content -->
        <div class="section">
            <div class="section__tabs tabs-news">

                <div class="section__tabs__year inner">
                    <select name="archive-dropdown" onchange="document.location.href=this.options[this.selectedIndex].value;">
                        <option value="<?php echo get_site_url() . '/news/'; ?>"><?php esc_attr( _e( 'All') ); ?></option>
                        <?php wp_get_archives( array( 'type' => 'yearly', 'format' => 'option', 'show_post_count' => 0 ) ); ?>
                    </select>
                </div>

                <div class="">
                    <ul class="tabs-news__btn inner">
                        <li class="tabs-news__btn--item" data-active="tab1"><a href="/news/">すべて</a></li>
                        <?php
                        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                        $args = array(
                            'taxonomy' => 'category',
                            'hide_empty' => false,
                            'orderby' => 'term_id',
                            'order' => 'ASC',
                        );
                        $news_categories =  get_terms( $args );
                        foreach ( $news_categories as $category ) {
                            $url = '/news/category/' . $category->slug;
                            $is_active = ($category->slug == $current_category->slug) ? 'active' : '';
                            if ( $year ) {
                                $url .= '/year/' . $year;
                            }
                                echo '<li class="tabs-news__btn--item ' . $is_active . '"><a href="' . $url . '">' . $category->name . '</a></li>';
                        }

                        ?>
                    </ul>
                    <div class="tabs__main">
                            <div id="<?php echo $current_category->slug ?>" class="tabs__main--item inner">
                                <div class="news-list">
                                    <?php
                                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                                    $args = array(
                                        'posts_per_page' => 10,
                                        'paged' => $paged,
                                        'orderby' => 'publish_date',
                                        'order' => 'DESC',
                                        'meta_query'  => array(
                                            array(
                                                'key' => 'is_list_news',
                                                'value' => 1,
                                                'compare' => '=',
                                            )
                                        ),
                                        'tax_query' => array(
                                            'tax_query' => array(
                                                'taxonomy' => 'category',
                                                'terms'    => $current_category->name,
                                                'field'    => 'name',
                                            ),
                                        ),
                                    );
                                    if ( $year ) {
                                        $args = array_merge( $args,
                                            array(
                                                'date_query' => array(
                                                    array(
                                                        'year'  => $year,
                                                    ),
                                                ),
                                            )
                                        );
                                    }

                                    $query = new WP_Query($args);

                                    if($query->have_posts()) :
                                        while($query->have_posts())  : $query->the_post();
                                            get_template_part('template-parts/content', 'post');
                                        endwhile; ?>
                                        <div class="pagination">
                                            <?php
                                            $total_pages = $query->max_num_pages;

                                            if ($total_pages > 1){

                                                $current_page = max(1, get_query_var('paged'));

                                                $big = 999999999;
                                                echo paginate_links(array(
                                                    'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                                                    'total' => $total_pages,
                                                    'prev_text'    => __('&lsaquo;'),
                                                    'next_text'    => __('&rsaquo;'),
                                                    'type'=>'list',
                                                ));
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php wp_reset_postdata();?>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php
get_footer();

