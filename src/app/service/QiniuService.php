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

// 引入七牛云SDK
require_once ROOT . 'extend' . DS . 'qiniu' . DS . 'autoload.php';

use Qiniu\Auth;
use Qiniu\Storage\UploadManager;
use Qiniu\Storage\BucketManager;
use Qiniu\Config;
use Qiniu\Zone;

/**
 * 七牛云存储服务层
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  1.0.0
 * @datetime 2024-01-01T00:00:00+0800
 */
class QiniuService
{
    private static $config;
    private static $auth;
    private static $upload_manager;
    private static $bucket_manager;

    /**
     * 初始化七牛云配置
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     */
    private static function Init()
    {
        if (empty(self::$config)) {
            // 直接读取配置文件
            $config_file = ROOT . 'config' . DS . 'qiniu.php';
            if (file_exists($config_file)) {
                self::$config = include $config_file;
            } else {
                // 尝试使用MyConfig函数
                self::$config = MyConfig('qiniu');
            }
            
            // 检查配置是否完整
            if (empty(self::$config) || empty(self::$config['access_key']) || empty(self::$config['secret_key']) || empty(self::$config['bucket'])) {
                return false;
            }
            
            // 初始化认证对象
            self::$auth = new Auth(self::$config['access_key'], self::$config['secret_key']);
            
            // 设置存储区域
            $zone = self::GetZone(self::$config['zone']);
            $cfg = new Config($zone);
            
            // 初始化上传管理器和存储管理器
            self::$upload_manager = new UploadManager($cfg);
            self::$bucket_manager = new BucketManager(self::$auth, $cfg);
        }
        return true;
    }

    /**
     * 获取存储区域配置
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @param    [string] $zone_name [区域名称]
     * @return   [object]            [区域对象]
     */
    private static function GetZone($zone_name)
    {
        switch ($zone_name) {
            case 'z0':
                return Zone::zonez0(); // 华东
            case 'z1':
                return Zone::zonez1(); // 华北
            case 'z2':
                return Zone::zonez2(); // 华南
            case 'na0':
                return Zone::zoneNa0(); // 北美
            case 'as0':
                return Zone::zoneAs0(); // 东南亚
            default:
                return Zone::zonez0(); // 默认华东
        }
    }

    /**
     * 检查七牛云是否启用
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @return   [boolean]   [true启用, false未启用]
     */
    public static function IsEnable()
    {
        // 直接读取配置文件
        $config_file = ROOT . 'config' . DS . 'qiniu.php';
        if (file_exists($config_file)) {
            $config = include $config_file;
        } else {
            // 尝试使用MyConfig函数
            $config = MyConfig('qiniu');
        }
        
        return isset($config['is_enable']) && $config['is_enable'] == 1;
    }

    /**
     * 生成上传路径
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @param    [string] $type     [文件类型: image, video, file]
     * @param    [string] $filename [文件名]
     * @return   [string]           [上传路径]
     */
    private static function GenerateUploadPath($type, $filename)
    {
        // 使用已初始化的配置或直接读取
        if (!empty(self::$config)) {
            $config = self::$config;
        } else {
            $config_file = ROOT . 'config' . DS . 'qiniu.php';
            if (file_exists($config_file)) {
                $config = include $config_file;
            } else {
                $config = MyConfig('qiniu');
            }
        }
        $path_format = '';
        
        switch ($type) {
            case 'image':
                $path_format = $config['upload']['image_path_format'];
                break;
            case 'video':
                $path_format = $config['upload']['video_path_format'];
                break;
            case 'file':
            default:
                $path_format = $config['upload']['file_path_format'];
                break;
        }
        
        // 替换路径格式中的变量
        $path = str_replace([
            '{yyyy}',
            '{mm}',
            '{dd}',
            '{time}',
            '{rand:6}'
        ], [
            date('Y'),
            date('m'),
            date('d'),
            date('His'),
            GetNumberCode(6)
        ], $path_format);
        
        // 添加文件扩展名
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (!empty($ext)) {
            $path .= '.' . $ext;
        }
        
        return $path;
    }

