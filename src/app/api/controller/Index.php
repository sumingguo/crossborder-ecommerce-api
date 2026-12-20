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
namespace app\api\controller;

use app\service\ApiService;
use app\service\SystemBaseService;
use app\service\GoodsService;
use app\service\BannerService;
use app\service\AppHomeNavService;
use app\service\BuyService;
use app\service\LayoutService;
use app\service\ArticleService;
use app\service\MessageService;
use app\service\AppService;
use app\service\PluginsService;
use app\service\GoodsCartService;

/**
 * 首页
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
class Index extends Common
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
    }

    /**
     * 首页
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2018-05-25T11:03:59+0800
     */
	public function Index()
	{
		// 获取货币代码（如果有的话）
		$currency_code = isset($this->data_request['currency_code']) ? $this->data_request['currency_code'] : '';
		
		// 生成缓存键名，根据客户端类型、语言和货币区分不同缓存
		$key = 'api_index_data_'.APPLICATION_CLIENT_TYPE.$this->data_request['lang'].'_'.$currency_code;
		// 尝试获取缓存数据
		$result = MyCache($key);

		// 如果缓存为空或客户端要求不使用缓存时重新获取数据
		if(empty($result) || (isset($this->data_request['is_cache']) && $this->data_request['is_cache'] == 0))
		{
			// 根据系统配置决定使用哪种数据模式加载首页楼层数据
			if(MyC('home_index_floor_data_type', 0, true) == 2)
			{
				// 模式2：使用布局配置的数据
				// 注意：布局数据内部会调用商品服务，货币转换会自动处理
				$data_list = LayoutService::LayoutConfigData('home');
			} else {
				// 模式1：使用默认的商品楼层数据
				$params = $this->data_request;
				// 确保货币代码传递给商品服务
				if(!empty($currency_code))
				{
					$params['currency_code'] = $currency_code;
				}
				$data_list = GoodsService::HomeFloorList($params);
			}

			// 获取当前用户的购物车汇总数据（总价和商品数量）
			$cart_total = GoodsCartService::UserGoodsCartTotal(['user'=>$this->user]);

			// 获取用户未读消息总数
			$params = ['user'=>$this->user, 'is_more'=>1, 'is_read'=>0];
			$message_total = MessageService::UserMessageTotal($params);

			// 组装返回数据结构
			$result = SystemBaseService::DataReturn([
				// 'navigation'            => AppHomeNavService::AppHomeNav(),          // 导航菜单
				'banner_list'           => BannerService::Banner(),                  // 轮播图列表
				'data_list'             => $data_list,                               // 楼层数据
				'article_list'          => ArticleService::RecommendedArticleList(), // 推荐文章
				// 'right_icon_list'       => AppService::HomeRightIconList(['message_total'=>$message_total]), // 右侧图标列表
				'cart_total'            => $cart_total,                              // 购物车统计
				'message_total'         => $message_total,                           // 未读消息数
				'plugins_sort_list'     => PluginsService::PluginsSortList(),        // 插件排序列表
			]);

			// 准备缓存数据，但把购物车数量和消息数重置为0
			// 因为这些数据是用户个性化的，不适合放入公共缓存
			$cache_result = $result;
			$cache_result['data']['cart_total'] = ['total_price'=>0, 'buy_number'=>0];
			$cache_result['data']['message_total'] = 0;
			// 将处理后的数据写入缓存，有效期1小时（按货币区分缓存）
			MyCache($key, $cache_result, 3600);
		} else {
			// 如果使用了缓存数据，添加标记表示这是缓存数据
			$result['data']['is_result_data_cache'] = 1;
		}
		// 通过API服务格式化并返回数据
		return ApiService::ApiDataReturn($result);
	}
}
?>