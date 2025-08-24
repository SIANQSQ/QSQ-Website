<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>桥的NAS服务</title>
    <link rel="stylesheet" href="wangpan_style.css">
	<link rel="icon" href="disk.ico">
    <style>
        .container {
            background-image: url("1.png");
            background-size: cover;
            background-position: center;
            height: 100vh; /* 设置视口高度 */
        }
		*{
			margin:0;
			padding:0;
			list-style:none;
			text-decoration:none;
			box-sizing: border-box;
		}
		html,body{
			height: 100%;
			width: 100%
				
		}
		.nav {
			height:40px;
			background: linear-gradient(90deg,#0079FF,aqua);
			
			}
		
		.navlist li{
			float: left;
			height: 50px;
			line-height: 40px;
			width: 25%;
			text-align: center;
			font-size: 18px;
			font-weight: bold;
			
		}
		
		.navlist a{
			color:aliceblue;
			display: block;
		}
		.navlist a:hover{
			background:#368CDB;
		}
		#main {
			display:flex;
			text-align: center; 
			border-radius: 50px;
			height: 500px;
			margin: auto;
			margin-top: 100px;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			flex-wrap: wrap;
			justify-content: center;
			align-items: center;
		}
		
		.child {
			flex:1;
		}
		video{
			height = 100%;
			width = 100%;
			object-fit: fill;
			position: fixed;
			left: 0;
			top: 40px;
		}
		
</style>

</head>
<body>
	<?php
        $db=mysqli_connect('localhost',"qsq","Qsq28465790","qsq_website");
        $check=mysqli_query($db,"SELECT `Cnt`, `time` FROM `count` WHERE Cnt=1");
        $res=mysqli_fetch_array($check);
        $out = $res['time']+1;
        $new=mysqli_query($db,"UPDATE `count` SET `time`= $out WHERE Cnt=1");
        ?>
	<video autoplay muted loop src="bg.mp4"></video>
	<div class="nav">
		<ul class="navlist">
			<li><a href="../index.php">返回首页</a></li>
			<li><a href="../software/software.php">获取推荐软件</a></li>
			<li><a href="javascript:alert('请联系管理员\n邮箱: QSQ68686868@163.com');">申请网盘配额</a></li>
			<li><a href="javascript:alert('请联系管理员\n邮箱: QSQ68686868@163.com');">问题反馈</a></li>
		</ul>
	</div>
	<div class="vid">
	
	</div>
	<div id="main">
    
        <div class="box">
            <span></span>
            <div class="content child">
                <h2>桥的资源站</h2>
                <p>分享一些实用的东西</p>
                <a href="http://storage.qsq.cool:5666">进入⌈ 桥的资源站 ⌋</a>
            </div>
        </div>
  

    <div class="box">
        <span></span>
        <div class="content child">
            <h2>桥的网盘</h2>
            <p>登录即享不限速的网盘</p>
            <a href="https://qsq.cool:5666">登录⌈ 桥的网盘 ⌋</a>
        </div>
    </div>

    <div class="box">
        <span></span>
        <div class="content child">
            <h2>⌈NAS管理⌋</h2>
            <p>仅供管理员使用</p>
            <a href="http://storage.qsq.cool:9999">前往⌈ NAS管理 ⌋</a>
        </div>
    </div>
	</div>
</body>
</html>