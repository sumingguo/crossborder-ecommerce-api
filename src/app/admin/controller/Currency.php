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
use app\service\CurrencyService;
/**
 * 货币管理
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
class Currency extends Base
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
	 * 获取数据列表
	 */
	public function DataList()
	{
		// 是否ajax请求
		if(!IS_AJAX)
		{
			return $this->error(MyLang('request_ajax_error'));
		}

		// 初始化
		$response = MyConst('common_response_status');
		$where = $this->WhereBuilder('Currency');
		$params = $this->data_request;

		// 获取数据列表
		$data_params = [
			'where' => $where,
			'm'     => $params['page'],
			'n'     => $params['page_size'],
		];
		$data = CurrencyService::CurrencyList($data_params);
		$response['data'] = $data;

		return ApiService::ApiDataReturn($response);
	}

	/**
	 * 保存页面
	 */
	public function SaveInfo()
	{
		// 参数
		$params = $this->data_request;

		// 数据
		$data = $this->data_detail;
		if(!empty($params['id']) && empty($data))
		{
			return ViewError(MyLang('no_data'), MyUrl('admin/currency/index'));
		}

		// 模板数据
		$assign = [
			// 静态数据
			'common_gender_list' => MyConst('common_gender_list'),
		];

		// 用户编辑页面钩子
		$hook_name = 'plugins_view_admin_currency_save';
		$assign[$hook_name.'_data'] = MyEventTrigger($hook_name,
			[
				'hook_name'    	=> $hook_name,
				'is_backend'   	=> true,
				'currency_id'      	=> isset($params['id']) ? $params['id'] : 0,
				'data'			=> &$data,
				'params'       	=> &$params,
			]);

		// 数据/参数
		unset($params['id']);
		$assign['data'] = $data;
		$assign['params'] = $params;

		// 数据赋值
		MyViewAssign($assign);
		return MyView();
	}

	/**
	 * 货币添加/编辑
	 * @author   Devil
	 * @blog     http://gong.gg/
	 * @version  0.0.1
	 * @datetime 2016-12-14T21:37:02+0800
	 */
	public function Save()
	{
		$params = $this->data_request;
		$params['admin'] = $this->admin;
		return ApiService::ApiDataReturn(CurrencyService::CurrencySave($params));
	}

	/**
	 * 删除
	 */
	public function Delete()
	{
		// 是否ajax请求
		if(!IS_AJAX)
		{
			return $this->error(MyLang('request_ajax_error'));
		}

		// 开始处理
		$params = $this->data_request;
		$params['ids'] = isset($params['ids']) ? $params['ids'] : $params['id'];
		return ApiService::ApiDataReturn(CurrencyService::CurrencyDelete($params));
	}

	/**
	 * 状态更新
	 */
	public function StatusUpdate()
	{
		// 是否ajax请求
		if(!IS_AJAX)
		{
			return $this->error(MyLang('request_ajax_error'));
		}

		// 开始处理
		$params = $this->data_request;
		return ApiService::ApiDataReturn(CurrencyService::CurrencyStatusUpdate($params));
	}

	/**
	 * 更新汇率
	 */
	public function UpdateRates()
	{
		// 是否ajax请求
		if(!IS_AJAX)
		{
			return $this->error(MyLang('request_ajax_error'));
		}

		// 开始处理
		return ApiService::ApiDataReturn(CurrencyService::UpdateExchangeRates(['currency_code' => 'CNY']));
	}
}
?>
