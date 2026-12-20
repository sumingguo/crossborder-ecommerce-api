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

namespace app\middleware;

use Closure;
use think\Request;
use think\Response;
use app\service\TranslationService;

/**
 * 翻译中间件
 * 在控制器执行完成后，数据返回给用户之前进行翻译处理
 */
class TranslationMiddleware
{
    /**
     * 需要翻译的应用模块
     * @var array
     */
    private $translation_apps = ['api'];
    
    /**
     * 需要翻译的控制器
     * @var array
     */
    private $translation_controllers = ['goods', 'article', 'index'];
    
    /**
     * 处理请求
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 执行控制器逻辑
        $response = $next($request);
        
        // 检查是否需要翻译
        if (!$this->needTranslation($request)) {
            return $response;
        }
        
        // 获取语言参数
        $lang = $request->param('lang', '');
        
        // 获取响应内容
        $content = $response->getContent();
        
        // 记录调试信息
        error_log('Translation middleware triggered for lang: ' . $lang);
        
        try {
            // 解析JSON响应
            $data = json_decode($content, true);
            
            if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                error_log('JSON data parsed successfully, starting translation...');
                
                // 翻译数据
                $translatedData = TranslationService::translateResponseData($data, $lang);
                
                // 更新响应内容
                $response->content(json_encode($translatedData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
                
                error_log('Translation completed successfully');
            } else {
                error_log('Failed to parse JSON response: ' . json_last_error_msg());
            }
        } catch (\Exception $e) {
            // 翻译失败时记录日志，但不影响正常响应
            error_log('Translation middleware error: ' . $e->getMessage());
        }
        
        return $response;
    }
    
    /**
     * 检查是否需要翻译
     *
     * @param Request $request
     * @return bool
     */
    private function needTranslation(Request $request): bool
    {
        // 检查应用模块
        $app = app('http')->getName();
        if (!in_array($app, $this->translation_apps)) {
            return false;
        }
        
        // 检查控制器
        $controller = strtolower($request->controller());
        if (!in_array($controller, $this->translation_controllers)) {
            return false;
        }
        
        // 检查是否有语言参数
        $lang = $request->param('lang', '');
        if (empty($lang) || $lang === 'zh') {
            return false;
        }
        
        return true;
    }
}
