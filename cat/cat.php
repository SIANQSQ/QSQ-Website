<!doctype html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>围住小猫</title>
	<link rel="icon" href="cat.ico">
	
    <style>
        * {
            padding: 0;
            margin: 0;
			list-style:none;
			text-decoration:none;
        }

        body {
            background-color: #eeeeee;
        }
       body {
    background-image: url('xmbg.jpg');
    background-size: cover;
    background-position: center top;
    background-repeat: no-repeat;
         }

        #catch-the-cat {
            width: 100%;
            margin-top: 52px;
            text-align: center;
			z-index: 0;
        }
		 .button {
            display: inline-block;
            margin: 10px; /* 调整按钮的位置 */
            padding: 10px 20px; /* 按钮内边距 */
            background-color: #007bff; /* 按钮背景色 */
            color: #fff; /* 按钮文字颜色 */
            border: none; /* 去掉按钮边框 */
            border-radius: 5px; /* 圆角 */
            font-size: 16px; /* 字体大小 */
            cursor: pointer; /* 鼠标悬停样式 */
        }
		.playgame{
			text-align:center
		}
		.nav {
			height:50px;
			background: linear-gradient(90deg,#0079FF,aqua);
			
			}
		
		.navlist li{
			float: left;
			height: 50px;
			line-height: 50px;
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
    </style>
</head>
<body background="xmbg.jpg" 
               style="background-repeat:no-repeat;
               background-attachment:fixed;
               ">
	<?php
        $db=mysqli_connect('localhost',"qsq","Qsq28465790","qsq_website");
        $check=mysqli_query($db,"SELECT `Cnt`, `time` FROM `count` WHERE Cnt=1");
        $res=mysqli_fetch_array($check);
        $out = $res['time']+1;
        $new=mysqli_query($db,"UPDATE `count` SET `time`= $out WHERE Cnt=1");
        ?>


		<div class="nav">
		<ul class="navlist">
			<li><a href="../index.php">返回首页</a></li>
			<li><a href="../index.php">更多游戏</a></li>
			<li><a href="javascript:alert('请多多思考哦！(๐॔˃̶ᗜ˂̶๐॓)');">游戏攻略</a></li>
			<li><a href="javascript:alert('请联系管理员\n邮箱: QSQ68686868@163.com');">问题反馈</a></li>
		</ul>
	</div>
	<script src="phaser.min.js"></script>
    <script src="catch-the-cat.js"></script>
	<audio src="bgm.m4a" loop="loop"></audio>
	<div id = "btn" class="playgame">
		<button id = "anniu" class = "button" onclick="start()">开始游戏</button>
	</div>
    <script type="text/javascript">
		var audioDom = document.querySelector("audio");
		var btn=document.querySelector("button");
		var cat=document.getElementById('catch-the-cat');
		function start(){
			audioDom.play();
			 window.game = new CatchTheCatGame({
        w: 11,
        h: 11,
        r: 20,
        backgroundColor: 0xffffff,
        parent: 'catch-the-cat',
        statusBarAlign: 'center',
        credit: 'www.QSQ.cool'
      });
			
		}
	</script>
   
    <div id="catch-the-cat"></div>

    <a href="https://github.com/SIANQSQ" target="_blank" class="github-corner" aria-label="View source on GitHub">
        <svg width="80" height="80" viewBox="0 0 250 250" style="fill:#151513; color:#eee; position: absolute; top: 0; border: 0; right: 0;" aria-hidden="true"><path d="M0,0 L115,115 L130,115 L142,142 L250,250 L250,0 Z"></path><path d="M128.3,109.0 C113.8,99.7 119.0,89.6 119.0,89.6 C122.0,82.7 120.5,78.6 120.5,78.6 C119.2,72.0 123.4,76.3 123.4,76.3 C127.3,80.9 125.5,87.3 125.5,87.3 C122.9,97.6 130.6,101.9 134.4,103.2" fill="currentColor" style="transform-origin: 130px 106px;" class="octo-arm"></path><path d="M115.0,115.0 C114.9,115.1 118.7,116.5 119.8,115.4 L133.7,101.6 C136.9,99.2 139.9,98.4 142.2,98.6 C133.8,88.0 127.5,74.4 143.8,58.0 C148.5,53.4 154.0,51.2 159.7,51.0 C160.3,49.4 163.2,43.6 171.4,40.1 C171.4,40.1 176.1,42.5 178.8,56.2 C183.1,58.6 187.2,61.8 190.9,65.4 C194.5,69.0 197.7,73.2 200.1,77.6 C213.8,80.2 216.3,84.9 216.3,84.9 C212.7,93.1 206.9,96.0 205.4,96.6 C205.1,102.4 203.0,107.8 198.3,112.5 C181.9,128.9 168.3,122.5 157.7,114.1 C157.9,116.9 156.7,120.9 152.7,124.9 L141.0,136.5 C139.8,137.7 141.6,141.9 141.8,141.8 Z" fill="currentColor" class="octo-body"></path></svg>
    </a>
    <style>.github-corner:hover .octo-arm{animation:octocat-wave 560ms ease-in-out}@keyframes octocat-wave{0%,100%{transform:rotate(0)}20%,60%{transform:rotate(-25deg)}40%,80%{transform:rotate(10deg)}}@media (max-width:500px){.github-corner:hover .octo-arm{animation:none}.github-corner .octo-arm{animation:octocat-wave 560ms ease-in-out}}</style>
</body>
</html>
