<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:84:"/www/wwwroot/admin.sss88.asia/application/templates/pc/manage/default/site/info.html";i:1748445792;s:82:"/www/wwwroot/admin.sss88.asia/application/templates/pc/manage/default/content.html";i:1646323578;}*/ ?>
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
        
<form onsubmit="return false;" action="__SELF__" data-auto="true" method="post" class='form-horizontal' style='padding-top:20px'>


    
    <!--手机公告设置-->
    <div class="ibox-title notselect">
        <h5>①手机端-商户页滚动公告设置</h5>
    </div><br>
    
      <div class="form-group">
        <label class="col-sm-2 control-label">滚动公告</label>
        <div class='col-sm-8'>
            <select id="site_info_hyggkg" name="site_info_hyggkg" class="layui-input" required>
                <option value="0" <?php if(sysconf('site_info_hyggkg')=='0'): ?>selected<?php endif; ?>>不启用</option>
                <option value="1" <?php if(sysconf('site_info_hyggkg')=='1'): ?>selected<?php endif; ?>>启用</option>
              </select>
        </div>
    </div>
    
    
    
     <div class="form-group">
        <label class="col-sm-2 control-label">滚动公告第1条</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_hygg1" required="required" title="请输入货源公告第1条" placeholder="请输入货源公告第一条" value="<?php echo sysconf('site_info_hygg1'); ?>"
                class="layui-input">
            <p class="help-block">第1条</p>
        </div>
    </div>
     <div class="form-group">
        <label class="col-sm-2 control-label">滚动公告第2条</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_hygg2" required="required" title="请输入货源公告第2条" placeholder="请输入货源公告第2条" value="<?php echo sysconf('site_info_hygg2'); ?>"
                class="layui-input">
            <p class="help-block">第2条</p>
        </div>
    </div>
     <div class="form-group">
        <label class="col-sm-2 control-label">滚动公告第3条</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_hygg3" required="required" title="请输入货源公告第3条" placeholder="请输入货源公告第3条" value="<?php echo sysconf('site_info_hygg3'); ?>"
                class="layui-input">
            <p class="help-block">第3条</p>
        </div>
    </div>
     <div class="form-group">
        <label class="col-sm-2 control-label">滚动公告第4条</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_hygg4" required="required" title="请输入货源公告第4条" placeholder="请输入货源公告第4条码" value="<?php echo sysconf('site_info_hygg4'); ?>"
                class="layui-input">
            <p class="help-block">第4条</p>
        </div>
    </div>
     <div class="form-group">
        <label class="col-sm-2 control-label">滚动公告第5条</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_hygg5" required="required" title="请输入货源公告第5条" placeholder="请输入货源公告第5条" value="<?php echo sysconf('site_info_hygg5'); ?>"
                class="layui-input">
            <p class="help-block">第5条</p>
        </div>
    </div>
     <!--手机公告-->
     
        <!--手机端首页风控显示-->
    
     
     
     <!--电脑公告设置-->
    <div class="ibox-title notselect">
        <h5>②PC端-商户页公告设置</h5>
    </div><br>
    
    <div class="form-group">
        <label class="col-sm-2 control-label">绿色公告</label>
        <div class='col-sm-8'>
            <select id="site_info_lsggkg" name="site_info_lsggkg" class="layui-input" required>
                <option value="0" <?php if(sysconf('site_info_lsggkg')=='0'): ?>selected<?php endif; ?>>不启用</option>
                <option value="1" <?php if(sysconf('site_info_lsggkg')=='1'): ?>selected<?php endif; ?>>启用</option>
              </select>
        </div>
    </div>
    
     <div class="form-group">
        <label class="col-sm-2 control-label">商户页面顶部绿色公告区域</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcgg" required="required" title="请输入绿色公告内容" placeholder="请输入绿色公告内容" value="<?php echo sysconf('site_info_pcgg'); ?>"
                class="layui-input">
            <p class="help-block">顶部绿色公告区域</p>
        </div>
       </div>
       

