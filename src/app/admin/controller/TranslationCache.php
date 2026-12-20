<?php
// +----------------------------------------------------------------------
// | ShopXO 国内领先企业级B2C免费开源电商系统
// +----------------------------------------------------------------------
// | Copyright (c) 2011~2099 http://shopxo.net All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( https://opensource.org/licenses/mit-license.php )
// +----------------------------------------------------------------------
// | Author: Devil
// +----------------------------------------------------------------------

namespace app\admin\controller;

use app\service\TranslationService;

/**
 * 翻译缓存管理
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
class TranslationCache extends Common
{
    /**
     * 构造方法
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-03T12:39:08+0800
     */
    public function __construct()
    {
        // 调用父类前置方法
        parent::__construct();

        // 登录校验
        $this->IsLogin();

        // 权限校验
        $this->IsPower();
    }

    /**
     * 翻译缓存管理首页
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-06T21:31:53+0800
     */
    public function Index()
    {
        return MyView();
    }

    /**
     * 清空翻译缓存
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-09T21:13:47+0800
     */
    public function Clear()
    {
        try {
            // 获取所有缓存键名（以translation_开头的）
            $cache_keys = $this->getTranslationCacheKeys();
            
            $cleared_count = 0;
            foreach ($cache_keys as $key) {
                MyCache($key, null);
                $cleared_count++;
            }
            
            return DataReturn('翻译缓存清理成功，共清理 ' . $cleared_count . ' 条缓存记录', 0);
        } catch (\Exception $e) {
            return DataReturn('翻译缓存清理失败：' . $e->getMessage(), -1);
        }
    }

    /**
     * 获取翻译缓存统计信息
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-09T21:13:47+0800
     */
    public function Statistics()
    {
        try {
            $cache_keys = $this->getTranslationCacheKeys();
            $total_count = count($cache_keys);
            
            // 统计不同语言的缓存数量
            $language_stats = [];
            foreach ($cache_keys as $key) {
                // 从缓存键中提取语言信息
                if (preg_match('/translation_\w+_[a-f0-9]{32}/', $key)) {
                    // 这里可以根据实际需要实现更详细的统计
                    $language_stats['total'] = isset($language_stats['total']) ? $language_stats['total'] + 1 : 1;
                }
            }
            
            $result = [
                'total_count' => $total_count,
                'language_stats' => $language_stats,
                'cache_size' => $this->calculateCacheSize($cache_keys)
            ];
            
            return DataReturn($result, 0);
        } catch (\Exception $e) {
            return DataReturn('获取缓存统计失败：' . $e->getMessage(), -1);
        }
    }

    /**
     * 获取翻译缓存键名列表
     * @return array
     */
    private function getTranslationCacheKeys()
    {
        // 这里需要根据实际的缓存驱动实现
        // 由于ThinkPHP的缓存系统限制，这里提供一个简化的实现
        $keys = [];
        
        // 如果使用Redis缓存，可以使用KEYS命令
        if (config('cache.default') === 'redis') {
            try {
                $redis = cache()->store('redis')->handler();
                $prefix = config('cache.stores.redis.prefix', 'redis_shopxo');
                $pattern = $prefix . ':translation_*';
                $keys = $redis->keys($pattern);
                
                // 移除前缀
                $keys = array_map(function($key) use ($prefix) {
                    return str_replace($prefix . ':', '', $key);
                }, $keys);
            } catch (\Exception $e) {
                // Redis操作失败时返回空数组
                $keys = [];
            }
        }
        
        return $keys;
    }

    /**
     * 计算缓存大小
     * @param array $keys
     * @return string
     */
    private function calculateCacheSize($keys)
    {
        $total_size = 0;
        
        foreach ($keys as $key) {
            $value = MyCache($key);
            if ($value !== false) {
                $total_size += strlen(serialize($value));
            }
        }
        
        // 格式化大小显示
        if ($total_size < 1024) {
            return $total_size . ' B';
        } elseif ($total_size < 1024 * 1024) {
            return round($total_size / 1024, 2) . ' KB';
        } else {
            return round($total_size / (1024 * 1024), 2) . ' MB';
        }
    }
}
?>
