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
namespace base;

use app\service\QiniuService;

/**
 * 七牛云文件上传
 * @author   Devil
 * @blog    http://gong.gg/
 * @version 1.0.0
 * @date    2024-01-01
 * @desc    支持文件上传到七牛云存储
 */
class QiniuUpload
{
    // 配置
    private $config;

    /**
     * 构造方法
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2024-01-01
     * @desc    description
     * @param   [array]           $params [输入参数]
     */
    public function __construct($params = [])
    {
        // 临时目录配置，用于本地临时存储
        $this->config['dir'] = isset($params['dir']) ? $params['dir'] : ROOT.'public';
        $this->config['temp_path'] = isset($params['temp_path']) ? $params['temp_path'] : DS.'static'.DS.'temp'.DS.date('Y').DS.date('m').DS.date('d').DS;
    }

    /**
     * 文件存储到七牛云
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2024-01-01
     * @desc    description
     * @param   [string]     $file      [表单name]
     * @param   [string]     $name      [文件名称]
     * @param   [int]        $index     [多文件索引]
     * @param   [array]      $params    [输入参数]
     * @return  [mixed]                 [array | 错误信息]
     */
    function Save($file, $name = '', $index = false, $params = [])
    {
        // 检查是否启用七牛云
        if (!QiniuService::IsEnable()) {
            // 如果未启用七牛云，使用本地存储
            $local_upload = new FileUpload($this->config);
            return $local_upload->Save($file, $name, $index, $params);
        }

        // 基础校验
        $error = FileUploadError($file, $index);
        if($error !== true)
        {
            return DataReturn($error, -1);
        }

        // 创建临时存储目录
        $temp_dir = str_replace(['//', '\\\\'], ['/', '\\'], $this->config['dir'].$this->config['temp_path']);
        $this->IsMkdir($temp_dir);

        // 临时文件数据
        if($index === false)
        {
            $original_name = $_FILES[$file]['name'];
            $temp_file = $_FILES[$file]['tmp_name'];
            $size = $_FILES[$file]['size'];
            $type = $_FILES[$file]['type'];
        } else {
            $original_name = $_FILES[$file]['name'][$index];
            $temp_file = $_FILES[$file]['tmp_name'][$index];
            $size = $_FILES[$file]['size'][$index];
            $type = $_FILES[$file]['type'][$index];
        }

        // 图片类型检查
        $info = getimagesize($temp_file);
        if(stripos($original_name, '.') === false && $info !== false)
        {
            $original_name .= str_replace('/', '.', $info['mime']);
        }

        // 图片文件安全检查
        if(isset($params['data_type']) && $params['data_type'] == 'images')
        {
            // 验证一句话木马（如果是加密的无法判断）
            $content = @file_get_contents($temp_file);
            if(false == $content || preg_match('#<\?php#i', $content) || ($info && $info['mime'] == 'text/x-php'))
            {
                return DataReturn(MyLang('common_extend.base.fileupload.file_illegal_tips'), -1);
            }
        }

        // 后缀名称
        $ext_all = explode('.', $original_name);
        $ext = $ext_all[count($ext_all)-1];

        // 临时文件名称
        $temp_filename = $this->RandNewFilename() . '.' . $ext;
        $temp_filepath = $temp_dir . $temp_filename;

        // 先保存到临时目录
        if(!move_uploaded_file($temp_file, $temp_filepath))
        {
            return DataReturn(MyLang('upload_fail'), -1);
        }

        // 确定文件类型
        $file_type = 'file';
        if(isset($params['data_type']))
        {
            switch($params['data_type'])
            {
                case 'images':
                    $file_type = 'image';
                    break;
                case 'video':
                    $file_type = 'video';
                    break;
                default:
                    $file_type = 'file';
            }
        }

        // 上传到七牛云
        $upload_result = QiniuService::Upload($temp_filepath, $original_name, $file_type);
        
        // 删除临时文件
        if(file_exists($temp_filepath))
        {
            @unlink($temp_filepath);
        }

        // 检查上传结果
        if($upload_result['code'] != 0)
        {
            return $upload_result;
        }

        // 返回成功结果
        return DataReturn(MyLang('upload_success'), 0, $upload_result['data']);
    }

    /**
     * Base64文件上传到七牛云
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2024-01-01
     * @desc    description
     * @param   [string]     $base64_data [base64数据]
     * @param   [string]     $filename    [文件名称]
     * @param   [array]      $params      [输入参数]
     * @return  [mixed]                   [array | 错误信息]
     */
    function SaveBase64($base64_data, $filename, $params = [])
    {
        // 检查是否启用七牛云
        if (!QiniuService::IsEnable()) {
            return DataReturn('七牛云存储未启用', -1);
        }

        // 解码base64数据
        if(strpos($base64_data, 'data:') === 0)
        {
            $base64_data = substr($base64_data, strpos($base64_data, ',') + 1);
        }
        
        $file_content = base64_decode($base64_data);
        if($file_content === false)
        {
            return DataReturn('Base64数据解码失败', -1);
        }

        // 创建临时存储目录
        $temp_dir = str_replace(['//', '\\\\'], ['/', '\\'], $this->config['dir'].$this->config['temp_path']);
        $this->IsMkdir($temp_dir);

        // 生成临时文件
        $temp_filename = $this->RandNewFilename() . '.' . pathinfo($filename, PATHINFO_EXTENSION);
        $temp_filepath = $temp_dir . $temp_filename;

        // 保存到临时文件
        if(file_put_contents($temp_filepath, $file_content) === false)
        {
            return DataReturn('临时文件保存失败', -1);
        }

        // 确定文件类型
        $file_type = 'file';
        if(isset($params['data_type']))
        {
            switch($params['data_type'])
            {
                case 'images':
                    $file_type = 'image';
                    break;
                case 'video':
                    $file_type = 'video';
                    break;
                default:
                    $file_type = 'file';
            }
        }

        // 上传到七牛云
        $upload_result = QiniuService::Upload($temp_filepath, $filename, $file_type);
        
        // 删除临时文件
        if(file_exists($temp_filepath))
        {
            @unlink($temp_filepath);
        }

        // 检查上传结果
        if($upload_result['code'] != 0)
        {
            return $upload_result;
        }

        // 返回成功结果
        return DataReturn(MyLang('upload_success'), 0, $upload_result['data']);
    }

    /**
     * 路径不存在则创建
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2024-01-01
     * @desc    description
     * @param   [string]          $dir  [文件路径]
     */
    private function IsMkdir($dir)
    {
        if(!is_dir($dir))
        {
            mkdir($dir, 0777, true);
        }
    }

    /**
     * 生成新的文件名称
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2024-01-01
     * @desc    description
     * @return  [string]          [文件名称]
     */
    private function RandNewFilename()
    {
        return date('YmdHis').GetNumberCode();
    }
}
?>
