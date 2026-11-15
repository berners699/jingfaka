<?php if (!defined('THINK_PATH')) exit(); /*a:3:{s:84:"/www/wwwroot/admin.sss88.asia/application/templates/pc/index/land2//index/index.html";i:1646323578;s:86:"/www/wwwroot/admin.sss88.asia/application/templates/pc/index/land2/default_header.html";i:1646323578;s:86:"/www/wwwroot/admin.sss88.asia/application/templates/pc/index/land2/default_footer.html";i:1646323578;}*/ ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title><?php echo sysconf('site_name'); ?> - <?php echo sysconf('site_subtitle'); ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="keywords" content="<?php echo sysconf('site_keywords'); ?>" />
        <meta name="description" content="<?php echo sysconf('site_desc'); ?>" />
        <link rel="shortcut icon" href="<?php echo sysconf('browser_icon'); ?>" />
        <link href="/static/theme/landrick/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="/static/theme/landrick/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
        <link href="/static/theme/landrick/css/magnific-popup.css" rel="stylesheet" type="text/css" />             
        <link rel="stylesheet" href="/static/theme/landrick/css/owl.carousel.min.css"/> 
        <link rel="stylesheet" href="/static/theme/landrick/css/owl.theme.default.min.css"/>    
        <link href="/static/theme/landrick/css/land1.css" rel="stylesheet" type="text/css" id="theme-opt" />
        <link href="/static/theme/landrick/css/colors/default.css" rel="stylesheet" id="color-opt">
    </head>

    <body>
        <!-- Loader-->
<div id="preloader">
    <div id="status">
        <div class="spinner">
            <div class="double-bounce1"></div>
            <div class="double-bounce2"></div>
        </div>
    </div>
</div> 
<!-- Loader -->

<!-- Navbar STart -->
<header id="topnav" class="defaultscroll sticky">
    <div class="container">
        <!-- Logo container-->
        <div>
            <a class="logo" href="/">
                <img src="<?php echo sysconf('site_logo'); ?>" height="24" alt="">
            </a>
        </div>                 
        <div class="buy-button">

            <?php if(session('?merchant.user')): ?>
            <a href="/merchant">
                <div class="btn btn-primary login-btn-primary"  style="font-size: 13px;padding: 6px 20px;">商户中心</div>
                <div class="btn btn-light login-btn-light"  style="font-size: 13px;padding: 6px 20px;">商户中心</div>
            </a>
            <?php else: ?><a href="/login">
                <div class="btn btn-primary login-btn-primary"  style="font-size: 13px;padding: 6px 20px;">登录 / 注册</div>
                <div class="btn btn-light login-btn-light"  style="font-size: 13px;padding: 6px 20px;">登录 / 注册</div></a>
            <?php endif; ?>

        </div><!--end login button-->
        <!-- End Logo container-->
        <div class="menu-extras">
            <div class="menu-item">
                <!-- Mobile menu toggle-->
                <a class="navbar-toggle">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <!-- End mobile menu toggle-->
            </div>
        </div>

        <div id="navigation">
            <ul class="navigation-menu">
                <?php if(is_array($nav) || $nav instanceof \think\Collection || $nav instanceof \think\Paginator): $i = 0; $__LIST__ = $nav;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <li><a href="<?php echo $vo['url']; ?>" <?php if($vo['target']==1): ?>target="_blank"<?php endif; ?>><?php echo $vo['title']; ?></a></li>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
            <div class="buy-menu-btn d-none">
                <?php if(session('?merchant.user')): ?>
                <a href="/merchant" class="btn btn-primary">商户中心</a>
                <?php else: ?>
                <a href="/login" class="btn btn-primary">登录 / 注册</a>
                <?php endif; ?>
            </div><!--end login button-->
        </div><!--end navigation-->
    </div><!--end container-->
