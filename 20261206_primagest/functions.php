<?php
/**
 * primagest functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package primagest
 */

require_once ( get_template_directory() .'/inc/define.php');

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

function primagest_theme_support() {
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
    add_theme_support('widgets');

}

add_action('after_setup_theme', 'primagest_theme_support');

/**
 * Enqueue scripts and styles.
 */
function primagest_scripts() {

    wp_enqueue_style( 'primagest-style', get_template_directory_uri() . '/style.css',array(), _S_VERSION, 'all' );
    wp_enqueue_style( 'primagest-style-common', get_template_directory_uri() . '/assets/css/_common.css',array(), _S_VERSION, 'all' );
    wp_enqueue_style( 'primagest-style-common-02', get_template_directory_uri() . '/assets/css/common-02.css',array(), _S_VERSION, 'all' );
    wp_enqueue_style('primagest-font', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&family=Montserrat:wght@500;700&family=Poppins:ital,wght@0,100;0,300;0,500;1,100;1,200;1,500&display=swap', array(), null );

    if ( is_home() || is_front_page() ) {
        wp_enqueue_style( 'primagest-top-style',get_template_directory_uri() . '/assets/css/top.css',array(), _S_VERSION, 'all' );
        wp_enqueue_style( 'primagest-top-style02',get_template_directory_uri() . '/assets/css/top-column.css',array(), _S_VERSION, 'all' );
    }

    if ( is_archive() || is_page('news') ) {
        wp_enqueue_style( 'primagest-news-style', get_template_directory_uri() . '/assets/css/news.css',array(), _S_VERSION, 'all' );
    }

    if ( is_singular('post') ) {
        wp_enqueue_style( 'primagest-news-detail-style', get_template_directory_uri() . '/assets/css/news-detail.css',array(), _S_VERSION, 'all' );
    }

    if ( is_singular('case-study') || is_post_type_archive('case-study') || is_tax('case_study_category') ) {
        wp_enqueue_style( 'primagest-case-style',get_template_directory_uri() . '/assets/css/case.css',array(), _S_VERSION, 'all' );
    }

    if ( is_post_type_archive('event') ) {
        wp_enqueue_style( 'primagest-event-style', get_template_directory_uri() . '/assets/css/event.css',array(), _S_VERSION, 'all' );
    }

    if ( is_singular('column') || is_post_type_archive('column') || is_tax('column-category') ) {
        wp_enqueue_style( 'primagest-column-style',get_template_directory_uri() . '/assets/css/column.css',array(), _S_VERSION, 'all' );
    }

    if ( is_singular('event') ) {
        wp_enqueue_style( 'primagest-event-detail-style', get_template_directory_uri() . '/assets/css/event-detail.css',array(), _S_VERSION, 'all' );
    }

    if ( is_404() || is_page('custom-search') ) {
        wp_enqueue_style( 'primagest-404-style',get_template_directory_uri() . '/assets/css/404.css',array(), _S_VERSION, 'all' );
    }

    wp_enqueue_script('primagest-jquery', get_template_directory_uri() . '/assets/js/jquery-3.6.0.min.js', array(), '3.6.0', true);
    wp_enqueue_script('primagest-jquery-matchHeight', get_template_directory_uri() . '/assets/js/jquery.matchHeight-min.js', array(), _S_VERSION, true);
    wp_enqueue_script('primagest-jquery-threeDots',get_template_directory_uri() .  '/assets/js/jquery.ThreeDots.min.js', array(), _S_VERSION, true);
    wp_enqueue_script('primagest-jquery-autocomplete', get_template_directory_uri() . '/assets/js/jquery.autocomplete.js', array(), _S_VERSION, true);
    wp_enqueue_script('primagest-lightbox-js', get_template_directory_uri() . '/assets/js/lightbox.min.js', array(), _S_VERSION, true);
    wp_enqueue_script('primagest-slick-js', get_template_directory_uri() . '/assets/js/slick.min.js', array(), _S_VERSION, true );
    wp_enqueue_script('primagest-createjs-js', get_template_directory_uri() . '/assets/js/createjs.min.js', array(), _S_VERSION, true );
    wp_enqueue_script('primagest-common-js',get_template_directory_uri() .  '/assets/js/common.js', array(), _S_VERSION, true );

    if ( is_singular('column') || is_post_type_archive('column') || is_tax('column-category') ) {
        wp_enqueue_script('primagest-column-js',get_template_directory_uri() .  '/assets/js/column.js', array(), _S_VERSION, true );
    }

}
add_action( 'wp_enqueue_scripts', 'primagest_scripts' );

// Admin zone
/**
 * Create Data for News category
 */

if( function_exists('acf_add_local_field_group') ):

    acf_add_local_field_group(array(
        'key' => 'group_61ad770373ae6',
        'title' => '表示',
        'fields' => array(
            array(
                'key' => 'field_61ad773c8884c',
                'label' => 'NEWアイコン',
                'name' => 'is_new',
                'type' => 'checkbox',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => 'Newアイコンをつける (トップ/一覧）',
                ),
                'allow_custom' => 0,
                'default_value' => array(
                ),
                'layout' => 'vertical',
                'toggle' => 0,
                'return_format' => 'value',
                'save_custom' => 0,
            ),
            array(
                'key' => 'field_61ad77938884d',
                'label' => 'サイト上に表示',
                'name' => 'is_list_news',
                'type' => 'radio',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => '表示',
                    0 => '非表示',
                ),
                'allow_null' => 0,
                'other_choice' => 0,
                'default_value' => '',
                'layout' => 'vertical',
                'return_format' => 'value',
                'save_other_choice' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post',
                ),
            ),
        ),
        'menu_order' => 1,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'field',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61ad792843ffe',
        'title' => 'SEO対策',
        'fields' => array(
            array(
                'key' => 'field_61ad799972fe1',
                'label' => 'メタタイトル',
                'name' => 'meta_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61ad93a790c43',
                'label' => 'メタディスクリプション',
                'name' => 'meta_description',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61ad94ec90c44',
                'label' => 'メタキーワード',
                'name' => 'meta_keywords',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61ad950890c45',
                'label' => 'og:image',
                'name' => 'meta_og_image',
                'type' => 'image',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post',
                ),
            ),
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'event',
                ),
            ),
        ),
        'menu_order' => 5,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => 'description',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61ceaf94cf58c',
        'title' => 'タイトル直下の導入文',
        'fields' => array(
            array(
                'key' => 'field_61ceaf9bcaa98',
                'label' => '導入文',
                'name' => 'sub_title',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61ceaf9bcaa99',
                'label' => '担当者様画像',
                'name' => 'person_in_charge_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横736px 縦462px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 2,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61b72222b4552',
        'title' => 'TOPページ、一覧表示',
        'fields' => array(
            array(
                'key' => 'field_61b72299fd8a1',
                'label' => 'タイトル',
                'name' => 'top_page_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b72299fd8a3',
                'label' => '詳細',
                'name' => 'top_page_description',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b72299fd8a2',
                'label' => '画像',
                'name' => 'top_page_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横500px縦300px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 1,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61b72222b4551',
        'title' => '得意先の情報',
        'fields' => array(
            array(
                'key' => 'field_61b72299fd8d9',
                'label' => '会社名',
                'name' => 'customer_name',
                'type' => 'text',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => 30,
            ),
            array(
                'key' => 'field_61b722eefd8da',
                'label' => '会社ロゴ',
                'name' => 'customer_logo',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横445px 縦76px）',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61b723bafd8db',
                'label' => '会社説明',
                'name' => 'customer_description',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b723bafd8dc',
                'label' => '会社URL',
                'name' => 'customer_url',
                'type' => 'text',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 1,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61b2c426f15c3',
        'title' => '背景・課題',
        'fields' => array(
            array(
                'key' => 'field_61b2c48f07cdz',
                'label' => 'サイト上に表示',
                'name' => 'content_01_is_displayed',
                'type' => 'radio',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => '表示',
                    0 => '非表示',
                ),
                'allow_null' => 0,
                'other_choice' => 0,
                'default_value' => 1,
                'layout' => 'vertical',
                'return_format' => 'value',
                'save_other_choice' => 0,
            ),
            array(
                'key' => 'field_61b2c48f07cda',
                'label' => '要約01',
                'name' => 'background_01',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2c6b907cdd',
                'label' => '要約02',
                'name' => 'background_02',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2c6b907cde',
                'label' => '要約03',
                'name' => 'background_03',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2c6b907cdf',
                'label' => '要約04',
                'name' => 'background_04',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2c6b907cd1',
                'label' => 'タイトル',
                'name' => 'content_01_quote_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2c6d207cde',
                'label' => '要約',
                'name' => 'content_01_quote',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b2c89707cdf',
                'label' => '詳細説明',
                'name' => 'content_01_description',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'visual',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
            array(
                'key' => 'field_61b2c89707cdg',
                'label' => 'イラスト・画像',
                'name' => 'content_01_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横1080px 縦750px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61b2c9f907ce0',
                'label' => '担当者写真',
                'name' => 'content_01_author_image',
                'type' => 'image',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'medium',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61eccf14ad7a7',
                'label' => '担当者情報',
                'name' => 'content_01_author_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61ee88735a9de',
                        'label' => '担当者肩書①',
                        'name' => 'position_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee88d95a9df',
                        'label' => '担当者名前①',
                        'name' => 'name_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee88f95a9e0',
                        'label' => '担当者肩書②',
                        'name' => 'position_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee890b5a9e1',
                        'label' => '担当者名前②',
                        'name' => 'name_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee88f95a9e2',
                        'label' => '担当者肩書③',
                        'name' => 'position_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee890b5a9e3',
                        'label' => '担当者名前③',
                        'name' => 'name_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee88f95a9e4',
                        'label' => '担当者肩書④',
                        'name' => 'position_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee890b5a9e5',
                        'label' => '担当者名前④',
                        'name' => 'name_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 2,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61b2cef098c4d',
        'title' => '導入効果',
        'fields' => array(
            array(
                'key' => 'field_61b2c6b907cd0',
                'label' => 'サイト上に表示',
                'name' => 'content_02_is_displayed',
                'type' => 'radio',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => '表示',
                    0 => '非表示',
                ),
                'allow_null' => 0,
                'other_choice' => 0,
                'default_value' => 1,
                'layout' => 'vertical',
                'return_format' => 'value',
                'save_other_choice' => 0,
            ),
            array(
                'key' => 'field_61b2c6b907cd2',
                'label' => 'タイトル',
                'name' => 'content_02_quote_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2cef09bee8',
                'label' => '要約',
                'name' => 'content_02_quote',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b2cef09bef0',
                'label' => '詳細',
                'name' => 'content_02_description',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'visual',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
            array(
                'key' => 'field_61b2cef09bef1',
                'label' => 'イラスト・画像',
                'name' => 'content_02_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横1080px 縦750px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61b2cef09bef6',
                'label' => '著者写真',
                'name' => 'content_02_author_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横389px 縦362px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'medium',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61ee8c7600c3b',
                'label' => '担当者情報',
                'name' => 'content_02_author_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61ee8c7600c3c',
                        'label' => '担当者肩書①',
                        'name' => 'position_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3d',
                        'label' => '担当者名前①',
                        'name' => 'name_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3e',
                        'label' => '担当者肩書②',
                        'name' => 'position_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3f',
                        'label' => '担当者名前②',
                        'name' => 'name_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3g',
                        'label' => '担当者肩書③',
                        'name' => 'position_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3h',
                        'label' => '担当者名前③',
                        'name' => 'name_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3i',
                        'label' => '担当者肩書④',
                        'name' => 'position_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8c7600c3j',
                        'label' => '担当者名前④',
                        'name' => 'name_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 4,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61b2fb4ec4824',
        'title' => '改善内容',
        'fields' => array(
            array(
                'key' => 'field_61b2c6b907cd5',
                'label' => 'サイト上に表示',
                'name' => 'content_03_is_displayed',
                'type' => 'radio',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => '表示',
                    0 => '非表示',
                ),
                'allow_null' => 0,
                'other_choice' => 0,
                'default_value' => 1,
                'layout' => 'vertical',
                'return_format' => 'value',
                'save_other_choice' => 0,
            ),
            array(
                'key' => 'field_61b2c6b907cd3',
                'label' => 'タイトル',
                'name' => 'content_03_quote_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b2fb4ec83a0',
                'label' => '要約',
                'name' => 'content_03_quote',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b2fb4ec83cc',
                'label' => '詳細',
                'name' => 'content_03_description',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'visual',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
            array(
                'key' => 'field_61b2fb4ec83cd',
                'label' => 'イラスト・画像',
                'name' => 'content_03_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横1080px 縦750px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61b2fb4ec83d0',
                'label' => '著者写真',
                'name' => 'content_03_author_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横389px 縦362px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'medium',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61ee8d40eb5f2',
                'label' => '担当者情報',
                'name' => 'content_03_author_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61ee8d40eb5f3',
                        'label' => '担当者肩書①',
                        'name' => 'position_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f4',
                        'label' => '担当者名前①',
                        'name' => 'name_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f5',
                        'label' => '担当者肩書②',
                        'name' => 'position_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f6',
                        'label' => '担当者名前②',
                        'name' => 'name_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f7',
                        'label' => '担当者肩書③',
                        'name' => 'position_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f8',
                        'label' => '担当者名前③',
                        'name' => 'name_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f9',
                        'label' => '担当者肩書④',
                        'name' => 'position_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8d40eb5f0',
                        'label' => '担当者名前④',
                        'name' => 'name_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 5,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));


    acf_add_local_field_group(array(
        'key' => 'group_61b861025c5e5',
        'title' => '選定理由',
        'fields' => array(
            array(
                'key' => 'field_61b862b466d80',
                'label' => 'サイト上に表示',
                'name' => 'content_04_is_displayed',
                'type' => 'radio',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => '表示',
                    0 => '非表示',
                ),
                'allow_null' => 0,
                'other_choice' => 0,
                'default_value' => 1,
                'layout' => 'vertical',
                'return_format' => 'value',
                'save_other_choice' => 0,
            ),
            array(
                'key' => 'field_61b862b466d85',
                'label' => 'タイトル',
                'name' => 'content_04_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b862b466d86',
                'label' => '要約',
                'name' => 'content_04_description',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b862b466d87',
                'label' => '詳細',
                'name' => 'content_04_detail',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'visual',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 6,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61b7219874c0a',
        'title' => '将来に向けて',
        'fields' => array(
            array(
                'key' => 'field_61b2c6b907cd9',
                'label' => 'サイト上に表示',
                'name' => 'content_05_is_displayed',
                'type' => 'radio',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => '表示',
                    0 => '非表示',
                ),
                'allow_null' => 0,
                'other_choice' => 0,
                'default_value' => 1,
                'layout' => 'vertical',
                'return_format' => 'value',
                'save_other_choice' => 0,
            ),
            array(
                'key' => 'field_61b2c6b907cd4',
                'label' => 'タイトル',
                'name' => 'content_05_quote_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61b7219877fab',
                'label' => '要約',
                'name' => 'content_05_quote',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
            array(
                'key' => 'field_61b7219877fb2',
                'label' => '詳細',
                'name' => 'content_05_description',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'visual',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
            array(
                'key' => 'field_61b7219877fb3',
                'label' => 'イラスト・画像',
                'name' => 'content_05_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横1080px 縦750px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61b7219877fb6',
                'label' => '著者写真',
                'name' => 'content_05_author_image',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横389px 縦362px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'medium',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
            array(
                'key' => 'field_61ee8e5c27520',
                'label' => '担当者情報',
                'name' => 'content_05_author_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61ee8e5c27521',
                        'label' => '担当者肩書①',
                        'name' => 'position_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27522',
                        'label' => '担当者名前①',
                        'name' => 'name_01',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27523',
                        'label' => '担当者肩書②',
                        'name' => 'position_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27524',
                        'label' => '担当者名前②',
                        'name' => 'name_02',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27525',
                        'label' => '担当者肩書③',
                        'name' => 'position_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27526',
                        'label' => '担当者名前③',
                        'name' => 'name_03',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27527',
                        'label' => '担当者肩書④',
                        'name' => 'position_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                    array(
                        'key' => 'field_61ee8e5c27528',
                        'label' => '担当者名前④',
                        'name' => 'name_04',
                        'type' => 'text',
                        'required' => 0,
                        'conditional_logic' => 0,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 7,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

// 251223 追記
    acf_add_local_field_group(array(
        'key' => 'group_69159c0d87383',
        'title' => 'test',
        'fields' => array(
            array(
                'key' => 'field_69159c16ec817',
                'label' => '関連するソリューション',
                'name' => 'related_solution_list',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_69159c2bec818',
                        'label' => 'ソリューション',
                        'name' => 'item_1',
                        'type' => 'group',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'layout' => 'row',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_69159c95ec819',
                                'label' => 'タイトル',
                                'name' => 'title',
                                'type' => 'text',
                                'instructions' => '',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                            ),
                            array(
                                'key' => 'field_69159cecec81a',
                                'label' => 'リンク',
                                'name' => 'link',
                                'type' => 'text',
                                'instructions' => '',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_69159dc1ec81d',
                        'label' => 'ソリューション',
                        'name' => 'item_2',
                        'type' => 'group',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'layout' => 'row',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_69159dc1ec81e',
                                'label' => 'タイトル',
                                'name' => 'title',
                                'type' => 'text',
                                'instructions' => '',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                            ),
                            array(
                                'key' => 'field_69159dc1ec81f',
                                'label' => 'リンク',
                                'name' => 'link',
                                'type' => 'text',
                                'instructions' => '',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_69159dd1ec820',
                        'label' => 'ソリューション',
                        'name' => 'item_3',
                        'type' => 'group',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'layout' => 'row',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_69159dd1ec821',
                                'label' => 'タイトル',
                                'name' => 'title',
                                'type' => 'text',
                                'instructions' => '',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                            ),
                            array(
                                'key' => 'field_69159dd1ec822',
                                'label' => 'リンク',
                                'name' => 'link',
                                'type' => 'text',
                                'instructions' => '',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

// 251223 追記 FIN

    acf_add_local_field_group(array(
        'key' => 'group_61ad770373ae7',
        'title' => 'PICKUP表示',
        'fields' => array(
            array(
                'key' => 'field_61ad773c8884d',
                'label' => 'TOP表示の選択',
                'name' => 'is_top_picked_up',
                'type' => 'true_false',
                'instructions' => '(最大：2)<br>トップページ上部に表示します。期間に関係なく表示したい場合に選択してください。',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'message' => 'ピックアップに表示する',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ),
            array(
                'key' => 'field_61ad773c8884e',
                'label' => 'グローバルナビゲーション表示の選択',
                'name' => 'is_menu_picked_up',
                'type' => 'true_false',
                'instructions' => '(最大：2)<br>グローバルナビゲーションに表示します。期間に関係なく表示したい場合に選択してください。',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'message' => 'ピックアップに表示する',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 4,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'field',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61c1925292b16',
        'title' => '',
        'fields' => array(
            array(
                'key' => 'field_61c1955a1872d',
                'label' => 'サムネイル',
                'name' => 'case_study_category_thumbnail',
                'type' => 'image',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'medium',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'taxonomy',
                    'operator' => '==',
                    'value' => 'case_study_category',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61cc05af53179',
        'title' => 'グローバルナビゲーション表示',
        'fields' => array(
            array(
                'key' => 'field_61cc05db05fe7',
                'label' => 'タイトル',
                'name' => 'header_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61cc05db05fe6',
                'label' => '画像',
                'name' => 'header_thumbnail',
                'type' => 'image',
                'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横120px 縦130px）',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'url',
                'preview_size' => 'full',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'case-study',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61ca795a74cc9',
        'title' => 'タグオプション',
        'fields' => array(
            array(
                'key' => 'field_61ca7980f8373',
                'label' => '表示',
                'name' => 'is_displayed',
                'type' => 'true_false',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'message' => 'イベント一覧に表示する',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'taxonomy',
                    'operator' => '==',
                    'value' => 'event_tag',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61d4024572433',
        'title' => 'イベント情報',
        'fields' => array(
            array(
                'key' => 'field_61d4042093f90',
                'label' => '開催日',
                'name' => 'event_date',
                'type' => 'date_picker',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'Y年m月d日',
                'return_format' => 'Y年m月d日',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_61d4042093f93',
                'label' => '終了日',
                'name' => 'event_end_date',
                'type' => 'date_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'Y年m月d日',
                'return_format' => 'm月d日',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_61d404cf93f91',
                'label' => '開始時間',
                'name' => 'event_start_time',
                'type' => 'time_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '10',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'H:i',
                'return_format' => 'H:i',
            ),
            array(
                'key' => 'field_61d404cf93f99',
                'label' => '終了時間',
                'name' => 'event_end_time',
                'type' => 'time_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '10',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'H:i',
                'return_format' => 'H:i',
            ),
            array(
                'key' => 'field_61d405f493f92',
                'label' => '開催場所　',
                'name' => 'event_location',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61d407e593f93',
                'label' => '参加費',
                'name' => 'event_fee',
                'type' => 'number',
                'instructions' => '※無料イベントの場合は未記入。',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61d41cce31f70',
                'label' => '主催',
                'name' => 'event_organizer',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61d45a405f1ba',
                'label' => 'スポンサー',
                'name' => 'event_sponsor',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61d45a705f1bb',
                'label' => '申し込み締め切り',
                'name' => 'event_register_date',
                'type' => 'date_time_picker',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'display_format' => 'Y年m月d日 H:i',
                'return_format' => 'Y年m月d日　H:i',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_61d45add5f1bc',
                'label' => '申し込み先のリンク',
                'name' => 'event_register_link',
                'type' => 'url',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'event',
                ),
            ),
        ),
        'menu_order' => 2,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61d6b66d80432',
        'title' => 'イベント内容',
        'fields' => array(
            array(
                'key' => 'field_61d7019d053db',
                'label' => '',
                'name' => 'event_content',
                'type' => 'wysiwyg',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'basic',
                'media_upload' => 1,
                'delay' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'event',
                ),
            ),
        ),
        'menu_order' => 3,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61dbddd83ae8f',
        'title' => '講師情報',
        'fields' => array(
            array(
                'key' => 'field_61dbe01d8f236',
                'label' => '講師の情報①',
                'name' => 'speaker_01_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61dbe05c8f237',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61dbe3648f238',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e12ff06e4fc',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61dbe3b78f239',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => 'all',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e1308f99920',
                'label' => '講師の情報②',
                'name' => 'speaker_02_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e1308f99921',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1308f99922',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1308f99923',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1308f99924',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e130cc99925',
                'label' => '講師の情報③',
                'name' => 'speaker_03_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e130cc99926',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e130cc99927',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e130cc99928',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e130cc99929',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e1317e375a2',
                'label' => '講師の情報④',
                'name' => 'speaker_04_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e1317e375a3',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1317e375a4',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1317e375a5',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1317e375a6',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e131d3375a7',
                'label' => '講師の情報⑤',
                'name' => 'speaker_05_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e131d3375a8',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e131d3375a9',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e131d3375aa',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e131d3375ab',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e1323a375ac',
                'label' => '講師の情報⑥',
                'name' => 'speaker_06_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e1323a375ad',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1323a375ae',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1323a375af',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1323a375b0',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e1325f375b1',
                'label' => '講師の情報⑦',
                'name' => 'speaker_07_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e1325f375b2',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1325f375b3',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1325f375b4',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e1325f375b5',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e13289375b6',
                'label' => '講師の情報⑧',
                'name' => 'speaker_08_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e13289375b7',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e13289375b8',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e13289375b9',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e13289375ba',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => '',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
            array(
                'key' => 'field_61e132bc375bb',
                'label' => '講師の情報⑨',
                'name' => 'speaker_09_group',
                'type' => 'group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'layout' => 'row',
                'sub_fields' => array(
                    array(
                        'key' => 'field_61e132bc375bc',
                        'label' => '会社名',
                        'name' => 'company_name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e132bc375bd',
                        'label' => '講師の肩書き',
                        'name' => 'position',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e132bc375be',
                        'label' => '講師の氏名',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_61e132bc375bf',
                        'label' => '講師の写真',
                        'name' => 'image',
                        'type' => 'image',
                        'instructions' => 'サムネイル画像をアップロードし設定（推奨サイズ：横160px 縦160px）',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url',
                        'preview_size' => 'full',
                        'library' => 'all',
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => '',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'event',
                ),
            ),
        ),
        'menu_order' => 4,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => array(
            0 => 'permalink',
            1 => 'the_content',
            2 => 'excerpt',
            3 => 'discussion',
            4 => 'comments',
            5 => 'revisions',
            6 => 'slug',
            7 => 'author',
            8 => 'format',
            9 => 'page_attributes',
            10 => 'featured_image',
            11 => 'send-trackbacks',
        ),
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));


    acf_add_local_field_group(array(
        'key' => 'group_61d461a1707bc',
        'title' => 'PICKUP表示',
        'fields' => array(
            array(
                'key' => 'field_61d461a17078a',
                'label' => 'TOP表示の選択',
                'name' => 'is_top_picked_up',
                'type' => 'true_false',
                'instructions' => '(最大：6)<br>トップページに表示します。期間に関係なく表示したい場合に選択してください。',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'message' => 'ピックアップに表示する',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'event',
                ),
            ),
        ),
        'menu_order' => 6,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'field',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61d5a1c648a22',
        'title' => '',
        'fields' => array(
            array(
                'key' => 'field_61d5a374a890c',
                'label' => 'タイトル',
                'name' => 'category_title',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_61d5a7363662a',
                'label' => '要約',
                'name' => 'category_subtitle',
                'type' => 'textarea',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'maxlength' => '',
                'rows' => 4,
                'new_lines' => '',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'taxonomy',
                    'operator' => '==',
                    'value' => 'event_category',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_61dbb6dfa5ed9',
        'title' => '関連するイベント',
        'fields' => array(
            array(
                'key' => 'field_61dbb6e5f5fde',
                'label' => '関連する注目のイベントを選択',
                'name' => 'related_events',
                'type' => 'relationship',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'post_type' => array(
                    0 => 'event',
                ),
                'taxonomy' => '',
                'filters' => '',
                'elements' => '',
                'min' => 0,
                'max' => '',
                'return_format' => 'object',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'event',
                ),
            ),
        ),
        'menu_order' => 5,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));
    

endif;

/**
 * Case Study
 */
function primagest_register_case_study_post_type() {
    $labels = [
        'name' => __( '導入事例', 'primagest ' ),
        'singular_name' => __( '導入事例', 'primagest' ),
        'all_items' => __( '導入事例一覧', 'primagest' ),
        'add_new' => __( '導入事例を追加', 'primagest' ),
        'add_new_item' => __( '導入事例を追加', 'primagest' ),
    ];

    $args = [
        'label' => __( '導入事例', 'primagest' ),
        'labels' => $labels,
        'description' => '',
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rest_base' => '',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'has_archive' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'delete_with_user' => false,
        'exclude_from_search' => false,
        'capability_type' => 'case_study',
        'map_meta_cap' => true,
        'hierarchical' => false,
        'rewrite' => [ 'slug' => 'case', 'with_front' => false ],
        'query_var' => true,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => [ 'title', 'author' ],
        'show_in_graphql' => false,
    ];

    register_post_type( 'case-study', $args );
}

add_action( 'init', 'primagest_register_case_study_post_type' );

function primagest_register_taxonomy_case_study_category() {
    $labels = [
        'name' => __( 'カテゴリー', 'primagest' ),
        'singular_name' => __( 'カテゴリー', 'primagest' ),
        'add_new_item' => __( '新規カテゴリーを追加', 'primagest' ),
        'parent_item' => __( '親カテゴリー', 'primagest' ),
        'tag_name' => 'ccc'
    ];


    $args = [
        'label' => __( 'カテゴリー', 'primagest' ),
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'query_var' => true,
        'rewrite' => [ 'slug' => 'case-study-category', 'with_front' => false, ],
        'show_admin_column' => true,
        'show_in_rest' => true,
        'show_tagcloud' => false,
        'rest_base' => 'case_study_category',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'show_in_quick_edit' => false,
        'show_in_graphql' => false,
        'capabilities' => [
            //'manage_terms'  => 'edit_case_studys',
            //'edit_terms'    => 'edit_case_studys',
            //'delete_terms'  => 'edit_case_studys',
            'assign_terms'  => 'edit_case_studys'
        ]
    ];
    register_taxonomy( 'case_study_category', [ 'case-study' ], $args );
}
add_action( 'init', 'primagest_register_taxonomy_case_study_category' );


/**
 * Event
 */
function primagest_register_event_post_type() {
    $labels = [
        'name' => __( 'イベント', 'primagest ' ),
        'singular_name' => __( 'イベント', 'primagest' ),
        'all_items' => __( 'イベント一覧', 'primagest' ),
        'add_new' => __( 'イベントを追加', 'primagest' ),
        'add_new_item' => __( 'イベントを追加', 'primagest' ),
    ];

    $args = [
        'label' => __( 'イベント', 'primagest' ),
        'labels' => $labels,
        'description' => '',
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rest_base' => '',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'has_archive' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'delete_with_user' => false,
        'exclude_from_search' => false,
        'capability_type' => 'event',
        'map_meta_cap' => true,
        'hierarchical' => false,
        'rewrite' => [ 'slug' => 'event', 'with_front' => false ],
        'query_var' => true,
        'menu_position' => 7,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => [ 'title', 'thumbnail', 'author' ],
        'show_in_graphql' => false,
    ];

    register_post_type( 'event', $args );
}

add_action( 'init', 'primagest_register_event_post_type' );

function primagest_register_taxonomy_event_category() {
    $labels = [
        'name' => __( 'カテゴリー', 'primagest' ),
        'singular_name' => __( 'カテゴリー', 'primagest' ),
        'add_new_item' => __( '新規カテゴリーを追加', 'primagest' ),
        'parent_item' => __( '親カテゴリー', 'primagest' ),
    ];


    $args = [
        'label' => __( 'カテゴリー', 'primagest' ),
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'query_var' => true,
        'rewrite' => [ 'slug' => 'event-category', 'with_front' => false, ],
        'show_admin_column' => false,
        'show_in_rest' => true,
        'show_tagcloud' => false,
        'rest_base' => 'event_category',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'show_in_quick_edit' => false,
        'show_in_graphql' => false,
        'capabilities'      => [
            //'manage_terms'  => 'edit_events',
            //'edit_terms'    => 'edit_events',
            //'delete_terms'  => 'edit_events',
            'assign_terms'  => 'edit_events'
        ]
    ];
    register_taxonomy( 'event_category', [ 'event' ], $args );
}

add_action( 'init', 'primagest_register_taxonomy_event_category' );



function primagest_register_taxonomy_event_status() {
    $labels = [
        'name' => __( 'イベントステータス', 'primagest' ),
        'singular_name' => __( 'イベントステータス', 'primagest' ),
        'add_new_item' => __( 'ステータスを追加', 'primagest' ),
        'parent_item' => __( '親ステータス', 'primagest' ),
        'edit_item' => __( 'イベントステータスを編集', 'primagest' ),
        'slug' => '123',
    ];


    $args = [
        'label' => __( 'イベントステータス', 'primagest' ),
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'query_var' => true,
        'rewrite' => [ 'slug' => 'event-status', 'with_front' => false, ],
        'show_admin_column' => false,
        'show_in_rest' => true,
        'show_tagcloud' => false,
        'rest_base' => 'event_status',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'show_in_quick_edit' => false,
        'show_in_graphql' => false,
        'capabilities'      => [
            //'manage_terms'  => 'edit_event',
            //'edit_terms'    => 'edit_event',
            //'delete_terms'  => 'edit_event',
            'assign_terms'  => 'edit_events'
        ]
    ];
    register_taxonomy( 'event_status', [ 'event' ], $args );
}

add_action( 'init', 'primagest_register_taxonomy_event_status' );

function primagest_register_taxonomy_event_tag() {
    $labels = [
        'name' => __( 'タグ（テーマ）選択', 'primagest' ),
        'menu_name' => __( 'タグ', 'primagest' ),
        'singular_name' => __( 'タグ', 'primagest' ),
        'add_new_item' => __( '新規タグを追加', 'primagest' ),
        'parent_item' => __( '親タグ', 'primagest' ),
    ];


    $args = [
        'label' => __( 'タグ', 'primagest' ),
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'hierarchical' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'query_var' => true,
        'rewrite' => [ 'slug' => 'event-tag', 'with_front' => false, ],
        'show_admin_column' => false,
        'show_in_rest' => true,
        'show_tagcloud' => false,
        'rest_base' => 'event_tag',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'show_in_quick_edit' => true,
        'show_in_graphql' => false,
        'capabilities'      => [
            //'manage_terms'  => 'edit_events',
            //'edit_terms'    => 'edit_events',
            //'delete_terms'  => 'edit_events',
            'assign_terms'  => 'edit_events'
        ]
    ];
    register_taxonomy( 'event_tag', [ 'event' ], $args );
}



add_action( 'init', 'primagest_register_taxonomy_event_tag' );

function primagest_create_post_categories() {
        $categories = array(
                    array('cat_name' => '企業情報',
                          'category_nicename' => 'company-news',
                    ),
                    array('cat_name' => 'トピック',
                          'category_nicename' => 'topics',
                    ),
                    array('cat_name' => 'イベント',
                          'category_nicename' => 'events',
                    ),
                );
        foreach ( $categories as $category ) {
            if ( !get_category_by_slug($category['category_nicename'])) {
                wp_insert_category( $category );
            }
        }
}
add_action( 'admin_init', 'primagest_create_post_categories' );


function primagest_meta_description() {
    global $post;

    if ( is_home() ) {
        echo '<title>株式会社プリマジェスト</title>
              <meta name="description" content="株式会社プリマジェストの公式企業サイトです。プリマジェストはDXソリューションを通じてお客様のビジネスプロセスにおける課題を解決いたします。">
              <meta name="keywords" content="プリマジェスト,株式会社プリマジェスト,DX,BPR,digital,BPO,AI,自動化,ペーパレス,金融,業務改革,リモートワーク支援,DXソリューション">';
    }

    if ( is_post_type_archive('event') ) {
        echo '<title>イベント｜プリマジェスト</title>
          <meta name="description" content="プリマジェストのイベントページです。プリマジェストが開催するセミナー、フォーラム、イベント情報を掲載しています。">
          <meta name="keywords" content="イベント,フォーラム,セミナー,プリマジェスト,株式会社プリマジェスト,DX,BPR,digital,BPO,AI,自動化,ペーパレス,金融,業務改革,リモートワーク支援,DXソリューション,業務内用フロー,組織の構造見直し,業務再設計,業務システム">';
    }

    if ( is_post_type_archive('case-study') || is_tax('case_study_category')) {
        echo '<title>導入事例｜プリマジェスト</title>
          <meta name="description" content="プリマジェストの導入事例紹介ページです。プリマジェストを導入いただいているお客様の声を掲載しています。">
          <meta name="keywords" content="導入事例,お客様の声,プリマジェスト,株式会社プリマジェスト,DX,BPR,digital,BPO,AI,自動化,ペーパレス,金融,業務改革,リモートワーク支援,DXソリューション,業務内用フロー,組織の構造見直し,業務再設計,業務システム">';
    }

    if ( is_post_type_archive('column') || is_tax('column-category')) {
        echo '<title>コラム｜プリマジェスト</title>
          <meta name="description" content="プリマジェストのコラムページです。プリマジェストを導入いただいているお客様の声を掲載しています。">
          <meta name="keywords" content="コラム,お客様の声,プリマジェスト,株式会社プリマジェスト,DX,BPR,digital,BPO,AI,自動化,ペーパレス,金融,業務改革,リモートワーク支援,DXソリューション,業務内用フロー,組織の構造見直し,業務再設計,業務システム">';
    }

    if ( is_404() ) {
        echo '<meta property="og:description" content="予防:定期的な点検や機能改善でトラブルを未然に防ぎ、安定稼働を実現します。迅速:障害連絡への迅速な対応、障害に応じて各地のサービス拠点からエンジニアが速やかに駆けつけます。ソリューション:窓口をコールセンターに一本化しワンストップのソリューションを提供いたします。" />';
    }

    if ( is_singular() && ! is_page()) {
        $post_meta_title = strip_tags(get_field('meta_title', $post->ID));
        echo '<title>' . $post_meta_title . '</title>';

        $post_meta_description = strip_tags(get_field('meta_description', $post->ID));
        echo '<meta name="description" content="' . $post_meta_description . '" />';

        $post_meta_keywords = strip_tags(get_field('meta_keywords', $post->ID));
        echo '<meta name="keywords" content="' . $post_meta_keywords . '" />';

        $post_meta_og_image = strip_tags(get_field('meta_og_image', $post->ID));
        echo '<meta property="og:image" content="' . $post_meta_og_image . '" />';
    }
}
add_action( 'wp_head', 'primagest_meta_description');

/**
 * Remove unnecessary supports for post
 */
add_action('admin_menu', 'primagest_remove_sub_menus');

function primagest_remove_sub_menus() {
    remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag');
}

add_action('init', 'primagest_remove_unnecessary_supports');

function primagest_remove_unnecessary_supports() {
    remove_post_type_support('post', 'excerpt');
    remove_post_type_support('post', 'thumbnail');
    remove_post_type_support('post', 'trackbacks');
    remove_post_type_support('post', 'custom-fields');
    remove_post_type_support('post', 'comments');
    remove_post_type_support('post', 'revisions');
    remove_post_type_support('post', 'page-attributes');
    remove_post_type_support('post', 'post-formats');
}


add_action( 'init', 'primagest_remove_post_tag_support' );

function primagest_remove_post_tag_support() {
    global $wp_taxonomies;
    $tax = 'post_tag';
    if( taxonomy_exists( $tax ) ) {
        unset( $wp_taxonomies[$tax] );
    }
}
// END: Remove unnecessary supports for post

add_filter( 'post_type_labels_post', 'rename_admin_post_menu' );

function rename_admin_post_menu( $labels )
{
    # Labels
    $labels->name = __( 'ニュース', 'Primagest' );


    # Menu
    $labels->menu_name = __( 'ニュース', 'Primagest' );
    $labels->all_items = __( 'ニュース一覧', 'Primagest' );
    $labels->name_admin_bar = __( 'ニュース一覧', 'Primagest' );

    return $labels;
}

add_filter( 'post_row_actions', 'primagest_disable_quick_edit', 10, 2 );

function primagest_disable_quick_edit( $actions = array(), $post = null ) {
    if ( isset( $actions['inline hide-if-no-js'] ) ) {
        unset( $actions['inline hide-if-no-js'] );
    }

    return $actions;
}

function init_role() {
    //add the new user role
    add_role(
        'post_news',
        'Contributor News',
        [
            'read' => true,
            'edit_newss' => true,
            'edit_others_newss' => true,
            'delete_newss' => true,
            'publish_newss' => false,
            'read_private_newss' => true,
            'delete_private_newss' => false,
            'delete_published_newss' => false,
            'delete_others_newss' => false,
            'edit_private_newss' => false,
            'edit_published_newss' => false,
            'upload_files' => true,
        ]
    );
    add_role(
        'post_case_study',
        'Contributor Case Study',
        [
            'read' => true,
            'edit_case_studys' => true,
            'edit_others_case_studys' => true,
            'delete_case_studys' => true,
            'publish_case_studys' => false,
            'read_private_case_studys' => true,
            'delete_private_case_studys' => false,
            'delete_published_case_studys' => false,
            'delete_others_case_studys' => false,
            'edit_private_case_studys' => false,
            'edit_published_case_studys' => false,
            'upload_files' => true,
        ]
    );

    add_role(
        'post_event',
        'Contributor Event',
        [
            'read' => true,
            'edit_events' => true,
            'edit_others_events' => true,
            'delete_events' => true,
            'publish_events' => false,
            'read_private_events' => true,
            'delete_private_events' => false,
            'delete_published_events' => false,
            'delete_others_events' => false,
            'edit_private_events' => false,
            'edit_published_events' => false,
            'upload_files' => true,
        ]
    );

    add_role(
        'supervisor',
        'スーパーバイザー',
        [
            'read' => true,
            'upload_files' => true,
            'edit_events' => true,
            'edit_others_events' => true,
            'delete_events' => true,
            'publish_events' => false,
            'read_private_events' => true,
            'delete_private_events' => true,
            'delete_published_events' => true,
            'delete_others_events' => true,
            'edit_private_events' => true,
            'edit_published_events' => true,
            'edit_case_studys' => true,
            'edit_others_case_studys' => true,
            'delete_case_studys' => true,
            'publish_case_studys' => true,
            'read_private_case_studys' => true,
            'delete_private_case_studys' => true,
            'delete_published_case_studys' => true,
            'delete_others_case_studys' => true,
            'edit_private_case_studys' => true,
            'edit_published_case_studys' => true,
            'edit_newss' => true,
            'edit_others_newss' => true,
            'delete_newss' => true,
            'publish_newss' => true,
            'read_private_newss' => true,
            'delete_private_newss' => true,
            'delete_published_newss' => true,
            'delete_others_newss' => true,
            'edit_private_newss' => true,
            'edit_published_newss' => true,
        ]
    );
}

add_action('admin_init', 'init_role');

function add_theme_caps() {
    // gets the administrator role
    $admins = get_role('administrator');

    $admins->add_cap('edit_case_studys');
    $admins->add_cap('edit_others_case_studys');
    $admins->add_cap('delete_case_studys');
    $admins->add_cap('publish_case_studys');
    $admins->add_cap('read_private_case_studys');
    $admins->add_cap('delete_private_case_studys');
    $admins->add_cap('delete_published_case_studys');
    $admins->add_cap('delete_others_case_studys');
    $admins->add_cap('edit_private_case_studys');
    $admins->add_cap('edit_published_case_studys');

    $admins->add_cap('edit_newss');
    $admins->add_cap('edit_others_newss');
    $admins->add_cap('delete_newss');
    $admins->add_cap('publish_newss');
    $admins->add_cap('read_private_newss');
    $admins->add_cap('delete_private_newss');
    $admins->add_cap('delete_published_newss');
    $admins->add_cap('delete_others_newss');
    $admins->add_cap('edit_private_newss');
    $admins->add_cap('edit_published_newss');

    $admins->add_cap('edit_events');
    $admins->add_cap('edit_others_events');
    $admins->add_cap('delete_events');
    $admins->add_cap('publish_events');
    $admins->add_cap('read_private_events');
    $admins->add_cap('delete_private_events');
    $admins->add_cap('delete_published_events');
    $admins->add_cap('delete_others_events');
    $admins->add_cap('edit_private_events');
    $admins->add_cap('edit_published_events');

}
add_action('admin_init', 'add_theme_caps');

function change_post_type_args( $args, $post_name ) {
    if ( $post_name == 'post' ) {
        $args['capability_type'] = 'news';
        $args['map_meta_cap'] = true;
    }
    return $args;
}

add_filter( 'register_post_type_args', 'change_post_type_args', 10, 2 );

function change_taxonomy_args( $args, $taxonomy ) {

    if ( $taxonomy == 'category' ) {
        $args['capabilities'] = [
            //'manage_terms'  => 'edit_newss',
            //'edit_terms'    => 'edit_newss',
            //'delete_terms'  => 'edit_newss',
            'assign_terms'  => 'edit_newss'
        ];
    }

    return $args;
}

add_filter( 'register_taxonomy_args', 'change_taxonomy_args', 10, 2 );

function pending_post_status( $new_status, $old_status, $post ) {

    if(ENABLED_POST_SEND_EMAIL && in_array($post->post_type, ['post', 'event', 'case-study'])) {
        if ( $new_status === 'pending'  && $old_status != 'pending' && ( ! current_user_can('administrator') || ! current_user_can('supervisor')) ) {
            $admin = get_user_by('login' , get_super_admins()[0]);
            $headers = array('Content-Type: text/html; charset=UTF-8');
            $subject = __( 'Review Post [' . $post->post_title . ']', 'Primagest' );
            $messages = '';
            $messages.= 'Review Post' . PHP_EOL;
            $messages.= 'Link: <a href="'.get_edit_post_link($post->id).'"> Link </a>';
            wp_mail($admin->user_email, $subject, $messages,$headers);
        }

        if ( $old_status === 'pending'  && $new_status == 'draft' && ( current_user_can('administrator') || current_user_can('supervisor')) ) {
            $admin = get_userdata($post->post_author);
            $headers = array('Content-Type: text/html; charset=UTF-8');
            $subject = __( 'Post Cant Publish[' . $post->post_title . ']', 'Primagest' );
            $messages = '';
            $messages.= 'Reviewed' . PHP_EOL;
            $messages.= 'Edit Again here: <a href="'.get_edit_post_link($post->id).'"> Link </a>';
            wp_mail($admin->user_email, $subject, $messages,$headers);
        }
    }
}

add_action( 'transition_post_status', 'pending_post_status', 10, 3 );


// SETUP EMAIL SMTP
function send_smtp_email( $phpmailer ) {

    $phpmailer->isSMTP();
    $phpmailer->Host       = SMTP_EMAIL_HOST;
    $phpmailer->Port       = SMTP_EMAIL_PORT;
    $phpmailer->SMTPSecure = SMTP_EMAIL_SECURE;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Username   = SMTP_EMAIL_USERNAME;
    $phpmailer->Password   = SMTP_EMAIL_PASSWORD;
    $phpmailer->From       = SMTP_EMAIL_FROM_ADDRESS;
    $phpmailer->FromName   = SMTP_EMAIL_FROM_NAME;
    $phpmailer->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true
        ]
    ];
    return $phpmailer;

}
add_action( 'phpmailer_init', 'send_smtp_email' );

// SETUP EMAIL SMTP

// Change case study Excerpt block
function primagest_excerpt_label( $translation, $original ) {
    global $typenow;

    if ( $typenow == 'case-study' && 'Excerpt' == $original ) {
        return __( '導入文', 'Primagest' );
    } elseif ( $typenow == 'case-study' && false !== strpos( $original, 'Excerpts are optional hand-crafted summaries of your' ) ) {
        return '';
    }
    return $translation;
}
add_filter( 'gettext', 'primagest_excerpt_label', 10, 2 );

global $pagenow;

/**
 * Customize CASE STUDY admin index screen
 *
 **/
if (is_admin() && 'edit.php' == $pagenow && isset($_GET['post_type']) && 'case-study' == $_GET['post_type']) {
    add_filter('manage_case-study_posts_columns', 'primagest_set_case_study_custom_columns');
    add_filter('manage_edit-case-study_sortable_columns', 'primagest_set_case_study_custom_sortable_columns');
    add_action('manage_case-study_posts_custom_column', 'primagest_case_study_set_custom_columns_data', 20, 2);
    add_action('pre_get_posts', 'primagest_case_study_sort_custom_column_query', 20, 1);
}

function primagest_set_case_study_custom_columns($columns) {
    $columns['is_top_picked_up'] = __( 'TOP PICKUP', 'Primagest' );
    $columns['is_menu_picked_up'] = __( 'グローバルナビゲーション PICKUP', 'Primagest' );
    return $columns;
}

function primagest_set_case_study_custom_sortable_columns($columns) {
    $columns['is_top_picked_up'] = __( 'TOP PICKUP', 'Primagest' );
    $columns['is_menu_picked_up'] = __( 'グローバルナビゲーション PICKUP', 'Primagest' );
    return $columns;
}

function primagest_case_study_sort_custom_column_query( $query )
{
    $orderby = $query->get( 'orderby' );

    if ( __( 'TOP PICKUP', 'Primagest' ) == $orderby ) {

        $meta_query = array(
            'relation' => 'OR',
            array(
                'key' => 'is_top_picked_up',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key' => 'is_top_picked_up',
            ),
        );

        $query->set( 'meta_query', $meta_query );
        $query->set( 'orderby', 'meta_value' );
    }

    if ( __( 'グローバルナビゲーション PICKUP', 'Primagest' ) == $orderby ) {

        $meta_query = array(
            'relation' => 'OR',
            array(
                'key' => 'is_menu_picked_up',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key' => 'is_menu_picked_up',
            ),
        );

        $query->set( 'meta_query', $meta_query );
        $query->set( 'orderby', 'meta_value' );
    }
}

function primagest_case_study_set_custom_columns_data( $column, $post_id ) {
    switch ( $column ) {
        case 'is_top_picked_up' :
            $is_picked_up_field =  get_field('is_top_picked_up', $post_id) ;
            if ( $is_picked_up_field && 1 == $is_picked_up_field ) {
                echo 'YES';
            }
            break;
        case 'is_menu_picked_up' :
            $is_picked_up_field =  get_field('is_menu_picked_up', $post_id) ;
            if ( $is_picked_up_field && 1 == $is_picked_up_field ) {
                echo 'YES';
            }
            break;
    }
}

// Restrict CASE STUDY CATEGORY hierarchy depth/level
add_filter('taxonomy_parent_dropdown_args', 'primagest_customize_case_study_taxonomy', 10, 2);

function primagest_customize_case_study_taxonomy($args, $taxonomy)
{
    if ('case_study_category' != $taxonomy) {
        return $args;
    }

    $args['depth'] = 1;

    return $args;
}

/**
 * Add rewrite rules to display news
 */
add_action( 'init', 'primagest_rewrite_rules' );
function primagest_rewrite_rules()
{
    add_rewrite_endpoint( 'year', EP_CATEGORIES );
}

global $pagenow;
/**
 * Customize EVENT TAG taxonomy admin index screen
 **/
if (is_admin() && 'edit-tags.php' == $pagenow && isset($_GET['taxonomy']) && 'event_tag' == $_GET['taxonomy']) {
    add_filter('manage_edit-event_tag_columns', 'primagest_event_tag_set_custom_columns');
    add_filter('manage_event_tag_custom_column', 'primagest_event_tag_add_column_content',10,3);
    add_filter('manage_edit-event_tag_sortable_columns', 'primagest_event_tag_set_custom_sortable_columns');
    add_action('pre_get_terms', 'primagest_event_tag_sort_custom_column_query', 20,1);
}


function primagest_event_tag_set_custom_columns($columns) {
    $columns['is_displayed'] = __( '表示タグ(テーマ)', 'Primagest' );
    return $columns;
}

function primagest_event_tag_add_column_content( $content, $column, $term_id){
    $term = get_term($term_id, 'event_tag');
    switch ( $column ) {
        case 'is_displayed':
            $is_displayed_field = get_field('is_displayed', 'event_tag_' . $term_id);
            $content = ($is_displayed_field == 1) ? 'YES' : '';
            break;
        default:
            break;
    }
    return $content;
}

function primagest_event_tag_set_custom_sortable_columns($columns) {
    $columns['is_displayed'] = __( 'PICKUP', 'Primagest' );
    return $columns;
}

function primagest_event_tag_sort_custom_column_query( $term_query )
{
    $orderby = $term_query->query_vars['orderby'];

    if ( __( 'PICKUP', 'Primagest' ) == $orderby ) {
        $term_query->query_vars['orderby'] = 'is_displayed';
        $term_query->query_vars['order'] = isset($_GET['order']) ? $_GET['order'] : "DESC";
        $args = array(
            'relation' => 'OR',
            array(
                'key' => 'is_displayed',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key' => 'is_displayed',
            ),
        );
        $term_query->meta_query = new WP_Meta_Query( $args );
    }
    return $term_query;

}

function primagest_get_html_class_by_status_name($status) {
    switch ($status) {
        case '募集中':
        case '開催間近':
        case '見逃し配信募集中':
            echo 'label--color01';
            break;
        case 'アーカイブ閲覧':
            echo 'label--color02';
            break;
        case '見逃し配信終了':
        case '終了':
            echo 'label--color03';
            break;
        default:
            break;
    }
}

/**
 * Remove current event when selecting related events
 */
if ( is_admin() ) {
    add_filter( 'acf/fields/relationship/query/name=related_events', 'exclude_current_event', 10, 3 );
}

function exclude_current_event( $args, $field, $post ) {
    $args['post__not_in'] = array( $post );
    return $args;
}

/**
 * Validate whether reached maximum pickup CASE STUDY when creating new item
 */
add_action('admin_footer-post-new.php', function () {
    global $post;
    if ( 'case-study' == $post->post_type) {
        $menu_picked_up_args = array(
            'post_type' => 'case-study',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key'     => 'is_menu_picked_up',
                    'value'   => 1,
                    'compare' => '=',
                ),
            ),

        );
        $top_picked_up_args = array(
            'post_type' => 'case-study',
            'meta_query' => array(
                array(
                    'key'     => 'is_top_picked_up',
                    'value'   => 1,
                    'compare' => '=',
                ),
            ),

        );
        $menu_picked_up_case_studies = get_posts($menu_picked_up_args);
        $top_picked_up_case_studies = get_posts($top_picked_up_args);

        if (count($top_picked_up_case_studies) >= TOP_PICKED_UP_CASE_STUDY_NUMBER) {
            ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $('#publish').click(function() {
                        if ($('#acf-field_61ad773c8884d').is(':checked')) {
                            alert('トップページピックアップ最大を超えた。');
                            return false;
                        }
                    });
                });
            </script>
            <?php
        }
        if (count($menu_picked_up_case_studies) >= MENU_PICKED_UP_CASE_STUDY_NUMBER) {
            ?>
                <script type="text/javascript">
                    jQuery(document).ready(function ($) {
                        $('#publish').click(function() {
                            if ($('#acf-field_61ad773c8884e').is(':checked')) {
                                alert('グローバルナビゲーション最大を超えた。');
                                return false;
                            }
                        });
                    });
                </script>
            <?php
        }
    }
});

/**
 * Validate whether reached maximum pickup CASE STUDY when update item
 */
add_action('admin_footer-post.php', function () {
    global $post, $post_id;
    if ( 'case-study' == $post->post_type) {
        $menu_picked_up_args = array(
            'post_type' => 'case-study',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key'     => 'is_menu_picked_up',
                    'value'   => 1,
                    'compare' => '=',
                ),
            ),

        );
        $top_picked_up_args = array(
            'post_type' => 'case-study',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key'     => 'is_top_picked_up',
                    'value'   => 1,
                    'compare' => '=',
                ),
            ),

        );
        $menu_picked_up = get_posts($menu_picked_up_args);
        $top_picked_up = get_posts($top_picked_up_args);
        $is_menu_picked_up = get_field('is_menu_picked_up', $post_id) == 1;
        $is_top_picked_up = get_field('is_top_picked_up', $post_id) == 1;

        if ( ! $is_top_picked_up && (count($top_picked_up) >= TOP_PICKED_UP_CASE_STUDY_NUMBER) ) {
            ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $('#publish').click(function() {
                        if ($('#acf-field_61ad773c8884d').is(':checked')) {
                            alert('トップページピックアップ最大を超えた。');
                            return false;
                        }
                    });
                });
            </script>
            <?php
        }
        if ( ! $is_menu_picked_up && (count($menu_picked_up) >= MENU_PICKED_UP_CASE_STUDY_NUMBER) ) {
            ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $('#publish').click(function() {
                        if ($('#acf-field_61ad773c8884e').is(':checked')) {
                            alert('グローバルナビゲーション最大を超えた。');
                            return false;
                        }
                    });
                });
            </script>
            <?php
        }
    }
});

/**
 * Validate whether reached maximum pickup EVENT TAG when create new item
 */
add_action( 'pre_insert_term', function ( $term, $taxonomy )
{
    $count = 0;
    $tag_args = array(
        'taxonomy' => 'event_tag',
        'hide_empty' => false,
        'meta_query' => array(
            array(
                'key' => 'is_displayed',
                'value' => 1,
                'compare' => '=',
            )
        ),
    );
    $displayed_tags = get_tags($tag_args);
    $current_tag_status_field = $_POST['acf']['field_61ca7980f8373'];

    if ( $displayed_tags && ! is_wp_error( $displayed_tags ) ) {
        $count = count($displayed_tags);
    }
    if ( $count >= PICKED_UP_EVENT_TAG_NUMBER && $current_tag_status_field == 1) {
        return ( 'event_tag' === $taxonomy )
            ? new WP_Error( 'term_addition_blocked', __( 'ピックアップテーマ最大を超えた' ) )
            : $term;
    }
    return $term;
}, 10, 2 );

/**
 * Validate whether reached maximum pickup EVENT TAG when edit item
 */
add_action('admin_footer-term.php', function () {
    global $taxonomy, $term_id;
    if ( $taxonomy == 'event_tag' ) {
        $tag_args = array(
            'taxonomy' => 'event_tag',
            'hide_empty' => false,
            'meta_query' => array(
                array(
                    'key' => 'is_displayed',
                    'value' => 1,
                    'compare' => '=',
                )
            ),
        );
        $displayed_tag = get_tags($tag_args);
        $is_displayed = get_field('is_displayed', 'event_tag_' . $term_id) == 1;

        if ( ! $is_displayed && count($displayed_tag) >= PICKED_UP_EVENT_TAG_NUMBER) {
            ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $('form').submit(function() {
                        if ($('#acf-field_61ca7980f8373').is(':checked')) {
                            alert('ピックアップテーマ最大に超えた。');
                            return false;
                        }
                    });
                });
            </script>
            <?php
        }
    }
});

/**
 * Validate whether reached maximum pickup EVENT when creating new item
 */
add_action('admin_footer-post-new.php', function () {
    global $post;
    if ( 'event' == $post->post_type) {
        $top_picked_up_args = array(
            'post_type' => 'event',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key'     => 'is_top_picked_up',
                    'value'   => 1,
                    'compare' => '=',
                ),
            ),

        );
        $top_picked_up_events = get_posts($top_picked_up_args);

        if (count($top_picked_up_events) >= TOP_PICKED_UP_EVENT_NUMBER) {
            ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $('#publish').click(function() {
                        if ($('#acf-field_61d461a17078a').is(':checked')) {
                            alert('トップページピックアップ最大を超えた。');
                            return false;
                        }
                    });
                });
            </script>
            <?php
        }
    }
}, 20);

/**
 * Validate whether reached maximum pickup EVENT when update item
 */
add_action('admin_footer-post.php', function() {
    global $post, $post_id;
    if ( 'event' == $post->post_type) {
        $top_picked_up_args = array(
            'post_type' => 'event',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key'     => 'is_top_picked_up',
                    'value'   => 1,
                    'compare' => '=',
                ),
            ),

        );
        $top_picked_up = get_posts($top_picked_up_args);
        $is_top_picked_up = get_field('is_top_picked_up', $post_id) == 1;
        if ( ! $is_top_picked_up && (count($top_picked_up) >= 6) ) {
            ?>
            <script type="text/javascript">
                console.log(1)
                jQuery(document).ready(function ($) {
                    $('#publish').click(function() {
                        if ($('#acf-field_61d461a17078a').is(':checked')) {
                            alert('トップページピックアップ最大を超えた。');
                            return false;
                        }
                    });
                });
            </script>
            <?php
        }
    }
}, 20);

/**
 * Customize EVENT admin index screen
 **/
if (is_admin() && 'edit.php' == $pagenow && isset($_GET['post_type']) && 'event' == $_GET['post_type']) {
    add_filter('manage_event_posts_columns', 'primagest_set_custom_event_columns');
    add_filter('manage_edit-event_sortable_columns', 'primagest_set_event_custom_sortable_columns');
    add_action('manage_event_posts_custom_column', 'primagest_set_event_custom_columns_data', 30, 2);
    add_action('pre_get_posts', 'primagest_event_sort_custom_column_query', 30, 1);
}

function primagest_set_custom_event_columns($columns) {
    $columns['is_top_picked_up'] = __( 'TOP PICKUP', 'Primagest' );
    return $columns;
}

function primagest_set_event_custom_sortable_columns($columns) {
    $columns['is_top_picked_up'] = __( 'TOP PICKUP', 'Primagest' );
    return $columns;
}

function primagest_event_sort_custom_column_query( $query )
{
    $orderby = $query->get( 'orderby' );

    if ( __( 'TOP PICKUP', 'Primagest' ) == $orderby ) {

        $meta_query = array(
            'relation' => 'OR',
            array(
                'key' => 'is_top_picked_up',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key' => 'is_top_picked_up',
            ),
        );

        $query->set( 'meta_query', $meta_query );
        $query->set( 'orderby', 'meta_value' );
    }
}

function primagest_set_event_custom_columns_data( $column, $post_id ) {
    switch ( $column ) {
        case 'is_top_picked_up' :
            $is_picked_up_field =  get_field('is_top_picked_up', $post_id) ;
            if ( $is_picked_up_field && 1 == $is_picked_up_field ) {
                echo 'YES';
            }
            break;
        default :
            break;
    }
}

/**
 * Limit upload image size
 */
add_filter('wp_handle_upload_prefilter','primagest_validate_upload_image_size');

function primagest_validate_upload_image_size($file)
{
    $allowed_image_types = array('image/jpeg', 'image/png', 'image/gif', 'image/jpg');

    if (in_array($file['type'], $allowed_image_types)) {
        if ($file['size'] > MAX_UPLOAD_IMAGE_SIZE) {
            $file['error'] = $file['name'] .'は、このサイトのアップロードサイズ上限(5MB)を超えています。';
        }
    }

    return $file;
}

add_filter( 'upload_size_limit', 'primagest_validate_upload_file_size' );

function primagest_validate_upload_file_size( $bytes )
{
    return MAX_UPLOAD_FILE_SIZE;
}

/**
 * Force user to upload by media library when using block editor
 */
add_action('admin_head', 'primagest_remove_block_editor_upload_button');

function primagest_remove_block_editor_upload_button() {
    echo '<style>
        .components-form-file-upload .is-primary{
            display: none;
        } 
      </style>';
}

add_filter( 'admin_post_thumbnail_html', 'primagest_add_featured_image_instruction');

function primagest_add_featured_image_instruction( $html ) {
    if(get_post_type() === 'event') {
        $html .= '<p>サムネイル画像をアップロードし設定（推奨サイズ：横665px 縦349px）</p>';
    }
    return $html;
}

function primagest_trim_title($title){
    $max = 55;
    if(mb_strlen($title) > $max) {
        $title = mb_substr( $title, 0, $max ) . '...';
    }
    return $title;
}

//REST APIのユーザー無効化
function remove_rest_api_users( $endpoints ) {
	if ( isset( $endpoints['/wp/v2/users'] ) ) {
		unset( $endpoints['/wp/v2/users'] );
	}
	if ( isset( $endpoints['/wp/v2/users/(?P[\d]+)'] ) ) {
		unset( $endpoints['/wp/v2/users/(?P[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'remove_rest_api_users');

/**
 * Change message when deleting posts
 */
add_filter( 'bulk_post_updated_messages', function ( $bulk_messages, $bulk_counts ) {
    $bulk_messages['post']['trashed'] = _n( '%s 件の投稿を完全に削除しました。', '%s 件の投稿を完全に削除しました。', $bulk_counts['trashed'] );
    return $bulk_messages;
}, 10, 2 );



// コラム追加

function custom_post_type() {
	$labels = array(
		'name' => 'コラム',
		'add_new' => '新規コラム追加',
		'add_new_item' => '新規コラムを追加',
		'edit_item' => 'コラムを編集',
		'new_item' => '新規コラム',
		'view_item' => 'コラムを表示',
		'search_items' => 'コラムを検索',
		'not_found' =>  '投稿されたコラムはありません',
		'not_found_in_trash' => 'ゴミ箱にコラムはありません。',
	);
	$args = array(
		'label' => __('Column'),
		'labels' => $labels,
		'public' => true,
		'menu_position' => 4,
		'supports'=> array('title', 'thumbnail', 'excerpt', 'editor', 'author','column_fields') ,
		'menu_icon' => 'dashicons-welcome-write-blog',
		'has_archive' => 'column',
        'rewrite' => [ 'slug' => 'column', 'with_front' => false ],
	);
	register_post_type( 'column', $args);
}
add_action( 'init', 'custom_post_type' );


function new_post_type() {

    register_taxonomy(
        'column-category',
        'column',
        array(
        'label' =>  'カテゴリー',
        'labels' => array(
            'popular_items' => 'よく使うカテゴリー',
            'edit_item' => 'カテゴリーを編集',
            'add_new_item' => 'カテゴリーを追加',
            'search_items' =>  'カテゴリーを検索',
        ),
        'public' => true,
        'hierarchical' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'column/column-cat'),
        )
    );
    register_taxonomy(
        'column-tag',
        'column',
        array(
        'label' => 'タグ',
        'rewrite' => array( 'slug' => 'column-tag' ),
        'hierarchical' => false,
        'public' => true,
        'show_in_rest' => true,
        'update_count_callback' => '_update_post_term_count',
        )
    );

    }
    add_action('init', 'new_post_type');

    function myUrlRewrite(){
        add_rewrite_rule('column/column-cat/([^/]+)/?$', 'index.php?column-cat=$matches[1]', 'top');
        }
    add_action( 'init', 'myUrlRewrite' );
    
// カスタムフィールドの追加
add_action( 'admin_menu', 'add_custom_field' );
function add_custom_field() {
    add_meta_box( 'custom-item_eval', 'おすすめに設定する', 'create_item_eval', 'column', 'side' );
}

function create_item_eval() {
    $keyname = 'osusume';
    global $post;
    $get_value = get_post_meta( $post->ID, $keyname, true );

    $data = ['おすすめに設定する'];

    wp_nonce_field( 'action-' . $keyname, 'nonce-' . $keyname );

    foreach( $data as $d ) {
        $checked = '';
        if( $d === $get_value ) $checked = ' checked';
        echo '<label><input type="checkbox" name="' . $keyname . '" value="' . $d . '"' . $checked . '>' . $d . '</label>';
    }
}

add_action( 'save_post', 'save_custom_field' );
function save_custom_field( $post_id ) {
    $custom_fields = [ 'osusume'];

    foreach( $custom_fields as $d ) {
        if ( isset( $_POST['nonce-' . $d] ) && $_POST['nonce-' . $d] ) {
            if( check_admin_referer( 'action-' . $d, 'nonce-' . $d ) ) {

                if( isset( $_POST[$d] ) && $_POST[$d] ) {
                    update_post_meta( $post_id, $d, $_POST[$d] );
                } else {
                    delete_post_meta( $post_id, $d, get_post_meta( $post_id, $d, true ) );
                }
            }
        }

    }
}

function add_toc_content( $content ) {
	if ( is_single() ) {

		$shortcode = '[toc showcount="1"]';

		$pattern = '/<h2.*?>/i';
		if ( preg_match( $pattern, $content, $matches ) ) {
			$content = preg_replace( $pattern, $shortcode . $matches[0], $content, 1 );
		}
	}
	return $content;
}

add_filter( 'the_content', 'add_toc_content', 10 );

/**
 * 目次ショートコードです。
 *
 * @version 4.2.0
 */
class Toc_Shortcode {

	private $add_script = false;
	private $atts = array();

	public function __construct() {
		add_shortcode( 'toc', array( $this, 'shortcode_content' ) );
		add_action( 'wp_footer', array( $this, 'add_script' ), 999999 );
		add_filter( 'the_content', array( $this, 'change_content' ) );
	}

	function change_content( $content ) {
		$elements = wp_html_split( $content );
		$id = 1;
        $id2 = 1;
        $id3 = 1;
        $id4 = 1;
        $id5 = 1;
        $id6 = 1;
        $id7 = 1;
        $id8 = 1;
        $id9 = 1;
        $id10 = 1;
        $id11 = 1;
        $id12 = 1;
        $id13 = 1;
        $id14 = 1;
        $id15 = 1;
        $id16 = 1;
        $id17 = 1;
        $id18 = 1;
        $id19 = 1;
        $id20 = 1;
        $id21 = 1;
		foreach ( $elements as &$element ) {
			if ( 0 === strpos( $element, '<h' ) ) {
				if ( preg_match( '/<h[1-6].*?>/u', $element ) ) {
					if ( ! preg_match( '/<h[1-6](.*?) id="([^"]*)"/u', $element ) ) {
                        if ( preg_match( '/<h[2].*?>/u', $element ) ) {
                        $id2_n = $id2;
						$s = preg_replace( '/<(h[2])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h2">'.$id2_n.'.</span>', $element );
                        $id2++;
                        }elseif ( preg_match( '/<h[3].*?>/u', $element ) ) {
                            if($id2_n == 1){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id3.'.</span>', $element );
                                $id3++;
                            }elseif($id2_n == 2){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id4.'.</span>', $element );
                                $id4++;
                            }
                            elseif($id2_n == 3){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id5.'.</span>', $element );
                                $id5++;
                            }
                            elseif($id2_n == 4){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id6.'.</span>', $element );
                                $id6++;
                            }
                            elseif($id2_n == 5){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id7.'.</span>', $element );
                                $id7++;
                            }
                            elseif($id2_n == 6){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id8.'.</span>', $element );
                                $id8++;
                            }
                            elseif($id2_n == 7){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id9.'.</span>', $element );
                                $id9++;
                            }
                            elseif($id2_n == 8){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id10.'.</span>', $element );
                                $id10++;
                            }
                            elseif($id2_n == 9){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id11.'.</span>', $element );
                                $id11++;
                            }
                            elseif($id2_n == 10){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id12.'.</span>', $element );
                                $id12++;
                            }
                            elseif($id2_n == 11){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id13.'.</span>', $element );
                                $id13++;
                            }
                            elseif($id2_n == 12){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id14.'.</span>', $element );
                                $id14++;
                            }
                            elseif($id2_n == 13){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id15.'.</span>', $element );
                                $id15++;
                            }
                            elseif($id2_n == 14){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id16.'.</span>', $element );
                                $id16++;
                            }
                            elseif($id2_n == 15){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id17.'.</span>', $element );
                                $id17++;
                            }
                            elseif($id2_n == 16){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id18.'.</span>', $element );
                                $id18++;
                            }
                            elseif($id2_n == 17){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id19.'.</span>', $element );
                                $id19++;
                            }
                            elseif($id2_n == 18){
                                $s = preg_replace( '/<(h[3])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}><span class="number_h3">'.$id2_n.'-'.$id20.'.</span>', $element );
                                $id20++;
                            }
                        }elseif ( preg_match( '/<h[4].*?>/u', $element ) ) {
                            $s = preg_replace( '/<(h[4])(.*?)>/u', '<${1} id="toc' . $id . '" ${2}>', $element );
                        }
						if ( $element !== $s ) {
							$element = $s;
						}
					}
					$id++;
				}
                
			}
		}
		return join( $elements );
	}

    
	public function shortcode_content( $atts ) {
		global $post, $page;

		if ( ! isset( $post ) )
			return '';

		$this->atts = shortcode_atts( array(
			'id'        => '',
			'class'     => 'toc',
			'title'     => '目次',
			'toggle'    => true,
			// 'opentext'  => '開く',
			// 'closetext' => '閉じる',
			'close'     => false,
			'showcount' => 2,
			'depth'     => 0,
			'toplevel'  => 2,
			'scroll'    => 'smooth',
		), $atts );

		$this->atts['toggle'] = ( false !== $this->atts['toggle'] && 'false' !== $this->atts['toggle'] ) ? true : false;
		$this->atts['close'] = ( false !== $this->atts['close'] && 'false' !== $this->atts['close'] ) ? true : false;

		$content = $post->post_content;
		$content = function_exists( 'do_blocks' ) ? do_blocks( $content ) : $content;

		$split = preg_split( '/<!--nextpage-->/msuU', $content );
		$pages = array();
		$permalink = get_permalink( $post );

		if ( is_array( $split ) ) {
			$page_number = 0;
			$counter = 0;
			$counters = array( 0, 0, 0, 0, 0, 0 );
			$current_depth = 0;
			$prev_depth = 0;
			$top_level = intval( $this->atts['toplevel'] );
			if ( $top_level < 1 ) $top_level = 1;
			if ( $top_level > 6 ) $top_level = 6;
			$this->atts['toplevel'] = $top_level;
			$max_depth = ( ( $this->atts['depth'] == 0 ) ? 6 : intval( $this->atts['depth'] ) );

			$toc_list = '';

			foreach ( $split as $content ) {
				$headers = array();
				preg_match_all( '/<(h[1-6])(.*?)>(.*?)<\/h[1-6].*?>/u', $content, $headers );
				$header_count = count( $headers[0] );
				$page_number++;

				for ( $i = 0; $i < $header_count; $i++ ) {
					$depth = 0;
					switch ( $headers[1][$i] ) {
						case 'h1': $depth = 1 - $top_level + 1; break;
						case 'h2': $depth = 2 - $top_level + 1; break;
						case 'h3': $depth = 3 - $top_level + 1; break;
						case 'h4': $depth = 4 - $top_level + 1; break;
						case 'h5': $depth = 5 - $top_level + 1; break;
						case 'h6': $depth = 6 - $top_level + 1; break;
					}
					if ( $depth >= 1 && $depth <= $max_depth ) {
						if ( $current_depth == $depth ) {
							$toc_list .= '</li>';
						}
						while ( $current_depth > $depth ) {
							$toc_list .= '</li></ul>';
							$current_depth--;
							$counters[$current_depth] = 0;
						}
						if ( $current_depth != $prev_depth ) {
							$toc_list .= '</li>';
						}
						if ( $current_depth < $depth ) {
							$class = $current_depth == 0 ? ' class="toc-list"' : '';
							$style = $current_depth == 0 && $this->atts['close'] ? ' style="display: none;"' : '';
							$toc_list .= "<ul{$class}{$style}>";
							$current_depth++;
						}
						$counters[$current_depth - 1]++;
						$number = $counters[0];
						for ( $j = 1; $j < $current_depth; $j++ ) {
							$number .= '-' . $counters[$j];
						}
						$counter++;

						if ( preg_match( '/.*? id="([^"]*)"/u', $headers[2][$i], $m ) ) {
							$href = '#' . $m[1];
						} else {
							$href = '#toc' .  ( $i + 1 );
						}

						if ( $page != $page_number ) {
							if ( 1 == $page_number ) {
								$href = trailingslashit( $permalink ) . $href;
							} else {
								$href = trailingslashit( $permalink ) . $page_number . '/' . $href;
							}
						}

						$toc_list .= '<li' . ( $page !== $page_number ? ' class="other-page"' : '' ) . '>';
						$toc_list .= '<a href="' . esc_url( $href ) . '"><span class="contentstable-number">' . $number . '</span>' . strip_shortcodes( $headers[3][$i] ) . '</a>';

						$prev_depth = $depth;
					}
				}
			}

			while ( $current_depth >= 1 ) {
				$toc_list .= '</li></ul>';
				$current_depth--;
			}
		}

		$html = '';
		if ( $counter >= $this->atts['showcount'] ) {
			$this->add_script = true;

			$toggle = '';
			// if ( $this->atts['toggle'] ) {
			// 	$toggle = ' <span class="toc-toggle">[<a class="internal" href="javascript:void(0);">' . ( $this->atts['close'] ? $this->atts['opentext'] : $this->atts['closetext'] ) . '</a>]</span>';
			// }

			$html .= '<div' . ( $this->atts['id'] != '' ? ' id="' . $this->atts['id'] . '"' : '' ) . ' class="' . $this->atts['class'] . '">';
			$html .= '<p class="toc-title">' . $this->atts['title'] . $toggle . '</p>';
			$html .= $toc_list;
			$html .= '</div>' . "\n";
		}

		return $html;
	}

    
	public function add_script() {
		if ( ! $this->add_script ) {
			return false;
		}

		$var = wp_json_encode( array(
			// 'open_text' => isset( $this->atts['opentext'] ) ? $this->atts['opentext'] : '開く',
			// 'close_text' => isset( $this->atts['closetext'] ) ? $this->atts['closetext'] : '閉じる',
			'scroll' => isset( $this->atts['scroll'] ) ? $this->atts['scroll'] : 'smooth',
		) );

		?>
<script<?php echo current_theme_supports( 'html5', 'script' ) ? '' : " type='text/javascript'"; ?>>
var xo_toc = <?php echo $var; ?>;
let xoToc = () => {
  /**
   * スムーズスクロール関数
   */
  let smoothScroll = (target, offset) => {
    const targetRect = target.getBoundingClientRect();
    const targetY = targetRect.top + window.pageYOffset - offset;
    window.scrollTo({left: 0, top: targetY, behavior: xo_toc['scroll']});
  };

  /**
   * アンカータグにイベントを登録
   */
  const wpadminbar = document.getElementById('wpadminbar');
  const smoothOffset = (wpadminbar ? wpadminbar.clientHeight : 0) + 2;
  const links = document.querySelectorAll('.toc-list a[href^="#"]');
  for (let i = 0; i < links.length; i++) {
    links[i].addEventListener('click', function (e) {
      const href = e.currentTarget.getAttribute('href');
      const splitHref = href.split('#');
      const targetID = splitHref[1];
      const target = document.getElementById(targetID);

      if (target) {
        e.preventDefault();
        smoothScroll(target, smoothOffset);
      } else {
        return true;
      }
      return false;
    });
  }
  

  /**
   * 目次項目の開閉
   */
  const tocs = document.getElementsByClassName('toc');
  for (let i = 0; i < tocs.length; i++) {
    const toggle = tocs[i].getElementsByClassName('toc-toggle')[0].getElementsByTagName('a')[0];
    toggle.addEventListener('click', function (e) {
      const target = e.currentTarget;
      const tocList = tocs[i].getElementsByClassName('toc-list')[0];
      if (tocList.hidden) {
        target.innerText = xo_toc['close_text'];
      } else {
        target.innerText = xo_toc['open_text'];
      }
      tocList.hidden = !tocList.hidden;
    });
  }
};
xoToc();
</script><?php
	}

}

