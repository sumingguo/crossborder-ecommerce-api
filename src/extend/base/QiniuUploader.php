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
 * 七牛云版本的UEditor编辑器通用上传类
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  1.0.0
 * @date     2024-01-01
 */
class QiniuUploader
{
    private $fileField; //文件域名
    private $file; //文件上传对象
    private $type; //类型
    private $base64; //文件上传对象
    private $config; //配置信息
    private $oriName; //原始文件名
    private $fileName; //新文件名
    private $fullName; //完整文件名,即从当前配置目录开始的URL
    private $filePath; //完整文件名,即从当前配置目录开始的URL
    private $fileSize; //文件大小
    private $fileType; //文件类型
    private $stateInfo; //上传状态信息
    private $qiniuKey; //七牛云文件key
    private $hash; //文件hash

    /**
     * 构造函数
     * @param string $fileField 表单名称
     * @param array $config 配置项
     * @param string $type 上传类型
     */
    public function __construct($fileField, $config, $type = 'file')
    {
        $this->fileField = $fileField;
        $this->config = $config;
        $this->type = $type;
        
        // 检查是否启用七牛云，如果未启用则使用原版Uploader
        if (!QiniuService::IsEnable()) {
            $original_uploader = new Uploader($fileField, $config, $type);
            $this->copyFromOriginalUploader($original_uploader);
            return;
        }
        
        switch($this->type)
        {
            // 抓取远程文件
            case 'remote' :
                $this->saveRemote();
                break;

            // base64文件
            case 'base64' :
            case 'scrawl' :
                $this->uploadBase64();
                break;

            // 图片
            case 'image' :
                $this->uploadImage();
                break;

            // 文件、视频
            case 'file' :
            case 'video' :
                $this->uploadFile();
                break;

            // 默认
            default :
                $this->stateInfo = $this->getStateErrorInfo('error_upload_type');
        }
    }

    /**
     * 从原版Uploader复制结果（当七牛云未启用时）
     * @param Uploader $uploader 原版上传器
     */
    private function copyFromOriginalUploader($uploader)
    {
        $info = $uploader->getFileInfo();
        $this->stateInfo = $info['state'];
        $this->fullName = $info['url'];
        $this->filePath = $info['path'];
        $this->fileName = $info['title'];
        $this->oriName = $info['original'];
        $this->fileType = $info['ext'];
        $this->fileSize = $info['size'];
        $this->hash = $info['hash'];
    }

    /**
     * 文件上传到七牛云
     */
    private function uploadFile()
    {
        if(empty($_FILES[$this->fileField]))
        {
            $this->stateInfo = $this->getStateErrorInfo('error_size_exceed');
            return;
        }
        
        $this->file = $_FILES[$this->fileField];
        if (!$this->file) {
            $this->stateInfo = $this->getStateErrorInfo('error_file_not_found');
            return;
        }
        if ($this->file['error']) {
            $this->stateInfo = $this->getFileErrorInfo($this->file['error']);
            return;
        } else if (!file_exists($this->file['tmp_name'])) {
            $this->stateInfo = $this->getStateErrorInfo('error_tmp_file_not_found');
            return;
        } else if (!is_uploaded_file($this->file['tmp_name'])) {
            $this->stateInfo = $this->getStateErrorInfo('error_tmp_file');
            return;
        }

        $this->oriName = $this->file['name'];
        $this->fileSize = $this->file['size'];
        $this->fileType = $this->getFileExt();

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            $this->stateInfo = $this->getStateErrorInfo('error_size_exceed');
            return;
        }

        //检查是否不允许的文件格式
        if (!$this->checkType()) {
            $this->stateInfo = $this->getStateErrorInfo('error_type_not_allowed');
            return;
        }

        // 上传到七牛云
        $file_type = ($this->type == 'video') ? 'video' : 'file';
        $result = QiniuService::Upload($this->file['tmp_name'], $this->oriName, $file_type);
        
