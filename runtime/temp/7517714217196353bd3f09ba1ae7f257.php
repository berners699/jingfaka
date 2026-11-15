<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:98:"/www/wwwroot/admin.sss88.asia/application/templates/pc/merchant/default/plugin/custom_channel.html";i:1646323578;s:86:"/www/wwwroot/admin.sss88.asia/application/templates/pc/merchant/default/lite_base.html";i:1646323578;}*/ ?>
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
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>通道名称</th>
                            <th class="text-center">费率</th>
                            <th class="text-center">操作</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach($allChannels as $k=> $v): if($v['status']==1): ?>
                        <tr>
                            <th scope="row"><img style="width:21px;margin-right: 5px" src="<?php echo get_paytype_info($v['paytype'])['ico']; ?>" /><?php echo $v['title']; ?></th>
                            <td class="text-center"><span class="badge badge-pill badge-soft-success font-size-12 font-weight-bold"><?php echo $v['rate']*100; ?>%</span></td>
                            <td class="text-center">
                                <?php if($v['has_add']): ?>
                                <span class="text-danger font-size-12 font-weight-bold">已添加</span>
                                <?php else: ?>
                                <button onclick="channel_add(this, '<?php echo $v['channel_id']; ?>')" class="btn btn-primary waves-effect waves-light btn-sm">立即添加</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>

                    </tbody>
                </table>
            </div>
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


    function channel_add(obj, channel_id)
    {
        var loading = layer.load(1, {shade: [0.1, '#fff']});
        $.post("<?php echo url('plugin/customChannel'); ?>", {
            act: 'add',
            channel_id: channel_id
        }, function (res) {
            if (res.code != 1) {
                $.alert(res.msg);
            } else {
                $.alert("添加成功");
                setTimeout(function () {
                    parent.location.href = "<?php echo url('plugin/custompay'); ?>";
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                }, 200);
            }
        });
        return false;
    }
</script>

<!-- END: Page JS-->


        <!-- App js -->

        <script src="/static/merchant/default/js/app.js"></script>
    </body>

</html>