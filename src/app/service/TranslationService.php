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

namespace app\service;

/**
 * 翻译服务类
 */
class TranslationService
{
    /**
     * 微软翻译API配置
     */
    private static $api_key = ''; // 请通过环境变量/配置文件设置微软翻译 Key
    private static $endpoint = 'https://api.cognitive.microsofttranslator.com/';
    private static $location = 'southeastasia';
    
    /**
     * 缓存过期时间（秒）
     */
    private static $cache_expire = 31536000; // 一年
    
    /**
     * 翻译API超时时间（秒）
     */
    private static $api_timeout = 10;
    
    /**
     * 批量翻译最大数量
     */
    private static $batch_max_count = 10;
    
    /**
     * 需要翻译的字段配置
     * @var array
     */
    private static $translation_fields = [
        // 普通文本字段
        'simple_fields' => [
            'name', 'describe', 'title', 'simple_desc', 'article_category_name'
        ],
        // 富文本字段（需要保留HTML结构）
        'rich_fields' => [
            'content_web', 'rich_content', 'home_recommend_content'
        ]
    ];
    
    /**
     * 翻译响应数据
     *
     * @param array $data 响应数据
     * @param string $lang 目标语言
     * @return array 翻译后的数据
     */
    public static function translateResponseData($data, $lang)
    {
        // 如果数据不是数组，或者语言为空，或者语言为中文，则返回数据
        if (!is_array($data) || empty($lang) || $lang === 'zh') {
            return $data;
        }

        // 使用批量翻译优化
        return self::translateDataWithBatch($data, $lang);
    }
    
    /**
     * 批量翻译数据优化版本
     *
     * @param array $data 数据
     * @param string $lang 目标语言
     * @return array 翻译后的数据
     */
    private static function translateDataWithBatch($data, $lang)
    {
        // 收集所有需要翻译的文本
        $texts_to_translate = [];
        $text_positions = [];
        
        // 递归收集文本
        self::collectTextsForTranslation($data, $texts_to_translate, $text_positions, $lang);
        // 批量翻译文本
        if (!empty($texts_to_translate)) {
            $translated_texts = self::batchTranslateTexts($texts_to_translate, $lang);
            
            // 将翻译结果应用回原数据
            self::applyTranslatedTexts($data, $translated_texts, $text_positions);
        }
        
        return $data;
    }
    
    /**
     * 收集需要翻译的文本
     *
     * @param mixed $data 数据
     * @param array $texts_to_translate 收集的文本数组
     * @param array $text_positions 文本位置信息
     * @param string $lang 目标语言
     * @param string $path 当前路径
     */
    private static function collectTextsForTranslation(&$data, &$texts_to_translate, &$text_positions, $lang, $path = '')
    {
        if (is_array($data)) {
            foreach ($data as $key => &$value) {
                $current_path = empty($path) ? $key : $path . '.' . $key;
                
                // 如果是数组，递归收集文本
                if (is_array($value)) {
                    self::collectTextsForTranslation($value, $texts_to_translate, $text_positions, $lang, $current_path);
                } elseif (is_string($value) && self::shouldTranslateField($key, $value)) {
                    // 过滤评论评分字段（不翻译评论评分相关的字段）
                    if (preg_match('/^.*\.comments_score\.rating\.\d+\.name$/', $current_path)) {
                        return false;
                    }
                    // 检查缓存
                    $cache_key = self::getCacheKey($value, $lang);
                    $cached = self::getFromCache($cache_key);

                    if ($cached === false || $cached === null) {
                        // 需要翻译的文本
                        $text_id = md5($value . $current_path);
                        $texts_to_translate[$text_id] = [
                            'text' => $value,
                            'is_rich' => in_array($key, self::$translation_fields['rich_fields'])
                        ];
                        $text_positions[$text_id] = $current_path;
                    } else {
                        // 直接使用缓存结果
                        $value = $cached;
                    }
                }
            }
        }
    }
    
