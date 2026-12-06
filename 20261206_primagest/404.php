<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package primagest
 */

get_header();
?>

<body class="page-404">
<div class="container">
<?php
require get_template_directory() . '/inc/custom-header.php';
?>
    <div class="main">
        <div class="inner">
            <h4 class="error--ttl">
                大変申し訳ありませんが、該当ページが<br class="only-sp">ございません。<br class="only-pc">
                <a href="/">トップページ</a>へご案内します。
            </h4>
            <p class="error--txt02">
                このページをブックマーク登録されていた方は、<br>
                お手数ですがブックマークの変更を<br class="only-sp">お願いいたします。
            </p>
            <h2 class="error--h2">株式会社プリマジェスト</h2>
            <p class="error--txt02">
                なお、このページは5秒後に自動的に<br class="only-sp">ジャンプします。
            </p>
            <p class="error--note">※自動的にジャンプしない場合は、<br class="only-sp">上記のリンクをクリックして下さい。</div>
    </div>

    <script>
        setTimeout(function(){
            window.location.href = '/';
        }, 5000);
    </script>

<?php
get_footer();