$toc = new Toc_Shortcode();



// 記事のPVを取得
function getPostViews($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if ($count=='') {
    delete_post_meta($postID, $count_key);
    add_post_meta($postID, $count_key, '0');
    // return "0 View";
    }
    // return $count.' Views';
}

  // 記事のPVをカウントする
function setPostViews($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if ($count=='') {
    $count = 0;
    delete_post_meta($postID, $count_key);
    add_post_meta($postID, $count_key, '0');
    } else {
    $count++;
    update_post_meta($postID, $count_key, $count);
    }
    // echo '';
    // echo 'console.log("postID: ' . $postID .'");';
    // echo 'console.log("カウント: ' . $count .'");';
    // echo '';
}
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);


function catch_that_image() {
    global $post, $posts;
    $first_img = '';
    ob_start();
    ob_end_clean();
    $output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
    $first_img = $matches [1] [0];
    if(empty($first_img)){
        $first_img = get_theme_file_uri()."/assets/img/column/img_column.png";
    }
return $first_img;
}

add_theme_support('post-thumbnails');

function select_to_radio_column_category() {
?>
    <script type="text/javascript">
    jQuery(function($) {
    $('#column-categorychecklist input[type=checkbox]').each(function() {
    $(this).replaceWith($(this).clone().attr('type', 'radio'));
    });
    
        $('#column-category-adder').hide();
    $('#column-category-tabs li:nth-of-type(2)').hide();
    });
    </script>
    <?php
    }
    add_action( 'admin_print_footer_scripts', 'select_to_radio_column_category' );
    
// global $wp_rewrite;
// $wp_rewrite->flush_rules(true);

/**
 * 一覧の最後のページが404になる既存不具合の修正（2026-12 dcWORKS）
 * テーマの一覧は1ページ10件だが、本体はURLの判定に表示設定の15件を使うため。
 */
function pgi_fix_archive_pagination( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }
    if ( $query->is_date() || $query->is_category() || $query->is_tax( 'column-category' ) ) {
        $query->set( 'posts_per_page', 10 );
    }
}
add_action( 'pre_get_posts', 'pgi_fix_archive_pagination' );