    /**
     * 上传文件到七牛云
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @param    [string] $local_file [本地文件路径]
     * @param    [string] $filename   [原始文件名]
     * @param    [string] $type       [文件类型: image, video, file]
     * @return   [array]              [上传结果]
     */
    public static function Upload($local_file, $filename, $type = 'file')
    {
        // 检查是否启用七牛云
        if (!self::IsEnable()) {
            return DataReturn('七牛云存储未启用', -1);
        }

        // 初始化七牛云配置
        if (!self::Init()) {
            return DataReturn('七牛云配置错误', -1);
        }

        // 检查本地文件是否存在
        if (!file_exists($local_file)) {
            return DataReturn('本地文件不存在', -1);
        }

        try {
            // 生成七牛云存储路径
            $qiniu_key = self::GenerateUploadPath($type, $filename);
            
            // 生成上传Token
            $token = self::$auth->uploadToken(self::$config['bucket']);
            
            // 上传文件
            list($ret, $err) = self::$upload_manager->putFile($token, $qiniu_key, $local_file);
            
            if ($err !== null) {
                return DataReturn('上传失败：' . $err->message(), -1);
            }
            
            // 生成访问URL
            $url = self::GetFileUrl($qiniu_key);
            
            // 获取文件信息
            $file_info = [
                'title' => $filename,
                'url' => $url,
                'path' => $qiniu_key,
                'name' => basename($qiniu_key),
                'ext' => pathinfo($filename, PATHINFO_EXTENSION),
                'size' => filesize($local_file),
                'type' => mime_content_type($local_file),
                'hash' => $ret['hash'],
                'md5' => hash_file('md5', $local_file),
                'qiniu_key' => $qiniu_key,
                'storage_type' => 'qiniu'
            ];
            
            return DataReturn('上传成功', 0, $file_info);
            
        } catch (\Exception $e) {
            return DataReturn('上传异常：' . $e->getMessage(), -1);
        }
    }

    /**
     * 根据key获取文件访问URL
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @param    [string] $key [七牛云文件key]
     * @return   [string]      [访问URL]
     */
    public static function GetFileUrl($key)
    {
        if (!self::Init()) {
            return '';
        }

        $domain = self::$config['domain'];
        $protocol = self::$config['is_https'] ? 'https://' : 'http://';
        
        // 移除域名中可能存在的协议前缀
        $domain = str_replace(['http://', 'https://'], '', $domain);
        
        return $protocol . rtrim($domain, '/') . '/' . ltrim($key, '/');
    }

    /**
     * 删除七牛云文件
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @param    [string] $key [七牛云文件key]
     * @return   [array]       [删除结果]
     */
    public static function Delete($key)
    {
        // 检查是否启用七牛云
        if (!self::IsEnable()) {
            return DataReturn('七牛云存储未启用', -1);
        }

        // 初始化七牛云配置
        if (!self::Init()) {
            return DataReturn('七牛云配置错误', -1);
        }

        try {
            $err = self::$bucket_manager->delete(self::$config['bucket'], $key);
            
            if ($err !== null) {
                return DataReturn('删除失败：' . $err->message(), -1);
            }
            
            return DataReturn('删除成功', 0);
            
        } catch (\Exception $e) {
            return DataReturn('删除异常：' . $e->getMessage(), -1);
        }
    }

    /**
     * 获取文件信息
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @param    [string] $key [七牛云文件key]
     * @return   [array]       [文件信息]
     */
    public static function GetFileInfo($key)
    {
        // 检查是否启用七牛云
        if (!self::IsEnable()) {
            return DataReturn('七牛云存储未启用', -1);
        }

        // 初始化七牛云配置
        if (!self::Init()) {
            return DataReturn('七牛云配置错误', -1);
        }

        try {
            list($ret, $err) = self::$bucket_manager->stat(self::$config['bucket'], $key);
            
            if ($err !== null) {
                return DataReturn('获取文件信息失败：' . $err->message(), -1);
            }
            
            return DataReturn('获取成功', 0, $ret);
            
        } catch (\Exception $e) {
            return DataReturn('获取文件信息异常：' . $e->getMessage(), -1);
        }
    }

    /**
     * 测试七牛云连接
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @date     2024-01-01
     * @desc     description
     * @return   [array]  [测试结果]
     */
    public static function TestConnection()
    {
        // 初始化七牛云配置
        if (!self::Init()) {
            return DataReturn('七牛云配置错误，请检查Access Key、Secret Key和Bucket配置', -1);
        }

        try {
            // 尝试获取存储空间信息
            list($ret, $err) = self::$bucket_manager->listFiles(self::$config['bucket'], '', '', 1);
            
            if ($err !== null) {
                return DataReturn('连接失败：' . $err->message(), -1);
            }
            
            return DataReturn('七牛云连接测试成功', 0, [
                'bucket' => self::$config['bucket'],
                'zone' => self::$config['zone'],
                'domain' => self::$config['domain']
            ]);
            
        } catch (\Exception $e) {
            return DataReturn('连接测试异常：' . $e->getMessage(), -1);
        }
    }
}
?>
