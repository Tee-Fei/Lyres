<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>迷你点日志查看器</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Microsoft YaHei', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .search-box {
            display: flex;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #2980b9;
        }
        
        .logs-container {
            display: flex;
            gap: 20px;
        }
        
        .file-list {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .log-content {
            flex: 2;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            background-color: #f9f9f9;
            max-height: 500px;
            overflow-y: auto;
            white-space: pre-wrap;
            font-family: monospace;
        }
        
        .file-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .file-item:hover {
            background-color: #f0f8ff;
        }
        
        .file-item.active {
            background-color: #e1f0fa;
            font-weight: bold;
        }
        
        .file-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .file-info {
            font-size: 12px;
            color: #777;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #777;
        }
        
        .error {
            color: #e74c3c;
            padding: 10px;
            background-color: #fdeded;
            border-radius: 4px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>迷你点日志查看器</h1>
        
        <div class="search-box">
            <input type="text" id="uin-input" placeholder="请输入UIN">
            <button id="search-btn">查询日志</button>
        </div>
        
        <div class="logs-container">
            <div class="file-list" id="file-list">
                <div class="loading">请输入UIN并点击查询按钮</div>
            </div>
            
            <div class="log-content" id="log-content">
                <div class="loading">请从左侧选择日志文件</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uinInput = document.getElementById('uin-input');
            const searchBtn = document.getElementById('search-btn');
            const fileList = document.getElementById('file-list');
            const logContent = document.getElementById('log-content');
            
            // 当前选中的日志文件
            let selectedFile = null;
            
            // 查询日志列表
            searchBtn.addEventListener('click', function() {
                const uin = uinInput.value.trim();
                if (!uin) {
                    alert('请输入UIN');
                    return;
                }
                
                // 显示加载状态
                fileList.innerHTML = '<div class="loading">加载中...</div>';
                logContent.innerHTML = '<div class="loading">请选择日志文件</div>';
                
                // 发起fetch请求
                fetch(`list_logs.php?uin=${uin}`)
                    .then(response => {
                        // 首先检查响应类型
                        const contentType = response.headers.get('content-type');
                        
                        // 记录响应类型用于调试
                        console.log('Content-Type:', contentType);
                        
                        if (!contentType || !contentType.includes('application/json')) {
                            // 如果不是JSON，尝试读取文本
                            return response.text().then(text => {
                                // 记录完整响应用于调试
                                console.error('非JSON响应:', text);
                                
                                // 检查特定错误模式
                                if (text.includes('UIN目录不存在')) {
                                    throw new Error('UIN目录不存在');
                                } else if (text.includes('日志根目录不存在')) {
                                    throw new Error('日志根目录不存在');
                                } else {
                                    throw new Error(`服务器返回了非JSON响应: ${text.substring(0, 100)}...`);
                                }
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            renderFileList(uin, data.files);
                        } else {
                            fileList.innerHTML = `<div class="error">${data.message}</div>`;
                        }
                    })
                    .catch(error => {
                        // 检查错误消息中是否包含特定内容
                        if (error.message.includes('UIN目录不存在')) {
                            fileList.innerHTML = `<div class="error">UIN目录不存在</div>`;
                        } else if (error.message.includes('日志根目录不存在')) {
                            fileList.innerHTML = `<div class="error">服务器配置错误: 日志根目录不存在</div>`;
                        } else if (error.message.includes('服务器返回了非JSON响应')) {
                            fileList.innerHTML = `<div class="error">服务器返回了非JSON响应，请检查后端配置</div>`;
                        } else {
                            fileList.innerHTML = `<div class="error">请求失败: ${error.message}</div>`;
                        }
                    });
            });
            
            // 渲染文件列表
            function renderFileList(uin, files) {
                if (files.length === 0) {
                    fileList.innerHTML = '<div class="loading">没有找到日志文件</div>';
                    return;
                }
                
                let html = '';
                files.forEach(file => {
                    // 从文件名中提取时间戳
                    const timestamp = extractTimestamp(file.filename);
                    
                    // 格式化日期时间
                    const formattedDate = formatTimestamp(timestamp);
                    
                    html += `
                        <div class="file-item" data-filename="${file.filename}">
                            <div class="file-name">${formattedDate}</div>
                            <div class="file-info">
                                ${formatFileSize(file.size)}
                            </div>
                        </div>
                    `;
                });
                
                fileList.innerHTML = html;
                
                // 添加点击事件
                document.querySelectorAll('.file-item').forEach(item => {
                    item.addEventListener('click', function() {
                        // 更新选中状态
                        document.querySelectorAll('.file-item').forEach(el => {
                            el.classList.remove('active');
                        });
                        this.classList.add('active');
                        
                        // 获取日志内容
                        const filename = this.dataset.filename;
                        selectedFile = filename;
                        loadLogContent(uin, filename);
                    });
                });
            }
            
            // 从文件名中提取时间戳
            function extractTimestamp(filename) {
                // 文件名格式: UIN_YYYYMMDDHHMMSS.log
                const parts = filename.split('_');
                if (parts.length > 1) {
                    const timestampPart = parts[1].split('.')[0];
                    if (timestampPart.length === 14) {
                        return timestampPart;
                    }
                }
                return null;
            }
            
            // 格式化时间戳为可读日期
            function formatTimestamp(timestamp) {
                if (!timestamp || timestamp.length !== 14) {
                    return "未知时间";
                }
                
                try {
                    // 解析时间戳: YYYYMMDDHHMMSS
                    const year = timestamp.substring(0, 4);
                    const month = timestamp.substring(4, 6);
                    const day = timestamp.substring(6, 8);
                    const hour = timestamp.substring(8, 10);
                    const minute = timestamp.substring(10, 12);
                    const second = timestamp.substring(12, 14);
                    
                    return `${year}-${month}-${day} ${hour}:${minute}:${second}`;
                } catch (e) {
                    return "格式错误";
                }
            }
            
            // 加载日志内容
            function loadLogContent(uin, filename) {
                logContent.innerHTML = '<div class="loading">加载中...</div>';
                
                // 使用get_log.php获取日志内容
                fetch(`get_log.php?uin=${uin}&filename=${filename}`)
                    .then(response => {
                        // 首先检查响应状态
                        if (response.status === 404) {
                            // 尝试解析JSON错误信息
                            return response.json().then(data => {
                                throw new Error(data.message || '文件不存在');
                            }).catch(() => {
                                throw new Error('文件不存在');
                            });
                        }
                        
                        // 检查响应类型
                        const contentType = response.headers.get('content-type');
                        if (!contentType || !contentType.includes('application/json')) {
                            // 如果不是JSON，尝试读取文本
                            return response.text().then(text => {
                                throw new Error(`服务器返回了非JSON响应: ${text.substring(0, 100)}...`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            logContent.textContent = data.content;
                        } else {
                            logContent.innerHTML = `<div class="error">${data.message}</div>`;
                        }
                    })
                    .catch(error => {
                        logContent.innerHTML = `<div class="error">请求失败: ${error.message}</div>`;
                    });
            }
            
            // 格式化文件大小
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
        });
    </script>
</body>
</html>
</html>