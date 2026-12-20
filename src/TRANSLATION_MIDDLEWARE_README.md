# ShopXO 翻译中间件使用说明

## 概述

本翻译中间件重构了原有的翻译功能，采用中间件架构和Redis缓存机制，显著提升了接口响应速度和翻译效率。

## 功能特点

### 1. 中间件架构
- 在控制器执行完成后、数据返回给用户之前进行翻译处理
- 自动识别需要翻译的字段和内容
- 支持简单文本和富文本内容翻译

### 2. Redis缓存机制
- 翻译结果自动缓存24小时
- 避免重复调用微软翻译API
- 支持缓存失效和更新检测

### 3. 智能翻译策略
- 自动识别需要翻译的字段
- 跳过URL、纯数字等不需要翻译的内容
- 支持HTML富文本内容翻译

## 文件结构

```
src/
├── app/
│   ├── middleware/
│   │   └── TranslationMiddleware.php    # 翻译中间件
│   ├── service/
│   │   └── TranslationService.php       # 翻译服务类
│   ├── admin/
│   │   └── controller/
│   │       └── TranslationCache.php     # 缓存管理控制器
│   └── middleware.php                   # 中间件配置
```

## 配置说明

### 1. 中间件配置
中间件已自动添加到全局中间件列表中：
```php
// src/app/middleware.php
return [
    \think\middleware\SessionInit::class,
    \app\middleware\TranslationMiddleware::class,  // 翻译中间件
];
```

### 2. 翻译API配置
在 `TranslationService.php` 中配置微软翻译API：
```php
private static $api_key = '您的API密钥';
private static $endpoint = 'https://api.cognitive.microsofttranslator.com/';
private static $location = '您的区域代码';
```

### 3. 支持的语言
```php
$languageMap = [
    'zh' => 'zh-Hans',     // 简体中文
    'cht' => 'zh-Hant',    // 繁体中文
    'en' => 'en',          // 英语
    'id' => 'id',          // 印度尼西亚语
    'ms' => 'ms',          // 马来语
    'th' => 'th',          // 泰语
    'vi' => 'vi',          // 越南语
    'ja' => 'ja',          // 日语
    'ko' => 'ko',          // 韩语
    'spa' => 'es',         // 西班牙语
];
```

## 使用方式

### 1. API接口调用
原有的API接口调用方式保持不变：
```
http://127.0.0.1:8002/api.php/goods/detail?goods_id=114&lang=id&currency=IDR&application=app&application_client_type=h5&token=token&ajax=ajax
```

### 2. 自动翻译字段
中间件会自动翻译以下字段：
- `title` - 标题
- `name` - 名称
- `content` - 内容
- `desc` / `description` - 描述
- `simple_desc` - 简介
- `content_web` - 网页内容
- `rich_content` - 富文本内容

### 3. 缓存机制
- 首次翻译：调用微软API并缓存结果
- 后续请求：直接返回缓存结果
- 内容更新：自动检测并更新翻译缓存

## 缓存管理

### 1. 缓存清理
访问管理后台的翻译缓存管理页面：
```php
// 清空所有翻译缓存
TranslationCache::Clear()

// 获取缓存统计信息
TranslationCache::Statistics()
```

### 2. 手动清理特定缓存
```php
use app\service\TranslationService;

// 清理特定文本的翻译缓存
TranslationService::clearTranslationCache($text, $lang);
```

## 性能优化

### 1. 缓存命中率
- 相同内容的翻译结果会被缓存24小时
- 大幅减少对微软翻译API的调用次数

### 2. 响应速度提升
- 缓存命中时，翻译响应时间从秒级降低到毫秒级
- 减少API调用延迟和网络开销

### 3. 成本控制
- 避免重复翻译相同内容
- 降低微软翻译API的使用成本

## 故障排除

### 1. 翻译不生效
检查以下项目：
- 中间件是否正确配置
- 微软翻译API配置是否正确
- Redis缓存是否正常工作

### 2. 缓存问题
```php
// 检查缓存配置
var_dump(config('cache.default'));

// 测试缓存功能
MyCache('test_key', 'test_value');
$result = MyCache('test_key');
```

### 3. 日志查看
翻译错误会记录到系统日志：
```php
error_log('Translation middleware error: ' . $e->getMessage());
```

## 注意事项

1. **API密钥安全**：请妥善保管微软翻译API密钥
2. **缓存空间**：长期运行需要定期清理翻译缓存
3. **网络连接**：确保服务器能正常访问微软翻译API
4. **字符限制**：注意微软翻译API的字符长度限制

## 更新日志

- v1.0.0 (2025-09-11)
  - 初始版本发布
  - 实现中间件架构的翻译功能
  - 集成Redis缓存机制
  - 支持多语言翻译
  - 提供缓存管理功能