</header><!--end header-->
<!-- Navbar End -->


        <!-- Hero Start -->
        <section class="bg-half-260 d-table w-100" style="background: url('/static/theme/landrick/images/digital/home-bg.png') center center" id="home">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6">
                        <div class="title-heading mt-4">
                            <div class="alert alert-light alert-pills shadow" role="alert">
                                <span class="badge badge-pill badge-danger mr-1">v2.0</span>
                                <span class="content"> <?php echo sysconf('app_name'); ?> <span class="text-primary">轻松购物</span>，即买即发</span>
                            </div>
                            <h1 class="heading mb-3">为 <span class="text-primary">虚拟寄售</span>  <br> 量身打造的服务平台</h1>
                            <p class="para-desc text-muted"><?php echo sysconf('app_name'); ?>致力于解决虚拟商品的快捷寄售服务</p>
                            <div class="watch-video mt-4 pt-2">
                                <a href="/register" class="btn btn-pills btn-primary mb-2">快速入驻，成为商户 <i class="mdi mdi-chevron-right"></i></a>
                                <span class="watch text-dark mb-2 ml-2"><strong>全新售卡体验 !</strong></span>
                            </div>
                        </div>
                    </div><!--end col-->

                    <div class="col-lg-6 col-md-6 mt-4 pt-2 mt-sm-0 pt-sm-0">
                        <img src="/static/theme/landrick/images/digital/seo.gif" class="img-fluid" alt="">
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- Hero End -->


        <!-- Social Icons , features and testi Start -->
        <section class="section overflow-hidden">


            <div class="container mt-60 mt-60">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-md-6 col-12">
                        <div class="social-feature-left">
                            <img src="/static/theme/landrick/images/illustrator/inbox-cleanup.svg" class="img-fluid" alt="">
                        </div>
                    </div><!--end col-->

                    <div class="col-lg-7 col-md-6 col-12 mt-4 pt-2 mt-sm-0 pt-sm-0">
                        <div class="section-title ml-lg-4">
                            <p class="text-primary h2 mb-3"><i class="uil uil-airplay"></i></p>
                            <h4 class="title mb-3"><?php echo sysconf('app_name'); ?>平台 <br> <span class="text-primary">寄售</span> 服务项目</h4>
                            <p class="text-muted">注册成为商家,将卡密托管在平台,(软件注册码、游戏帐号、虚拟商品卡密等) 
                                为商家提供安全、便捷、绿色、稳定虚拟商品卡密自动交易服务</p>
                            <div class="mt-4">
                                <a href="/login" class="btn btn-primary">立即体验 <i class="mdi mdi-chevron-right"></i></a>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->

            <div class="container mt-100 mt-60">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-md-6 col-12 order-1 order-md-2">
                        <img src="/static/theme/landrick/images/illustrator/social.svg" class="img-fluid" alt="">
                    </div><!--end col-->

                    <div class="col-lg-7 col-md-6 col-12 order-2 order-md-1 mt-4 pt-2 mt-sm-0 pt-sm-0">
                        <div class="section-title mr-lg-4">
                            <p class="text-primary h2 mb-3"><i class="uil uil-layer-group"></i></p>
                            <h4 class="title mb-3">企业级专属发卡平台 <br> <span class="text-primary">业内首家提供代理货源的平台</span></h4>
                            <p class="text-muted">已为上万用户提供优质、稳定、便捷的虚拟商品卡密自动交易服务</p>
                            <ul class="list-unstyled text-muted">
                                <li class="mb-0"><span class="text-primary h5 mr-2"><i class="uim uim-check-circle"></i></span>平台成立两年,诚信经营深受客户好评</li>
                                <li class="mb-0"><span class="text-primary h5 mr-2"><i class="uim uim-check-circle"></i></span>为商家提供一站式虚拟商品在线购买及全自动发货</li>
                                <li class="mb-0"><span class="text-primary h5 mr-2"><i class="uim uim-check-circle"></i></span>平台系统功能齐全，支付即发卡，数万用户的信赖之选</li>
                            </ul>

                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->

            <div class="container mt-100 mt-60">
                <div class="row justify-content-center">
                    <div class="col-lg-2 col-md-2 col-6 text-center">
                        <img src="/static/theme/landrick/img/img_04.png" class="avatar avatar-ex-sm" alt="">
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 text-center">
                        <img src="/static/theme/landrick/img/img_05.png" class="avatar avatar-ex-sm" alt="">
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 text-center pt-5 pt-sm-0">
                        <img src="/static/theme/landrick/img/img_03.png" class="avatar avatar-ex-sm" alt="">
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 text-center pt-5 pt-sm-0">
                        <img src="/static/theme/landrick/img/img_07.png" class="avatar avatar-ex-sm" alt="">
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 text-center pt-5 pt-sm-0">
                        <img src="/static/theme/landrick/img/img_08.png" class="avatar avatar-ex-sm" alt="">
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 text-center pt-5 pt-sm-0">
                        <img src="/static/theme/landrick/img/img_06.png" class="avatar avatar-ex-sm" alt="">
                    </div>
                </div>
            </div>


            <div class="container mt-100 mt-60">
                <div class="row align-items-center">
                    <div class="col-lg-6 col--6 col-12">
                        <div class="row mr-lg-4" id="counter">
                            <div class="col-md-6 col-12">
                                <div class="row">
                                    <div class="col-12 mt-4 mt-lg-0 pt-2 pt-lg-0">
                                        <div class="card explore-feature border-0 rounded text-center bg-white shadow">
                                            <div class="card-body">
                                                <div class="icon rounded-circle shadow-lg d-inline-block">
                                                    <i data-feather="pen-tool" class="fea"></i>
                                                </div>
                                                <h5 class="mt-3 title">全新设计</h5>
                                                <p class="text-muted mb-0">全新首页/商户端/UI。</p>
                                            </div>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-12 mt-4 pt-2">
                                        <div class="card explore-feature border-0 rounded text-center bg-white shadow">
                                            <div class="card-body">
                                                <div class="icon rounded-circle shadow-lg d-inline-block">
                                                    <i data-feather="aperture" class="fea"></i>
                                                </div>
                                                <h5 class="mt-3 title">界面简约</h5>
                                                <p class="text-muted mb-0">一键操作，方便快捷。</p>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                </div><!--end Row-->
                            </div><!--end col-->

                            <div class="col-md-6 col-12">
                                <div class="row pt-lg-4 mt-lg-4">
                                    <div class="col-12 mt-4 pt-2">
                                        <div class="card explore-feature border-0 rounded text-center bg-white shadow">
                                            <div class="card-body">
                                                <div class="icon rounded-circle shadow-lg d-inline-block">
                                                    <i data-feather="smartphone" class="fea"></i>
                                                </div>
                                                <h5 class="mt-3 title">持续更新</h5>
                                                <p class="text-muted mb-0">系统持续更新，功能更完善。</p>
                                            </div>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-12 mt-4 pt-2">
                                        <div class="card explore-feature border-0 rounded text-center bg-white shadow">
                                            <div class="card-body">
                                                <div class="icon rounded-circle shadow-lg d-inline-block">
                                                    <i data-feather="message-circle" class="fea"></i>
                                                </div>
                                                <h5 class="mt-3 title">页面丰富</h5>
                                                <p class="text-muted mb-0">轻松购买，即买即发。</p>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                </div><!--end Row-->
                            </div><!--end col-->
                        </div><!--end Row-->
                    </div><!--end col-->

                    <div class="col-lg-6 col--6 col-12 mt-4 pt-2 mt-lg-0 pt-lg-0">
                        <div class="section-title ml-lg-4">
                            <p class="text-primary h2 mb-3"><i class="uil uil-apps"></i></p>
                            <h4 class="title mb-3">我们的核心优势</h4>
                            <p class="text-muted">数万用户的信赖之选，提供便捷、绿色、安全、快速的销售和购买体验</p>
                            <div class="mt-4">
                                <a href="/login" class="btn btn-primary">立即体验 <i class="mdi mdi-chevron-right"></i></a>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->

            <div class="container mt-100 mt-60">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-md-6 col-12 order-1 order-md-2">
                        <div class="social-feature-right">
                            <img src="/static/theme/landrick/images/social/social.svg" class="img-fluid" alt="">
                        </div>
                    </div><!--end col-->

                    <div class="col-lg-7 col-md-6 col-12 order-2 order-md-1 mt-4 pt-2 mt-sm-0 pt-sm-0">
                        <div class="section-title mr-lg-4">
                            <p class="text-primary h2 mb-3"><i class="uil uil-cube"></i></p>
                            <h4 class="title mb-3"><?php echo sysconf('app_name'); ?> <br> <span class="text-primary">平台公告</span></h4>
                            <p class="text-muted">我们将一些重要信息公布于此，您可以再此了解最新动态</p>
                            <div class="d-inline-block">
                                <div class="pt-3 d-flex align-items-center border-top">
                                    <i data-feather="message-square" class="fea icon-md text-primary"></i>
                                    <div class="content ml-4">
                                        <h6 class="mb-0">掌握平台最新资讯</h6>
                                        <a href="/company/notice" class="text-primary">即刻进入，了解详情 <i class="mdi mdi-arrow-right"></i></a> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->


            <div class="container mt-100 mt-60">
                <div class="rounded bg-primary p-lg-5 p-4">
                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <div class="section-title text-md-left text-center">
                                <h4 class="title mb-3 text-white title-dark">为虚拟寄售量身打造的服务平台</h4>
                                <p class="text-white-50 mb-0">网站交互简约直观优化购物体验 24小时监控订单资金无忧

                                </p>
                            </div>
                        </div><!--end col-->

                        <div class="col-md-4 mt-4 mt-sm-0">
                            <div class="text-md-right text-center">
                                <a href="/register" class="btn btn-light">立即入驻，成为商户 </a>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div>
            </div><!--end container-->

        </section><!--end section-->


        <!-- Social Icons , features and testi End -->

        <!-- Footer Start -->
