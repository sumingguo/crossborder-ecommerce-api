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
use app\service\ApiService;
use app\service\SlideService;
use app\service\ResourcesService;

/**
 * 轮播图片管理
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
class Slide extends Base
{
    /**
     * 列表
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
     * 详情
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2019-08-05T08:21:54+0800
     */
    public function Detail()
    {
        return MyView();
    }

    /**
     * 添加/编辑页面
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-14T21:37:02+0800
     */
    public function SaveInfo()
    {
        // 模板数据
        $assign = [
            // 当前数据
            'data'                  => $this->data_detail,
            // 编辑器文件存放地址
            'editor_path_type'      => ResourcesService::EditorPathTypeValue('slide'),
        ];

        // 参数
        $params = $this->data_request;
        unset($params['id']);
        $assign['params'] = $params;

        // 数据赋值
        MyViewAssign($assign);
        return MyView();
    }

    /**
     * 添加/编辑
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-14T21:37:02+0800
     */
	public function Save()
	{
		// 获取数据
		$params = $this->data_request;

		// 媒体类型验证
		$params['media_type'] = isset($params['media_type']) ? intval($params['media_type']) : 0;

		// 根据媒体类型验证必填字段
		if($params['media_type'] == 0) {
			// 图片类型,验证图片地址
			if(empty($params['images_url'])) {
				return DataReturn(MyLang('form_upload_images_message'), -1);
			}
		} else {
			// 视频类型,验证视频地址
			if(empty($params['video_url'])) {
				return DataReturn(MyLang('form_upload_video_message'), -1);
			}
		}

		// 其他验证...

		// 调用服务层保存
		return SlideService::SlideDataSave($params);
	}

    /**
     * 删除
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2016-12-15T11:03:30+0800
     */
    public function Delete()
    {
        $params = $this->data_request;
        return ApiService::ApiDataReturn(SlideService::SlideDelete($params));
    }

    /**
     * 状态更新
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  0.0.1
     * @datetime 2017-01-12T22:23:06+0800
     */
    public function StatusUpdate()
    {
        $params = $this->data_request;
        return ApiService::ApiDataReturn(SlideService::SlideStatusUpdate($params));
    }
}
?>