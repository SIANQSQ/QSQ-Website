<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=Edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>桥的小站</title>
  <!-- HTML -->
  <!-- Custom Styles -->
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="bc.css">
  <link rel="icon" href="logo.ico">
  <!--live2d-->
  <link rel="stylesheet" type="text/css" href="live2d/assets/waifu.css"/>
  <script src="./live2d/jquery.min.js"></script>

  
</head>
<body onload = "count()" style="max-width: 768px; margin: auto;">
  <!--live2d-->
  <div class="waifu">
    <div class="waifu-tips"></div>
    <canvas id="live2d" width="400" height="650" class="live2d"></canvas>
    <div class="waifu-tool">
        <span class="fui-cross"></span>
    </div>
</div>
  <!-- Live2DCubismCore script -->
<script src="./live2d/Core/live2dcubismcore.js"></script>
  <!-- Build script -->
  <script src = "./live2d/pack_live2d.js"></script>
  <script src="live2d/assets/waifu-tips.js"></script>
  <script type="text/javascript">
    let modulesPath = "./live2d/models/"
    //modulesPath =remoteurl
    let modelNames = ['草神']  
    let waifuTipsUrl = "./live2d/assets/waifu-tips.json"
   
    initModel(modulesPath,modelNames,waifuTipsUrl);
  </script>
  <!--live2d-->