<footer class="footer bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-12 mb-0 mb-md-4 pb-0 pb-md-2">
                <a href="#" class="logo-footer">
                    <img src="<?php echo sysconf('site_logo'); ?>" height="28" alt="">
                </a>
                <p><a class="text-muted" href="http://beian.miit.gov.cn/"><?php echo sysconf('site_info_icp'); ?></a></p>
                <p> 版权所有 防盗版必究. </p>
                <ul class="list-unstyled social-icon social mb-0 mt-4">
                    <li class="list-inline-item"><a href="javascript:void(0)" class="rounded"><i data-feather="facebook" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item"><a href="javascript:void(0)" class="rounded"><i data-feather="instagram" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item"><a href="javascript:void(0)" class="rounded"><i data-feather="twitter" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item"><a href="javascript:void(0)" class="rounded"><i data-feather="linkedin" class="fea icon-sm fea-social"></i></a></li>
                </ul><!--end icon-->
            </div><!--end col-->

            <div class="col-lg-2 col-md-4 col-12 mt-4 mt-sm-0 pt-2 pt-sm-0">
                <h4 class="text-dark footer-head">快速通道</h4>
                <ul class="list-unstyled footer-list mt-4">
                    <li><a href="/merchant" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 个人中心</a></li>
                    <li><a href="/register" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 快速开店</a></li>
                    <li><a href="/orderquery" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 订单查询</a></li>
                    <li><a href="/complaintquery" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 投诉查询</a></li></ul>
            </div><!--end col-->

            <div class="col-lg-3 col-md-4 col-12 mt-4 mt-sm-0 pt-2 pt-sm-0">
                <h4 class="text-dark footer-head">帮助中心</h4>
                <ul class="list-unstyled footer-list mt-4">
                    <li><a href="/company/notice" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 最新公告</a></li>
                    <li><a href="/index/index/content/id/20.html" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 免责声明</a></li>
                    <li><a href="/company/faq" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 使用帮助</a></li>
                    <li><a href="/index/index/content/id/13.html" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 用户协议</a></li>
                    <li><a href="/company/contact" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 联系我们</a></li>
                </ul>
            </div><!--end col-->

            <div class="col-lg-3 col-md-4 col-12 mt-4 mt-sm-0 pt-2 pt-sm-0">
                <h4 class="text-dark footer-head">联系我们</h4>
                <form>
                    <ul class="list-unstyled footer-list mt-4">
                        <li><a href="http://wpa.qq.com/msgrd?v=3&uin=<?php echo sysconf('site_info_qq'); ?>&Site=" target="_blank" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> QQ客服：<?php echo sysconf('site_info_qq'); ?> </a></li>
                        <li><a href="#" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 电话：<?php echo sysconf('site_info_tel'); ?> </a></li>
                        <li><a href="#" class="text-muted"><i class="mdi mdi-chevron-right mr-1"></i> 工作时间：8:30 ~ 23:00</a></li>
                    </ul>
                </form>
            </div><!--end col-->
        </div><!--end row-->
    </div><!--end container-->
