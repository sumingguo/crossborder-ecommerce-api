<?php
namespace app\api\controller;

use app\service\ApiService;
use app\service\CurrencyService;

/**
 * 货币接口
 */
class Currency extends Common
{
	/**
	 * 构造方法
	 */
	public function __construct()
	{
		// 调用父类前置方法
		parent::__construct();
	}

	/**
	 * 获取货币列表
	 */
	public function Index()
	{
		// 获取列表
		$data = CurrencyService::CurrencyList();

		// 获取当前货币
		$current = CurrencyService::CurrentCurrency();

		// 返回数据
		$result = [
			'currency_list' => $data,
			'current' => $current,
		];

		return ApiService::ApiDataReturn(DataReturn('success', 0, $result));
	}

	/**
	 * 设置当前货币
	 */
	public function SetCurrency()
	{
		// 参数
		if(empty($this->data_request['code']))
		{
			return ApiService::ApiDataReturn(DataReturn(MyLang('currency.form_table.currency_code_length'), -1));
		}

		// 设置当前货币
		$currency = CurrencyService::CurrentCurrency($this->data_request['code']);

		// 返回数据
		return ApiService::ApiDataReturn(DataReturn(MyLang('setup_success'), 0, $currency));
	}
}
