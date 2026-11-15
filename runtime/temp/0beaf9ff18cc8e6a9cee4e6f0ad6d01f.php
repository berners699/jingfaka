<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:91:"/www/wwwroot/admin.sss88.asia/application/templates/mobile/merchant/default/cash/index.html";i:1716844048;s:85:"/www/wwwroot/admin.sss88.asia/application/templates/mobile/merchant/default/base.html";i:1716844038;}*/ ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="theme-color" content="#0134d4">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
        <!-- Title-->
        <title>商户面板 - <?php echo sysconf('site_name'); ?></title>
        <meta name="keywords" content="<?php echo sysconf('site_keywords'); ?>" />
        <meta name="description" content="<?php echo sysconf('site_desc'); ?>" />
        <link rel="shortcut icon" href="<?php echo sysconf('browser_icon'); ?>" />

        <!-- CSS Libraries-->
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/bootstrap.min.css">
        <link rel="stylesheet" href="/static/merchant/default/libs/jquery-confirm/css/jquery-confirm.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/animate.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/owl.carousel.min.css">
        <link rel="stylesheet" href="/static/merchant/default/css/icons.min.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/magnific-popup.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/ion.rangeSlider.min.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/apexcharts.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/css/style.css">
        <link rel="stylesheet" href="/static/merchant/mobile_default/layer/theme/default/layer.css" id="layuicss-layer">
        
        
        <script>
            document.onkeydown = function () {
                if (window.event && window.event.keyCode == 123) {
                    event.keyCode = 0;
                    event.returnValue = false;
                }
            }
        </script>
    </head>
    <body>
        <!-- Preloader-->
        <div class="preloader d-flex align-items-center justify-content-center" id="preloader">
            <div class="spinner-grow text-primary" role="status">
                <div class="sr-only">Loading...</div>
            </div>
        </div>
        <!-- Header Area-->
        <div class="header-area" id="headerArea">
            <div class="container">
                <!-- Paste your Header Content from here-->
                <!-- Header Content-->
                <div class="header-content header-style-two  position-relative d-flex align-items-center justify-content-between">
                    <!-- Back Button-->
                    <div class="back-button">
                        <a href="javascript:history.go(-1)">
                            <svg width="32" height="32" viewbox="0 0 16 16" class="bi bi-arrow-left-short" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"></path>
                            </svg>
                        </a>
                    </div>
                    <!-- Page Title-->
                    <div class="page-heading">
                        <h6 class="mb-0"><?php echo $_title; ?></h6>
                    </div>
                    <!-- Navbar Toggler-->
                    <div class="navbar--toggler affanNavbarToggler">
                        <div class="span-wrap"><span class="d-block"></span><span class="d-block"></span><span class="d-block"></span></div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Sidenav Black Overlay-->
        <div class="sidenav-black-overlay"></div>

        <!-- Side Nav Wrapper-->
        <div class="sidenav-wrapper" id="sidenavWrapper">
            <!-- Go Back Button-->
            <div class="go-back-btn" id="goBack">
                <svg class="bi bi-x" width="24" height="24" viewbox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M11.854 4.146a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708-.708l7-7a.5.5 0 0 1 .708 0z"></path>
                <path fill-rule="evenodd" d="M4.146 4.146a.5.5 0 0 0 0 .708l7 7a.5.5 0 0 0 .708-.708l-7-7a.5.5 0 0 0-.708 0z"></path>
                </svg>
            </div>
            <!-- Sidenav Profile-->
            <div class="sidenav-profile">
                <div class="sidenav-style1"></div>
                <!-- User Thumbnail-->
                <div class="user-profile"><img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $_user['qq']; ?>&s=100&t=" alt=""></div>
                <!-- User Info-->
                <div class="user-info">
                    <h6 class="user-name mb-0"><?php echo $_user['username']; ?></h6><span><?php echo $_user['mobile']; ?></span>
                </div>
            </div>
            <!-- Sidenav Nav-->
            <ul class="sidenav-nav ps-0">
                <li>
                    <a href="<?php echo url('index/index'); ?>">
                        <i class="bx bx-home-alt fs-4 me-3"></i>主页
                    </a>
                </li>

                <li> 
                    <a href="<?php echo url('user/loginlog'); ?>">
                        <i class="bx bx-shield fs-4 me-3"></i>登录日志
                    </a>
                </li>

                <li> 
                    <a href="<?php echo url('user/moneylog'); ?>">
                        <i class="bx bx-dollar-circle fs-4 me-3"></i>流水日志
                    </a>
                </li>

                <li> 
                    <a href="<?php echo url('user/password'); ?>">
                        <i class="bx bx-edit-alt fs-4 me-3"></i>修改密码
                    </a>
                </li>

                <li> 
                    <a href="https://qm.qq.com/q/McduA4ZWA8"></i>平台客服
                    </a>
                </li>

                <li> 
                    <a href="/logout">
                        <i class="bx bx-log-out fs-4 me-3"></i>退出登录
                    </a>
                </li>
            </ul>
            <!-- Social Info-->
            <div class="social-info-wrap">
                <a href="#"><i class="bx bx-bulb"></i></a>
                <a href="#"><i class="bx bx-bookmark-minus"></i></a>
                <a href="#"><i class="bx bx-heart"></i></a>
            </div>
            <!-- Copyright Info-->
            <div class="copyright-info">
                <p>&copy; <?php echo sysconf('site_info_copyright'); ?></p>
            </div>
        </div>

        <div class="page-content-wrapper py-3">
            

