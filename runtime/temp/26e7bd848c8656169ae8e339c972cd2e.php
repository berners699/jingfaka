<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:96:"/www/wwwroot/admin.sss88.asia/application/templates/pc/manage/default/plugin/custompay_auth.html";i:1748443370;s:82:"/www/wwwroot/admin.sss88.asia/application/templates/pc/manage/default/content.html";i:1646323578;}*/ ?>
<div class="ibox">
    
    <?php if(isset($title)): ?>
    <div class="ibox-title notselect">
        <h5><?php echo $title; ?></h5>
        
    </div>
    <?php endif; ?>
    <div class="ibox-content">
        <?php if(isset($alert)): ?>
        <div class="alert alert-<?php echo $alert['type']; ?> alert-dismissible" role="alert" style="border-radius:0">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php if(isset($alert['title'])): ?><p style="font-size:18px;padding-bottom:10px"><?php echo $alert['title']; ?></p><?php endif; if(isset($alert['content'])): ?><p style="font-size:14px"><?php echo $alert['content']; ?></p><?php endif; ?>
        </div>
        <?php endif; ?>
        


<!-- 表单搜索 开始 -->
<form class="layui-form layui-form-pane form-search" action="__SELF__" onsubmit="return false" method="get">
    <div class="layui-form-item layui-inline">
        <label class="layui-form-label">商户账号</label>
        <div class="layui-input-inline">
            <input name="username" value="<?php echo htmlentities((\think\Request::instance()->get('username') ?: '')); ?>" placeholder="请输入商户账号" class="layui-input">
        </div>
    </div>
    <div class="layui-form-item layui-inline">
        <label class="layui-form-label">状态</label>
        <div class="layui-input-inline">
            <select name="status">
                <option value="">全部状态</option>
                <option value="0" <?php if(\think\Request::instance()->get('status') === '0'): ?>selected<?php endif; ?>>待审核</option>
                <option value="1" <?php if(\think\Request::instance()->get('status') === '1'): ?>selected<?php endif; ?>>已审核</option>
                <option value="-1" <?php if(\think\Request::instance()->get('status') === '-1'): ?>selected<?php endif; ?>>已拒绝</option>
            </select>
        </div>
    </div>
    <div class="layui-form-item layui-inline">
        <button type="submit" class="layui-btn layui-btn-primary"><i class="fa fa-search"></i> 搜 索</button>
    </div>
</form>

<form onsubmit="return false;" data-auto="true" method="post">
    <input type="hidden" value="resort" name="action">
    <table class="table table-hover">
        <thead>
            <tr>
                <th class="text-center">ID</th>
                <th class="text-center">用户名</th>
                <th class="text-center">申请时间</th>
                <th class="text-center">审核状态</th>
                <th class="text-center">操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($list as $v): ?>
            <tr>
                <td class="text-center"><?php echo $v['id']; ?></td>
                <td class="text-center"><?php echo $v['user']['username']; ?></td>
                <td class='text-center'><?php echo date("Y-m-d H:i:s",$v['create_at']); ?></td>
                <td class='text-center'>
                    <?php if($v['status']==1): ?>
                    <span style="color:green"><i class="glyphicon glyphicon-ok"></i> 已审核</span>
                    <?php elseif($v['status']==-1): ?>
                    <span style="color:red"><i class="glyphicon glyphicon-remove"></i> 已拒绝</span>
                    <?php else: ?>
                    <span><i class="glyphicon glyphicon-question-sign"></i> 未审核</span>
                    <?php endif; ?>

                </td>
                <td class='text-center'>
                    <a style="color:green" data-tips="确定不可用吗？ " data-update="<?php echo $v['id']; ?>" data-field='status' data-value='1' data-action='<?php echo url("custompayAuthChangeStatus"); ?>'
                       href="javascript:void(0)"><i class="glyphicon glyphicon-ok"></i>通过</a>
                    <a style="color:red" data-tips="确定可用吗？" data-update="<?php echo $v['id']; ?>" data-field='status' data-value='-1' data-action='<?php echo url("custompayAuthChangeStatus"); ?>'
                       href="javascript:void(0)"><i class="glyphicon glyphicon-remove"></i>拒绝</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</form>
<?php echo $page; ?>
<script>
    layui.use('form', function () {
        var form = layui.form; //只有执行了这一步，部分表单元素才会自动修饰成功
        form.render();
    });
    layui.use('laydate', function () {
        var laydate = layui.laydate;
        laydate.render({
            elem: '#date_range',
            range: true
        });
    });
</script>

    </div>
    
</div>