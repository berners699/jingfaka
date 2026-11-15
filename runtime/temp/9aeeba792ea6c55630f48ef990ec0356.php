<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:79:"/www/wwwroot/admin.sss88.asia/application/templates/pc/shop/default//index.html";i:1646323578;s:79:"/www/wwwroot/admin.sss88.asia/application/templates/pc/shop/default/layout.html";i:1748443524;}*/ ?>
﻿<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!-- CSS -->
        <link rel="stylesheet" href="/static/app/theme/default/css/bootstrap-reboot.min.css">
        <link rel="stylesheet" href="/static/app/theme/default/css/bootstrap-grid.css">
        <link rel="stylesheet" href="/static/app/theme/default/css/pc_main.css?v=1">
        <title><?php if($shop['shop_name']): ?><?php echo $shop['shop_name']; ?> - <?php endif; ?><?php echo sysconf('site_name'); ?></title>
        <meta name="keywords" content="<?php echo sysconf('site_keywords'); ?>" />
        <meta name="description" content="<?php echo sysconf('site_desc'); ?>" />
        <link rel="shortcut icon" href="<?php echo sysconf('browser_icon'); ?>" />

        <link href="/static/app/css/nyro.css" rel="stylesheet" type="text/css">
        <script src="/static/app/js/jquery.min.js"></script>
        <script src="/static/app/js/nyro.js"></script>
        <script src="/static/app/theme/default/js/bootstrap.bundle.min.js"></script>
        <script src="/static/app/layer/layer.js"></script>
        <script src="/static/app/theme/default/js/woodyapp.js"></script>
        <script>
            var user_popup_message = '';
            var is_display = '0';
            var userid = "<?php echo $shop['id']; ?>";
            var cateid = 0;
            var static_url = '__PUBLIC__';
            var dis_pwd_content = '<div style="padding:10px;color:#cc3333;line-height:24px"><p style="float:left;font-size:14px;font-weight:bold;color:blue;">访问密码：</p><div style="float:right; font-size:14px; padding-left:20px;"><a href="#" style="color:#0064ff;text-decoration:none;display:inline-block;<?php if(isset($goods)): ?>display:none;<?php endif; ?>background:url(/static/app/images/x.png) left no-repeat;padding-left:15px;" class="nyroModalClose" onclick="closeNyro()">关闭</a></div><p style="clear:both;font-size:12px;font-weight:bold;color:red;"><input type="password" name="pwdforbuy" class="input" maxlength="20"> <input type="submit"  onclick="verify_pwdforbuy()" id="verify_pwdforbuy" style="font-size:12px;padding:3px 3px" value="验证密码"> <span id="verify_pwdforbuy_msg" style="display:none"><img src="/static/app/images/load.gif"> 正在验证...</span><ul><li>1.本商品购买设置了安全密码</li><li>2.只有成功验证密码后才能继续购买</li></ul></p></div>';
            var goodid = "<?php echo (isset($goods['id']) && ($goods['id'] !== '')?$goods['id']:0); ?>";
            var is_contact_limit = '<?php echo (isset($goods['contact_limit']) && ($goods['contact_limit'] !== '')?$goods['contact_limit']:""); ?>';
            var is_contact_limit_default = '<?php echo (isset($goods['contact_limit']) && ($goods['contact_limit'] !== '')?$goods['contact_limit']:""); ?>';
            var limit_quantity_tip = '无法修改购买数量，是因为本商品限制了购买数量。';
            var notice = "<?php echo $shop['shop_notice']; ?>";
            /* <?php if(!isset($goods)): ?> */

            function closeNyro() {
                $('[name="goodid"]').val('');
                $('[name="goodid"]').change();
            }

            /* <?php endif; ?> */

        </script>
    </head>
    <body>