<div class="ibox-title notselect">
        <h5>③PC端-商户后台公告栏设置（横向排序）</h5>
    </div><br>
    
     <div class="form-group">
        <label class="col-sm-2 control-label">公告栏</label>
        <div class='col-sm-8'>
            <select id="site_info_gglkg" name="site_info_gglkg" class="layui-input" required>
                <option value="0" <?php if(sysconf('site_info_gglkg')=='0'): ?>selected<?php endif; ?>>不启用</option>
                <option value="1" <?php if(sysconf('site_info_gglkg')=='1'): ?>selected<?php endif; ?>>启用</option>
              </select>
        </div>
     </div>
    
       <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-1号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk1" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk1'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的1号位</p>
        </div>
       </div>
	   
	   <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-2号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk2" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk2'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的2号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-3号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk3" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk3'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的3号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-4号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk4" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk4'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的4号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-5号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk5" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk5'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的5号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-6号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk6" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk6'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的6号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-7号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk7" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk7'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的7号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-8号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk8" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk8'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的8号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-9号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk9" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk9'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的9号位</p>
        </div>
       </div>
	   
	     <div class="form-group">
        <label class="col-sm-2 control-label">商户后台页面顶部10个广告位-10号</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_pcfk10" required="required" title="请输入公告内容" placeholder="请输入公告内容" value="<?php echo sysconf('site_info_pcfk10'); ?>"
                class="layui-input">
            <p class="help-block">顶部10个广告位的10号位</p>
        </div>
       </div>
	    
	   
     <!--电脑公告设置-->
     
  
   
 
    <div class="hr-line-dashed"></div>






<div class="ibox-title notselect">
        <h5>④站点-信息设置</h5>
    </div><br>



    <div class="form-group">
        <label class="col-sm-2 control-label">客服电话</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_tel" required="required" title="请输入客服电话" placeholder="请输入客服电话" value="<?php echo sysconf('site_info_tel'); ?>"
                class="layui-input">
            <p class="help-block">客服电话</p>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">客服电话描述</label>
        <div class='col-sm-8'>
            <textarea class="layui-textarea" cols="30" rows="2" name="site_info_tel_desc" placeholder="客服电话描述"
                autocomplete="off"><?php echo sysconf('site_info_tel_desc'); ?></textarea>
            <p class="help-block">客服电话</p>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">客服QQ</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_qq" required="required" title="请输入客服QQ" placeholder="请输入客服QQ" value="<?php echo sysconf('site_info_qq'); ?>"
                class="layui-input">
            <p class="help-block">客服QQ</p>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">客服QQ描述</label>
        <div class='col-sm-8'>
            <textarea class="layui-textarea" cols="30" rows="2" name="site_info_qq_desc" placeholder="客服QQ描述"
                autocomplete="off"><?php echo sysconf('site_info_qq_desc'); ?></textarea>
            <p class="help-block">客服QQ</p>
        </div>
    </div>




    <div class="form-group">
        <label class="col-sm-2 control-label">联系地址</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_address" required="required" title="请输入联系地址" placeholder="请输入联系地址" value="<?php echo sysconf('site_info_address'); ?>"
                class="layui-input">
            <p class="help-block">联系地址</p>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">客服邮箱</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_email" required="required" title="请输入客服邮箱" placeholder="请输入客服邮箱" value="<?php echo sysconf('site_info_email'); ?>"
                class="layui-input">
            <p class="help-block">客服邮箱</p>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">版权信息</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_copyright" required="required" title="请输入版权信息" placeholder="请输入版权信息"
                value="<?php echo sysconf('site_info_copyright'); ?>" class="layui-input">
            <p class="help-block">版权信息</p>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">备案号码</label>
        <div class='col-sm-8'>
            <input type="text" name="site_info_icp" required="required" title="请输入备案号码" placeholder="请输入备案号码" value="<?php echo sysconf('site_info_icp'); ?>"
                class="layui-input">
            <p class="help-block">备案号码</p>
        </div>
    </div>



































    <div class="col-sm-4 col-sm-offset-2">
        <div class="layui-form-item text-center">
            <button class="layui-btn" type="submit">保存配置</button>
        </div>
    </div>

</form>
<script>
    layui.use('form', function () {
        var form = layui.form; //只有执行了这一步，部分表单元素才会自动修饰成功
        form.render();
    });
</script>

    </div>
    
</div>