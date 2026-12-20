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

use app\admin\controller\Base;
use app\service\QiniuService;

/**
 * 七牛云配置管理
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  1.0.0
 * @datetime 2024-01-01T00:00:00+0800
 */
class QiniuConfig extends Base
{
    /**
     * 构造方法
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2024-01-01T00:00:00+0800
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
     * 首页
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2024-01-01T00:00:00+0800
     */
    public function Index()
    {
        // 获取当前配置
        $config = MyConfig('qiniu');
        
        // 模板赋值
        MyViewAssign('config', $config);
        
        return MyView();
    }

    /**
     * 配置保存
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2024-01-01T00:00:00+0800
     */
    public function Save()
    {
        // 参数
        $params = $this->data_request;
        
        // 配置数据
        $config_data = [
            'is_enable' => isset($params['is_enable']) ? intval($params['is_enable']) : 0,
            'access_key' => isset($params['access_key']) ? trim($params['access_key']) : '',
            'secret_key' => isset($params['secret_key']) ? trim($params['secret_key']) : '',
            'bucket' => isset($params['bucket']) ? trim($params['bucket']) : '',
            'zone' => isset($params['zone']) ? trim($params['zone']) : 'z0',
            'domain' => isset($params['domain']) ? trim($params['domain']) : '',
            'is_https' => isset($params['is_https']) ? intval($params['is_https']) : 0,
            'upload' => [
                'image_path_format' => isset($params['image_path_format']) ? trim($params['image_path_format']) : 'images/{yyyy}/{mm}/{dd}/{time}{rand:6}',
                'video_path_format' => isset($params['video_path_format']) ? trim($params['video_path_format']) : 'videos/{yyyy}/{mm}/{dd}/{time}{rand:6}',
                'file_path_format' => isset($params['file_path_format']) ? trim($params['file_path_format']) : 'files/{yyyy}/{mm}/{dd}/{time}{rand:6}',
            ],
            'image_process' => [
                'is_enable' => isset($params['image_process_enable']) ? intval($params['image_process_enable']) : 1,
                'thumb_suffix' => isset($params['thumb_suffix']) ? trim($params['thumb_suffix']) : '?imageView2/1/w/300/h/300',
                'watermark' => [
                    'is_enable' => isset($params['watermark_enable']) ? intval($params['watermark_enable']) : 0,
                    'image' => isset($params['watermark_image']) ? trim($params['watermark_image']) : '',
                    'gravity' => isset($params['watermark_gravity']) ? trim($params['watermark_gravity']) : 'SouthEast',
                    'dx' => isset($params['watermark_dx']) ? intval($params['watermark_dx']) : 10,
                    'dy' => isset($params['watermark_dy']) ? intval($params['watermark_dy']) : 10,
                ]
            ]
        ];

        // 配置文件内容
        $config_content = "<?php\n";
        $config_content .= "// +----------------------------------------------------------------------\n";
        $config_content .= "// | ShopXO 国内领先企业级B2C免费开源电商系统\n";
        $config_content .= "// +----------------------------------------------------------------------\n";
        $config_content .= "// | Copyright (c) 2011~2099 http://shopxo.net All rights reserved.\n";
        $config_content .= "// +----------------------------------------------------------------------\n";
        $config_content .= "// | Licensed ( https://opensource.org/licenses/mit-license.php )\n";
        $config_content .= "// +----------------------------------------------------------------------\n";
        $config_content .= "// | Author: Devil\n";
        $config_content .= "// +----------------------------------------------------------------------\n\n";
        $config_content .= "// +----------------------------------------------------------------------\n";
        $config_content .= "// | 七牛云存储配置\n";
        $config_content .= "// +----------------------------------------------------------------------\n";
        $config_content .= "return " . var_export($config_data, true) . ";\n";
        $config_content .= "?>";

        // 保存配置文件
        $config_file = ROOT . 'config' . DS . 'qiniu.php';
        if(file_put_contents($config_file, $config_content) === false)
        {
            return DataReturn('配置保存失败', -1);
        }

        return DataReturn('保存成功', 0);
    }

    /**
     * 测试连接
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2024-01-01T00:00:00+0800
     */
    public function Test()
    {
        return QiniuService::TestConnection();
    }

    /**
     * 获取存储空间列表
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2024-01-01T00:00:00+0800
     */
    public function GetBuckets()
    {
        // 临时修改配置进行测试
        $params = $this->data_request;
        
        if(empty($params['access_key']) || empty($params['secret_key']))
        {
            return DataReturn('请先填写Access Key和Secret Key', -1);
        }

        try {
            // 引入七牛云SDK
            require_once ROOT . 'extend' . DS . 'qiniu' . DS . 'autoload.php';
            
            $auth = new \Qiniu\Auth($params['access_key'], $params['secret_key']);
            $config = new \Qiniu\Config();
            $bucketManager = new \Qiniu\Storage\BucketManager($auth, $config);
            
            // 获取存储空间列表
            list($buckets, $err) = $bucketManager->buckets();
            
            if ($err !== null) {
                return DataReturn('获取存储空间失败：' . $err->message(), -1);
            }
            
            return DataReturn('获取成功', 0, $buckets);
            
        } catch (Exception $e) {
            return DataReturn('获取存储空间异常：' . $e->getMessage(), -1);
        }
    }

    /**
     * 获取域名列表
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2024-01-01T00:00:00+0800
     */
    public function GetDomains()
    {
        // 临时修改配置进行测试
        $params = $this->data_request;
        
        if(empty($params['access_key']) || empty($params['secret_key']) || empty($params['bucket']))
        {
            return DataReturn('请先填写Access Key、Secret Key和存储空间名称', -1);
        }

        try {
            // 引入七牛云SDK
            require_once ROOT . 'extend' . DS . 'qiniu' . DS . 'autoload.php';
            
            $auth = new \Qiniu\Auth($params['access_key'], $params['secret_key']);
            $config = new \Qiniu\Config();
            $bucketManager = new \Qiniu\Storage\BucketManager($auth, $config);
            
            // 获取域名列表
            list($domains, $err) = $bucketManager->domainList($params['bucket']);
            
            if ($err !== null) {
                return DataReturn('获取域名失败：' . $err->message(), -1);
            }
            
            return DataReturn('获取成功', 0, $domains);
            
        } catch (Exception $e) {
            return DataReturn('获取域名异常：' . $e->getMessage(), -1);
        }
    }
}
?>