<?php
$db=mysqli_connect('localhost',"qsq","Qsq28465790","qsq_website");
$check=mysqli_query($db,"SELECT `Cnt`, `time` FROM `count` WHERE Cnt=1");
$res=mysqli_fetch_array($check);
$out = $res['time']+1;
$new=mysqli_query($db,"UPDATE `count` SET `time`= $out WHERE Cnt=1");
?>
  <div class="bc_content">
    <div class="bc-fluid">
      <div class="bc-row bc-space10">
        <div class="bc-xs12">
          <div class="bc_mbl bc_box" id="bc_mobile_head">
            <div class="bc-row">
              <div class="bc-xs3">
                <img class="bc_mbl bc_box img-avatar " style="border-radius: 50%;" src="logo.png">
              </div>
              <div class="bc-xs9">
                <div class="bc-xs12">
                  <div id="bc_name">  ⌈ 桥的小站 ⌋  -- 垚森</div>
                  <div id="bc_tip">欢迎来到 ⌈ 桥的小站 ⌋    ヾ(≧▽≦*)o</div>
                </div>
                <div class="bc-xs12">
                  <a class="btn">总访问次数：</a>
                  <a class="btn btn-green"><?php echo $out ?></a>				  

					
                </div>
                <div class="bc-xs12">
                  <a class="btn">服务器所在地：</a>
                  <a class="btn btn-green">辽宁省</a>
                  <a class="btn btn-blue">抚顺市</a>
                </div>
                <div class="bc-xs12">
                  <a class="btn">注意：</a>
                  <a class="btn btn-green">请使用IPV6网络访问</a>			  

					
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="bc-row bc-space10">
        <div class="bc-xs4">
          <div class="bc_box bc_mbl bc_center">
            
            <a class="btn btn-blue" href="wangpan/wangpan.php" target="_blank">网盘/资源站</a>
          </div>
        </div>
        <div class="bc-xs4">
          <div class="bc_box bc_mbl bc_center">
			  <a class="btn btn-green" href="http://storage.qsq.cool:3000" target="_blank">桥的AI服务</a>
          </div>
        </div>
        <div class="bc-xs4">
          <div class="bc_box bc_mbl bc_center">
			  <a class="btn btn-purple" href="https://space.bilibili.com/1945530511">BILIBILI主页</a>
          </div>
        </div>
      </div>
      <div class="bc-row bc-space10">
        <div class="bc-sm12">
          <div class="bc_box bc_mbl">
            <div class="bc_box bc_mbl">
              <p>本网站及所有相关服务均以<a class="btn btn-orange" href="https://baike.baidu.com/item/IPv6" target="_blank"
                  >IPV6</a>网络为基础搭建，仅支持<a class="btn btn-purple           " href="https://baike.baidu.com/item/IPv4" target="_blank"
                  >IPV4</a>的网络环境无法访问，敬请谅解。
              </p>
            </div>
          </div>
        </div>
      </div>
		<div class="bc-row bc-space10">
        <div class="bc-xs12">
          <div class="bc_box bc_mbl">
            <div class="bc-row">
              <h3 class="bc-xs12 bc_box">在线游戏</h3>
              <hr>
            </div>
            <div class="bc-row bc-space10" style="word-wrap:break-word;">
              <a href="./cat/cat.php" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> 围小猫</div>
              </a>

				<a href="./snake/snake.php" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> 贪吃蛇</div>
              </a>
				<a href="./mine/mine.php" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> 扫雷</div>
              </a>
				<a href="./src/QSQ's PVZ Ultimate(ini Version) Setup.msi" class="bc-xs6 bc-sm4 bc-md4 bc-lg4">
                <div class="bc_a btn-orange bc_center"> MyPVZ</div>
              </a>
                <a href="./iwanna/QSQiwanna.html" class="bc-xs6 bc-sm4 bc-md4 bc-lg4">
                <div class="bc_a btn-orange bc_center"> QSQ's iwanna</div>
              </a>
            </div>
          </div>
        </div>
      </div>
		<div class="bc-row bc-space10">
        <div class="bc-xs12">
          <div class="bc_box bc_mbl">
            <div class="bc-row">
              <h3 class="bc-xs12 bc_box">管理面板</h3>
              <hr>
            </div>
            <div class="bc-row bc-space10" style="word-wrap:break-word;">
              <a href="https://qsq.cool:26449/359054e8" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> Server管理面板</div>
              </a>

				<a href="http://qsq.cool:9876" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> DDNS-Server面板</div>
              </a>
				 <a href="http://storage.qsq.cool:9999" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> NAS管理面板</div>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="bc-row bc-space10">
        <div class="bc-xs12">
          <div class="bc_box bc_mbl">
            <div class="bc-row">
              <h3 class="bc-xs12 bc_box">工具栏</h3>
              <hr>
            </div>
            <div class="bc-row bc-space10" style="word-wrap:break-word;">

              <a href="https://ipw.cn" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> IP地址查询</div>
              </a>
              <a href="https://ipw.cn/ipv6ping/" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> IPV6 Ping测试</div>
              </a>
			  <a href="https://cloud.tencent.com/login?s_url=https%3A%2F%2Fconsole.cloud.tencent.com%2F" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center"> 腾讯云控制台</div>
              </a>
            </div>
          </div>
        </div>
      </div>
      


		<div class="bc-row bc-space10">
        <div class="bc-xs12">
          <div class="bc_box bc_mbl">
            <div class="bc-row">
              <h3 class="bc-xs12 bc_box">
                快速链接</h3>
              <hr>              
            </div>
            <div class="bc-row bc-space10" style="word-wrap:break-word;">
              <a href="https://yiyan.baidu.com/" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center">文心一言</div>
              </a>
              <a href="https://yandex.ee/" class="bc-xs6 bc-sm4 bc-md4 bc-lg4" target="_blank">
                <div class="bc_a btn-orange bc_center">Yandex</div>
              </a>
              <a href="javascript:alert('欢迎来到  ⌈ 桥的小站 ⌋ \n Ctrl + D 收藏页面\n联系作者:\n 邮箱: \n QSQ68686868@163.com\n祝您生活愉快 o((>ω< ))o')" class="bc-xs6 bc-sm4 bc-md4 bc-lg4">
                <div class="bc_a btn-green bc_center"> 桥的小站</div>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="bc-row bc-space10">
        <div class="bc-xs12">

          <div class="bc_mbl bc_box" id="bc_foot">
  <center>
  </span>
            <span class="nav-item">
             <span id="timeDate">载入天数...</span><span id="times">载入时分秒...</span>
    <script language="javascript"> 
    var now = new Date();
    function createtime(){
        var grt= new Date("07/18/2024 00:00:00");/*---这里是网站的启用时间--*/
        now.setTime(now.getTime()+250);
        days = (now - grt ) / 1000 / 60 / 60 / 24;
        dnum = Math.floor(days);
        hours = (now - grt ) / 1000 / 60 / 60 - (24 * dnum);
        hnum = Math.floor(hours);
        if(String(hnum).length ==1 ){hnum = "0" + hnum;}
        minutes = (now - grt ) / 1000 /60 - (24 * 60 * dnum) - (60 * hnum);
        mnum = Math.floor(minutes);
        if(String(mnum).length ==1 ){mnum = "0" + mnum;}
        seconds = (now - grt ) / 1000 - (24 * 60 * 60 * dnum) - (60 * 60 * hnum) - (60 * mnum);
        snum = Math.round(seconds);
        if(String(snum).length ==1 ){snum = "0" + snum;}
        document.getElementById("timeDate").innerHTML = "⏱️⌈ 桥的小站 ⌋ 已稳定运行"+dnum+"天";
        document.getElementById("times").innerHTML = hnum + "小时" + mnum + "分" + snum + "秒";
    }
    setInterval("createtime()",250); 
