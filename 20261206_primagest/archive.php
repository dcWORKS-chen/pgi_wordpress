<?php
/**
 * The template for displaying archive post
 *
 * @package primagest
 */

get_header();
?>
<?php
    if ( is_tax('case_study_category') ) {
        get_template_part('template-parts/archive', 'case-study');
    }
    elseif ( is_tax('column-cat') ) {
        get_template_part('template-parts/archive', 'column-cat');
    }
    elseif ( is_post_type_archive('event') ) {
        get_template_part('template-parts/archive', 'event');
    }
    elseif ( is_post_type_archive('column') ) {
        get_template_part('template-parts/archive', 'column');
    }
    else {
        get_template_part('template-parts/archive', get_post_type());
    }
?>

<?php
get_footer();
