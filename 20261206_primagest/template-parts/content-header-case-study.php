<div class="pickup__item">
    <a href="<?php the_permalink(); ?>">
        <div class="pickup__item--img">
            <?php if ( get_field('header_thumbnail') ): ?>
                <img src="<?php the_field('header_thumbnail') ?>" alt="">
            <?php endif; ?>
        </div>
        <dl>
            <dt>
                <span>
                     <?php if ( get_field('customer_name') ) {
                         echo strip_tags(get_field('customer_name')) ;
                     }
                     ?>
                </span>
            </dt>
            <dd>
                <?php
                    if ( get_field('header_title') ) {
                        the_field('header_title');
                    }
                    else {
                        the_title();
                    }
                ?>
            </dd>
        </dl>
    </a>
</div>