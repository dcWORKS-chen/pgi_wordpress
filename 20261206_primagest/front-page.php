<?php
/**
 * The template for displaying archive post
 *
 * @package primagest
 */

get_header();
?>
<body class="top">
<?php include('inc/ggl-tag-body.php'); ?>
<div class="container">
    <?php
        require get_template_directory() . '/inc/custom-header.php';
    ?>
    <div class="main">
        <!-- .kv -->
        <div class="kv">
            <canvas id="canvas"></canvas>
            <div class="kv__inner">
                <div class="kv__info">
                    <h1 class="kv__title">
              <span class="kv__title--jp">デジタルの新しい関係を<br>
                デザインする</span>
                        <span class="kv__title--en">Delightful Transformation</span>
                    </h1>
                    <div class="kv__btn primary-btn primary-btn--blue"><a href="/aboutus">ABOUT US</a></div>
                </div>
            </div>
            <div class="scroll">
                <span class="scroll__text"><img src="/img/top/scroll.png" alt="SCROLL"></span>
                <span class="scroll__dot"></span>
            </div>
        </div>
        <!-- .content -->
        <div class="section">
            <div class="section__service">
                <div class="inner">
                    <h2 class="primary__title">
                        <span class="primary__title--en">Our services</span>
                        <span class="primary__title--jp">私たちプリマジェストは<br class="only-sp">DXソリューションを通じて<br>
                    お客様のBPRを実現するカンパニーです。</span>
                    </h2>
                    <div class="section__service--list only-pc">
                        <div class="section__service--list-item">
                            <a href="/service/dx-bpr/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img1.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">DX×BPR</h4>
                                <p class="section__service--list-item-txt">新たなデジタル技術の活用で<br>
                                    ビジネスモデルに変革を</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/digital-bpo/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img2.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">Digital×BPO×IDP</h4>
                                <p class="section__service--list-item-txt">テクノロジーによって<br>
                                    業務フローそのものを見直す</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/ai-auto/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img3.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">AI×自動化</h4>
                                <p class="section__service--list-item-txt">広範囲・高レベルでの<br>
                                    オートメーションサービス</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/document-management/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img4.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">ペーパレス×文書管理</h4>
                                <p class="section__service--list-item-txt">圧倒的実績を誇る<br>
                                    スキャニング・ファイリングシステムで<br>
                                    過去文書・起票の管理を</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/finance-reform/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img5.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">金融×業務改革</h4>
                                <p class="section__service--list-item-txt">銀行・保険会社の<br>
                                    バックオフィスに抜本的な変革を</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/remote-work/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img6.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">リモートワーク支援</h4>
                                <p class="section__service--list-item-txt">ワークフロー視点で<br>
                                    働き方改革をサポート</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>
                    </div>

                    <div class="section__service--list service-slider only-sp">
                        <div class="section__service--list-item">
                            <a href="/service/dx-bpr/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img1.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">DX×BPR</h4>
                                <p class="section__service--list-item-txt">新たなデジタル技術の活用で<br>
                                    ビジネスモデルに変革を</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/digital-bpo/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img2.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">Digital×BPO×IDP</h4>
                                <p class="section__service--list-item-txt">テクノロジーによって<br>
                                    業務フローそのものを見直す</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/ai-auto/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img3.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">AI×自動化</h4>
                                <p class="section__service--list-item-txt">広範囲・高レベルでの<br>
                                    オートメーションサービス</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/document-management/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img4.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">ペーパレス×文書管理</h4>
                                <p class="section__service--list-item-txt">圧倒的実績を誇る<br>
                                    スキャニング・ファイリングシステムで<br>
                                    過去文書・起票の管理を</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/finance-reform/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img5.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">金融×業務改革</h4>
                                <p class="section__service--list-item-txt">銀行・保険会社の<br>
                                    バックオフィスに抜本的な変革を</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>

                        <div class="section__service--list-item">
                            <a href="/service/remote-work/">
                                <div class="section__service--list-item-img"><img src="/img/top/service_img6.jpg" alt=""></div>
                                <h4 class="section__service--list-item-title">リモートワーク支援</h4>
                                <p class="section__service--list-item-txt">ワークフロー視点で<br>
                                    働き方改革をサポート</p>
                                <p class="section__service--list-item-btn">VIEW MORE</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section__case casebox">
                <div class="inner">
                    <h2 class="primary__title style2">
                        <span class="primary__title--jp">最新導入事例</span>
                        <span class="primary__title--en">CASE</span>
                    </h2>
                    <?php
                        $args = array(
                            'post_type' => 'case-study',
                            'post_status' => 'publish',
                            'posts_per_page' => 2,
                            'orderby' => 'publish_date',
                            'order' => 'DESC',
                            'meta_query' => array(
                                array(
                                    'key'     => 'is_top_picked_up',
                                    'value'   => 1,
                                    'compare' => 'LIKE',
                                ),
                            ),

                        );
                        $q = new WP_Query( $args );
                        if ( $q->have_posts() ) :
                            while ( $q->have_posts() ) : $q->the_post();
                    ?>
                        <div class="casebox__item">
                            <a href="<?php the_permalink(); ?>">
                                <div class="casebox__item--left">
                                    <ul class="casebox__item--brand">
                                        <?php if ( get_field('customer_logo') ): ?>
                                            <li class="logo"><img src="<?php the_field('customer_logo') ?>" alt=""></li>
                                        <?php endif; ?>
                                        <?php if ( get_field('customer_name') ): ?>
                                            <li><?php the_field('customer_name'); ?> </li>
                                        <?php endif; ?>
                                    </ul>
                                    <dl>
                                        <dt>
                                            <?php
                                                if ( get_field('top_page_title') ) {
                                                    the_field('top_page_title');
                                                }
                                                else {
                                                    the_title();
                                                }
                                            ?>
                                        </dt>

                                        <dd class="casebox__item--img only-sp">
                                            <?php
                                                if ( get_field('top_page_image') ) {
                                                    echo '<img src="' . get_field('top_page_image') . '" alt="">';
                                                }
                                            ?>

                                        </dd>
                                        <dd class="section__case--item-txt">
                                            <?php
                                                if ( get_field('top_page_description') ) {
                                                    the_field('top_page_description');
                                                }
                                            ?>
                                        </dd>
                                    </dl>
                                    <div class="casebox__item--btn">VIEW MORE</div>
                                </div>
                            <div class="casebox__item--img only-pc">
                                <?php
                                    if ( get_field('top_page_image') ) {
                                        echo '<img src="' . get_field('top_page_image') . '" alt="">';
                                    }
                                    else {
                                        the_post_thumbnail('full');
                                    }
                                ?>
                            </div>
                            </a>
                        </div>

                    <?php
                        endwhile;
                        endif;
                        wp_reset_postdata();
                    ?>
                    <div class="viewmore-btn medium"><a href="/case/">VIEW MORE</a></div>
                </div>
            </div>

            <div class="section__solutions">
                <div class="inner">
                    <h2 class="primary__title style2">
                        <span class="primary__title--en">SOLUTIONS</span>
                        <span class="primary__title--jp">ソリューションを探す</span>
                    </h2>
                    <p class="section__solutions--txttop">業務効率化から全社的なデータ活用まで、<br>
                        お客様のニーズに応じて最適なソリューションを提供します。</p>
                    <ul class="section__solutions--list">
                        <li>
                            <a href="/solution/" class="solution-link" data-active="tab1">
                                <span class="section__solutions--list-en">Industry</span>
                                <span class="section__solutions--list-jp">業界から探す</span>
                            </a>
                        </li>
                        <li>
                            <a href="/solution/" class="solution-link" data-active="tab2">
                                <span class="section__solutions--list-en">Task</span>
                                <span class="section__solutions--list-jp">課題から探す</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="section__event">
                <div class="inner">
                    <h2 class="primary__title style2">
                        <span class="primary__title--en">EVENT</span>
                        <span class="primary__title--jp">イベント</span>
                    </h2>
                    <div class="section__event--content">
                        <div class="section__event--slider">
                            <!-- slider item -->
                            <?php
                                $args = array(
                                    'post_type' => 'event',
                                    'post_status' => 'publish',
                                    'posts_per_page' => 6,
                                    'orderby' => 'publish_date',
                                    'order' => 'DESC',
                                    'meta_query' => array(
                                        array(
                                            'key'     => 'is_top_picked_up',
                                            'value'   => 1,
                                            'compare' => 'LIKE',
                                        ),
                                    ),

                                );
                                $query = new WP_Query( $args );
                                if ( $query->have_posts() ) :
                                    while ( $query->have_posts() ) : $query->the_post();
                            ?>
                                <div class="section__event--slider-item">
                                    <div class="img">
                                        <a href="<?php echo get_permalink() ?>">
                                            <?php the_post_thumbnail('full'); ?>
                                        </a>
                                    </div>
                                    <?php
                                        $event_url = get_the_permalink();
                                        $status = get_the_terms( get_the_ID(), 'event_status' );
                                        if ( $status && ! is_wp_error( $status ) ) :
                                    ?>
                                        <p class="label <?php primagest_get_html_class_by_status_name($status[0]->name); ?>"><?php echo $status[0]->name; ?></p>
                                    <?php endif; ?>
                                    <p class="meta__date">
                                        <?php
                                        if (get_field('event_date')) {
                                            the_field('event_date');
                                        }
                                        if (get_field('event_end_date')) {
                                            echo '~';
                                            the_field('event_end_date');
                                        }
                                        ?>
                                    </p>
                                    <h3 class="title">
                                        <a class="ellipsis_text" href="<?php echo $event_url; ?>"><?php the_title() ?></a>
                                    </h3>
                                    <div class="info_txt">
                                        <p class="location">
                                            <span>場所：</span>
                                            <?php if (get_field('event_location')) : ?>
                                                <span><?php the_field('event_location'); ?></span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="deadline">
                                            <span>締切：</span>
                                            <?php if (get_field('event_register_date')) : ?>
                                                <span><?php the_field('event_register_date'); ?></span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            <?php
                                endwhile;
                                endif;
                                wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                    <div class="section__event--btn primary-btn"><a href="/event/">イベントを探す</a></div>
                </div>
            </div>


            <div class="column__block">
                <div class="inner">
                    <h2 class="primary__title style2">
                        <span class="primary__title--en">COLUMN</span>
                        <span class="primary__title--jp">DXコラム</span>
                    </h2>

                    <div class="viewmore-btn medium"><a href="<?php echo home_url('/column/'); ?>">VIEW MORE</a></div>

                    <?php
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

        $the_query = new WP_Query(
        array(
            'post_type' => 'column',
            'posts_per_page' => 4,
            'paged' => get_query_var('paged'),
            ));?>
                <div class="column__inner">
            <?php if( $the_query->have_posts() ): ?>
            <?php while( $the_query->have_posts() ) : $the_query->the_post();?>

                    <a  href="<?php the_permalink(); ?>" class="column__inner--box">
                    <div class="column__inner--box--img">
                        <?php if(has_post_thumbnail()):?>
                            <?php the_post_thumbnail('medium');?>
                        <?php else:?>
                            <img src="<?php echo catch_that_image('medium'); ?>" alt="">
                        <?php endif;?>
                    </div>
                    <div class="column__inner--box--text">
                        <div class="column__inner--box--text--daycate">
                            <div class="column__inner--box--text--daycate--cate">
                            <?php  $terms = wp_get_object_terms($post->ID,'column-category');
                                                foreach($terms as $term):?>
                                                <?php if (has_term('','column-category')): ?>
                                <?php $term_name = $term->name; ?>
                                <span><?php echo $term_name; ?></span>
                                <?php endif;?>
                                                <?php endforeach; ?>
                            </div>
                            <div class="column__inner--box--text--daycate--day"><?php the_time('Y.m.d'); ?></div>
                        </div>
                        <h3 class="column__inner--box--text--h3">
                        <?php
                        if(mb_strlen($post->post_title, 'UTF-8')>35){
                            $title= mb_substr($post->post_title, 0, 35, 'UTF-8');
                            echo $title.'…';
                        }else{
                            echo $post->post_title;
                        }
                        ?>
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


            <div class="section__news">
                <div class="inner">
                    <h2 class="primary__title style2">
                        <span class="primary__title--en">NEWS</span>
                        <span class="primary__title--jp">ニュース</span>
                    </h2>
                    <div class="inner section__news--content tabs">
                        <ul class="tabs__btn">
                            <li class="tabs__btn--item"><a href="#tab1">すべて</a></li>
                            <?php
                                $args = array(
                                        'taxonomy' => 'category',
                                        'hide_empty' => false,
                                        'orderby' => 'term_id',
                                        'order' => 'ASC',
                                );
                                $newsCategories =  get_terms( $args );
                                foreach ( $newsCategories as $category ) {
                                    echo '<li class="tabs__btn--item"><a href="#tab-' . $category->slug . '">' . $category->name . '</a></li>';
                                }

                            ?>
                        </ul>
                        <div class="tabs__main">
                            <!-- tabs main item -->
                            <div id="tab1" class="tabs__main--item">
                                <?php
                                    $args = array(
                                        'posts_per_page' => 5,
                                        'orderby' => 'publish_date',
                                        'order' => 'DESC',
                                        'meta_query'  => array(
                                            array(
                                                'key' => 'is_list_news',
                                                'value' => 1,
                                                'compare' => '=',
                                            )
                                        ),
                                    );

                                    $q = new WP_Query( $args );
                                    while ( $q->have_posts() ) {
                                        $q->the_post();
                                        get_template_part('template-parts/content', 'post');
                                    }
                                wp_reset_query();

                                ?>

                            </div>
                            <?php foreach ( $newsCategories as $category ) : ?>
                            <!-- tabs main item -->
                                <div id="<?php echo 'tab-' . $category->slug ?>" class="tabs__main--item">
                                    <div class="news-list">
                                        <?php
                                            $args = array(
                                                    'posts_per_page' => 5,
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
                                                                'terms'    => $category->name,
                                                                'field'    => 'name',
                                                            ),
                                                    ),
                                            );
                                            $q = new WP_Query( $args );
                                            while ( $q->have_posts() ) : $q->the_post();
                                                get_template_part('template-parts/content', 'post');
                                            endWhile;
                                            wp_reset_query();
                                        ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="viewmore-btn medium"><a href="/news/">VIEW MORE</a></div>
                    </div>
                </div>
            </div>

        </div>

<?php
get_footer();