</footer><!--end footer-->
<footer class="footer footer-bar">
    <div class="container text-center">
        <div class="text-sm">
            <p class="mb-0"> <?php echo sysconf('site_info_copyright'); ?></p>
        </div>
        <!--end col-->

    </div><!--end container-->
</footer><!--end footer-->
<!-- Footer End -->


<!-- Back to top -->
<a href="#" class="btn btn-icon btn-soft-primary back-to-top"><i data-feather="arrow-up" class="icons"></i></a>
<!-- Back to top -->
<script>
    (function () {
        var bp = document.createElement('script');
        var curProtocol = window.location.protocol.split(':')[0];
        if (curProtocol === 'https') {
            bp.src = 'https://zz.bdstatic.com/linksubmit/push.js';
        } else {
            bp.src = 'http://push.zhanzhang.baidu.com/push.js';
        }
        var s = document.getElementsByTagName("script")[0];
        s.parentNode.insertBefore(bp, s);
    })();
</script>

        <!-- javascript -->
        <script src="/static/theme/landrick/js/jquery-3.5.1.min.js"></script>
        <script src="/static/theme/landrick/js/bootstrap.bundle.min.js"></script>
        <script src="/static/theme/landrick/js/jquery.easing.min.js"></script>
        <script src="/static/theme/landrick/js/scrollspy.min.js"></script>
        <!-- SLIDER -->
        <script src="/static/theme/landrick/js/owl.carousel.min.js "></script>
        <script src="/static/theme/landrick/js/owl.init.js "></script>
        <!-- Magnific Popup -->
        <script src="/static/theme/landrick/js/jquery.magnific-popup.min.js"></script> 
        <script src="/static/theme/landrick/js/magnific.init.js"></script> 
        <!-- counter -->
        <script src="/static/theme/landrick/js/counter.init.js"></script>
        <!-- Icons -->
        <script src="/static/theme/landrick/js/feather.min.js"></script>
        <script src="/static/theme/landrick/js/bundle.js"></script>
        <!-- Main Js -->
        <script src="/static/theme/landrick/js/app.js"></script>
    </body>
</html>