# CLAUDE.md

该文件为 Claude Code (claude.ai/code) 在此代码库中工作时提供指导，并且请始终使用中文回答问题。

## 项目概述

这是一个基于 ShopXO6.0.0 的电商系统，集成了 Docker 容器化和七牛云存储。ShopXO6.0.0 是一个基于 ThinkPHP 6 构建的企业级 B2C 免费开源电商系统。

### 核心技术
- **后端**: PHP 7.4+ 配合 ThinkPHP 6 框架
- **数据库**: MySQL 配合 Redis 缓存
- **容器化**: Docker 配合 nginx、PHP-FPM 和 Redis
- **存储**: 七牛云存储用于文件上传
- **前端**: 多平台支持（PC、H5、小程序、APP）

## 项目结构

```
src/                    # 主应用程序代码
├── app/               # 应用模块
│   ├── admin/         # 管理面板（后台管理）
│   ├── api/           # 移动端/前端 API 接口
│   ├── index/         # 前端网页界面
│   └── service/       # 业务逻辑服务
├── config/            # 配置文件
├── extend/            # 自定义扩展和第三方库
│   ├── base/          # 基础工具类
│   ├── qiniu/         # 七牛 SDK
│   └── payment/       # 支付网关
├── public/            # 网页可访问文件
└── vendor/            # Composer 依赖

config/                # Docker 配置
├── nginx/             # Nginx 配置
├── scripts/           # 启动脚本
└── supervisor/        # 进程监控
```

## 常用开发命令

### Docker 环境
```bash
# 开发环境
docker-compose -f docker-compose.dev.yml up -d

# 预发布环境
docker-compose -f docker-compose.stage.yml up -d

# 生产环境
docker-compose -f docker-compose.prod.yml up -d

# 查看日志
docker-compose logs -f

# 重新构建容器
docker-compose down && docker-compose up -d --build
```

### ThinkPHP 命令
```bash
# 访问容器
docker exec -it [容器名称] bash

# ThinkPHP 控制台命令（在容器内）
php think                          # 列出可用命令
php think service:discover         # 发现服务
php think vendor:publish           # 发布供应商资源
php think make:controller [名称]   # 创建控制器
php think make:model [名称]        # 创建模型
php think route:list               # 列出路由
```

### 数据库操作
```bash
# 运行迁移（如果适用）
php think migrate:run

# 数据库控制台访问
mysql -h localhost -u root -p
```

## 架构模式

### 模块结构
- **MVC 模式**: 控制器位于 `app/*/controller/`，模型通过服务隐式实现
- **服务层**: 业务逻辑位于 `app/service/` 目录
- **多应用**: 为管理、API 和前端（index）分别设置独立应用

### 请求流程
1. 入口点: `public/admin.php`、`public/api.php`、`public/index.php`
2. 通过 `app/*/config/route.php` 进行路由
3. 控制器处理请求
4. 服务处理业务逻辑
5. 通过 ThinkPHP ORM 进行数据库操作

### 核心服务
- `QiniuService`: 文件上传到七牛云存储
- `UserService`: 用户管理和认证
- `GoodsService`: 商品管理
- `OrderService`: 订单处理
- `PaymentService`: 支付网关集成

## 环境配置

### 数据库配置
编辑 `src/.env` 或查看 `src/example.env`:
```env
DB_TYPE=mysql
DB_HOST=192.168.1.88
DB_NAME=shopxo
DB_USER=root
DB_PASS=root
DB_PORT=3306
DB_CHARSET=utf8mb4
DB_PREFIX=sxo_
```

### 七牛云存储
配置位于 `src/config/qiniu.php`:
- 处理图片、视频和文件上传
- 支持图片处理和水印
- 域名: `http://static.suinix.com`

## 文件上传系统

系统使用七牛云存储进行文件上传:
- **图片**: `extend/base/QiniuUpload.php`
- **富文本**: `service/UeditorService.php`
- **配置**: `config/qiniu.php`

路径格式:
- 图片: `images/{yyyy}/{mm}/{dd}/{time}{rand:6}`
- 视频: `videos/{yyyy}/{mm}/{dd}/{time}{rand:6}`
- 文件: `files/{yyyy}/{mm}/{dd}/{time}{rand:6}`

## 开发指南

### 代码组织
- 将业务逻辑放置在服务类中（`app/service/`）
- 控制器仅用于请求处理和响应格式化
- 遵循 ThinkPHP 命名约定
- 保持管理、API 和前端代码之间的分离

### 安全注意事项
- 永远不要将敏感凭据提交到 git
- 使用环境变量进行配置
- 验证所有用户输入
- 实施适当的认证和授权

### 测试
- 首先在本地开发环境中测试
- 使用预发布环境进行生产前测试
- 部署期间监控日志

## 最近更改
根据 git 历史记录，项目最近:
- 集成了七牛云存储功能
- 添加了 Docker CI/CD 配置
- 增强了图片和视频的文件上传功能
- 配置了带有云存储支持的富文本编辑器
