# 跨境电商 API 与后台管理（ThinkPHP + ShopXO 二次开发）

基于 ShopXO 6.0 的跨境电商系统二次开发：**ThinkPHP 6 + MySQL + Redis + 七牛云**，包含 API 接口层、后台管理、多币种/汇率、翻译中间件、订单与支付链路，Docker 化部署。

> 作者：苏明国 ｜ 2024.06–2026.07 在深圳市随你科技有限公司期间开发

## 功能概览

| 模块 | 说明 |
| :--- | :--- |
| 商品与搜索 `Goods` / `Search` | 商品、分类、规格、搜索 |
| 购物车与订单 `Cart` / `Buy` / `Order` / `Orderaftersale` | 下单、支付、退款、售后全链路 |
| 多币种 `Currency` | 币种配置与汇率更新（后台定时任务） |
| 多语言 `TranslationService` + 中间件 | 接口文案翻译中间件（`TRANSLATION_MIDDLEWARE_README.md`） |
| 存储 `QiniuService` | 七牛云上传/私有空间 |
| 支付 `Ordernotify` | 微信支付 / 支付宝回调处理 |
| 后台管理 | `app/admin`：订单、商品、用户、配置、插件管理 |
| 前台 `app/index` | PC / H5 页面 |

## 技术栈

- **语言**：PHP 7.4+ / 8.x
- **框架**：ThinkPHP 6（ShopXO 6.0.0 二次开发）
- **数据库**：MySQL + Redis
- **存储**：七牛云
- **部署**：Docker（nginx + PHP-FPM + Redis）+ Supervisor + GitLab CI/CD

## 目录结构

```
src/
├── app/
│   ├── api/controller/     # 移动端 / 前端 API
│   ├── admin/controller/   # 后台管理
│   ├── index/              # 前台
│   └── service/            # 业务服务（TranslationService / QiniuService ...）
├── config/                 # 配置
├── extend/                 # 七牛 SDK / 支付网关 / 基础工具
├── public/static/          # 静态资源
└── example.env             # 环境变量模板（cp 为 .env 后填写）
config/                     # Docker nginx / supervisor 配置
Dockerfile / docker-compose.*.yml   # dev / stage / prod 三环境
```

## 本地运行

```bash
cd src
cp example.env .env       # 填写数据库/Redis/七牛云配置
composer install
docker-compose -f docker-compose.dev.yml up -d
```

> 说明：本项目为脱敏后的展示版本，不含真实 `.env`、数据库数据与密钥；原仓库中的 SQL 导出与用户数据已移除。

## 我负责的部分

- 跨境电商 API 接口层与后台管理二次开发
- 多币种汇率与翻译中间件
- 订单 / 支付回调链路
- Docker 化与 GitLab CI/CD 多环境部署
