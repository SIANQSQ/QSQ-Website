<!DOCTYPE html>
<html>
	<audio src="bgm.mp3" loop="loop"></audio>
	<head>
		<meta charset="utf-8">
		<title></title>
    <link rel="stylesheet" href="snake_style.css">
	<link rel="icon" href="snakeico.ico">
		<script type="text/javascript">
			function show(){
				var divobj=document.getElementById("game");
				var audioDom = document.querySelector("audio");
				divobj.style.display="block";
				audioDom.play();
				timer=setInterval(doMove, 200);
			}
		  function fresh()
			{
				location.reload();
			}
 
		</script>
	</head>
	<body background="slbg.jpg" 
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
			<li><a href="../index.php" target="_blank">返回首页</a></li>
			<li><a href="../index.php">更多游戏</a></li>
			<li><a href="javascript:alert('请多多思考哦！(๐॔˃̶ᗜ˂̶๐॓)');">游戏攻略</a></li>
			<li><a href="javascript:alert('请联系管理员\n邮箱: QSQ68686868@163.com');">问题反馈</a></li>
		</ul>
	</div>
	<div id = "btn" class="playgame">
		<button id = "anniu" class = "button" onclick="show()">开始游戏</button>
		<button id = "anniu2" class = "button" onclick="fresh()">重新开始</button>
	</div>
		<h3 align="center">游戏方法: 使用键盘 ⌈方向键⌋ 控制蛇的移动</h3>
	<div id="game"><canvas id="myCanvas" width="300" height="300" style="border:1px solid #5F5F9F;">
        </canvas></div>
        
        <script>
            var ctx = document.getElementById("myCanvas").getContext("2d"),
            r = [{
                x: 10,
                y: 9
            }, {
                x: 10,
                y: 8
            }],
            co = 40,
            e = null;
            var offOn=true;
            var offOn01=true;
            var num=3;
            var count=0;
            var color=["#000","#00ff00"];
            var timer;


        function doMove() {
            ctx.shadowBlur = 20, ctx.border = color[count];
            if (check(r[0], 0) || r[0].x < 0 || r[0].x >= 30 || r[0].y < 0 || r[0].y >= 30) return;
            e != null && ((co == 40 &&r[0].x == e.x && r[0].y + 1 == e.y) ||
            (co == 38 && r[0].x == e.x && r[0].y - 1 == e.y) || (co == 37 && r[0].x - 1 == e.x && r[0].y == e.y) ||
            (co == 39 && r[0].x + 1 == e.x && r[0].y == e.y)) ? (r.unshift(e), e = null, r.unshift(r.pop())) : (r.unshift(r.pop()));
            
            (co == 40 || co == 38) ? (r[0].x = r[1].x, r[0].y = r[1].y + (co == 40 ? 1 : -1)) : (r[0].x = r[1].x + (co == 39 ? 1 : -1), r[0].y = r[1].y);
            ctx.clearRect(0, 0, 300, 300);
            ctx.fillStyle=color[0];
            ctx.shadowColor = color[0];
            if (e) ctx.fillRect(e.x * 10, e.y * 10, 10, 10);
            ctx.fillStyle=color[count];
            ctx.shadowColor = color[count];
            for (var i = 0; i < r.length; i++) ctx.fillRect(r[i].x * 10, r[i].y * 10, 10, 10);
            while (e == null || check(e)) e = {
                y: (Math.random() * 30 >>> 0),
                x: (Math.random() * 30 >>> 0)
            };

            ctx.fillStyle=color[0];
            ctx.shadowBlur=0;
            ctx.textBaseline="top";
            ctx.textAlign="left";
            ctx.font="12px Arial";
            ctx.fillText("mark:"+(r.length - 2),10,10);
            if (check(r[0], 0) || r[0].x < 0 || r[0].x >= 30 || r[0].y < 0 || r[0].y >= 30){
                alert("桥的提示: 游戏结束 ヽ（≧□≦）ノ\n菜就多练\n你的分数: " + (r.length - 2));
            }

  
            if((r.length-2)==10){
            if(offOn01){
                clearInterval(timer);
                offOn01=false;
                var timer0=setInterval(function(){
                    if(num<=0){
                        clearInterval(timer0);
                    }
                    ctx.clearRect(0, 0, 300, 300);
                    ctx.font="20px Arial";
                    ctx.textBaseline="middle";
                    ctx.textAlign="center";
                    ctx.fillText("难度升级 <(￣︶￣)↗[GO!]",150,170);
					ctx.fillText("LEVEL UP:"+num,150,150);
                    num=--num<0?0:num;  
                },1000);
                    setTimeout(function(){
                        count=1;
                        timer=setInterval(doMove, 130);
                    },4000);
                }
            }
            offOn=true;
        }
		       

        document.onkeydown = function(event) {
            if(offOn){
                offOn=false;
                co = event.keyCode >= 37 && event.keyCode <= 40 && (Math.abs(event.keyCode - co) != 2) ? event.keyCode : co;
            }
            }
        function check(e, j) {
            for (var i = 0; i < r.length; i++)
                if (j != i && r[i].x == e.x && r[i].y == e.y) return true;
            return false;
        }
    </script>


		<a href="https://github.com/SIANQSQ" target="_blank" class="github-corner" aria-label="View source on GitHub">
        <svg width="80" height="80" viewBox="0 0 250 250" style="fill:#151513; color:#eee; position: absolute; top: 0; border: 0; right: 0;" aria-hidden="true"><path d="M0,0 L115,115 L130,115 L142,142 L250,250 L250,0 Z"></path><path d="M128.3,109.0 C113.8,99.7 119.0,89.6 119.0,89.6 C122.0,82.7 120.5,78.6 120.5,78.6 C119.2,72.0 123.4,76.3 123.4,76.3 C127.3,80.9 125.5,87.3 125.5,87.3 C122.9,97.6 130.6,101.9 134.4,103.2" fill="currentColor" style="transform-origin: 130px 106px;" class="octo-arm"></path><path d="M115.0,115.0 C114.9,115.1 118.7,116.5 119.8,115.4 L133.7,101.6 C136.9,99.2 139.9,98.4 142.2,98.6 C133.8,88.0 127.5,74.4 143.8,58.0 C148.5,53.4 154.0,51.2 159.7,51.0 C160.3,49.4 163.2,43.6 171.4,40.1 C171.4,40.1 176.1,42.5 178.8,56.2 C183.1,58.6 187.2,61.8 190.9,65.4 C194.5,69.0 197.7,73.2 200.1,77.6 C213.8,80.2 216.3,84.9 216.3,84.9 C212.7,93.1 206.9,96.0 205.4,96.6 C205.1,102.4 203.0,107.8 198.3,112.5 C181.9,128.9 168.3,122.5 157.7,114.1 C157.9,116.9 156.7,120.9 152.7,124.9 L141.0,136.5 C139.8,137.7 141.6,141.9 141.8,141.8 Z" fill="currentColor" class="octo-body"></path></svg>
    </a>
    <style>.github-corner:hover .octo-arm{animation:octocat-wave 560ms ease-in-out}@keyframes octocat-wave{0%,100%{transform:rotate(0)}20%,60%{transform:rotate(-25deg)}40%,80%{transform:rotate(10deg)}}@media (max-width:500px){.github-corner:hover .octo-arm{animation:none}.github-corner .octo-arm{animation:octocat-wave 560ms ease-in-out}}</style>
	</body>
</html>