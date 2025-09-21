<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>泰菲的资源库</title>
    <link rel="icon" href="favicon.ico">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #121212;
            font-family: "Microsoft YaHei", sans-serif;
        }
        .video-container {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }
        #myVideo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #000;
        }
        .control-bar {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 100;
            opacity: 0;
            transition: opacity 0.3s;
            display: flex;
            gap: 10px;
        }
        .control-bar:hover {
            opacity: 0.9;
        }
        .control-btn {
            padding: 8px 16px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }
        .control-btn:hover {
            background: rgba(0, 0, 0, 0.9);
        }
        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 18px;
            display: none;
        }
        .error-message {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.8);
            color: #ff5555;
            padding: 20px;
            border-radius: 10px;
            max-width: 80%;
            text-align: center;
            display: none;
        }
        .retry-btn {
            margin-top: 15px;
            padding: 8px 20px;
            background: #ff5555;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .audio-status {
            color: white;
            background: rgba(0,0,0,0.5);
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            margin-top: 5px;
            display: none;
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
    <div class="video-container">
        <video 
            id="myVideo" 
            controls 
            autoplay 
            playsinline
            poster="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=">
            <source src="https://le.ly93.cc/354/1064235059/标清.mp4" type="video/mp4">
        </video>
        
        <div class="control-bar">
            <button id="qualityBtn" class="control-btn">切换为高清</button>
            <button id="unmuteBtn" class="control-btn">解除静音</button>
            <div id="audioStatus" class="audio-status">音频: 可用</div>
        </div>
        
        <div class="loading" id="loadingIndicator">视频加载中...</div>
        
        <div class="error-message" id="errorMsg">
            <div id="errorText"></div>
            <button class="retry-btn" id="retryBtn">重试</button>
        </div>
    </div>

    <script>
        // 元素获取
        const video = document.getElementById('myVideo');
        const qualityBtn = document.getElementById('qualityBtn');
        const unmuteBtn = document.getElementById('unmuteBtn');
        const audioStatus = document.getElementById('audioStatus');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const errorMsg = document.getElementById('errorMsg');
        const errorText = document.getElementById('errorText');
        const retryBtn = document.getElementById('retryBtn');
        const controlBar = document.querySelector('.control-bar');
        
        // 视频源配置
        const videoSources = {
            standard: {
                url: 'https://le.ly93.cc/354/1064235059/标清.mp4',
                label: '标清'
            },
            hd: {
                url: 'https://le.ly93.cc/354/1064266729/高清.mp4',
                label: '高清'
            }
        };
        
        // 当前视频质量
        let currentQuality = 'standard';
        let hideControlsTimeout;
        
        // 初始化视频设置
        video.muted = true; // 初始静音以满足自动播放策略
        
        // 显示/隐藏控制按钮
        const showControls = () => {
            controlBar.style.opacity = '0.9';
            clearTimeout(hideControlsTimeout);
            hideControlsTimeout = setTimeout(() => {
                controlBar.style.opacity = '0';
            }, 3000);
        };
        
        // 检查音频状态
        const checkAudioStatus = () => {
            // 通过canplaytype检测音频支持
            const hasAudio = video.mozHasAudio || 
                           Boolean(video.webkitAudioDecodedByteCount) || 
                           Boolean(video.audioTracks && video.audioTracks.length);
            
            audioStatus.textContent = hasAudio ? '音频: 可用' : '音频: 不可用';
            audioStatus.style.display = 'block';
            unmuteBtn.style.display = hasAudio ? 'block' : 'none';
            
            // 如果音频可用且当前是静音状态，显示解除静音按钮
            if (hasAudio && video.muted) {
                unmuteBtn.style.display = 'block';
            } else {
                unmuteBtn.style.display = 'none';
            }
            
            setTimeout(() => {
                audioStatus.style.display = 'none';
            }, 3000);
        };
        
        // 解除静音
        const unmuteVideo = () => {
            video.muted = false;
            unmuteBtn.style.display = 'none';
            audioStatus.textContent = '音频: 已启用';
            audioStatus.style.display = 'block';
            setTimeout(() => {
                audioStatus.style.display = 'none';
            }, 2000);
        };
        
        // 切换视频质量
        const switchQuality = async () => {
            try {
                loadingIndicator.style.display = 'block';
                errorMsg.style.display = 'none';
                qualityBtn.disabled = true;
                
                const newQuality = currentQuality === 'standard' ? 'hd' : 'standard';
                const source = videoSources[newQuality];
                
                const currentTime = video.currentTime;
                const wasMuted = video.muted;
                
                // 创建新的source元素确保完全重新加载
                video.innerHTML = '';
                const newSource = document.createElement('source');
                newSource.src = source.url;
                newSource.type = 'video/mp4';
                video.appendChild(newSource);
                
                // 重新加载视频
                video.load();
                
                try {
                    await video.play();
                    
                    // 恢复状态
                    if (!isNaN(currentTime)) {
                        video.currentTime = currentTime;
                    }
                    video.muted = wasMuted;
                    
                    currentQuality = newQuality;
                    qualityBtn.textContent = `切换为${newQuality === 'hd' ? '标清' : '高清'}`;
                    
                    // 检查新视频的音频状态
                    setTimeout(checkAudioStatus, 1000);
                } catch (playError) {
                    throw new Error('播放失败: ' + playError.message);
                }
            } catch (error) {
                errorText.textContent = error.message;
                errorMsg.style.display = 'block';
                
                // 回退到之前的源
                video.innerHTML = '';
                const fallbackSource = document.createElement('source');
                fallbackSource.src = videoSources[currentQuality].url;
                fallbackSource.type = 'video/mp4';
                video.appendChild(fallbackSource);
                video.load();
            } finally {
                loadingIndicator.style.display = 'none';
                qualityBtn.disabled = false;
                showControls();
            }
        };
        
        // 事件监听
        qualityBtn.addEventListener('click', switchQuality);
        unmuteBtn.addEventListener('click', unmuteVideo);
        
        retryBtn.addEventListener('click', () => {
            errorMsg.style.display = 'none';
            video.load();
            video.play().catch(e => {
                errorText.textContent = '播放失败: ' + e.message;
                errorMsg.style.display = 'block';
            });
            showControls();
        });
        
        // 视频事件监听
        video.addEventListener('waiting', () => {
            loadingIndicator.style.display = 'block';
        });
        
        video.addEventListener('playing', () => {
            loadingIndicator.style.display = 'none';
            checkAudioStatus();
        });
        
        video.addEventListener('loadedmetadata', checkAudioStatus);
        
        video.addEventListener('error', () => {
            const errorMap = {
                1: '视频加载中断',
                2: '网络错误',
                3: '解码错误',
                4: '视频格式不支持'
            };
            
            const errorMessage = errorMap[video.error?.code] || '未知播放错误';
            errorText.textContent = errorMessage;
            errorMsg.style.display = 'block';
            loadingIndicator.style.display = 'none';
            showControls();
        });
        
        // 初始自动播放处理
        video.play().catch(error => {
            qualityBtn.textContent = '点击开始播放';
            qualityBtn.onclick = () => {
                video.play()
                    .then(() => {
                        qualityBtn.textContent = '切换为高清';
                        qualityBtn.onclick = switchQuality;
                        checkAudioStatus();
                    })
                    .catch(e => {
                        errorText.textContent = '播放失败: ' + e.message;
                        errorMsg.style.display = 'block';
                    });
                showControls();
            };
            showControls();
        });
        
        // 鼠标移动显示控制栏
        document.querySelector('.video-container').addEventListener('mousemove', showControls);
    </script>
</body>
</html>