    /**
     * 应用翻译结果到原数据
     *
     * @param array $data 原数据
     * @param array $translated_texts 翻译结果
     * @param array $text_positions 文本位置信息
     */
    private static function applyTranslatedTexts(&$data, $translated_texts, $text_positions)
    {
        foreach ($translated_texts as $text_id => $translated_text) {
            if (isset($text_positions[$text_id])) {
                $path = $text_positions[$text_id];
                $path_parts = explode('.', $path);
                
                // 通过路径设置翻译结果
                $current = &$data;
                $last_key = array_pop($path_parts);
                
                // 导航到父级元素
                foreach ($path_parts as $part) {
                    if (isset($current[$part]) && is_array($current[$part])) {
                        $current = &$current[$part];
                    } else {
                        // 路径不存在，跳过这个翻译
                        continue 2;
                    }
                }
                
                // 设置最终的翻译值
                if (isset($current[$last_key])) {
                    $current[$last_key] = $translated_text;
                }
            }
        }
    }
    
    /**
     * 批量翻译文本
     *
     * @param array $texts 文本数组 ['text_id' => ['text' => '原文', 'is_rich' => true/false]]
     * @param string $lang 目标语言
     * @return array 翻译结果
     */
    private static function batchTranslateTexts($texts, $lang)
    {
        $translated = [];
        $text_chunks = array_chunk($texts, self::$batch_max_count, true);
        
        foreach ($text_chunks as $chunk) {
            try {
                // 分别处理普通文本和富文本
                $simple_texts = [];
                $rich_texts = [];
                
                foreach ($chunk as $text_id => $text_info) {
                    if ($text_info['is_rich']) {
                        $rich_texts[$text_id] = $text_info;
                    } else {
                        $simple_texts[$text_id] = $text_info;
                    }
                }
                
                // 批量翻译普通文本
                if (!empty($simple_texts)) {
                    $simple_batch_texts = array_column($simple_texts, 'text');
                    
                    // 记录批量翻译开始
                    self::logTranslation("开始批量翻译", 'info', [
                        'text_count' => count($simple_batch_texts),
                        'target_lang' => $lang
                    ]);
                    
                    $batch_result = self::callMicrosoftBatchTranslationApi($simple_batch_texts, $lang);
                    
                    if ($batch_result !== false) {
                        // 记录批量翻译成功
                        self::logTranslation("批量翻译成功", 'info', [
                            'success_count' => count($batch_result),
                            'target_lang' => $lang
                        ]);
                        
                        $simple_keys = array_keys($simple_texts);
                        foreach ($batch_result as $index => $translation) {
                            if (isset($simple_keys[$index])) {
                                $text_id = $simple_keys[$index];
                                $original_text = $simple_texts[$text_id]['text'];
                                
                                $translated[$text_id] = $translation;
                                
                                // 缓存翻译结果
                                $cache_key = self::getCacheKey($original_text, $lang);
                                self::setToCache($cache_key, $translation, self::$cache_expire);
                            }
                        }
                    } else {
                        // 批量翻译失败，回退到单个翻译
                        foreach ($simple_texts as $text_id => $text_info) {
                            $translated[$text_id] = self::translateText($text_info['text'], $lang);
                        }
                    }
                }
                
                // 单独处理富文本
                foreach ($rich_texts as $text_id => $text_info) {
                    $translated[$text_id] = self::translateRichText($text_info['text'], $lang);
                }
                
            } catch (\Exception $e) {
                \think\facade\Log::error('批次翻译错误： ' . $e->getMessage());
                
                // 翻译失败，回退到单个翻译
                foreach ($chunk as $text_id => $text_info) {
                    if ($text_info['is_rich']) {
                        $translated[$text_id] = self::translateRichText($text_info['text'], $lang);
                    } else {
                        $translated[$text_id] = self::translateText($text_info['text'], $lang);
                    }
                }
            }
        }
        
        return $translated;
    }
    
    /**
     * 判断字段是否需要翻译
     *
     * @param string $fieldName 字段名
     * @param string $value 字段值
     * @return bool
     */
    private static function shouldTranslateField($fieldName, $value)
    {
        // 空值不翻译
        if (empty($value) || !is_string($value)) {
            return false;
        }
        
        // 字符串长度太短不翻译（如单个字符、数字等）
        if (mb_strlen(trim($value)) < 2) {
            return false;
        }
        
        // 纯数字不翻译
        if (is_numeric($value)) {
            return false;
        }
        
        // URL不翻译
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return false;
        }
        
