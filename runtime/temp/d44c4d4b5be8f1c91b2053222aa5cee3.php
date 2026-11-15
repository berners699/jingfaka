<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:92:"/www/wwwroot/admin.sss88.asia/application/templates/mobile/merchant/default/order/index.html";i:1716844048;s:85:"/www/wwwroot/admin.sss88.asia/application/templates/mobile/merchant/default/base.html";i:1716844038;}*/ ?>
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

                <form class="mb-3 pb-4" action="" method="get">
                    <div class="input-group mb-2 input-group-sm">
                        <span class="input-group-text input-group-sm" id="basic-addon1">支付渠道</span>
                        <select name="paytype" class="form-select form-select-sm">
                            <option value="" <?php if(\think\Request::instance()->get('paytype')==''): ?>selected<?php endif; ?>>全部方式</option>
                            <?php foreach($pay_product as $k => $v): ?>
                            <option value="<?php echo htmlentities($v['id']); ?>" <?php if(\think\Request::instance()->get('paytype')==$v['id']): ?>selected<?php endif; ?>><?php echo $v['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group mb-2  input-group-sm">
                        <span class="input-group-text input-group-sm">支付状态</span>
                        <select class="form-select  form-select-sm" name="status">
                            <option value="" <?php if(\think\Request::instance()->get('status')==''): ?>selected<?php endif; ?>>全部状态</option>
                            <option value="1" <?php if(\think\Request::instance()->get('status')=='1'): ?>selected<?php endif; ?>>已付款</option>
                            <option value="0" <?php if(\think\Request::instance()->get('status')=='0'): ?>selected<?php endif; ?>>未付款</option>
                            <option value="2" <?php if(\think\Request::instance()->get('status')=='2'): ?>selected<?php endif; ?>>已关闭</option>
                            <option value="3" <?php if(\think\Request::instance()->get('status')=='3'): ?>selected<?php endif; ?>>已退款</option>
                        </select>
                    </div>
                    <div class="input-group mb-2  input-group-sm">
                        <span class="input-group-text input-group-sm" id="basic-addon1">订单编号</span>
                        <input type="hidden" value="0" name="type">
                        <input class="form-control  form-control-sm" name="keywords" type="search" placeholder="请输入订单编号" value="<?php echo htmlentities((\think\Request::instance()->get('keywords') ?: '')); ?>">
                    </div>
                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit">
                        <i class="bx bx-search me-2"></i>查询
                    </button>
                </form>
            </div>



            <?php foreach($orders as $v): ?>     
            <div class="single-search-result mb-3 border-bottom pb-3 order-wrap">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="text-truncate mb-0 float-left d-inline">订单编号:&nbsp;&nbsp;<?php echo $v['trade_no']; ?></h6>

                    <?php if($v['status']==1): ?>
                    <span class="badge rounded-pill bg-success float-end"><?php echo $v['status_text']; ?></span>
                    <?php elseif($v['status']==0): ?>
                    <span class="badge rounded-pill bg-danger float-end"><?php echo $v['status_text']; ?></span>
                    <?php if($v['channel']['is_custom']==1): ?>
                    <a href="javascript:void(0);" onclick="notify(this, '<?php echo $v['id']; ?>')">补发</a>
                    <?php endif; else: ?>
                    <span class="badge rounded-pill bg-light float-end"><?php echo $v['status_text']; ?></span>
                    <?php endif; ?>

                </div>
                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>订单时间：</span>
                        <span><?php echo date("Y-m-d H:i:s",$v['create_at']); ?></span>
                    </div>
                    <div class="order-wrap-text">
                        <span>支付方式：</span>
                        <span><?php echo get_paytype_name($v['paytype']); ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>产品名称：</span>
                        <span><?php echo $v['goods_name']; ?>(<span class="red"><?php echo $v['quantity']; ?></span>张)</span>
                    </div>

                </div>


                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>联系方式：</span>
                        <span><?php echo $v['contact']; ?></span>
                    </div>
                </div>


                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>销售价格：</span>
                        <span><?php echo $v['total_price']; ?></span>
                    </div>
                    <div class="order-wrap-text">
                        <span>订单类型：</span>
                        <span>
                            <?php if($v['is_proxy'] ==1): ?>
                            <span class="text-warning">对接订单</span>
                            <?php elseif($v['is_cross'] ==1): ?>
                            <span class="text-success">跨平台订单</span>
                            <?php else: ?>
                            <span class="text-primary">普通订单</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>取卡密码：</span>
                        <span><?php echo (isset($v['take_card_password']) && ($v['take_card_password'] !== '')?$v['take_card_password']:"未设置"); ?></span>
                    </div>
                    <div class="order-wrap-text">
                        <a href="<?php echo url('order/signQuery',['id'=>$v['id']]); ?>">查看详情<i class="bx bx-right-arrow-alt"></i></a>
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
        
<script>
    function notify(e, id)
    {
        layer.confirm('确认要设置这个订单已支付吗？该操作不可恢复', function (index) {
            var loading = layer.load(1, {shade: [0.1, '#fff']});
            $.ajax({
                url: "<?php echo url('order/notify'); ?>",
                type: 'post',
                data: {id: id},
                success: function (res) {
                    layer.close(loading);
                    if (res.code == 1) {
                        layer.msg(res.msg, {icon: 1, time: 3000});
                        setTimeout(function () {
                            location.reload();
                        }, 3000);
                    } else {
                        layer.msg(res.msg, {icon: 2, time: 3000});
                    }
                }
            });
        });
    }
</script>

    </body>
</html>