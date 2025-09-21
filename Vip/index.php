<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Neon Music Player with Lyrics</title>
    <style>
        :root {
            --neon-blue: #0ff0fc;
            --neon-purple: #9600ff;
            --dark-bg: #0a0a12;
            --panel-bg: rgba(15, 15, 25, 0.8);
            --text-light: #e0e0ff;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--dark-bg);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-light);
            overflow: hidden;
        }
        
        .tech-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                url('https://le.ly93.cc/354/1066232669/favicon.ico') center/cover no-repeat,
                radial-gradient(circle at 20% 30%, rgba(9, 0, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 0, 234, 0.1) 0%, transparent 50%);
            z-index: -1;
            opacity: 0.3;
        }
        
        .player-container {
            width: 380px;
            background: var(--panel-bg);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 
                0 0 15px rgba(0, 238, 255, 0.3),
                inset 0 0 10px rgba(150, 0, 255, 0.2);
            border: 1px solid rgba(100, 200, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .player-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                var(--neon-blue), 
                var(--neon-purple), 
                var(--neon-blue));
            z-index: -1;
            border-radius: 18px;
            animation: borderGlow 3s linear infinite;
            opacity: 0.7;
        }
        
        @keyframes borderGlow {
            0% { filter: blur(5px); opacity: 0.7; }
            50% { filter: blur(7px); opacity: 0.5; }
            100% { filter: blur(5px); opacity: 0.7; }
        }
        
        .player-title {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--neon-blue);
            text-shadow: 0 0 10px rgba(0, 238, 255, 0.5);
        }
        
        .album-cover {
            width: 180px;
            height: 180px;
            margin: 0 auto 20px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 0 20px rgba(0, 238, 255, 0.4);
            background: linear-gradient(45deg, #1a1a2e, #16213e);
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--neon-blue);
            font-size: 14px;
        }
        
        .song-info {
            text-align: center;
            margin-bottom: 15px;
        }
        
        .song-name {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 5px;
            color: white;
        }
        
        .song-artist {
            font-size: 14px;
            color: var(--neon-blue);
            opacity: 0.8;
        }
        
        .lyrics-container {
            height: 200px;
            overflow-y: auto;
            margin: 20px 0;
            padding: 10px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            scrollbar-width: thin;
            scrollbar-color: var(--neon-purple) transparent;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        
        .lyrics-container::-webkit-scrollbar {
            width: 4px;
        }
        
        .lyrics-container::-webkit-scrollbar-thumb {
            background-color: var(--neon-purple);
            border-radius: 2px;
        }
        
        .lyrics-line {
            margin: 15px 0;
            padding: 5px 10px;
            color: rgba(224, 224, 255, 0.7);
            text-align: center;
            transition: all 0.3s ease;
            opacity: 0.7;
            white-space: pre-line;
        }
        
        .lyrics-line.active {
            color: var(--neon-blue);
            font-size: 18px;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(0, 238, 255, 0.7);
            opacity: 1;
            transform: scale(1.05);
        }
        
        .player-controls {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        audio {
            width: 100%;
            filter: invert(0.9) hue-rotate(180deg) saturate(2);
            opacity: 0.9;
        }
        
        .control-buttons {
            display: flex;
            justify-content: space-between;
        }
        
        .control-btn {
            background: linear-gradient(135deg, var(--neon-purple), var(--neon-blue));
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 0 15px rgba(0, 238, 255, 0.3);
            flex: 1;
            margin: 0 5px;
            text-align: center;
            font-size: 12px;
        }
        
        .control-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 238, 255, 0.6);
        }
        
        .audio-controls {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        
        .play-pause-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--neon-purple), var(--neon-blue));
            border: none;
            color: black;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 10px rgba(0, 238, 255, 0.5);
        }
        
        .playlist-container {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 300px;
            background: var(--panel-bg);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 0 10px rgba(0, 238, 255, 0.3);
            max-height: 80vh;
            overflow-y: auto;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            z-index: 10;
        }
        
        .playlist-container.show {
            transform: translateX(0);
        }
        
        .playlist-title {
            color: var(--neon-blue);
            margin-bottom: 10px;
            text-align: center;
            font-size: 16px;
        }
        
        .playlist-item {
            padding: 8px 10px;
            border-radius: 5px;
            margin-bottom: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .playlist-item:hover {
            background: rgba(100, 200, 255, 0.1);
        }
        
        .playlist-item.active {
            background: linear-gradient(90deg, rgba(150, 0, 255, 0.3), rgba(0, 238, 255, 0.3));
            color: white;
        }
        
        .toggle-playlist {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--neon-purple), var(--neon-blue));
            color: black;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 0 10px rgba(0, 238, 255, 0.5);
            z-index: 11;
        }
        
        @media (max-width: 480px) {
            .player-container {
                width: 90%;
                padding: 20px;
            }
            
            .playlist-container {
                width: 80%;
                right: 10px;
            }
        }
    </style>
