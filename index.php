<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>迷你点日志查看入口</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        
        .container {
            text-align: center;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 90%;
            width: 500px;
            position: relative;
        }
        
        h1 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .btn-container {
            position: relative;
            display: inline-block;
            perspective: 1000px;
        }
        
        .btn {
            position: relative;
            display: inline-block;
            padding: 20px 60px;
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            background: linear-gradient(45deg, #3498db, #2c3e50);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            overflow: hidden;
            transition: all 0.5s ease;
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.5);
            z-index: 1;
            transform-style: preserve-3d;
            transform: translateZ(0);
        }
        
        .btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(52, 152, 219, 0.7);
        }
        
        .btn:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #2c3e50, #3498db);
            z-index: -1;
            transition: opacity 0.5s ease;
            opacity: 0;
        }
        
        .btn:hover::before {
            opacity: 1;
        }
        
        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 300%;
            height: 300%;
            background: rgba(255, 255, 255, 0.1);
            transform: translate(-50%, -50%) rotate(45deg);
            transition: all 0.6s ease;
            z-index: -1;
        }
        
        .btn:hover::after {
            width: 0;
            height: 0;
        }
        
        .btn span {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .icon {
            font-size: 1.8rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }
        
        .footer {
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        
        .footer a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .footer a:hover {
            color: white;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7);
        }
        
        .footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: white;
            transition: width 0.3s ease;
        }
        
        .footer a:hover::after {
            width: 100%;
        }
        
        /* 公告弹窗样式 */
        .announcement-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }
        
        .announcement-modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .announcement-content {
            background: linear-gradient(135deg, #2c3e50, #1a2a6c);
            width: 90%;
            max-width: 600px;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
            position: relative;
            transform: translateY(30px);
            transition: transform 0.5s ease;
        }
        
        .announcement-modal.active .announcement-content {
            transform: translateY(0);
        }
        
        .announcement-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .announcement-title {
            color: white;
            font-size: 1.8rem;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        
        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .close-btn:hover {
            transform: rotate(90deg);
        }
        
        .announcement-body {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            max-height: 60vh;
            overflow-y: auto;
            padding-right: 15px;
        }
        
        .announcement-body h3 {
            color: #3498db;
            margin: 15px 0 10px;
            font-size: 1.3rem;
        }
        
        .announcement-body p {
            margin-bottom: 15px;
        }
        
        .announcement-body ul {
            margin: 15px 0;
            padding-left: 20px;
        }
        
        .announcement-body li {
            margin-bottom: 8px;
            position: relative;
        }
        
        .announcement-body li::before {
            content: '•';
            color: #3498db;
            font-weight: bold;
            position: absolute;
            left: -15px;
        }
        
        .announcement-footer {
            margin-top: 20px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        /* 自定义滚动条 */
        .announcement-body::-webkit-scrollbar {
            width: 8px;
        }
        
        .announcement-body::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }
        
        .announcement-body::-webkit-scrollbar-thumb {
            background: #3498db;
            border-radius: 10px;
        }
        
        .announcement-body::-webkit-scrollbar-thumb:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <!-- 公告弹窗 -->
    <div class="announcement-modal" id="announcementModal">
        <div class="announcement-content">
            <div class="announcement-header">
                <h2 class="announcement-title">系统公告</h2>
                <button class="close-btn" id="closeModal">&times;</button>
            </div>
            <div class="announcement-body">
                <h3>重要更新通知</h3>
                <p>亲爱的用户，迷你点日志查看系统已完成升级，为您带来更稳定、更安全的服务体验。</p>
                
                <h3>新功能亮点</h3>
                <ul>
                    <li>全新设计的用户界面，操作更直观</li>
                    <li>优化了日志加载速度，提升用户体验</li>
                    <li>增强了文件安全机制，保护您的数据隐私</li>
                    <li>新增日志分类功能，查找更便捷</li>
                </ul>
                
                <h3>注意事项</h3>
                <p>1. 日志文件查看后将自动销毁，请确保在查看前已保存重要信息</p>
                <p>2. 系统仅保留最近30天的日志文件（已读后自动销毁的不保留）</p>
                <p>3. 如遇任何问题，请联系技术支持：E-mail：1811056715@qq.com</p>
                <p>V：Q1811056715</p>
                <p>Q：1811056715</p>
                <h3>未来计划</h3>
                <p>无。</p>
            </div>
            <div class="announcement-footer">
                <p>最后更新: 2025年8月20日</p>
            </div>
        </div>
    </div>
    
    <div class="container">
        <h1>迷你点日志查看器</h1>
        <div class="btn-container">
            <button class="btn" onclick="window.location.href='http://47.110.152.203/Mini_Dian/'">
                <span>
                    <div class="icon">📊</div>
                    查看日志
                </span>
            </button>
            <div class="particles" id="particles"></div>
        </div>
        <div class="footer">
            <a href="#" id="showAnnouncement">查看公告</a>
            <p>点击按钮访问迷你点日志查看系统</p>
        </div>
    </div>

    <script>
        // 创建粒子效果
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // 随机位置
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                
                // 随机大小
                const size = Math.random() * 6 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // 随机动画延迟和持续时间
                particle.style.animationDelay = `${Math.random() * 15}s`;
                particle.style.animationDuration = `${Math.random() * 10 + 10}s`;
                
                // 随机颜色
                const colors = ['#3498db', '#e74c3c', '#2ecc71', '#f1c40f', '#9b59b6'];
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                
                particlesContainer.appendChild(particle);
            }
        }
        
        // 公告弹窗控制
        const announcementModal = document.getElementById('announcementModal');
        const closeModal = document.getElementById('closeModal');
        const showAnnouncement = document.getElementById('showAnnouncement');
        
        // 显示公告弹窗
        function openAnnouncement() {
            announcementModal.classList.add('active');
            document.body.style.overflow = 'hidden'; // 防止背景滚动
        }
        
        // 关闭公告弹窗
        function closeAnnouncement() {
            announcementModal.classList.remove('active');
            document.body.style.overflow = ''; // 恢复滚动
        }
        
        // 页面加载完成后创建粒子并显示公告
        window.addEventListener('load', function() {
            createParticles();
            
            // 页面加载后显示公告
            setTimeout(openAnnouncement, 0);
        });
        
        // 事件监听
        closeModal.addEventListener('click', closeAnnouncement);
        showAnnouncement.addEventListener('click', function(e) {
            e.preventDefault();
            openAnnouncement();
        });
        
        // 点击弹窗外部关闭
        announcementModal.addEventListener('click', function(e) {
            if (e.target === announcementModal) {
                closeAnnouncement();
            }
        });
        
        // 按ESC键关闭弹窗
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && announcementModal.classList.contains('active')) {
                closeAnnouncement();
            }
        });
    </script>
</body>
</html>