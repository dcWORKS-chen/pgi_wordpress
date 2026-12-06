<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package primagest
 */

?>
<div class="footer">
    <div class="footer__top">
        <a href="/contact/form.html" target="_blank" class="contact-link"></a>
        <div class="inner">
            <h2 class="footer__title">CONTACT US</h2>
            <div class="footer__top--main">
                <div class="footer__top--nav">
                    <ul>
                        <li><a href="/aboutus/">ABOUT US</a></li>
                        <li class="footer__toggle">
                            <span class="footer__toggle--link">OUR SERVICES</span>
                            <ul class="footer__nav--sub footer__toggle--main">
                                <li>
                                    <ul>
                                        <li><a href="/service/dx-bpr/">- DX×BPR</a></li>
                                        <li><a href="/service/digital-bpo/">- Digital×BPO×IDP</a></li>
                                        <li><a href="/service/ai-auto/">- AI×自動化</a></li>
                                        <li><a href="/service/document-management/">- ペーパレス×文書管理</a></li>
                                        <li><a href="/service/finance-reform/">- 金融×業務改革</a></li>
                                        <li><a href="/service/remote-work/">- リモートワーク支援</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="footer__top--nav">
                    <ul>
                        <li><a href="/">ホーム</a></li>
                        <li><a href="/news/">ニュース</a></li>
                        <li><a href="/site-map/">サイトマップ</a></li>
                    </ul>
                </div>
                <div class="footer__top--nav">
                    <ul>
                        <li class="footer__toggle">
                            <span class="footer__toggle--link"><a href="/solution" class="solution-link" data-active="tab1">ソリューション</a></span>
                            <ul class="footer__nav--sub footer__toggle--main">
                                <li>
                                    <ul>
                                        <li><a href="/solution/" class="solution-link" data-active="tab1">- 業界から探す</a></li>
                                        <li><a href="/solution/" class="solution-link" data-active="tab2">- 課題から探す</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="footer__toggle">
                            <span class="footer__toggle--link"><a href="/product/">製品情報</a></span>
                            <ul class="footer__nav--sub footer__nav--sub--menu footer__toggle--main">
                                <li>
                                    <ul class="footer__nav--sub--list">
                                        <li><a href="/product/#software">ソフトウェア</a></li>
                                        <li><a href="/product/soft-digitalization/">- デジタライゼーション</a></li>
                                        <li><a href="/product/soft-image-workflow/">- イメージワークフローソリューション</a></li>
                                        <li><a href="/product/soft-brms/">- ルールマネジメントソリューション</a></li>
                                        <li><a href="/product/soft-archive/">- アーカイブソリューション</a></li>
                                        <li><a href="/product/soft-scanner-option/">- スキャナオプション</a></li>

                                    </ul>
                                </li>
                                <li>
                                    <ul class="footer__nav--sub--list">
                                        <li><a href="/product/#hardware">ハードウェア</a></li>
                                        <li><a href="/product/hard-scanner/">- スキャナ・ソータ</a></li>
                                        <li><a href="/product/hard-sota/">- ソータ</a></li>
                                        <li><a href="/product/hard-inserter/">- 封入封かん機</a></li>
                                        <li><a href="/product/hard-letter-opener/">- 開封機</a></li>
                                        <li><a href="/product/hard-postage-meter/">- 郵便料金計器</a></li>
                                        <li><a href="/product/hard-judgment/">- 真がん判定装置</a></li>
                                        <li><a href="/product/hard-paperjogger/">- ペーパージョガー</a></li>
                                    </ul>
                                </li>
                                <!-- <li>
                                    <ul class="footer__nav--sub--list">
                                        <li><a href="/product/soft-old-software/">ソフトウェア（旧製品）</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <ul class="footer__nav--sub--list">
                                        <li><a href="/product/hard-old-hardware/">ハードウェア（旧製品）</a></li>
                                    </ul>
                                </li> -->
                            </ul>
                        </li>


                    </ul>
                </div>
                <div class="footer__top--nav">
                    <ul>
                        <li><a href="/case/">導入事例</a></li>
                        <li><a href="<?php echo home_url('/column/'); ?>">DXコラム</a></li>
                        <li><a href="/event/">イベント</a></li>
                        <!-- <li class="footer__toggle">
                            <span class="footer__toggle--link"><a href="/event/">イベント</a></span>
                            <ul class="footer__nav--sub footer__toggle--main">
                                <li>
                                    <ul>
                                        <li><a href="/event/#tab2-active" class="event-tab2">- セミナー</a></li>
                                        <li><a href="/event/#tab3-active" class="event-tab3">- フォーラム</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li> -->
                        <li><a href="/support/">サポートサービス</a></li>
                    </ul>
                </div>
                <div class="footer__top--nav">
                    <ul>
                        <li class="footer__toggle">
                            <span class="footer__toggle--link"><a href="/company/">会社情報</a></span>
                            <ul class="footer__nav--sub footer__toggle--main">
                                <li>
                                    <ul>
                                        <li><a href="/company/#anchor01">- 会社概要</a></li>
                                        <li><a href="/company/#anchor02">- 代表挨拶</a></li>
                                        <li><a href="/company/#anchor03">- 企業理念・行動規範</a></li>
                                        <li><a href="/company/#anchor05">- 沿革</a></li>
                                        <li><a href="/company/#anchor04">- 会社基本方針</a></li>
                                        <li><a href="/company/#anchor06">- 事業所一覧・MAP</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="footer__toggle">
                            <span class="footer__toggle--link"><a href="/recruit/">採用情報</a></span>
                            <ul class="footer__nav--sub footer__toggle--main">
                                <li>
                                    <ul>
                                        <li><a href="/recruit/newgrads/">- 新卒採用</a></li>
                                        <li><a href="/recruit/career/">- キャリア採用</a></li>
                                        <li><a href="/recruit/barrierfree/">- 障がい者採用</a></li>
                                    </ul>
                                </li>
                            </ul>
                            <ul class="footer__nav--lang only-pc">
                                <li><a href="https://www.primagest.co.jp/english/" target="_blank"><img src="/img/common/nav/footer_en_btn.png" alt=""></a></li>
                                <li><a href="https://www.primagest.co.jp/chinese/" target="_blank"><img src="/img/common/nav/footer_zh_btn.png" alt=""></a></li>
                            </ul>
                        </li>
                    </ul>


                    <ul class="footer__nav--sp-lang only-sp">
                        <li><a href="https://www.primagest.co.jp/english/" target="_blank"><img src="/img/common/nav/sp_footer_en_btn.png" alt=""></a></li>
                        <li><a href="https://www.primagest.co.jp/chinese/" target="_blank"><img src="/img/common/nav/sp_footer_zh_btn.png" alt=""></a></li>
                    </ul>
                </div>
                <!-- <ul class="footer__top--nav-bottom">
                    <li><a href="#">個人保護に関する基本方針</a></li>
                    <li><a href="#">反社会的勢力に対する基本方針</a></li>
                </ul> -->
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="footer__bottom--brand only-sp">
            <div class="footer__bottom--brand--menu ">
                <div class="item">
                    <ul>
                        <li><a href="/company/security/">情報セキュリティへの取り組み</a></li>
                        <li><a href="/company/security/#section2">個人情報保護に関する基本方針</a></li>
                        <li><a href="/company/iso-9001/">品質方針</a></li>
                        <li><a href="/company/sdgs/">SDGsとESGの取り組み</a></li>
                        <li><a href="/company/dx/">DXの取り組み</a></li>
                        <li><a href="/company/actionplan/">一般事業主行動計画</a></li>
                        <li><a href="/company/haken/">労働者派遣事業に関わる情報</a></li>
                        <li><a href="/company/antisocial/">反社会勢力に対する基本方針</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer__bottom--left">
            <div class="footer__bottom--logo"><img src="/img/common/footer_logo.png" alt=""></div>
            <p class="footer__bottom--txt">本サイトに記載されている、各社の商品名、社名等は、各社の商標または登録商標です。<br>本サイトで使用されている図版、ビデオなどの表現方法は説明用のもので、実際のものと異なる場合があります。</p>
        </div>
        <div class="footer__bottom--brand">
            <div class="footer__bottom--brand--menu only-pc">
                <div class="item">
                    <ul>
                        <li><a href="/company/security/">情報セキュリティへの取り組み</a></li>
                        <li><a href="/company/security/#section2">個人情報保護に関する基本方針</a></li>
                        <li><a href="/company/iso-9001/">品質方針</a></li>
                        <li><a href="/company/sdgs/">SDGsとESGの取り組み</a></li>
                    </ul>
                    <ul>
                        <li><a href="/company/dx/">DXの取り組み</a></li>
                        <li><a href="/company/actionplan/">一般事業主行動計画</a></li>
                        <li><a href="/company/haken/">労働者派遣事業に関わる情報</a></li>
                        <li><a href="/company/antisocial/">反社会勢力に対する基本方針</a></li>
                    </ul>
                </div>
            </div>
            <ul>
                <li><a href="https://privacymark.jp/" target="_blank"><img src="/img/common/footer_logo1.png" alt=""></a></li>
                <li><a href="/company/security/"><img src="/img/common/footer_logo2.svg" alt=""></a></li>
                <li><a href="/company/security/"><img src="/img/common/footer_logo3.svg" alt=""></a></li>
            </ul>
        </div>
        <p class="footer__bottom--copyright">© Primagest , Inc. All Rights Reserved.</p>
    </div>
</div>
</div>
<?php wp_footer(); ?>

</body>
</html>