<!-- Matomo -->
<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="https://chiikiresfreenf.matomo.cloud/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '1']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src='https://cdn.matomo.cloud/chiikiresfreenf.matomo.cloud/matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->

</head>

<body>
    <div class="tech-bg"></div>
    
    <div class="player-container">
        <button class="toggle-playlist" id="togglePlaylist">≡</button>
        
        <h1 class="player-title">Neon Player</h1>
        
        <div class="album-cover" id="albumCover">Album Art</div>
        
        <div class="song-info">
            <div class="song-name" id="currentSongDisplay">Ready</div>
            <div class="song-artist" id="songArtist">Artist</div>
        </div>
        
        <div class="lyrics-container" id="lyricsContainer">
            <div class="lyrics-line">歌词加载中...</div>
        </div>
        
        <div class="player-controls">
            <audio id="audioPlayer" controls></audio>
            
            <div class="audio-controls">
                <button class="play-pause-btn" id="playPauseBtn">▶</button>
            </div>
            
            <div class="control-buttons">
                <button class="control-btn" onclick="playPrev()">上一首</button>
                <button class="control-btn" onclick="playNext()">下一首</button>
            </div>
        </div>
    </div>
    
    <div class="playlist-container" id="playlistContainer">
        <div class="playlist-title">歌单列表</div>
        <div id="playlistItems"></div>
    </div>

    <script>
        // 音乐列表（包含所有歌词）
        const songs = [
            { 
                url: "http://music.163.com/song/media/outer/url?id=2696490452.mp3", 
                name: "BarBarBar",
                artist: "Artist",
                lrc: `[00:00.00]暂无歌词`
            },
            { 
                url: "http://music.163.com/song/media/outer/url?id=2703058322.mp3", 
                name: "又活了一天",
                artist: "Artist",
                lrc: '[00:00.00]又活了一天（蚊子音DJ 版）\n\n[00:00.14]词Lyrics：丁登音乐\\电力金刚西柚\n\n[00:00.29]曲Composed：丁登音乐\\是的麦克雷\n\n[00:00.44]OP：丁登音乐\n\n[00:00.58]出品人Publisher：苏彬\n\n[00:00.73]监制Executive producer：庄侃\n\n[00:00.88]制作人Produced：庄侃\\是的麦克雷\n\n[00:01.02]混音师Mixing Engineer：丁登音乐\\冰美式\n\n[00:01.17]录音师Recording Engineer：丁登音乐\\擂茶\n\n[00:01.32]发行统筹Release Coordinator：尖尖@三喜音乐\n\n[00:01.47]宣推Marketing：丁登音乐\\玲Greeny\\苏彬\n\n[00:02.52]周一王子吻我都不想醒\n\n[00:04.14]闹铃说不行不要再躺平\n\n[00:07.29]深呼吸周二错过地铁one minute\n\n[00:10.56]不要垂头丧气我想告诉自己\n\n[00:14.31]努力周三need a cup of coffee\n\n[00:16.95]任务有点急打起精神要注意\n\n[00:20.37]天气晴周四就练火眼金睛\n\n[00:22.35]变DDL 的粉碎机等周五放工一起happy\n\n[00:26.40]Oh come and say wow wow wow\n\n[00:28.29]期待周末的来临\n\n[00:29.76]Oh come and say wow wow wow\n\n[00:31.47]启动快乐的引擎\n\n[00:32.97]Oh come and say wow wow wow\n\n[00:34.71]和朋友开起party\n\n[00:35.58]这就是我平凡但真实的周记okok\n\n[00:37.14]没关系\n\n[00:37.92]又活了一天已经很厉害了\n\n[00:42.48]眨眼睛\n\n[00:42.96]确认这世界勇气不怕翻车\n\n[00:46.44]深呼吸\n\n[00:48.24]看我哭过笑过又如何\n\n[00:49.59]我还是会大声唱着歌\n\n[01:05.51]努力周三need a cup of coffee\n\n[01:08.13]任务有点急打起精神要注意\n\n[01:11.37]天气晴周四就练火眼金睛\n\n[01:13.56]变DDL 的粉碎机等周五放工一起happy\n\n[01:17.58]Oh come and say wow wow wow\n\n[01:19.50]期待周末的来临\n\n[01:20.22]Oh come and say wow wow wow\n\n[01:22.65]启动快乐的引擎\n\n[01:24.15]Oh come and say wow wow wow\n\n[01:25.98]和朋友开起party\n\n[01:27.66]这就是我平凡但真实的周记okok\n\n[01:29.10]没关系\n\n[01:30.15]又活了一天已经很厉害了\n\n[01:33.42]眨眼睛\n\n[01:33.78]确认这世界勇气不怕翻车\n\n[01:37.65]深呼吸\n\n[01:39.42]看我哭过笑过又如何\n\n[01:41.97]我还是会大声唱着歌'
            },
            { 
                url: "http://music.163.com/song/media/outer/url?id=1495496315.mp3", 
                name: "说散就散",
                artist: "原唱：JC",
                lrc: `[00:00.96]干嘛听苦情歌\n[00:02.41]以为多浪漫\n[00:03.63]再浪漫都被拆散\n[00:05.52]说要平平淡淡\n[00:06.90]长路漫漫\n[00:07.56]一起再共患难\n[00:09.23]高脚杯在陪伴\n[00:11.20]以为决定多果断\n[00:12.92]在青春快过半的阶段\n[00:14.78]失去了对爱的基本判断\n[00:16.72]你说她来者不拒\n[00:18.45]没酒精她都不去\n[00:20.42]眼里是 money money\n[00:22.13]根本不用深思熟虑\n[00:24.27]你说她像只狐狸\n[00:26.90]把别人蒙在鼓里\n[00:28.40]你没有 money money\n[00:29.65]那她对你置之不理\n[00:31.20]如果再遇到爱的人\n[00:32.97]记住去拉着她的手\n[00:34.84]告诉她如果你没有她\n[00:36.91]你就一无所有\n[00:38.44]你现在在什么地方\n[00:40.19]你现在过得怎样\n[00:42.11]你是否和我一样\n[00:43.77]是否在外漂泊流浪\n[00:45.38]这份爱\n[00:46.60]会不会会不会\n[00:48.19]让你也好疲惫\n[00:49.92]会不会会不会\n[00:51.79]偷偷掉眼泪\n[00:53.82]如果抓得紧不让我走\n[00:57.84]怎么会狼狈`
            },
            { 
                url: "http://music.163.com/song/media/outer/url?id=2637169478.mp3", 
                name: "牵丝戏",
                artist: "银临/Aki阿杰",
                lrc: `[00:03.66]嘲笑谁恃美扬威\n[00:07.38]没了心如何相配\n[00:10.71]盘铃声清脆\n[00:12.51]帷幕间灯火幽微\n[00:14.34]我和你最天生一对\n[00:18.63]没了你才算原罪\n[00:22.41]没了心才好相配\n[00:25.68]你褴褛我彩绘\n[00:27.60]并肩行过山与水\n[00:29.49]你憔悴我替你明媚\n[00:33.15]是你吻开笔墨\n[00:34.92]染我眼角珠泪\n[00:36.90]演离合相遇悲喜为谁\n[00:40.77]他们迂回误会\n[00:42.54]我却只由你支配\n[00:48.24]兰花指捻红尘似水\n[00:51.75]三尺红台万事入歌吹\n[00:55.41]唱别久悲不成悲\n[00:57.54]十分红处竟成灰\n[00:59.49]愿谁记得谁最好的年岁\n[01:37.47]你一牵我舞如飞\n[01:41.19]你一引我懂进退\n[01:44.43]苦乐都跟随\n[01:46.29]举手投足不违背\n[01:48.12]将谦卑温柔成绝对\n[01:51.90]你错我不肯对\n[01:53.70]你懵懂我蒙昧\n[01:55.62]心火怎甘心扬汤止沸\n[01:59.52]你枯我不曾萎\n[02:01.35]你倦我也不敢累\n[02:03.06]用什么暖你一千岁\n[02:06.69]风雪依稀秋白发尾\n[02:10.50]灯火葳蕤揉皱你眼眉\n[02:14.19]假如你舍一滴泪\n[02:16.32]假如老去我能陪\n[02:18.09]烟波里成灰也去得完美\n[02:22.83]风雪依稀秋白发尾\n[02:25.50]灯火葳蕤揉皱你眼眉\n[02:29.22]假如你舍一滴泪\n[02:31.35]假如老去我能陪\n[02:33.18]烟波里成灰也去得完美`
            },
            { 
                url: "http://music.163.com/song/media/outer/url?id=2151135165.mp3", 
                name: "天下",
                artist: "张杰",
                lrc: `[00:25.770]烽烟起寻爱似浪淘沙\n[00:35.340]遇见她如春水映梨花\n[00:41.940]挥剑断天涯相思轻放下\n[00:48.780]梦中我痴痴牵挂\n[00:55.620]顾不顾将相王侯\n[00:57.270]管不管万世千秋\n[00:58.950]求只求爱化解\n[01:00.630]这万丈红尘纷乱永无休\n[01:03.180]爱更爱天长地久\n[01:04.800]要更要似水温柔\n[01:06.420]谁在乎谁主春秋\n[01:08.730]一生有爱何惧风飞沙\n[01:11.880]悲白发留不住芳华\n[01:15.690]抛去江山如画\n[01:17.340]换她笑面如花\n[01:19.050]抵过这一生空牵挂\n[01:21.990]心若无怨爱恨也随她\n[01:25.200]天地大情路永无涯\n[01:28.740]只为她袖手天下\n[02:02.310]顾不顾将相王侯\n[02:03.960]管不管万世千秋\n[02:05.610]求只求爱化解\n[02:07.320]这万丈红尘纷乱永无休\n[02:09.840]爱更爱天长地久\n[02:11.460]要更要似水温柔\n[02:13.080]谁在乎谁主春秋\n[02:15.480]一生有爱何惧风飞沙\n[02:18.570]悲白发留不住芳华\n[02:22.350]抛去江山如画\n[02:24.000]换她笑面如花\n[02:25.710]抵过这一生空牵挂\n[02:28.650]心若无怨爱恨也随她\n[02:31.830]天地大情路永无涯\n[02:35.400]只为她袖手天下\n[02:42.120]一生有爱何惧风飞沙\n[02:45.270]悲白发留不住芳华\n[02:48.990]抛去江山如画\n[02:50.640]换她笑面如花\n[02:52.350]抵过这一生空牵挂\n[02:55.320]心若无怨爱恨也随她\n[02:58.560]天地大情路永无涯\n[03:02.040]只为她袖手天下\n[03:08.520]烽烟起寻爱似浪淘沙\n[03:15.240]遇见她如春水映梨花\n[03:21.960]挥剑断天涯相思轻放下\n[03:28.740]梦中我痴痴牵挂`
            },
            { 
                url: "https://fs-im-kefu.7moor-fs1.com/ly/4d2c3f00-7d4c-11e5-af15-41bf63ae4ea0/1746949398978/G.mp3", 
                name: "唯一",
                artist: "澜昕（翻唱）",
                lrc: `[00:16.684]你真的懂唯一的定义，\n[00:22.678]并不简单如呼吸，\n[00:29.997]你真的希望你能厘清，\n[00:35.943]若没交⼼怎么说明，\n[00:41.531]我真的爱你 句句不轻易，\n[00:54.973]眼神中飘移 总是在关键时刻清楚洞悉，\n[01:08.456]你的不坚定 配合我颠沛流离，\n[01:21.747]死去中清醒 明⽩你背着我聪明，\n[01:49.764]那些我 想说的 没说的 话，\n[01:56.337]有时我 怀疑呢 只是我 傻瓜，\n[02:02.919]但如果真的爱 不会算计，\n[02:05.618]爱是不嫉妒 不张狂 不求⾃⼰，\n[02:09.323]无关你的回应 永不⽌息，\n[02:14.093]你知道，\n[02:15.101]我真的爱你 没⼈能比拟，\n[02:28.116]眼神没肯定 总是在关键时刻清楚洞悉，\n[02:41.758]你的不坚定 配合我颠沛流离，\n[02:55.086]死去中清醒 明⽩你背着我聪明，\n[03:07.422]我知道，\n[03:14.213]爱本质无异 是因为⼈多得拥挤，\n[03:21.851]你不想证明 证明我是你唯一，\n[03:34.330]证明我是你唯一。\n[03:40.360]翻唱：澜昕\n[03:40.528]后期：早秋`
            },
            { 
                url: "http://music.163.com/song/media/outer/url?id=1381755293.mp3", 
                name: "山楂树之恋",
                artist: "大能人",
                lrc: `[00:11.570]我的山楂树之恋\n[00:14.590]只有是和你才会纯洁\n[00:17.540]可以丢弃\n[00:18.730]我的底线\n[00:20.650]锁定与你的是我视线\n[00:23.690]我的山楂树之恋\n[00:26.800]永远站在你的身边\n[00:29.670]我保证我的爱不会变\n[00:32.110]共享永恒时间\n[00:33.120]像蝴蝶起舞翩翩\n[00:36.050]每次懊恼在于相见恨晚\n[00:38.960]不管相隔的距离是长\n[00:41.120]或是短\n[00:42.090]能在一起的时候不要快只想慢\n[00:45.320]想和你有个孩子\n[00:46.760]围着你团团转\n[00:48.270]世界变化不停\n[00:49.730]人潮川流不息\n[00:51.250]不在乎沉淀你肩膀上的经历\n[00:54.200]让你少份畏惧\n[00:55.870]还你一颗少女心\n[00:57.440]有一种超凡动力是为你而打拼\n[01:00.712]爱你的坦诚\n[01:01.781]像一面清澈的湖水\n[01:03.621]就算眼睛肿了我也觉得世上你最美\n[01:06.632]许愿十年之后你在我的枕边睡\n[01:09.546]我用我的嘴巴抚平你一天的疲惫\n[01:12.644]心里总有期待所以过的度日如年\n[01:15.885]每天会关注你生活的片片面面\n[01:18.766]你说心里话的时候我像在充电\n[01:21.736]不理睬的时候我只能自己去找空间\n[01:24.846]我的山楂树之恋\n[01:27.944]只有是和你才会纯洁\n[01:30.864]可以丢弃\n[01:32.057]我的底线\n[01:33.959]锁定与你的是我视线\n[01:37.057]我的山楂树之恋\n[01:40.137]永远站在你的身边\n[01:43.048]我保证我的爱不会变\n[01:45.447]共享永恒时间\n[01:46.447]像蝴蝶起舞翩翩\n[01:49.349]你的喜好你的习惯\n[01:50.887]你爱吃的我都记着\n[01:52.399]你爱的高冷我做不来\n[01:53.768]可以逐渐适应着\n[01:55.768]我不会\n[01:56.387]你没睡我不睡\n[01:58.459]即使第二天和你在一起会很疲惫\n[02:01.584]过的自由自在\n[02:02.992]美丽置身事外\n[02:04.525]陪你走路回家在每个\n[02:06.465]All day all night\n[02:07.647]也不能深陷情海\n[02:09.092]为了你的那一半\n[02:10.644]用太多的精力\n[02:11.774]因为上天自有安排\n[02:14.073]你是一只飞鸟\n[02:15.832]飞上我的树梢\n[02:17.174]从此我乏味的生活\n[02:19.353]变得热闹\n[02:20.323]我知道\n[02:21.313]你会为我停留\n[02:23.503]时间也会随之\n[02:24.872]而过的很久\n[02:26.313]说什么好\n[02:27.842]念什么糟\n[02:29.372]行如此情\n[02:30.533]却无从知晓\n[02:32.835]我怕来不及\n[02:34.353]我怕保不齐\n[02:35.946]山楂树下站的我和你\n[02:38.323]我的山楂树之恋\n[02:41.274]只有是和你才会纯洁\n[02:44.309]可以丢弃\n[02:45.405]我的底线\n[02:47.309]锁定与你的是我视线\n[02:50.405]我的山楂树之恋\n[02:53.485]永远站在你的身边\n[02:56.382]我保证我的爱不会变\n[02:58.823]共享永恒时间\n[02:59.872]像蝴蝶起舞翩翩`
            },
            { 
                url: "http://music.163.com/song/media/outer/url?id=2632093404.mp3", 
                name: "瞬",
                artist: "Artist",
                lrc: `[00:20.400]我想说不清哪天\n[00:24.210]你就会回来\n[00:26.700]可太多的思念\n[00:28.890]却压着时钟转\n[00:33.840]喜欢在夜深人静\n[00:37.740]零碎的不堪\n[00:40.740]能孤单的大胆\n[00:46.230]太多挂念\n[00:49.680]光好刺眼\n[00:53.100]殆尽之前\n[00:55.680]你出现在我眼前\n[00:58.890]就当是我的幻觉慢一点\n[01:04.860]如果倒转思念\n[01:07.980]在这之前\n[01:09.990]能够将我换为你来选\n[01:13.590]你要让时间怎么转\n[01:20.340]刚错过的怎么换\n[01:27.150]不想到醒来缺一块\n[01:33.840]我想过忘记\n[01:35.580]是最后最坏的打算\n[01:40.830]一尘不染\n[01:44.070]如此简单\n[02:16.380]你羞涩的拍下的相片纸\n[02:18.480]第一次的画面\n[02:19.830]你让我触动了这按键\n[02:21.900]是放松的那面\n[02:22.980]再到后来慢慢的瓦解\n[02:24.810]在暂时分别那天\n[02:26.490]谁能够想到那是我们\n[02:28.500]两人之间最后的一面\n[02:30.810]明明在这之前\n[02:32.310]相拥的如此坚定\n[02:34.050]说着一直在身边\n[02:36.660]说过要一起看的海\n[02:38.850]现在我独自等待\n[02:42.090]你要让时间怎么转\n[02:48.870]刚错过的怎么换\n[02:55.740]不想到醒来缺一块\n[03:02.280]我想过忘记\n[03:04.140]是最后最坏的打算\n[03:09.030]我的无力成为了我的败笔\n[03:12.300]我是无法做到真的毫不在意\n[03:15.870]我只能做的只是每天\n[03:17.910]默念默念\n[03:19.500]忘记是最后最后的最坏打算\n[03:22.950]一尘不染\n[03:26.370]如此简单\n[03:33.210]不断的失重\n[03:34.830]直到我失控\n[03:36.510]没有任何理由\n[03:39.720]你已经看见\n[03:40.860]怎会相信我说的我不痛\n[03:43.920]你要让时间怎么转\n[03:50.190]刚错过的怎么换\n[03:56.970]不想到醒来缺一块\n[04:03.600]我想过忘记\n[04:05.400]是最后最坏的打算\n[04:10.530]一尘不染\n[04:13.950]如此简单`
            }
        ];
        
        let currentSongIndex = -1;
        let audio;
        let lyricsInterval;
        let lastActiveLine = null;

        // 页面加载完成后执行
        function initPlayer() {
            audio = document.getElementById("audioPlayer");
            const playPauseBtn = document.getElementById("playPauseBtn");
            const togglePlaylistBtn = document.getElementById("togglePlaylist");
            const playlistContainer = document.getElementById("playlistContainer");
            
            // 初始化歌单
            renderPlaylist();
            
            // 第一次随机选择歌曲
            currentSongIndex = Math.floor(Math.random() * songs.length);
            loadSong(currentSongIndex);
            
            // 设置播放结束事件
            audio.addEventListener('ended', playNext);
            
            // 添加播放状态监听
            audio.addEventListener('play', () => {
                playPauseBtn.textContent = "❚❚";
                updateLyrics();
            });
            
            audio.addEventListener('pause', () => {
                playPauseBtn.textContent = "▶";
                clearInterval(lyricsInterval);
            });
            
            // 播放/暂停按钮
            playPauseBtn.addEventListener('click', () => {
                if (audio.paused) {
                    audio.play().catch(e => {
                        console.log("播放失败:", e.message);
                    });
                } else {
                    audio.pause();
                }
            });
            
            // 切换歌单显示
            togglePlaylistBtn.addEventListener('click', () => {
                playlistContainer.classList.toggle('show');
            });
            
            // 点击页面任意位置解锁音频
            document.addEventListener('click', unlockAudio, { once: true });
        }
        
        // 渲染歌单列表
        function renderPlaylist() {
            const playlistItems = document.getElementById("playlistItems");
            playlistItems.innerHTML = '';
            
            songs.forEach((song, index) => {
                const item = document.createElement('div');
                item.className = 'playlist-item';
                if (index === currentSongIndex) {
                    item.classList.add('active');
                }
                item.textContent = `${song.name} - ${song.artist}`;
                item.addEventListener('click', () => {
                    currentSongIndex = index;
                    loadSong(index);
                    renderPlaylist();
                });
                playlistItems.appendChild(item);
            });
        }
        
        // 解析LRC歌词（改进版）
        function parseLRC(lrcText) {
            if (!lrcText || lrcText.includes("暂无歌词")) return [];
            
            // 处理换行符，统一为\n
            lrcText = lrcText.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
            
            const lines = lrcText.split('\n');
            const result = [];
            const timeRegex = /$$(\d{2}):(\d{2})\.(\d{2,3})$$/g;
            
            for (const line of lines) {
                let match;
                const times = [];
                let text = line;
                
                // 提取所有时间标签
                while ((match = timeRegex.exec(line)) !== null) {
                    const minutes = parseInt(match[1]);
                    const seconds = parseInt(match[2]);
                    const milliseconds = parseInt(match[3].padEnd(3, '0').substring(0, 3));
                    times.push(minutes * 60 + seconds + milliseconds / 1000);
                    
                    // 移除时间标签，保留歌词文本
                    text = text.replace(match[0], '').trim();
                }
                
                // 如果有时间标签，则添加到结果中
                if (times.length > 0) {
                    for (const time of times) {
                        result.push({ time, text });
                    }
                }
                // 如果没有时间标签，可能是普通文本（如标题），忽略或单独处理
            }
            
            // 按时间排序
            result.sort((a, b) => a.time - b.time);
            return result;
        }

        // 加载歌曲
        function loadSong(index) {
            const song = songs[index];
            document.getElementById("currentSongDisplay").textContent = song.name;
            document.getElementById("songArtist").textContent = song.artist;
            
            // 更新专辑封面（这里使用简单的颜色块代替实际图片）
            const albumCover = document.getElementById("albumCover");
            albumCover.style.background = `linear-gradient(45deg, #${Math.floor(Math.random()*16777215).toString(16)}, #${Math.floor(Math.random()*16777215).toString(16)})`;
            albumCover.textContent = "Album Art";
            
            // 设置音频源
            audio.src = song.url;
            
            // 解析歌词
            try {
                const lrcText = song.lrc;
                const lyrics = parseLRC(lrcText);
                
                // 清空现有歌词
                const lyricsContainer = document.getElementById("lyricsContainer");
                lyricsContainer.innerHTML = '';
                
                // 创建歌词行元素
                const lyricLines = {};
                lyrics.forEach(({ time, text }) => {
                    const line = document.createElement('div');
                    line.className = 'lyrics-line';
                    line.dataset.time = time;
                    line.textContent = text;
                    lyricLines[time] = line;
                    lyricsContainer.appendChild(line);
                });
                
                // 存储歌词行引用
                window.lyricLines = lyricLines;
            } catch (e) {
                console.error("歌词解析错误:", e);
                document.getElementById("lyricsContainer").innerHTML = '<div class="lyrics-line">歌词解析失败</div>';
            }
            
            // 如果音频之前被暂停，保持暂停状态
            if (audio.paused) {
                audio.load(); // 重新加载音频
            } else {
                audio.play().catch(e => {
                    console.log("自动播放被阻止:", e.message);
                    // 显示播放按钮让用户手动点击
                    unlockAudio();
                });
            }
        }

        // 更新歌词显示
        function updateLyrics() {
            const currentTime = audio.currentTime;
            const lyrics = window.lyricLines || [];
            
            // 查找当前时间对应的歌词
            let currentLine = null;
            for (const time in lyrics) {
                if (currentTime >= parseFloat(time)) {
                    currentLine = lyrics[time];
                } else {
                    break;
                }
            }
            
            // 更新歌词高亮
            if (currentLine) {
                const lyricsContainer = document.getElementById("lyricsContainer");
                const lines = lyricsContainer.getElementsByClassName("lyrics-line");
                
                // 移除之前的高亮
                for (let i = 0; i < lines.length; i++) {
                    lines[i].classList.remove("active");
                }
                
                // 添加新的高亮
                if (currentLine) {
                    // 通过时间找到对应的DOM元素
                    for (let i = 0; i < lines.length; i++) {
                        if (lines[i].dataset.time === currentLine.time.toString()) {
                            lines[i].classList.add("active");
                            
                            // 滚动到视图
                            lines[i].scrollIntoView({ behavior: "smooth", block: "center" });
                            break;
                        }
                    }
                }
            }
        }

        // 解锁音频（解决浏览器自动播放限制）
        function unlockAudio() {
            if (audio.paused) {
                audio.play().then(() => {
                    // 自动播放成功
                }).catch(e => {
                    // 自动播放被阻止，显示播放按钮
                    console.log("自动播放被阻止:", e.message);
                });
            }
        }

        // 播放上一首
        function playPrev() {
            currentSongIndex = (currentSongIndex - 1 + songs.length) % songs.length;
            loadSong(currentSongIndex);
        }

        // 播放下一首
        function playNext() {
            currentSongIndex = (currentSongIndex + 1) % songs.length;
            loadSong(currentSongIndex);
        }

        // 页面加载完成后初始化播放器
        window.addEventListener('DOMContentLoaded', initPlayer);
    </script>
</body>
</html>