<style>
            .bangz_box {
                position: fixed;
                left: 0;
                top: 100px;
                z-index: 45;
            }
            .bangz_box .item {
                padding: 10px;
                background: linear-gradient(45deg,#3798f7,#3369ff);
                box-shadow: 0 0.093333rem 0.133333rem 0 rgb(54 144 248 / 23%);
                border-radius: 0 7px 7px 0;
                margin-top: 25px;
            }
            .bangz_box .item:first-child {
                background: linear-gradient(45deg,#fd0b27,#ff4a4a);
                box-shadow: 0 7px 10px 0 rgb(255 113 19 / 23%);
            }
            .bangz_box .item:nth-child(2) {
                background: linear-gradient(45deg,#f737e8,#3369ff);
                box-shadow: 0 0.093333rem 0.133333rem 0 rgb(54 144 248 / 23%);
            }
            .bangz_box .item a{
                text-decoration: none;
                text-align: center;
                color:#FFF
            }
            .bangz_box span{
                margin-left: 5px;
                font-weight: 600;
                font-size: 14px;
                color: #fff;
            }
        </style>
        <div class="bangz_box">
            <div class="item">
                <a href="/complaint">
                    <span>投诉商家</span>
                </a>
            </div>
            <div class="item">
                <a href="//wpa.qq.com/msgrd?v=1&uin=<?php echo $shop['qq']; ?>&site=&menu=yes" target="_blank"> 
                    <span>卖家客服</span>
                </a>
            </div>

            <?php if($shop['qqqun']!=""): ?>
            <div class="item">
                <a href="<?php echo removeXSS(htmlspecialchars_decode($shop['qqqun'])); ?>" target="_blank"> 
                    <span>商家Q群</span>
                </a>
            </div>
            <?php endif; ?>
        </div> 




        <!-- header -->
        <header class="header">
            <div class="container">
                <div class="row">
                    <div class="col-12 d-flex align-items-center justify-content-between">

                        <div class="header_left d-flex align-items-center">

                            <div class="header_logo">
                                <img src="/static/app/theme/default/img/shop_img.png"  alt="LOGO">
                                <?php echo $shop['shop_name']; ?>
                            </div>

                            <div class="online-btn"><svg class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="6561" data-spm-anchor-id="a313x.7781069.0.i5" width="16" height="16"><path d="M877.714286 170.666667v585.142857H575.463619l-282.526476 196.851809V755.809524H146.285714V170.666667h731.428572z m-97.52381 97.523809H243.809524v390.095238h146.651428l-0.024381 107.568762L544.841143 658.285714H780.190476V268.190476z m-365.714286 121.904762a73.142857 73.142857 0 1 1 0 146.285714 73.142857 73.142857 0 0 1 0-146.285714z m195.04762 0a73.142857 73.142857 0 1 1 0 146.285714 73.142857 73.142857 0 0 1 0-146.285714z" p-id="6562" fill="#ffffff"></path></svg><span>客服QQ：<?php echo $shop['qq']; ?></span></div>

                            <?php if($shop['website']!=""): ?>
                            <span class="header_splt"></span>
                            <a class="header_link" href="<?php echo $shop['website']; ?>">官方网站</a>
                            <?php endif; ?>

                        </div>

                        <div class="header_right d-flex align-items-center">
                            <a class="header_button" href="/orderquery">
                                <svg  class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"  width="22" height="22"><path d="M455.253333 657.92c117.76 0 213.333333-95.573333 213.333334-213.333333s-95.573333-213.333333-213.333334-213.333334-213.333333 95.573333-213.333333 213.333334 95.573333 213.333333 213.333333 213.333333z m229.76-22.4l169.813334 169.813333c16.64 16.64 16.64 43.733333 0 60.373334-16.64 16.64-43.733333 16.64-60.373334 0l-172.8-172.8c-47.573333 32-104.746667 50.56-166.4 50.56-164.906667 0-298.666667-133.76-298.666666-298.666667s133.76-298.666667 298.666666-298.666667 298.666667 133.76 298.666667 298.666667c0 72.32-25.813333 138.88-68.906667 190.72z"  fill="#ffffff"></path></svg>
                                <span>订单查询</span>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </header>
        <!-- end header -->


        <form name="p" id="payform" method="post" action="/pay/order" target="_blank" class="nyroModal" autocomplete="off">
            <section class='section details__section section--first  section--last'>
                <div class="container" style="margin-bottom:16px">
                    <div class="row">
                        <div class="col-12">
                            <div class="section__title-wrap">
                                <h2 class="section__title section__title--pre">商家信息</h2>
                            </div>
                        </div>
                        <div class="col-12">
                            <hr class="mt-4">
                            <div class="mt-3" style="display:flex;align-items: center; ">
                                
                                
                                <div style="display:flex;align-items: center">
                                    <img style="width:16px;height: 16px;margin-right: 4px" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADIBAMAAABfdrOtAAAAAXNSR0IArs4c6QAAABhQTFRFAAAAKHT7KHL7KHD3KHL7KHL7KHL7KHL7HVMqJQAAAAd0Uk5TAEDfIHS/n6G+W6wAAAP2SURBVHja7dzPb9owFAfwtKHsmk2VeoXCxnVLi7iiicrXbpqWK9JUcR0h4H9/CeNHSPLsZ7/36MW+Lt2XT5w4tuM4itxKvHj7vUgi0XKvq5L/kcyYai2ecswoU+ZSGfHkFKK3UiEPulZGMhk39Qydf5WHCFEuIUKUBkSE0oSIUFoQAUobIkDpgLBTuiDslE4IM6UbwkwBIKwUCMJKASGMFBjCSDFA2CgmCIHy9LFelDFEDy8OxkY+Z5pQvqC6GN81sQztGZ80uVg7ZX16hrVTFmcMIbowh9xplrI0hmQ8IYV0jexrJfFtQFzKQP5sab2DM3pcGaYW7ZYtRMO3yge+ELhSFF/IWr7eTXfKhC8Evrz4MuAxZcwYkvs9zENICAkhISSEhJAQ4lB+xPfiIVUXKJUOSRodEYmQ/x3GlWxI0hzeCIQcer4z0ZDkCiHr9qggZx9oHYehK8RQ64EIiRHzYDdUyB1i1EiFNMZQI3kIQCFDVvbZSTKkjxjLs0M6KPyQDoovpIAhLYo3ZG6axGpQRCANChnSQ0wWkSHKPpMvBbmgiEFqFDlIjSIIOVG8IUvMmThQfCE7XJUOSBNQS1yV7ijT8zvstTknzG4usdfmyH/iEQ2pjuxJQ6q3A7fSkKpSPGe1Xx1ai4FnvW9dmr018LThhJTNz0Qc4hviBCkvEvjfPmc8kPJww40aKwskxl7uE8PDIp6YITNsSGb6tSkHpPy9UEhrAZw3pAxRxrpNGSB6A/2cXQRRnCH6L/TMOv5XKR1SNth983xVi7JtL4q0jy5iy7gjhSCZy1NBGToZbYoHZAPeC+enUtqdnTlUCVyB8y5K7g7ZmjqZRRfFA7Ixdpc7KLnHWookcqQM3N8Sry09/xaFAMFTCBA0hQTBUkgQBOXQ3aRA7JSqWR/SICgKGQJSxmcKGQLPW5woDBA75RsdYqdEDBA7hQECUxLfFWCJwyKfyxWHKxIER6FCUBQqBEOhQ8Bx09AD4vwm6DQx5gBxf900cl9k5h5yoLjMkHi8OBs5r5bzCNlTnKZ6fF4Bli1YrKRD9GLhNgkTVhaEkBASQkJICAkhqBDOheLbayx5373v4v2ML6S4xgcVGzBkxhfyKv0BVX2+RPRGucaHR8V7f0LF9nmTcaeJFU/G2vjt3FT62tq3kUq62rlqJbfu/TGVPln78kLNQO378fyTcqrGqE9yq+p/qhfLtVBcHOz7mXSPcN/hi/K/75gobFvVKHmIkcK4546ShxgorJsHKXkISGHeBUnJQwAK+3ZOSh7SSRHYl0rJQzooIhtsKXlIiyK0U5iSh1xScrEtz1LMIIdazv3LcSRX4hf5jKpT9jZ5/DV3/KN/JwWBYj3G9eEAAAAASUVORK5CYII=" >
                                    商家认证：<span style="color:#3369ff;font-weight: 600">已认证</span>
                                </div>
                                
                                
                                
                                
                                
                                
                                
                                
                                
                            <div style="display:flex;align-items: center;margin-left: 16px">
                                    <img style="width:18px;height: 18px;margin-right: 4px" src="data:image/png;base64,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">
                                    信誉保证金：<span style="color:red;font-weight: 600"><?php echo $shop['deposit_money']; ?></span> 元
                                </div>
                                                                <div style="display:flex;align-items: center;margin-left: 16px">
                                    <img style="width:16px;height: 16px;margin-right: 4px" src="data:image/png;base64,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">
                                    开店时间：<?php echo date("Y-m-d H:i:s",$shop['create_at']); ?></div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class='container'>
                    
                    <div class="row category">
    <style>
        .section__title{
            padding-left: 15px;
        }
        .section__title2{
            font-size: 14px;

        }
        .search{
            display: flex;
            flex-direction: row;
            align-items: center;
        }
        .search .input {
            height: 40px;
            width: 400px;
            background: #fff;
            border: 1px solid #f0f0f0;
            -webkit-box-shadow: 0 4px 10px 0 rgba(135,142,154,.07);
            box-shadow: 0 4px 10px 0 rgba(135,142,154,.07);
            border-radius: 4px;
            overflow: hidden;
            margin-right: 16px;
        }
        .search .input input {
            display: inline-block;
            width: 100%;
            padding: 0 20px;
            height: 100%;
            font-weight: 500;
            border: none;
        }
        .search_button{
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            width: 100px;
            height: 32px;
            background-color: #3369ff;
            border-radius:16px;
            background: linear-gradient(0deg,#2a62ff,#4e7dff);
            box-shadow: 0 5px 6px 0 rgba(73,105,230,.22);
            color: #ffffff;
            cursor: pointer;
            font-size:14px
        }
    </style>

    <div class="col-12">
        <div class="section__title-wrap">
            <h2 class="section__title section__title2">商品搜索</h2>
        </div>
    </div>

    <div class="col-12">
        <div class="section__title-wrap search">
            <div class="input">
                <input name="keywords" class="keywords" type="text" placeholder="输入关键词搜索商品">
            </div>
            <div class="search_button" href="/orderquery">
                <svg class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" width="22" height="22"><path d="M455.253333 657.92c117.76 0 213.333333-95.573333 213.333334-213.333333s-95.573333-213.333333-213.333334-213.333334-213.333333 95.573333-213.333333 213.333334 95.573333 213.333333 213.333333 213.333333z m229.76-22.4l169.813334 169.813333c16.64 16.64 16.64 43.733333 0 60.373334-16.64 16.64-43.733333 16.64-60.373334 0l-172.8-172.8c-47.573333 32-104.746667 50.56-166.4 50.56-164.906667 0-298.666667-133.76-298.666666-298.666667s133.76-298.666667 298.666666-298.666667 298.666667 133.76 298.666667 298.666667c0 72.32-25.813333 138.88-68.906667 190.72z" fill="#ffffff"></path></svg>
                <span>商品查询</span>
            </div>
        </div>
    </div>
    <!-- content wrap -->
    <div class="col-12 col-lg-12">
        <input name="cateid" id="cateid" type="hidden">
        <input name="types" id="types" type="hidden" value="shop">
        <div class="row category_list" style="max-height: 420px;overflow-x: auto;">

            
        </div>
    </div>
    <!-- end content wrap -->
</div>

                    
<div class="row category">
    <div class="col-12">
        <div class="section__title-wrap">
            <h2 class="section__title">商品分类</h2>
        </div>
    </div>
    <!-- content wrap -->
    <div class="col-12 col-lg-12">
        <input name="cateid" id="cateid" type='hidden'/>
        <div class="row category_list">

            <?php foreach($categorys as $k=>$v): ?>
            <div class="category_box col-auto cursor-pointer <?php if($k==0): ?>active<?php endif; ?>" data-cateid="<?php echo $v['id']; ?>">
                <div class="card">
                    <div class="card__title pb-0">
                        <h3><?php echo $v['name']; ?></h3>
                    </div>
                    <div class="card__content">
                        <span class="card__s_cateremark">共<?php echo $v['count']; ?>种商品</span>
                    </div>
                    <img class="lite_img" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADQAAAAzCAYAAADYfStTAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyFpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNi1jMTQyIDc5LjE2MDkyNCwgMjAxNy8wNy8xMy0wMTowNjozOSAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIiB4bWxuczp4bXBNTT0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL21tLyIgeG1sbnM6c3RSZWY9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZVJlZiMiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIENDIChXaW5kb3dzKSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDpFQTBERUY0RjU0RjMxMUU5QjQ3MEU0Njc2QjREODc5MyIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDpFQTBERUY1MDU0RjMxMUU5QjQ3MEU0Njc2QjREODc5MyI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkVBMERFRjRENTRGMzExRTlCNDcwRTQ2NzZCNEQ4NzkzIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOkVBMERFRjRFNTRGMzExRTlCNDcwRTQ2NzZCNEQ4NzkzIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+YsrVHwAABMNJREFUeNrkmgtv3EQUhe3x7CZtXm2TSCzQhwglhQIS/P9fgUBJStMWKKS0gTZN06YbP7hXfINGlsfxrr3eJox0tFHWHt8z99zHzDouiiLqaAwFi4IVwZLgqmBBMBAYrskFZ4L3greCE8Gx4FQw7sKIuCUhNfSaYB0s65yCppO6a98I/gKvIN4rISWyKfiYz4SVz1ssjHoyE7wQ/MFn3gehDcEdPGKQSle6jZFujreeCA5nRUgf9LlgxN9dEgkR02ccCB42jbGmhK4LtomXDPQxEqBxtSd42QWhjwT3yFjpDL1S560EDz0gvqYmpEH/JZPmPZJIiU9TShxq7K7g97rsEhojyEQ9kxlTw5KSGpwN97BtIkLr3Gh6lFhB6ldjvxPc4n9F6RqDbetNCV0hAQx7Cv7Ck5hm0a/pNm5R48rqyLBtG1vPJaSTrvGQWY+c5yiBrwSfEa/aGlnBFm1UWhFja9haS2gEzhpILWtRi2IvY2oW/QZv+CUhpZW663URVfIchQhZ3GwaJIEzHrJeofMmZN5zv67wfaSTVcyTemWjqEgSBpttFSG98UaDipwiA9X695AaTxAv2lmvCr5FUnUlwdWfY/6uyog3sP0/r0Ss1ifneKbg+00MWcOYbbYCb5inTqIFte0LFiUkWVdMlcjP9HUJ/6+KQ7X9T1WOI3SN9mZcQ0YnvC24Sdfgrl3CwJ+QYlJxr8tMd7g/QXYhrxR0BI9YLBsg4+R/HQ4vDBdu1MRBznd3vQA9K7l9A7Jl+eSQWUWiNz0jQg1pild2keeghoy/aGpDbJlkoyZNu4x0XCPJDGNPaEuc9mMktoVXs5oCP6QJ3aUJNYG4CcW1chhaJLNY87AYl/9KNrrtea1cwbeQyHPaly2v4ofmt9z7G9uEt5CbtDgrhyWLHIoGqdag6SUyS1YhzUVScUK8bLJ6WU28qPz2BU+ZY2HK2qb3rGq3fZ/ilDd07QqF8ErFPbFHbliz3XAL9IpFclnMtDzfODCsatNhiaV9DI0rVslf+SLgFUOs/QgZ25KMG4t2ChcnxMgyMZJWxFPIKwPS9T6E8nNq16SSW7ATZJKyrJ5AalRTU8qnOn97hXLgtyxdbdmndbUlLe+RJFYgFQfIxCzAY2rLtIF/7mKbaLrdaMEKa93Z8QpgKIvtUF/GXDerTWNmWm7ihsjnsdf9+hLTLPYDNcZMIe+JCVmkcrXFvmaAwSq9TzE6pxA/8rYK8YzJxK45Pe1gohgvLVOf9mku4w6zWJNxaomDtsMQK7t46GXPRNw4UUKvO5JDzJ6omBMZff5rg4dOOyKVzKC2NCWjHE7crweHczKkq2HhMHYHiYcd9VLzGgYOhSNxNMdAbjsG2H7kn/qM2Y+YC+qdp+6MwyfwjOZxeIHIDLH5WdW5XEp1zy+Ip4zXkaRVhHQcgD5albZpeuDZG4UIRRxUHH3gadxi48Mqt5XHO/Y54x6642mLt9uLvWtCKGJLsBc4N5i31NSmB9gYNSUU0S3vNLiuzyQQYVPwN9b/3a/gblyq9xT8InZp3iTxhx7v6vl2H+/6/BL9+xJT8wk+0Lex1CvPo57exiobcinelwvFmHujcZmTJHc66gp0RqZUb7qfMTt9o/EfAQYA3ZeeseefkFEAAAAASUVORK5CYII=">
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
    <!-- end content wrap -->
</div>

<hr class="mt-4">

<div class="row goods">
    <div class="col-12">
        <div class="section__title-wrap">
            <h2 class="section__title section__title--pre">选择商品</h2>
        </div>
    </div>

    <div class="col-12 col-lg-12">
        <input name="goodid" id="goodid" type='hidden'/>
        <div class="row goods_list" style="max-height: 420px;overflow-x: auto;">
        </div>
    </div>

</div>


                    <hr  class="mt-4">
                    <div class="row">

                        <div class="col-12  mt-1" style='display: none' id='isdiscount_span'>
                            <div class="d-flex mt-0 align-items-center">
                                <svg t="1600050599385" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="61310" width="18" height="18"><path d="M988.908308 614.006154c-58.525538-29.538462-76.091077-53.208615-76.091077-100.509539 0-44.386462 17.565538-68.017231 76.091077-100.548923 32.177231-20.716308 35.091692-38.439385 35.091692-68.01723v-168.566154C1024 123.116308 980.125538 78.769231 927.468308 78.769231H96.492308C43.874462 78.769231 0 123.116308 0 176.364308v168.566154c0 26.584615 2.914462 50.254769 35.091692 68.01723 23.433846 11.815385 76.091077 41.353846 76.091077 100.548923 0 65.024-38.045538 85.740308-73.137231 97.555693H35.052308C2.914462 631.768615 0 664.300308 0 679.069538v168.566154C0 900.883692 43.874462 945.230769 96.531692 945.230769H927.507692C980.125538 945.230769 1024 900.883692 1024 847.635692v-168.566154c0-32.531692-11.697231-44.347077-35.091692-65.063384z" fill="#7FBCFF" p-id="61311"></path><path d="M670.444308 530.116923c17.723077 0 32.571077 14.572308 32.571077 32.019692a32.571077 32.571077 0 0 1-32.571077 31.980308h-124.376616v122.171077a32.571077 32.571077 0 0 1-65.142154 0v-122.171077H356.548923a32.571077 32.571077 0 0 1-32.571077-31.980308c0-17.447385 14.808615-32.019692 32.571077-32.019692h124.376615v-75.618461H347.648A32.571077 32.571077 0 0 1 315.076923 422.478769c0-17.447385 14.808615-31.980308 32.571077-31.980307h97.713231L341.740308 288.689231a31.232 31.232 0 0 1 0-43.638154 32.610462 32.610462 0 0 1 44.425846 0l127.330461 125.085538 127.330462-125.085538a32.610462 32.610462 0 0 1 44.386461 0c11.854769 11.618462 11.854769 31.980308 0 43.638154l-103.620923 101.809231h94.759385c17.762462 0 32.571077 14.572308 32.571077 31.980307a32.571077 32.571077 0 0 1-32.571077 32.019693h-133.277538v75.618461h127.369846z" fill="#007AFF" p-id="61312"></path></svg>
                                <h2 class="section__title_2 mb-0 ml-2">
                                    商品优惠
                                </h2>
                            </div>
                            <div class="text_box sale_message">
                                <span>
                                </span>
                            </div>
                        </div>


                        <div class="col-12  mt-2">
                            <div class="d-flex mt-0 align-items-center">
                                <svg t="1600050312195" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="42426" width="18" height="18"><path d="M392.7 958.9c22.5 0 40.7-18.2 40.7-40.7V630.9c0-22.5-18.2-40.7-40.7-40.7H105.4c-22.5 0-40.7 18.2-40.7 40.7v287.4c0 22.5 18.2 40.7 40.7 40.7h287.3zM860 958.9c22.5 0 40.7-18.2 40.7-40.7V630.9c0-22.5-18.2-40.7-40.7-40.7H572.7c-22.5 0-40.7 18.2-40.7 40.7v287.4c0 22.5 18.2 40.7 40.7 40.7H860zM392.7 492c22.5 0 40.7-18.2 40.7-40.7V164c0-22.5-18.2-40.7-40.7-40.7H105.4c-22.5 0-40.7 18.2-40.7 40.7v287.4c0 22.5 18.2 40.7 40.7 40.7h287.3z" fill="#1E94EE" p-id="42427"></path><path d="M948.3 336.4c15.9-15.9 15.9-41.6 0-57.5L745.1 75.7c-15.9-15.9-41.6-15.9-57.5 0L484.4 278.9c-15.9 15.9-15.9 41.6 0 57.5l203.2 203.2c15.9 15.9 41.6 15.9 57.5 0l203.2-203.2z" fill="#B4DCF5" p-id="42428"></path></svg>
                                <h2 class="section__title_2 mb-0 ml-2">
                                    商品描述
                                </h2>
                            </div>
                            <div class="text_box mt-3" id="remark">
                            </div>
                        </div>

                    </div>

                    <hr class="mt-4">

                    <div class="row mt-4">
                        <div  class="col-12" id="order_box">
                            <div class="ure_info_box" >
                                <div class="ure_info_hide">
                                    <span >填写信息/购买方式</span>
                                </div> 
                                <div class="ure_info">
                                    <div class="ure_info_input_box">
                                        <div class="ure_info_input_box_hide">
                                            <p>*</p> 
                                            <p> 联系方式 </p>
                                        </div> 
                                        <div class="input">
                                            <input name="contact" class='phone_num' type="text" placeholder="[必填]推荐填写QQ号或手机号!" required="">
                                        </div>
                                        <div class="msg">
                                            联系方式特别重要,可用来查询订单 
                                        </div>
                                    </div> 


                                    <div class="ure_info_input_box d-flex">
                                        <div class="ure_info_input_box_hide btn-type">
                                            <div class="sms_btn">
                                                <label for='is_rev_sms'>
                                                    <input type="checkbox" style="display:none" name="is_rev_sms" value="1" id="is_rev_sms" data-cost="0">短信提醒
                                                </label>
                                            </div>
                                        </div> 
                                        <div class="ure_info_input_box_hide btn-type">
                                            <div class="email_btn">
                                                <label for='isemail'>
                                                    <input type="checkbox" style="display:none" name="isemail" value="1" id="isemail">邮箱提醒
                                                </label>
                                            </div>
                                        </div> 
                                        <div class="ure_info_input_box_hide btn-type">
                                            <div class="coupon_btn" >
                                                <label for='youhui'>
                                                    <input id="youhui" style="display:none" type="checkbox"  name="youhui">使用优惠券
                                                </label>
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="ure_info_input_box email_show" style="display:none">
                                        <div class="input"><input type="text" name="email" placeholder="填写你常用的邮箱地址"></div>
                                    </div>

                                    <div class="ure_info_input_box youhui_show" id="goodCoupon" style="display:none">
                                        <div class="input"><input type="text" name="couponcode" placeholder="请填写你的优惠券" onchange="checkCoupon2()"></div>
                                    </div>


                                    <div class="ure_info_input_box"  id="pwdforsearch1" style="display:none">
                                        <div class="ure_info_input_box_hide">
                                            <p>*</p> 
                                            <p> 取卡密码 </p>
                                        </div> 
                                        <div class="input">
                                            <input type="text"  name="pwdforsearch1" placeholder="[必填]请输入取卡密码（6-20位）">
                                        </div> 
                                    </div> 
                                    <div class="ure_info_input_box" id="pwdforsearch2" style="display:none">
                                        <div class="ure_info_input_box_hide">
                                            <p></p> 
                                            <p> 取卡密码 </p>
                                        </div> 
                                        <div class="input">
                                            <input type="text"  onblur="is_pwd_not_need()" name="pwdforsearch2" placeholder="[选填]请输入取卡密码（6-20位）">
                                        </div> 
                                    </div> 

                                </div> 
                                <div class="pay_type">
                                    <div class="pay_type_hide">
                                        选择支付方式
                                    </div> 
                                    <div class="pay_type_box">
                                        <?php foreach($userChannels as $k=>$v): if($v['status']==1): ?>
                                        <div class="pay_type_leng" data-pid='<?php echo $v['channel_id']; ?>' data-rate="<?php echo $v['rate']; ?>">
                                            <img style="width:21px" src="<?php echo get_paytype_info($v['paytype'])['ico']; ?>" /> 
                                            <span><?php echo $v['show_name']; ?></span> 
                                            <img class="xiadui" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAVCAYAAABc6S4mAAABo0lEQVQ4jbXUP0gcURDH8TOgTbAQi3QK1hbCvNPgn0KEQBqxUAK2aZzZiyKKIoJuSGmKIIiIjQqCRZprBCEWSSESAiEQSMCkUJRACkEL/6H3tVgip7e3t56bhR8sPN6HeTNvN5X6Dw9QIcbbPp+qxHFZoNIpK6LQrtQkij8b5bFT1kVBFGSIusTwZo9aMbZvcAU3SGMieKtHvRg/8nFREI+WB+NukEZR9gtwhbRH14NwMdpFOQzDRcFl6C6/8gzdzjgphouCZOgvDzdeOuUyEg9moOXgk6LkSuIKaWM0Nuz7PHIes3HgmxkYfiy8z6fKGWv3wUVBjJmSeNsY1c74EFEl2S2YXg5dm4/EW4Z4IsqXqCrnsgDw/lPo+mpRPK00iLFzd9OLN+DNBu/ji5DLweef8PRVyAmUbDhuNDnjT1jFX3/B5RUsbcDpOez9hc6RoifcLMDF6HTGUbGWPJ+AnYOgLccn0DMVOeTtW7gzesU4K3U7Oobh4zcYeFfymn7Pb4vF+jrvl92gLR6vE4b/5TAlyrhTft+KsSfBX7IwMVqYl4tr5HDZyKPmZr8AAAAASUVORK5CYII=" alt=""/>
                                        </div>
                                        <?php endif; endforeach; ?>
                                    </div> 
                                </div>

                            </div> 
                        </div>
                    </div>


                </div>


            </section>

            <input type="hidden" name="is_contact_limit" value="<?php echo (isset($goods['contact_limit']) && ($goods['contact_limit'] !== '')?$goods['contact_limit']:''); ?>">
            <input type="hidden" name="limit_quantity" value="<?php echo (isset($goods['limit_quantity']) && ($goods['limit_quantity'] !== '')?$goods['limit_quantity']:1); ?>">
            <input type="hidden" name="userid" value="<?php echo $shop['id']; ?>">
            <input type="hidden" name="token" value="<?php echo \think\Request::instance()->token(); ?>">
            <input type="hidden" name="cardNoLength" value="0">
            <input type="hidden" name="cardPwdLength" value="0">
            <input type="hidden" name="is_discount" id="is_discount" value="0">
            <input type="hidden" name="coupon_ctype" value="0">
            <input type="hidden" name="coupon_value" value="0">
            <input type="hidden" name="sms_price" value="0">
            <input type="hidden" name="paymoney" value="">
            <input type="hidden" name="danjia" value="">
            <input type="hidden" name="is_pwdforsearch" id="is_pwdforsearch">
            <input type="hidden" name="is_coupon" value="">
            <input type="hidden" name="price" value="0">
            <input type="hidden" name="kucun" value="0">

            <input type="hidden" name="select_cards" value="">

            <input type="hidden" name="feePayer" value="<?php echo (isset($shop['fee_payer']) && ($shop['fee_payer'] !== '')?$shop['fee_payer']:1); ?>">
            <input type="hidden" name="fee_rate" value="<?php echo (isset($userChannels[0]['rate']) && ($userChannels[0]['rate'] !== '')?$userChannels[0]['rate']:0); ?>">
            <input type="hidden" name="min_fee" value="<?php echo sysconf('transaction_min_fee'); ?>">

            <input type="hidden" name="rate" value="100">
            <input type="hidden" name="pid"  value="">
            <footer >
                <div class='container'>
                    <p><?php echo sysconf('site_info_copyright'); ?></p>
                </div>
            </footer>


            <section class='section_buttom'>
                <div class='container'>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="goods_name">
                            <svg class="icon" viewBox="0 0 1024 1024"  xmlns="http://www.w3.org/2000/svg" width="28" height="28"><path d="M847.872 734.208L784.384 368.64H239.616l-63.488 365.568c-9.216 51.2 30.72 105.472 81.92 105.472h506.88c52.224 0 92.16-54.272 82.944-105.472zM512 648.192c-71.68 0-130.048-58.368-130.048-130.048 0-6.144 4.096-10.24 10.24-10.24s10.24 4.096 10.24 10.24c0 60.416 49.152 109.568 109.568 109.568s109.568-49.152 109.568-109.568c0-6.144 4.096-10.24 10.24-10.24s10.24 4.096 10.24 10.24c0 71.68-58.368 130.048-130.048 130.048z" fill="#2F8AF5" ></path><path d="M791.552 358.4l-19.456-96.256c-7.168-39.936-46.08-67.584-87.04-67.584H340.992c-40.96 0-74.752 28.672-81.92 68.608L243.712 358.4h547.84z" fill="#83C1FF"></path></svg>
                            <span></span>
                        </div>

                        <div class="shuliang_box d-flex align-items-center">
                            <div class="btn">
                                <span style="background: rgb(153, 153, 153) none repeat scroll 0% 0%;"></span>
                            </div> 
                            <div class="input">
                                <input name="quantity" onkeyup="changequantity()" type="text" value="1" />
                            </div> 
                            <div class="btn">
                                <span></span> 
                                <span></span>
                            </div>

                            <div class="jiage d-flex align-items-center">
                                <span>支付金额 : </span> 
                                <span>￥</span> 
                                <s></s>
                                <span></span> 
                            </div>
                        </div>


                        <div class="queding_btn">
                            <button name="check_pay" class="check_pay" type="submit" id="check_pay">确认支付</button>
                        </div>

                    </div>

                </div>
            </section>
        </form>

        <div class="ewm">
            <div id="qrcode" style="width:150px;height:150px;"></div><br>
            手机扫码支付
        </div>

        <script src="/static/app/js/qrcode.min.js"></script>
        <script>
                                    var qrcode = new QRCode(document.getElementById("qrcode"), {
                                        text: "<?php echo $qrcode; ?>",
                                        width: 150,
                                        height: 150,
                                        colorDark: "#000000",
                                        colorLight: "#ffffff",
                                        correctLevel: QRCode.CorrectLevel.H
                                    });
        </script>
        <script src="/static/app/theme/default/js/app.js"></script>
        <link rel="stylesheet" href="/static/plugs/aplayer/APlayer.min.css">
        <div id="aplayer"></div>
        <script src="/static/plugs/aplayer/APlayer.min.js"></script>
        <script>
                                    $.ajax({
                                        type: 'get',
                                        url: "<?php echo url('index/resource/musicDetail',['id'=>$shop['music']]); ?>",
                                        dataType: "json",
                                        success: function (res) {
                                            if (res.code == 1)
                                            {
                                                const ap = new APlayer({
                                                    container: document.getElementById('aplayer'),
                                                    fixed: true,
                                                    mini: true,
                                                    autoplay: true,
                                                    theme: '#FADFA3',
                                                    loop: 'all',
                                                    order: 'random',
                                                    preload: 'auto',
                                                    volume: 1,
                                                    mutex: true,
                                                    listFolded: false,
                                                    listMaxHeight: 90,
                                                    audio: {
                                                        name: res.song,
                                                        artist: res.singer,
                                                        url: res.musicLink,
                                                        cover: res.picture,
                                                    }
                                                });
                                            }
                                        }
                                    });
        </script>
    </body>
</html>