        // 日期格式不翻译
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $value)) {
            return false;
        }
        
        // 检查是否在配置的翻译字段中
        $all_fields = array_merge(
            self::$translation_fields['simple_fields'], 
            self::$translation_fields['rich_fields']
        );

        return in_array($fieldName, $all_fields);
    }
    
    /**
     * 翻译普通文本
     *
     * @param string $text 原文本
     * @param string $lang 目标语言
     * @return string 翻译后的文本
     */
    public static function translateText($text, $lang)
    {
        // 如果内容为空直接返回
        if (empty($text) || empty($lang)) {
            return $text;
        }
        
        // 生成缓存key
        $cache_key = self::getCacheKey($text, $lang);
        
        // 检查缓存
        $cached = self::getFromCache($cache_key);
        if ($cached !== false && $cached !== null) {
            return $cached;
        }
        
        try {
            // 记录翻译开始
            self::logTranslation("开始翻译文本", 'info', [
                'original_text' => mb_substr($text, 0, 100) . (mb_strlen($text) > 100 ? '...' : ''),
                'target_lang' => $lang,
                'text_length' => mb_strlen($text)
            ]);
            
            // 调用微软翻译API
            $translated = self::callMicrosoftTranslationApi($text, $lang);
            
            if ($translated !== false) {
                // 记录翻译成功
                self::logTranslation("翻译成功", 'info', [
                    'original_length' => mb_strlen($text),
                    'translated_length' => mb_strlen($translated),
                    'target_lang' => $lang
                ]);
                
                // 缓存翻译结果
                self::setToCache($cache_key, $translated, self::$cache_expire);
                return $translated;
            } else {
                // 记录翻译失败
                self::logTranslation("翻译API返回失败", 'warning', [
                    'original_text' => mb_substr($text, 0, 50) . '...',
                    'target_lang' => $lang
                ]);
            }
        } catch (\Exception $e) {
            // 记录错误日志
            \think\facade\Log::error('翻译API错误：' . $e->getMessage());
        }
        
        // 翻译失败时返回原文本
        return $text;
    }
    
    /**
     * 翻译富文本内容（只翻译文字部分，保留HTML结构）
     * 优化方案：提取文本片段单独翻译，减少API调用费用
     *
     * @param string $content 富文本内容
     * @param string $lang 目标语言
     * @return string 翻译后的富文本内容
     */
    public static function translateRichText($content, $lang)
    {
        if (empty($content) || empty($lang)) {
            return $content;
        }
        
        // 检查内容是否包含有效的文本
        $pure_text = strip_tags($content);
        $pure_text = html_entity_decode($pure_text, ENT_QUOTES, 'UTF-8');
        $pure_text = preg_replace('/\s+/', ' ', trim($pure_text));
        
        // 如果没有文本内容，直接返回
        if (empty($pure_text) || mb_strlen($pure_text) < 2) {
            return $content;
        }
        
        // 生成缓存key（对HTML内容进行缓存）
        $cache_key = self::getCacheKey($content, $lang . '_rich');
        
        // 检查缓存
        $cached = self::getFromCache($cache_key);
        if ($cached !== false && $cached !== null) {
            return $cached;
        }
        
        try {
            // 使用优化的分段翻译方法
            $translated = self::translateHtmlSegments($content, $lang);
            
            if (!empty($translated)) {
                // 缓存翻译结果
                self::setToCache($cache_key, $translated, self::$cache_expire);
                return $translated;
            }
            
        } catch (\Exception $e) {
            \think\facade\Log::error('富文本翻译错误： ' . $e->getMessage());
        }
        
        // 翻译失败时返回原内容
        return $content;
    }
    
    /**
     * 分段翻译HTML内容
     * 提取HTML中的文本片段，批量翻译后替换回去
     * 这样可以减少发送给API的数据量，降低费用
     *
     * @param string $html HTML内容
     * @param string $lang 目标语言
     * @return string 翻译后的HTML
     */
    private static function translateHtmlSegments($html, $lang)
    {
        // 提取所有需要翻译的文本片段
        $text_segments = [];
        $placeholder_map = [];
        $counter = 0;
        
        // 使用正则提取HTML标签之间的文本
        $result_html = preg_replace_callback(
            '/>([^<]+)</u',
            function($matches) use (&$text_segments, &$placeholder_map, &$counter, $lang) {
                $text = $matches[1];
                $trimmed_text = trim($text);
                
                // 跳过空白文本、纯数字、太短的文本
                if (empty($trimmed_text) || 
                    mb_strlen($trimmed_text) < 2 || 
                    is_numeric($trimmed_text) ||
                    preg_match('/^[\s\r\n\t]+$/', $text) ||
                    preg_match('/^&nbsp;+$/', $trimmed_text)) {
                    return $matches[0];
                }
                
                // 检查这个文本片段是否已经有缓存的翻译
                $segment_cache_key = self::getCacheKey($trimmed_text, $lang);
                $cached_translation = self::getFromCache($segment_cache_key);
                
                if ($cached_translation !== false && $cached_translation !== null) {
                    // 使用缓存的翻译，保留原始的空白字符
                    $leading_space = '';
                    $trailing_space = '';
                    if (preg_match('/^(\s*)/', $text, $m)) {
                        $leading_space = $m[1];
                    }
                    if (preg_match('/(\s*)$/', $text, $m)) {
                        $trailing_space = $m[1];
                    }
                    return '>' . $leading_space . $cached_translation . $trailing_space . '<';
                }
                
                // 需要翻译的文本
                $placeholder = "___TRANS_PLACEHOLDER_{$counter}___";
                $text_segments[$counter] = $trimmed_text;
                $placeholder_map[$counter] = [
                    'original' => $text,
                    'trimmed' => $trimmed_text
                ];
                $counter++;
                
                return '>' . $placeholder . '<';
            },
            $html
        );
        
        // 如果没有需要翻译的文本，返回已处理的HTML（可能已包含缓存的翻译）
        if (empty($text_segments)) {
            return $result_html;
        }
        
        // 批量翻译所有文本片段
        $translations = self::batchTranslateSegments(array_values($text_segments), $lang);
        
        if ($translations === false || empty($translations)) {
            return $html;
        }
        
        // 将翻译结果替换回HTML
        $segment_keys = array_keys($text_segments);
        foreach ($segment_keys as $index => $key) {
            if (isset($translations[$index])) {
                $placeholder = "___TRANS_PLACEHOLDER_{$key}___";
                $original_text = $placeholder_map[$key]['original'];
                $translation = $translations[$index];
                
                // 保留原始文本的前后空白
                $leading_space = '';
                $trailing_space = '';
                if (preg_match('/^(\s*)/', $original_text, $m)) {
                    $leading_space = $m[1];
                }
                if (preg_match('/(\s*)$/', $original_text, $m)) {
                    $trailing_space = $m[1];
                }
                
                // 缓存单个文本片段的翻译
                $segment_cache_key = self::getCacheKey($placeholder_map[$key]['trimmed'], $lang);
                self::setToCache($segment_cache_key, $translation, self::$cache_expire);
                
                $result_html = str_replace($placeholder, $leading_space . $translation . $trailing_space, $result_html);
            }
        }
        
        return $result_html;
    }
    
    /**
     * 批量翻译文本片段
     *
     * @param array $segments 文本片段数组
     * @param string $lang 目标语言
     * @return array|false 翻译结果数组或失败
     */
    private static function batchTranslateSegments($segments, $lang)
    {
        if (empty($segments)) {
            return [];
        }
        
        // 转换语言代码
        $msLang = self::convertLanguageCode($lang);
        
        // 微软API单次最多支持100个文本，每个最大50000字符
        // 为安全起见，每批次处理25个
        $batch_size = 25;
        $all_translations = [];
        
        $chunks = array_chunk($segments, $batch_size);
        
        foreach ($chunks as $chunk) {
            // 构建请求URL
            $url = self::$endpoint . 'translate?api-version=3.0&to=' . $msLang;
            
            // 准备批量请求数据
            $requestData = [];
            foreach ($chunk as $text) {
                $requestData[] = ['text' => $text];
            }
            $content = json_encode($requestData, JSON_UNESCAPED_UNICODE);
            
            // 设置请求头
            $headers = [
                'Ocp-Apim-Subscription-Key: ' . self::$api_key,
                'Ocp-Apim-Subscription-Region: ' . self::$location,
                'Content-Type: application/json; charset=UTF-8',
                'Accept: application/json'
            ];
            
            // 创建cURL请求
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $content);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            
            // 执行请求
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            // 检查错误
            if ($httpCode !== 200 || !empty($error)) {
                \think\facade\Log::error("批量翻译API错误: HTTP=$httpCode, Error=$error, Response=$response");
                return false;
            }
            
            // 解析响应
            $result = json_decode($response, true);
            if (isset($result['error'])) {
                \think\facade\Log::error('批量翻译API错误：' . json_encode($result['error']));
                return false;
            }
            
            // 提取翻译结果
            foreach ($result as $item) {
                if (!empty($item['translations'][0]['text'])) {
                    $all_translations[] = $item['translations'][0]['text'];
                }
            }
        }
        
        return $all_translations;
    }
    
    /**
     * 智能地将翻译后的文本替换回HTML中
     * 
     * @param string $html 原始HTML
     * @param string $original_text 原始纯文本
     * @param string $translated_text 翻译后的纯文本
     * @return string 替换后的HTML
     */
    private static function smartReplaceTextInHtml($html, $original_text, $translated_text)
    {
        // 使用正则表达式替换HTML标签间的文本内容
        $result_html = preg_replace_callback('/>([^<]+)</u', function($matches) use ($original_text, $translated_text) {
            $text = trim($matches[1]);
            
            // 跳过空文本、纯空白、数字等
            if (empty($text) || 
                preg_match('/^\s*$/', $text) || 
                is_numeric($text) || 
                mb_strlen($text) < 2) {
                return $matches[0];
            }
            
            // 如果这个文本片段在原文本中，尝试替换
            if (mb_strpos($original_text, $text) !== false) {
                // 简单的文本替换策略
                $translated_fragment = str_replace($original_text, $translated_text, $text);
                if ($translated_fragment !== $text) {
                    return '>' . $translated_fragment . '<';
                }
            }
            
            return $matches[0];
        }, $html);
        
        // 如果正则替换没有效果，尝试直接替换最长的文本片段
        if ($result_html === $html) {
            // 找到HTML中最长的文本片段并替换
            if (mb_strlen($original_text) > 10) {
                $result_html = str_replace($original_text, $translated_text, $html);
            }
        }
        
        return $result_html;
    }
    
    /**
     * 调用微软翻译API
     *
     * @param string $text 原文本
     * @param string $lang 目标语言
     * @return string|false 翻译结果或失败时返回false
     */
    private static function callMicrosoftTranslationApi($text, $lang)
    {
        // 转换语言代码
        $msLang = self::convertLanguageCode($lang);
        
        // 构建请求URL
        $url = self::$endpoint . 'translate?api-version=3.0&to=' . $msLang;
        
        // 准备请求数据
        $requestData = [
            [
                'text' => $text
            ]
        ];
        $content = json_encode($requestData, JSON_UNESCAPED_UNICODE);
        
        // 设置请求头
        $headers = [
            'Ocp-Apim-Subscription-Key: ' . self::$api_key,
            'Ocp-Apim-Subscription-Region: ' . self::$location,
            'Content-Type: application/json; charset=UTF-8',
            'Accept: application/json'
        ];
        
        // 创建cURL请求
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $content);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, self::$api_timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        
        // 执行请求
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        // 检查HTTP状态码
        if ($httpCode !== 200) {
            \think\facade\Log::error("翻译API错误-HTTP代码： $httpCode, 回复：$response");
            return false;
        }
        
        // 检查cURL错误
        if (!empty($error)) {
            \think\facade\Log::error("翻译API卷曲错误：$error");
            return false;
        }
        
        // 解析响应
        if (!empty($response)) {
            $result = json_decode($response, true);
            
            // 检查是否有错误
            if (isset($result['error'])) {
                \think\facade\Log::error('翻译API错误：' . json_encode($result['error']));
                return false;
            }
            
            // 返回翻译结果
            if (!empty($result[0]['translations'][0]['text'])) {
                return $result[0]['translations'][0]['text'];
            }
        }
        
        return false;
    }
    
    /**
     * 批量调用微软翻译API
     *
     * @param array $texts 文本数组
     * @param string $lang 目标语言
     * @return array|false 翻译结果数组或失败时返回false
     */
    private static function callMicrosoftBatchTranslationApi($texts, $lang)
    {
        if (empty($texts)) {
            return false;
        }
        
        // 转换语言代码
        $msLang = self::convertLanguageCode($lang);
        
        // 构建请求URL
        $url = self::$endpoint . 'translate?api-version=3.0&to=' . $msLang;
        
        // 准备批量请求数据
        $requestData = [];
        foreach ($texts as $text) {
            $requestData[] = ['text' => $text];
        }
        $content = json_encode($requestData, JSON_UNESCAPED_UNICODE);
        
        // 设置请求头
        $headers = [
            'Ocp-Apim-Subscription-Key: ' . self::$api_key,
            'Ocp-Apim-Subscription-Region: ' . self::$location,
            'Content-Type: application/json; charset=UTF-8',
            'Accept: application/json'
        ];
        
        // 创建cURL请求
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $content);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, self::$api_timeout * 2); // 批量翻译允许更长时间
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        
        // 执行请求
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        // 检查HTTP状态码
        if ($httpCode !== 200) {
            \think\facade\Log::error("批次翻译API错误-HTTP代码： $httpCode, 回复： $response");
            return false;
        }
        
        // 检查cURL错误
        if (!empty($error)) {
            \think\facade\Log::error("批次翻译API卷曲错误： $error");
            return false;
        }
        
        // 解析响应
        if (!empty($response)) {
            $result = json_decode($response, true);
            
            // 检查是否有错误
            if (isset($result['error'])) {
                \think\facade\Log::error('批次翻译API错误：' . json_encode($result['error']));
                return false;
            }
            
            // 提取翻译结果
            $translations = [];
            foreach ($result as $item) {
                if (!empty($item['translations'][0]['text'])) {
                    $translations[] = $item['translations'][0]['text'];
                }
            }
            
            return $translations;
        }
        
        return false;
    }
    
    /**
     * 记录翻译日志
     *
     * @param string $message 日志消息
     * @param string $level 日志级别 (info, error, warning)
     * @param array $context 额外的上下文信息
     */
    private static function logTranslation($message, $level = 'info', $context = [])
    {
        $logMessage = '[翻译服务] ' . $message;
        if (!empty($context)) {
            $logMessage .= ' 上下文: ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }
        
        switch ($level) {
            case 'error':
                \think\facade\Log::error($logMessage);
                break;
            case 'warning':
                \think\facade\Log::warning($logMessage);
                break;
            default:
                \think\facade\Log::info($logMessage);
                break;
        }
    }
    
    /**
     * 从Redis缓存获取数据
     *
     * @param string $key 缓存键
     * @return mixed 缓存数据或false
     */
    private static function getFromCache($key)
    {
        try {
            return cache($key);
        } catch (\Exception $e) {
            \think\facade\Log::error('缓存获取错误：' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 设置Redis缓存数据
     *
     * @param string $key 缓存键
     * @param mixed $value 缓存值
     * @param int $expire 过期时间（秒）
     * @return bool
     */
    private static function setToCache($key, $value, $expire = null)
    {
        try {
            if ($expire === null) {
                $expire = self::$cache_expire;
            }
            return cache($key, $value, $expire);
        } catch (\Exception $e) {
            \think\facade\Log::error('缓存集错误： ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 生成缓存key
     *
     * @param string $text 文本
     * @param string $lang 语言
     * @return string
     */
    private static function getCacheKey($text, $lang)
    {
        return 'translate:' . $lang . ':' . md5($text);
    }
    
    /**
     * 转换语言代码为微软翻译API支持的格式
     *
     * @param string $code 原语言代码
     * @return string 微软翻译API支持的语言代码
     */
    private static function convertLanguageCode($code)
    {
        // 语言代码映射表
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
        
        return isset($languageMap[$code]) ? $languageMap[$code] : $code;
    }
    
    /**
     * 清除翻译缓存
     *
     * @param string $text 文本（可选）
     * @param string $lang 语言（可选）
     * @return bool
     */
    public static function clearTranslationCache($text = null, $lang = null)
    {
        if ($text && $lang) {
            // 清除特定文本的缓存
            $cache_key = self::getCacheKey($text, $lang);
            return cache($cache_key, null);
        }
        
        // 这里可以实现清除所有翻译缓存的逻辑
        return false;
    }
}
?>