<div class="container">
    <div class="card">
        <div class="card-body  p-3">
            <!-- Search Form Wrapper-->
            <div class="search-form-wrapper">
                <div class="row">
                    <div class="col-12">
                        <a href="<?php echo url('cash/apply'); ?>" class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                            <i class="bx bx-plus me-1"></i>申请结算
                        </a>
                    </div>
                </div>
            </div>

            <div class="divider border-light"></div>
            <?php foreach($cashs as $v): ?>
            <div class="single-search-result mb-3 border-bottom pb-3 order-wrap">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="text-truncate mb-0 float-left d-inline">提现时间:&nbsp;&nbsp;<?php echo date("Y-m-d H:i:s",$v['create_at']); ?></h6>
                    <?php switch($v['status']): case "0": ?><span class="badge rounded-pill bg-light float-end">审核中</span><?php break; case "1": ?><span class="badge rounded-pill bg-success float-end">提现成功</span><?php break; case "2": ?><span class="badge rounded-pill bg-danger float-end">审核未通过</span><?php break; endswitch; ?>
                </div>
                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>提现金额：</span>
                        <span><?php echo $v['money']; ?></span>
                    </div>
                    <div class="order-wrap-text">
                        <span>手续费：</span>
                        <span><?php echo $v['fee']; ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>实际到账：</span>
                        <span><?php echo $v['actual_money']; ?></span>
                    </div>
                    <div class="order-wrap-text">
                        <span>结算时间：</span>
                        <span><?php if($v['status']==1): ?><?php echo date("Y-m-d H:i:s",$v['complete_at']); endif; ?></span>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>       

            <nav aria-label="Page navigation">
                <?php echo $page; ?>
            </nav>
        </div>
    </div>
</div>


        </div>
        <!-- Footer Nav-->
        <div class="footer-nav-area" id="footerNav">
            <div class="container px-0">
                <!-- Paste your Footer Content from here-->
                <!-- Footer Content-->
                <div class="footer-nav position-relative shadow-sm footer-style-two">
                    <ul class="h-100 d-flex align-items-center justify-content-between ps-0">
                        <li>
                            <a href="<?php echo url('order/index'); ?>">
                                <i class='bx bx-detail fs-2'></i>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo url('goods/index'); ?>">
                                <i class='bx bx-archive fs-2'></i>
                            </a>
                        </li>
                        <li class="active">
                            <a href="<?php echo url('index/index'); ?>">
                                <svg width="22" height="22" viewBox="0 0 16 16" class="bi bi-house" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M2 13.5V7h1v6.5a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V7h1v6.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5zm11-11V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z"></path>
                                <path fill-rule="evenodd" d="M7.293 1.5a1 1 0 0 1 1.414 0l6.647 6.646a.5.5 0 0 1-.708.708L8 2.207 1.354 8.854a.5.5 0 1 1-.708-.708L7.293 1.5z"></path>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo url('complaint/index'); ?>">
                                <i class='bx bx-conversation fs-2'></i>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo url('cash/index'); ?>">
                                <i class='bx bx-wallet fs-2'></i>
                            </a>
                        </li>
                    </ul>
                    <!-- # Footer Two Layout End-->
                </div>
            </div>
        </div>
        <!-- All JavaScript Files-->
        <script src="/static/merchant/mobile_default/js/bootstrap.bundle.min.js"></script>
        <script src="/static/merchant/mobile_default/js/jquery.min.js"></script>
        <script src="/static/merchant/mobile_default/js/waypoints.min.js"></script>
        <script src="/static/merchant/mobile_default/js/jquery.easing.min.js"></script>
        <script src="/static/merchant/mobile_default/js/wow.min.js"></script>
        <script src="/static/merchant/mobile_default/js/owl.carousel.min.js"></script>
        <script src="/static/merchant/mobile_default/js/jquery.counterup.min.js"></script>
        <script src="/static/merchant/mobile_default/js/jquery.countdown.min.js"></script>
        <script src="/static/merchant/mobile_default/js/imagesloaded.pkgd.min.js"></script>
        <script src="/static/merchant/mobile_default/js/isotope.pkgd.min.js"></script>
        <script src="/static/merchant/mobile_default/js/jquery.magnific-popup.min.js"></script>
        <script src="/static/merchant/mobile_default/js/dark-mode-switch.js"></script>
        <script src="/static/merchant/mobile_default/js/ion.rangeSlider.min.js"></script>
        <script src="/static/merchant/mobile_default/js/jquery.dataTables.min.js"></script>
        <script src="/static/merchant/default/libs/layer/layer.js"></script>
        <script src="/static/merchant/default/libs/jquery-confirm/js/jquery-confirm.js"></script>
        <script src="/static/merchant/mobile_default/js/active.js?t=20210504"></script>
        <script src="/static/merchant/mobile_default/js/clipboard.js"></script>
        <!-- PWA-->
        <script>
            var menuflag = false;
            $(".footer-nav ul a").each(function () {
                if (window.location.href == this.href)
                {
                    menuflag = true;
                }
            });
            var menuflag = false;
            $(".footer-nav ul a").each(function () {
                if (menuflag)
                {
                    var e = window.location.href;
                } else {
                    var e = window.location.href.split(/[?#]/)[0];
                }
                this.href == e && ($(this).parent().addClass("on"));
            });
        </script>

        <?php if(!(empty($common_announce) || (($common_announce instanceof \think\Collection || $common_announce instanceof \think\Paginator ) && $common_announce->isEmpty()))): ?>
        <script>
            $(document).ready(function () {
                location.href = "<?php echo url('merchant/index/notice',['article_id'=>$common_announce['id']]); ?>";
            });
        </script>
        <?php endif; ?>
        


    </body>
</html>