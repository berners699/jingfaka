<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:92:"/www/wwwroot/admin.sss88.asia/application/templates/mobile/merchant/default/goods/index.html";i:1716844048;s:85:"/www/wwwroot/admin.sss88.asia/application/templates/mobile/merchant/default/base.html";i:1716844038;}*/ ?>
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
        <div class="card-body p-3">
            <!-- Search Form Wrapper-->
            <div class="search-form-wrapper">

                <div class="row">
                    <div class="col-5">
                        <a href="<?php echo url('goods_category/index'); ?>" class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                            <i class="bx bx-grid-alt me-1"></i>分类列表
                        </a>
                    </div>
                    <div class="col-5">
                        <a href="<?php echo url('goods/add'); ?>" class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                            <i class="bx bx-plus me-1"></i>添加商品
                        </a>
                    </div>
                    <div class="col-2">
                        <a href="<?php echo url('goods/trash'); ?>" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center">
                            <i class="bx bx-trash-alt fs-5"></i>
                        </a>
                    </div>
                </div>

                <form class="mb-3 pb-4 mt-2" action="" method="get">

                    <div class="input-group mb-2  input-group-sm">
                        <span class="input-group-text input-group-sm">商品分类</span>
                        <select name="cate_id" class="form-select  form-select-sm">
                            <option value="" <?php if(\think\Request::instance()->get('cate_id')==''): ?>selected<?php endif; ?>>全部分类</option>
                            <?php foreach($categorys as $v): ?>
                            <option value="<?php echo htmlentities($v['id']); ?>" <?php if(\think\Request::instance()->get('cate_id')==$v['id']): ?>selected<?php endif; ?>><?php echo $v['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="input-group mb-2  input-group-sm">
                        <span class="input-group-text input-group-sm">商品类型</span>
                        <select name="type" class="form-select  form-select-sm">
                            <option value="" <?php if(\think\Request::instance()->get('type')==''): ?>selected<?php endif; ?>>全部类型 </option>
                            <option value="1" <?php if(\think\Request::instance()->get('type')==1): ?>selected<?php endif; ?>>普通商品 </option>
                            <option value="2" <?php if(\think\Request::instance()->get('type')==1): ?>selected<?php endif; ?>>代理商品 </option>
                        </select>
                    </div>
                    <div class="input-group mb-2  input-group-sm">
                        <span class="input-group-text input-group-sm" id="basic-addon1">商品名称</span>
                        <input type="text" class="form-control form-control-sm" name="name" value="" maxlength="30" placeholder="商品名称">
                    </div>
                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit">
                        <i class="bx bx-search me-2"></i>查询
                    </button>
                </form>
            </div>

            <?php foreach($goodsList as $v): ?>

            <div class="single-search-result mb-3 border-bottom pb-3 order-wrap">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="text-truncate mb-0 float-left d-inline">商品名称:&nbsp;&nbsp;<?php echo $v['name']; ?></h6>
                    <?php if($v['status']==1): ?>
                    <span onclick="change_status('<?php echo $v['id']; ?>', 0)" class="badge rounded-pill bg-success float-end">上架中</span>
                    <?php else: ?>
                    <span onclick="change_status('<?php echo $v['id']; ?>', 1)" class="badge rounded-pill bg-danger float-end">已下架</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>商品价格：</span>
                        <span><?php echo $v['price']; ?>元</span>
                    </div>
                    <div class="order-wrap-text">
                        <span>库存卡：</span>
                        <span>
                            <span class="fw-bold"><?php echo $v['cards_stock_count']; ?></span>张 
                            <?php if($v->cards_stock_count==0): ?>
                            <span class="text-danger ms-1">缺货</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-1 justify-content-between">
                    <div class="order-wrap-text">
                        <span>已卖出：</span>
                        <span><span class="fw-bold"><?php echo $v['cards_sold_count']; ?></span>张</span>
                    </div>
                </div>

                <div class="goods-warp d-flex align-items-center mt-1 justify-content-end">
                    <a class="me-1" href="javascript:void(0);" onclick="$.x_show('商品链接', '<?php echo url('goods/link',['id'=>$v['id']]); ?>', '90%');"><span class="goods-warp-btn">链接</span></a>
                    <a class="me-1" href="<?php echo url('goods_card/add',['goods_id'=>$v['id']]); ?>"><span class="goods-warp-btn">加卡</span></a>
                    <a class="me-1" href="<?php echo url('goods/edit',['id'=>$v['id']]); ?>"><span class="goods-warp-btn">编辑</span></a>
                    <a href="javascript:void(0);" onclick="del(this, '<?php echo $v['id']; ?>')"><span class="goods-warp-btn goods-warp-btn-delete" >删除</span></a>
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


    function del(obj, id)
    {
        $.confirm({
            title: '确定删除吗？',
            content: '删除的商品将进入回收站！',
            type: 'red',
            typeAnimated: true,
            buttons: {
                tryAgain: {
                    text: '确定',
                    btnClass: 'btn-red',
                    action: function () {
                        var loading = layer.load(1, {shade: [0.1, '#fff']});
                        $.post("<?php echo url('goods/del'); ?>", {
                            id: id
                        }, function (res) {
                            if (res.code != 1) {
                                $.alert(res.msg);
                            } else {
                                $.alert("删除成功");
                                setTimeout(function () {
                                    location.reload();
                                }, 200);
                            }
                        });
                    }
                },
                cancel: {
                    text: '取消'
                }
            }
        });
    }



    function change_status(id, status)
    {
        $.post("<?php echo url('goods/changeStatus'); ?>", {
            id: id,
            status: status
        }, function (res) {
            location.reload();
        });
    }

</script>

    </body>
</html>