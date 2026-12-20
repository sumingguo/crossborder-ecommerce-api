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

use think\facade\Db;
use app\service\SystemService;
use app\service\ResourcesService;

/**
 * 轮播服务层
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
class BannerService
{
	/**
	 * 获取轮播图数据
	 * @author   Devil
	 * @blog    http://gong.gg/
	 * @version 1.0.0
	 * @date    2018-08-29
	 * @desc    description
	 * @param   [array]          $params [输入参数]
	 */
	public static function Banner($params = [])
	{
		// 生成缓存键名，基于客户端类型
		$key = SystemService::CacheKey('shopxo.cache_banner_list_key').APPLICATION_CLIENT_TYPE;
		// 尝试从缓存中获取轮播图数据
		$data = MyCache($key);

		// 如果缓存为空，或者处于调试模式，或者禁用了数据缓存，则重新查询数据
		if($data === null || MyEnv('app_debug') || MyC('common_data_is_use_cache') != 1)
		{
			// 设置需要查询的字段
			$field = 'name,describe,images_url,event_value,event_type,bg_color,video_url,media_type,mobile_image,home_small_image';
			// 设置排序规则：先按sort升序，再按id升序
			$order_by = 'sort asc,id asc';
			// 设置查询条件：匹配当前客户端平台且轮播图已启用
			$where = [
				['platform', '=', APPLICATION_CLIENT_TYPE],
				['is_enable', '=', 1],
			];
			// 设置时间条件：只查询在有效期内的轮播图（没有设置时间限制或当前时间在有效期内）
			$expire_where = '(`start_time` = 0 OR `start_time` <= '.time().') AND (`end_time` = 0 OR `end_time` >= '.time().')';
			// 执行数据库查询，获取符合条件的轮播图数据
			$data = Db::name('Slide')->field($field)->where($where)->whereRaw($expire_where)->order($order_by)->select()->toArray();

			if(!empty($data))
			{
				foreach($data as &$v)
				{
					// 处理图片地址，转换为完整URL
					$v['images_url'] = ResourcesService::AttachmentPathViewHandle($v['images_url']);

					// 处理事件值
					if(!empty($v['event_value']))
					{
						// 如果是地图类型事件(event_type=3)，将坐标值拆分
						if($v['event_type'] == 3)
						{
							$v['event_value_data'] = explode('|', $v['event_value']);
						}
						// 解码HTML特殊字符
						$v['event_value'] = htmlspecialchars_decode($v['event_value']);
					} else {
						// 如果事件值为空，设为null
						$v['event_value'] = null;
					}
				}
			} else {
				// 没有数据时返回空数组
				$data = [];
			}

			// 将处理后的数据写入缓存，有效期180秒
			MyCache($key, $data, 180);
		}
		// 返回轮播图数据
		return $data;
	}
}
?>