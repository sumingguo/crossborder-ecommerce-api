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
use app\service\AppService;
use app\service\SystemBaseService;
use app\service\GoodsService;
use app\service\GoodsCategoryService;
use app\service\BuyService;
use app\service\GoodsCommentsService;
use app\service\ResourcesService;
use app\service\GoodsFavorService;
use app\service\GoodsBrowseService;
use app\service\GoodsCartService;

/**
 * 商品
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
class Goods extends Common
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
     * 获取商品详情
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2018-07-12
     * @desc    description
     */
    public function Detail()
    {
        // 参数
        $goods_id = empty($this->data_request['id']) ? (empty($this->data_request['goods_id']) ? 0 : intval($this->data_request['goods_id'])) : intval($this->data_request['id']);
        if(empty($goods_id))
        {
            $ret = DataReturn(MyLang('params_error_tips'), -1);
        } else {
            // 是否独立手机端详情
            $is_use_mobile_detail = intval(MyC('common_app_is_use_mobile_detail', 0, true));
            // 获取商品
            $params = [
                'where'           => [
                    ['id', '=', $goods_id],
                    ['is_delete_time', '=', 0],
                ],
                'is_content_app'  => $is_use_mobile_detail,
                'is_spec'         => 1,
                'is_params'       => 1,
                'is_favor'        => 1,
            ];
			if (!empty($this->data_request['currency'])){
				// 如果有货币参数，添加到查询参数中
				$params['currency_code'] = $this->data_request['currency'];
			}
            $ret = GoodsService::GoodsList($params);
            if(empty($ret['data'][0]) || $ret['data'][0]['is_delete_time'] != 0)
            {
                $ret = DataReturn(MyLang('goods_no_exist_or_delete_error_tips'), -1);
            } else {
                // 商品信息
                $goods = $ret['data'][0];

                // 商品详情处理
                if($is_use_mobile_detail == 1)
                {
                    unset($goods['content_web']);
                } else {
                    // 标签处理，兼容小程序rich-text
                    $goods['content_web'] = ResourcesService::ApMiniRichTextContentHandle($goods['content_web']);

					if(!empty($goods['rich_content']))
					{
						// 标签处理，兼容小程序rich-text
						$goods['rich_content'] = ResourcesService::ApMiniRichTextContentHandle($goods['rich_content']);
					}
				}

                // 商品评价总数
                $goods['comments_count'] = GoodsCommentsService::GoodsCommentsTotal(['goods_id'=>$goods_id, 'is_show'=>1]);
                // 评分
                $goods['comments_score'] = GoodsCommentsService::GoodsCommentsScore($goods_id);
                // 最新3条评价
                $goods['comments_data'] = GoodsCommentsService::GoodsFirstSeveralComments($goods_id);

                // 商品访问统计
                GoodsService::GoodsAccessCountInc(['goods_id'=>$goods_id]);

                // 用户商品浏览
                GoodsBrowseService::GoodsBrowseSave(['goods_id'=>$goods_id, 'user'=>$this->user]);

                // 商品所属分类名称
                $category = GoodsCategoryService::GoodsCategoryNames($goods_id);
                $goods['category_names'] = $category['data'];

                // 中间tabs导航
                $middle_tabs_nav = GoodsService::GoodsDetailMiddleTabsNavList($goods);

                // 导航更多列表
                $nav_more_list = AppService::GoodsNavMoreList(['page'=>'goods']);

                // 商品购买按钮列表
                $buy_button = GoodsService::GoodsBuyButtonList($goods);

                // 猜你喜欢
                $guess_you_like = GoodsService::GoodsDetailGuessYouLikeData($goods['id']);

                // 数据返回
                $result = [
                    'goods'             => $goods,
                    // 'cart_total'        => GoodsCartService::UserGoodsCartTotal(['user'=>$this->user]),
                    // 'buy_button'        => $buy_button,
                    // 'middle_tabs_nav'   => $middle_tabs_nav,
                    // 'nav_more_list'     => $nav_more_list,
                    // 'guess_you_like'    => $guess_you_like,
                ];
                $ret = SystemBaseService::DataReturn($result);
            }
        }
        return ApiService::ApiDataReturn($ret);
    }

	/**
	 * 获取多个商品的价格信息
	 * @author   Devil
	 * @blog    http://gong.gg/
	 * @version 1.0.0
	 * @date    2018-07-12
	 * @desc    支持多个商品ID，返回价格相关信息
	 */
	public function GetPrices()
	{
		// 获取商品ID参数，支持多个ID，格式如：113,114,115
		$goods_ids_str = empty($this->data_request['goods_ids']) ? '' : $this->data_request['goods_ids'];

		// 检查参数
		if(empty($goods_ids_str))
		{
			$ret = DataReturn(MyLang('params_error_tips'), -1);
			return ApiService::ApiDataReturn($ret);
		}

		// 将商品ID字符串转换为数组
		$goods_ids = explode(',', $goods_ids_str);
		$goods_ids = array_map('intval', $goods_ids);

		// 过滤掉无效的ID
		$goods_ids = array_filter($goods_ids);

		if(empty($goods_ids))
		{
			$ret = DataReturn(MyLang('params_error_tips'), -1);
			return ApiService::ApiDataReturn($ret);
		}

		// 构建查询参数
		$params = [
			'where' => [
				['id', 'in', $goods_ids],
				['is_delete_time', '=', 0],
				['is_shelves', '=', 1], // 确保商品已上架
			],
			'field' => 'id,title,price,original_price', // 只查询需要的字段
			'is_spec' => 0, // 不需要规格信息
			'is_params' => 0, // 不需要参数信息
			'is_content' => 0, // 不需要内容信息
			'is_photo' => 0, // 不需要相册信息
			'is_video' => 0, // 不需要视频信息
		];

		// 如果有货币参数，添加到查询参数中
		if(!empty($this->data_request['currency'])){
			$params['currency_code'] = $this->data_request['currency'];
		}

		// 获取商品列表
		$ret = GoodsService::GoodsList($params);
		
		// 调试：查看GoodsList返回的原始数据
		// return ApiService::ApiDataReturn(DataReturn('debug', 0, $ret));

		// 如果查询成功，提取需要的数据
		if($ret['code'] == 0 && !empty($ret['data']))
		{
			$result = [];
			// 获取请求的目标货币代码
			$target_currency = !empty($this->data_request['currency']) ? $this->data_request['currency'] : '';
			
			// 获取数据库中设置的基础货币
			$base_currency = \app\service\CurrencyService::BaseCurrency();
			$base_currency_code = !empty($base_currency) ? $base_currency['code'] : 'CNY';
			$base_currency_symbol = !empty($base_currency) ? $base_currency['symbol'] : '¥';
			
			foreach($ret['data'] as $goods)
			{
				// 获取原始价格（数据库中存储的价格，以基础货币为单位）
				$raw_price = isset($goods['price_original']) ? $goods['price_original'] : $goods['price'];
				$raw_original_price = isset($goods['original_price_original']) ? $goods['original_price_original'] : $goods['original_price'];

				// 获取目标货币信息
				$target_symbol = isset($goods['currency']['symbol']) ? $goods['currency']['symbol'] : $base_currency_symbol;
				$target_rate = isset($goods['currency']['rate']) ? floatval($goods['currency']['rate']) : 1;

				// 计算转换后的价格
				$converted_price = floatval($raw_price);
				$converted_original_price = floatval($raw_original_price);
				
				// 如果有目标货币且不是基础货币，进行转换
				if(!empty($target_currency) && $target_currency != $base_currency_code && $target_rate > 0)
				{
					$converted_price = round($converted_price * $target_rate, 2);
					$converted_original_price = round($converted_original_price * $target_rate, 2);
				}

				// 构建简化的商品数据结构
				$result[] = [
					'id' => $goods['id'],
					'price' => $converted_price,                    // 转换后的售价
					'original_price' => $converted_original_price,  // 转换后的原价
					'price_raw' => floatval($raw_price),            // 原始售价（基础货币）
					'original_price_raw' => floatval($raw_original_price), // 原始原价（基础货币）
					'currency_symbol' => $target_symbol,            // 目标货币符号
					'currency_symbol_raw' => $base_currency_symbol, // 基础货币符号
					'base_currency' => $base_currency_code,         // 基础货币代码
					'exchange_rate' => $target_rate,
				];
			}

			// 返回数据
			$ret = SystemBaseService::DataReturn($result);
		}
		else if($ret['code'] == 0 && empty($ret['data']))
		{
			// 没有找到商品
			$ret = DataReturn(MyLang('goods_no_exist_or_delete_error_tips'), -1);
		}
		return ApiService::ApiDataReturn($ret);
	}

    /**
     * 用户商品收藏
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2018-07-17
     * @desc    description
     */
    public function Favor()
    {
        // 登录校验
        $this->IsLogin();

        // 开始操作
        $params = $this->data_request;
        $params['user'] = $this->user;
        return ApiService::ApiDataReturn(GoodsFavorService::GoodsFavorCancel($params));
    }

    /**
     * 商品规格类型
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2018-12-14
     * @desc    description
     */
    public function SpecType()
    {
        // 开始处理
        $params = $this->data_request;
        $ret = GoodsService::GoodsSpecType($params);
        return ApiService::ApiDataReturn($ret);
    }

    /**
     * 商品规格信息
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2018-12-14
     * @desc    description
     */
    public function SpecDetail()
    {
        // 开始处理
        $params = $this->data_request;
        $ret = GoodsService::GoodsSpecDetail($params);
        return ApiService::ApiDataReturn($ret);
    }

    /**
     * 商品数量选择
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2018-12-14
     * @desc    description
     */
    public function Stock()
    {
        // 开始处理
        $params = $this->data_request;
        $ret = GoodsService::GoodsStock($params);
        return ApiService::ApiDataReturn($ret);
    }

    /**
     * 商品分类
     * @author   Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2018-12-14
     * @desc    description
     */
    public function Category()
    {
        $result = [
            'category'  => GoodsCategoryService::GoodsCategoryAll($this->data_request),
        ];
        return ApiService::ApiDataReturn(SystemBaseService::DataReturn($result));
    }

    /**
     * 商品评分
     * @author  Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2019-07-11
     * @desc    description
     */
    public function GoodsScore()
    {
        if(empty($this->data_request['goods_id']))
        {
            $ret = DataReturn(MyLang('params_error_tips'), -1);
        } else {
            // 获取商品评分
            $data = GoodsCommentsService::GoodsCommentsScore($this->data_request['goods_id']);
            $ret = DataReturn('success', 0, $data);
        }
        return ApiService::ApiDataReturn($ret);
    }

    /**
     * 商品评论
     * @author   Devil
     * @blog     http://gong.gg/
     * @version  1.0.0
     * @datetime 2019-05-13T21:47:41+0800
     */
    public function Comments()
    {
        // 条件
        $where = [
            'goods_id'      => $this->data_request['goods_id'],
            'is_show'       => 1,
        ];

        // 获取总数
        $total = GoodsCommentsService::GoodsCommentsTotal($where);
        $page_total = ceil($total/$this->page_size);
        $start = intval(($this->page-1)*$this->page_size);

        // 获取列表
        $data_params = [
            'm'         => $start,
            'n'         => $this->page_size,
            'where'     => $where,
            'is_public' => 1,
        ];
        $ret = GoodsCommentsService::GoodsCommentsList($data_params);
        
        // 返回数据
        $result = [
            'number'            => $this->page_size,
            'total'             => $total,
            'page_total'        => $page_total,
            'data'              => $ret['data'],
        ];
        return ApiService::ApiDataReturn(SystemBaseService::DataReturn($result));
    }


	/**
	 * 根据分类获取商品
	 * @author   Devil
	 * @blog     http://gong.gg/
	 * @version  1.0.0
	 * @datetime 2019-05-13T21:47:41+0800
	 */
	public function CategoryToGoods()
	{
		// 获取分类ID参数
		$category_id = $this->data_request['category_id'] ?? 0;
		if(empty($category_id))
		{
			return ApiService::ApiDataReturn(DataReturn(MyLang('params_error_tips'), -1));
		}

		// 正确的参数结构 - 使用联表查询
		$params = [
			'where' => [
				['g.is_delete_time', '=', 0],
				['gci.category_id', '=', $category_id],
			],
			'join'  => [
				['goods_category_join gci', 'g.id = gci.goods_id']
			],
			'field' => 'g.*',
			'm'     => 0,  // 分页参数
			'n'     => 10
		];

		// 通过分类获取商品列表
		$ret = GoodsService::CategoryGoodsList($params);
		return ApiService::ApiDataReturn($ret);
	}

	/**
	 * 获取最新商品列表
	 * @author   Devil
	 * @blog     http://gong.gg/
	 * @version  1.0.0
	 * @datetime 2023-06-24T21:47:41+0800
	 */
	public function Latest()
	{
		// 分页参数
		$page = max(1, isset($this->data_request['page']) ? intval($this->data_request['page']) : 1);
		$page_size = isset($this->data_request['page_size']) ? intval($this->data_request['page_size']) : $this->page_size;

		// 查询参数
		$params = [
			'where' => [
				['is_shelves', '=', 1],        // 上架商品
				['is_delete_time', '=', 0],    // 未删除
			],
			'order_by' => 'add_time desc',     // 按添加时间降序排列
			'field'    => 'id,title,images,price,original_price,inventory,sales_count,access_count,add_time',
			'm'        => ($page-1)*$page_size,
			'n'        => $page_size,
			'is_spec'  => 1,                   // 包含规格信息
			'is_cart'  => 1,                   // 包含购物车信息
		];

		if (!empty($this->data_request['currency'])){
			// 如果有货币参数，添加到查询参数中
			$params['currency_code'] = $this->data_request['currency'];
		}

		// 获取商品列表
		$ret = GoodsService::GoodsList($params);

		// 获取总数
		$total = GoodsService::GoodsTotal($params['where']);
		$page_total = ceil($total/$page_size);

		// 返回数据
		$result = [
			'page'       => $page,
			'page_size'  => $page_size,
			'page_total' => $page_total,
			'total'      => $total,
			'data'       => $ret['data'],
		];

		return ApiService::ApiDataReturn(SystemBaseService::DataReturn($result));
	}
}
?>