        if ($result['code'] == 0) {
            $this->stateInfo = 'SUCCESS';
            $this->fullName = $result['data']['url'];
            $this->filePath = $result['data']['url'];
            $this->fileName = $result['data']['name'];
            $this->qiniuKey = $result['data']['qiniu_key'];
            $this->hash = $result['data']['hash'];
        } else {
            $this->stateInfo = $result['msg'];
        }
    }

    /**
     * 图片上传到七牛云
     */
    private function uploadImage()
    {
        $this->file = empty($_FILES[$this->fileField]) ? '' : $_FILES[$this->fileField];
        if (!$this->file) {
            $this->stateInfo = $this->getStateErrorInfo('error_file_not_found');
            return;
        }
        if ($this->file['error']) {
            $this->stateInfo = $this->getStateErrorInfo($this->file['error']);
            return;
        } else if (!file_exists($this->file['tmp_name'])) {
            $this->stateInfo = $this->getStateErrorInfo('error_tmp_file_not_found');
            return;
        } else if (!is_uploaded_file($this->file['tmp_name'])) {
            $this->stateInfo = $this->getStateErrorInfo('error_tmp_file');
            return;
        }

        // 防止原名称没有带后缀
        $info = getimagesize($this->file['tmp_name']);
        if(stripos($this->file['name'], '.') === false)
        {
            $this->file['name'] .= str_replace('/', '.', $info['mime']);
        }

        $this->oriName = $this->file['name'];
        $this->fileSize = $this->file['size'];
        $this->fileType = $this->getFileExt();

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            $this->stateInfo = $this->getStateErrorInfo('error_size_exceed');
            return;
        }

        //检查是否不允许的文件格式
        if (!$this->checkType()) {
            $this->stateInfo = $this->getStateErrorInfo('error_type_not_allowed');
            return;
        }

        // 上传到七牛云
        $result = QiniuService::Upload($this->file['tmp_name'], $this->oriName, 'image');
        
        if ($result['code'] == 0) {
            $this->stateInfo = 'SUCCESS';
            $this->fullName = $result['data']['url'];
            $this->filePath = $result['data']['url'];
            $this->fileName = $result['data']['name'];
            $this->qiniuKey = $result['data']['qiniu_key'];
            $this->hash = $result['data']['hash'];
        } else {
            $this->stateInfo = $result['msg'];
        }
    }

    /**
     * Base64文件上传
     */
    private function uploadBase64()
    {
        $img = base64_decode($_POST[$this->fileField]);
        $this->oriName = $this->config['oriName'];
        $this->fileSize = strlen($img);
        $this->fileType = $this->getFileExt();

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            $this->stateInfo = $this->getStateErrorInfo('error_size_exceed');
            return;
        }

        // 创建临时文件
        $temp_file = tempnam(sys_get_temp_dir(), 'qiniu_base64_');
        if (file_put_contents($temp_file, $img) === false) {
            $this->stateInfo = $this->getStateErrorInfo('error_write_content');
            return;
        }

        // 上传到七牛云
        $result = QiniuService::Upload($temp_file, $this->oriName, 'image');
        
        // 删除临时文件
        @unlink($temp_file);
        
        if ($result['code'] == 0) {
            $this->stateInfo = 'SUCCESS';
            $this->fullName = $result['data']['url'];
            $this->filePath = $result['data']['url'];
            $this->fileName = $result['data']['name'];
            $this->qiniuKey = $result['data']['qiniu_key'];
            $this->hash = $result['data']['hash'];
        } else {
            $this->stateInfo = $result['msg'];
        }
    }

    /**
     * 抓取远程文件到七牛云
     */
    private function saveRemote()
    {
        $imgUrl = htmlspecialchars($this->fileField);
        $imgUrl = str_replace("&amp;", "&", $imgUrl);

        //http开头验证
        if (strpos($imgUrl, "http") !== 0) {
            $this->stateInfo = $this->getStateErrorInfo('error_http_link');
            return;
        }

        preg_match('/(^https*:\/\/[^:\/]+)/', $imgUrl, $matches);
        $host_with_protocol = count($matches) > 1 ? $matches[1] : '';

        // 判断是否是合法 url
        if (!filter_var($imgUrl, FILTER_VALIDATE_URL)) {
            $this->stateInfo = $this->getStateErrorInfo('error_http_contenttype');
            return;
        }

        // 创建临时文件
        $temp_file = tempnam(sys_get_temp_dir(), 'qiniu_remote_');
        
        // 下载远程文件
        $context = stream_context_create([
            'http' => [
                'follow_location' => false,
                'timeout' => 30,
            ]
        ]);
        
        $img = file_get_contents($imgUrl, false, $context);
        if ($img === false) {
            $this->stateInfo = $this->getStateErrorInfo('error_dead_link');
            return;
        }
        
        if (file_put_contents($temp_file, $img) === false) {
            $this->stateInfo = $this->getStateErrorInfo('error_write_content');
            return;
        }

        $this->oriName = $this->getOriName($imgUrl);
        $this->fileSize = strlen($img);
        $this->fileType = $this->getFileExt();

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            @unlink($temp_file);
            $this->stateInfo = $this->getStateErrorInfo('error_size_exceed');
            return;
        }

        //检查是否不允许的文件格式
        if (!$this->checkType()) {
            @unlink($temp_file);
            $this->stateInfo = $this->getStateErrorInfo('error_type_not_allowed');
            return;
        }

        // 上传到七牛云
        $result = QiniuService::Upload($temp_file, $this->oriName, 'image');
        
        // 删除临时文件
        @unlink($temp_file);
        
        if ($result['code'] == 0) {
            $this->stateInfo = 'SUCCESS';
            $this->fullName = $result['data']['url'];
            $this->filePath = $result['data']['url'];
            $this->fileName = $result['data']['name'];
            $this->qiniuKey = $result['data']['qiniu_key'];
            $this->hash = $result['data']['hash'];
        } else {
            $this->stateInfo = $result['msg'];
        }
    }

    /**
     * 获取文件信息
     */
    public function getFileInfo()
    {
        return [
            'state'     => $this->stateInfo,
            'url'       => $this->fullName,
            'path'      => $this->filePath,
            'title'     => $this->fileName,
            'original'  => $this->oriName,
            'ext'       => $this->fileType,
            'size'      => $this->fileSize,
            'hash'      => $this->hash,
            'qiniu_key' => isset($this->qiniuKey) ? $this->qiniuKey : '',
        ];
    }

    /**
     * 检查文件类型是否合法
     */
    private function checkType()
    {
        return in_array($this->getFileExt(), $this->config['allowFiles']);
    }

    /**
     * 检查文件大小是否合法
     */
    private function checkSize()
    {
        return $this->fileSize <= ($this->config['maxSize']);
    }

    /**
     * 获取当前上传成功文件的扩展名
     */
    private function getFileExt()
    {
        return strtolower(strrchr($this->oriName, '.'));
    }

    /**
     * 从URL中获取文件名
     */
    private function getOriName($url)
    {
        $pathInfo = pathinfo(parse_url($url, PHP_URL_PATH));
        return isset($pathInfo['basename']) ? $pathInfo['basename'] : 'remote_' . date('YmdHis') . '.jpg';
    }

    /**
     * 获取错误信息
     */
    private function getStateErrorInfo($error_name)
    {
        $error_info = [
            'error_upload_type' => '不支持的上传类型',
            'error_file_not_found' => '未找到上传文件',
            'error_tmp_file_not_found' => '临时文件不存在',
            'error_tmp_file' => '临时文件错误',
            'error_size_exceed' => '文件大小超出限制',
            'error_type_not_allowed' => '不允许的文件类型',
            'error_http_link' => '链接不是http链接',
            'error_http_contenttype' => '链接contentType不正确',
            'error_dead_link' => '链接不可用',
            'error_write_content' => '写入文件内容错误',
        ];
        
        return isset($error_info[$error_name]) ? $error_info[$error_name] : '未知错误';
    }

    /**
     * 获取文件上传错误信息
     */
    private function getFileErrorInfo($error_code)
    {
        $error_info = [
            1 => '文件大小超过了 php.ini 中 upload_max_filesize 选项限制的值',
            2 => '文件大小超过了 HTML 表单中 MAX_FILE_SIZE 选项指定的值',
            3 => '文件只有部分被上传',
            4 => '没有文件被上传',
            6 => '找不到临时文件夹',
            7 => '文件写入失败'
        ];
        
        return isset($error_info[$error_code]) ? $error_info[$error_code] : '未知上传错误';
    }
}
?>
