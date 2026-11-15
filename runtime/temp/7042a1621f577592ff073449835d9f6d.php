<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:93:"/www/wwwroot/jing3.anir.top/application/templates/pc/merchant/default/goods_category/add.html";i:1646323578;s:84:"/www/wwwroot/jing3.anir.top/application/templates/pc/merchant/default/lite_base.html";i:1646323578;}*/ ?>
<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <title>商户面板 - <?php echo sysconf('site_name'); ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="keywords" content="<?php echo sysconf('site_keywords'); ?>" />
        <meta name="description" content="<?php echo sysconf('site_desc'); ?>" />
        <link rel="shortcut icon" href="<?php echo sysconf('browser_icon'); ?>" />
        <!-- App favicon -->
        
        
        <!-- Bootstrap Css -->
        <link href="/static/merchant/default/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
        <link href="/static/merchant/default/libs/jquery-confirm/css/jquery-confirm.css" rel="stylesheet" type="text/css">
        <link href="/static/merchant/default/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css">
        <!-- Icons Css -->
        <link href="/static/merchant/default/css/icons.min.css" rel="stylesheet" type="text/css">
        <!-- App Css-->
        <link href="/static/merchant/default/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">
        <link href="/static/merchant/default/css/custom.css" id="app-style" rel="stylesheet" type="text/css">
        <script>
            document.onkeydown = function () {
                if (window.event && window.event.keyCode == 123) {
                    event.keyCode = 0;
                    event.returnValue = false;
                }
            }
        </script>
    </head>


    <body data-sidebar="dark">

        <!-- <body data-layout="horizontal" data-topbar="dark"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            <div class="main-content">
                
<div class="card mb-0">

    <div class="card-content">
        <div class="card-body">
            <form id="form1" class="form form-vertical">
                <div class="form-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="name">分类名称</label>
                                <input id="name" type="text"  class="form-control" name="name" placeholder="请输入分类名称">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="sort">排序编号（值越大越排前）</label>
                                <input type="number" id="sort" class="form-control" name="sort"  min="0" value="0">
                            </div>
                        </div>


                        <div class="col-12">
                            <div class="form-group">
                                <label for="theme">分类页面风格</label>
                                <select class="form-control " id="theme" name="theme">
                                    <?php foreach(config('pay_themes') as $theme): ?>
                                    <option value="<?php echo htmlentities($theme['alias']); ?>"><?php echo $theme['name']; ?></option>
                                    <?php endforeach; ?> 
                                </select>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary mr-1 mb-1 btn-submit">保存分类</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

            </div>

        </div>
        <!-- END layout-wrapper -->


        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- JAVASCRIPT -->
        <script src="/static/merchant/default/libs/jquery/jquery.min.js"></script>
        <script src="/static/merchant/default/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="/static/merchant/default/libs/metismenu/metisMenu.min.js"></script>
        <script src="/static/merchant/default/libs/simplebar/simplebar.min.js"></script>
        <script src="/static/merchant/default/libs/node-waves/waves.min.js"></script>
        <script src="/static/merchant/default/libs/jquery-confirm/js/jquery-confirm.js"></script>
        <script src="/static/merchant/default/libs/layer/layer.js"></script>
        <script src="/static/merchant/default/libs/select2/js/select2.min.js"></script>
        <script>
            $(".select2").select2();
        </script>
        
<!-- BEGIN: Page JS-->

<script>


    $(".btn-submit").click(function ()
    {
        var loading = layer.load(1, {shade: [0.1, '#fff']});
        $.ajax({
            url: "<?php echo url('goods_category/add'); ?>",
            type: 'post',
            data: $('#form1').serialize(),
            success: function (info) {
                layer.close(loading);

                if (info.code ==1)
                {
                    parent.location.reload();
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                } else {
                    $.alert({
                        title: '提示!',
                        content: info.msg
                    });
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                layer.close(loading);
            }
        });
        return false;
    });
</script>

<!-- END: Page JS-->


        <!-- App js -->

        <script src="/static/merchant/default/js/app.js"></script>
    </body>

</html>