</script> 
</center>
</br>
<center>Copyright © 2024 QSQ</center>

          </div>
        </div>
      </div>
    </div>
    
  </div>
  <!-- Project -->
      <a href="https://github.com/SIANQSQ" target="_blank" class="github-corner" aria-label="View source on GitHub">
        <svg width="80" height="80" viewBox="0 0 250 250" style="fill:#151513; color:#eee; position: absolute; top: 0; border: 0; right: 0;" aria-hidden="true"><path d="M0,0 L115,115 L130,115 L142,142 L250,250 L250,0 Z"></path><path d="M128.3,109.0 C113.8,99.7 119.0,89.6 119.0,89.6 C122.0,82.7 120.5,78.6 120.5,78.6 C119.2,72.0 123.4,76.3 123.4,76.3 C127.3,80.9 125.5,87.3 125.5,87.3 C122.9,97.6 130.6,101.9 134.4,103.2" fill="currentColor" style="transform-origin: 130px 106px;" class="octo-arm"></path><path d="M115.0,115.0 C114.9,115.1 118.7,116.5 119.8,115.4 L133.7,101.6 C136.9,99.2 139.9,98.4 142.2,98.6 C133.8,88.0 127.5,74.4 143.8,58.0 C148.5,53.4 154.0,51.2 159.7,51.0 C160.3,49.4 163.2,43.6 171.4,40.1 C171.4,40.1 176.1,42.5 178.8,56.2 C183.1,58.6 187.2,61.8 190.9,65.4 C194.5,69.0 197.7,73.2 200.1,77.6 C213.8,80.2 216.3,84.9 216.3,84.9 C212.7,93.1 206.9,96.0 205.4,96.6 C205.1,102.4 203.0,107.8 198.3,112.5 C181.9,128.9 168.3,122.5 157.7,114.1 C157.9,116.9 156.7,120.9 152.7,124.9 L141.0,136.5 C139.8,137.7 141.6,141.9 141.8,141.8 Z" fill="currentColor" class="octo-body"></path></svg>
    </a>
	 <style>.github-corner:hover .octo-arm{animation:octocat-wave 560ms ease-in-out}@keyframes octocat-wave{0%,100%{transform:rotate(0)}20%,60%{transform:rotate(-25deg)}40%,80%{transform:rotate(10deg)}}@media (max-width:500px){.github-corner:hover .octo-arm{animation:none}.github-corner .octo-arm{animation:octocat-wave 560ms ease-in-out}}</style>
      
<div class="notification">
        <button class="close-btn"></button>
        <div class="notification-content">
            <h3>⌈ 桥的AI服务 ⌋ 正式上线</h3>
            <p>🎉 体验全新deepseek r1模型吧<br>点击此处查看详细信息 →</p>
        </div>
</div>
        <script>
        // 在页面加载完成后显示通知
        window.onload = function() {
            const notification = document.querySelector('.notification');
            
            // 添加active类触发动画
            setTimeout(() => {
                notification.classList.add('active');
                
                // 添加点击关闭事件
                document.querySelector('.close-btn').addEventListener('click', () => {
                    notification.style.transform = 'translateX(150%) scale(0.8)';
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 600);
                });
            }, 1000);

            // 点击通知主体的事件（示例）
            notification.addEventListener('click', () => {
                window.location.href = "http://storage.qsq.cool:3000";
            });
        };
    </script>
</body>
</html>