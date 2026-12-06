<aside id="column__sidebar">
	<?php dynamic_sidebar( 'sidebar-2' ); ?>

	<div class="column__sidebar__item">
		<div class="column__sidebar__item--header">
			<h3 class="column__sidebar__item--header--h3">カテゴリー</h3>
			<span class="column__sidebar__item--header--ruby">CATEGORY</span>
		</div>

			<?php
			$categorys = get_terms('column-category');
			foreach ( $categorys as $category ) {
				echo '<a href="'.get_term_link($category).'" class="column__sidebar__item--tag">'.$category->name.'</a>';
			}
			?>
	</div>


	<div class="column__sidebar__item">
		<div class="column__sidebar__item--header">
			<h3 class="column__sidebar__item--header--h3">ランキング</h3>
			<span class="column__sidebar__item--header--ruby">RANKING</span>
		</div>
		<?php
		$args = array(
		'post_type' => 'column',
		'meta_key' => 'post_views_count',
		'orderby' => 'meta_value_num',
		'posts_per_page' => 5,
		'order'=>'DESC',
    );
    $the_view_query = new WP_Query( $args );
    if ($the_view_query->have_posts()):
		$num = 1;
		while($the_view_query->have_posts()): $the_view_query->the_post();
		$num_01 = $num++;
		?>

		<a href="<?php echo get_permalink(); ?>" class="column__sidebar__item--box">
			<div class="column__sidebar__item--box--img">
				<span class="column__sidebar__item--box--img--number"><?php echo $num_01;?></span>
				<?php if(has_post_thumbnail()):?>
                            <?php the_post_thumbnail('medium');?>
                        <?php else:?>
                            <img src="<?php echo catch_that_image('medium'); ?>" alt="">
                        <?php endif;?>
			</div>
			<div class="column__sidebar__item--box--text">
				<span class="column__sidebar__item--box--text--day"><?php the_time('Y.m.d'); ?></span>
				<h4 class="column__sidebar__item--box--text--h4">
				<?php
                        if(mb_strlen($post->post_title, 'UTF-8')>35){
                            $title= mb_substr($post->post_title, 0, 35, 'UTF-8');
                            echo $title.'…';
                        }else{
                            echo $post->post_title;
                        }
                        ?>
				</h4>
			</div>
		</a>

		<?php endwhile; ?>
	<?php else:?>
		記事はありません
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>

	</div>


	<div class="column__sidebar__item">
		<div class="column__sidebar__item--header">
			<h3 class="column__sidebar__item--header--h3">おすすめ記事</h3>
			<span class="column__sidebar__item--header--ruby">RECOMMEND</span>
		</div>

		<?php
		$args = array(
		'post_type' => 'column',
		'meta_query' => array(
			array(
				'key'     => 'osusume',
				'value'   => 'おすすめに設定する',
				'compare' => '=',
			),
		),
		'posts_per_page' => 5,
		'order'=>'DESC',
    );
    $the_view_query = new WP_Query( $args );
    if ($the_view_query->have_posts()):
		while($the_view_query->have_posts()): $the_view_query->the_post();
		?>

		<a href="<?php echo get_permalink(); ?>" class="column__sidebar__item--box">
			<div class="column__sidebar__item--box--img">
				<?php if(has_post_thumbnail()):?>
                        <?php the_post_thumbnail('medium');?>
                    <?php else:?>
                        <img src="<?php echo catch_that_image('medium'); ?>" alt="">
                <?php endif;?>
			</div>
			<div class="column__sidebar__item--box--text">
				<span class="column__sidebar__item--box--text--day"><?php the_time('Y.m.d'); ?></span>
				<h4 class="column__sidebar__item--box--text--h4">
				<?php
                        if(mb_strlen($post->post_title, 'UTF-8')>35){
                            $title= mb_substr($post->post_title, 0, 35, 'UTF-8');
                            echo $title.'…';
                        }else{
                            echo $post->post_title;
                        }
                        ?>
				</h4>
			</div>
	</a>

		<?php endwhile; ?>
		<?php else:?>
		おすすめ記事はありません
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>

	</div>

</aside>

<div id="column_floating-pc">
	<a href="https://www.primagest.co.jp/contact/product.html"><img src="<?php echo get_theme_file_uri()."/assets/img/column/floating-pc.jpg"; ?>" alt=""></a>
</div>

<div id="column_floating-sp">
	<a href="https://www.primagest.co.jp/contact/product.html"><img src="<?php echo get_theme_file_uri()."/assets/img/column/floating-sp.png"; ?>" alt=""></a>
</div>