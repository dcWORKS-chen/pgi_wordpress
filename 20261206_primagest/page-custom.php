<?php
/*
* Template Name: page-custom
*/
get_header();
?>
<body class="top">
<?php //include('inc/ggl-tag-body.php'); ?>
<div class="container">
    <?php
        require get_template_directory() . '/inc/custom-header.php';
    ?>
    <div class="main">
        <?php the_content(); ?>
    </div>
    </div>
<?php
get_footer();
