<?php
namespace app\service;

use think\facade\Db;

/**
 * 货币服务层
 * @author ShopXO
 * @version 6.0.0
 */
class CurrencyService
{
	// 货币缓存key
	private static $currency_key = 'currency_list_data';
	// 当前货币key
	private static $currency_session_key = 'currency_session_key';

	/**
	 * 获取货币列表
	 * @author ShopXO
	 * @param  [array] $params [输入参数]
	 */
	public static function CurrencyList($params = [])
	{
		$where = empty($params['where']) ? [] : $params['where'];
		$field = empty($params['field']) ? '*' : $params['field'];
		$order_by = empty($params['order_by']) ? 'sort asc, id asc' : $params['order_by'];
		$m = isset($params['m']) ? intval($params['m']) : 0;
		$n = isset($params['n']) ? intval($params['n']) : 10;

		// 获取数据
		$data = Db::name('Currency')->field($field)->where($where)->order($order_by)->limit($m, $n)->select()->toArray();
		return DataReturn(MyLang('handle_success'), 0, self::CurrencyListHandle($data), $params);
	}

	/**
	 * 数据处理
	 * @author ShopXO
	 * @param  [array] $data [数据列表]
	 */
	public static function CurrencyListHandle($data)
	{
		if(!empty($data)) {
			foreach($data as &$v) {
				// 更新时间
				if(isset($v['upd_time'])) {
					if(!empty($v['upd_time']) && is_numeric($v['upd_time'])) {
						$v['upd_time'] = date('Y-m-d H:i:s', $v['upd_time']);
					}
				}
				// 添加时间
				if(isset($v['add_time'])) {
					if(!empty($v['add_time']) && is_numeric($v['add_time'])) {
						$v['add_time'] = date('Y-m-d H:i:s', $v['add_time']);
					}
				}
			}
		}
		return $data;
	}

	/**
	 * 获取所有货币列表
	 * @author ShopXO
	 * @return [array] [货币列表]
	 */
	public static function CurrencyAll()
	{
		// 尝试从缓存读取
		$data = MyCache(self::$currency_key);
		if($data === null)
		{
			// 从数据库读取货币列表
			$data = Db::name('Currency')->where(['is_enable'=>1])->order('sort asc, id asc')->select()->toArray();
			// 保存到缓存
			MyCache(self::$currency_key, $data, 3600);
		}
		return $data;
	}

	/**
	 * 获取基础货币
	 * @author ShopXO
	 * @return [array] [基础货币信息]
	 */
	public static function BaseCurrency()
	{
		$currency_list = self::CurrencyAll();
		foreach($currency_list as $currency)
		{
			if($currency['base_currency'] == 1)
			{
				return $currency;
			}
		}
		return null;
	}

	/**
	 * 根据货币代码获取货币信息
	 * @author ShopXO
	 * @param  [string] $code [货币代码]
	 * @return [array]       [货币信息]
	 */
	public static function CurrencyInfo($code = '')
	{
		// 如果未提供货币代码，返回基础货币
		if(empty($code))
		{
			return self::BaseCurrency();
		}

		// 从列表中查找指定代码的货币
		$currency_list = self::CurrencyAll();
		foreach($currency_list as $currency)
		{
			if($currency['code'] == $code)
			{
				return $currency;
			}
		}

		// 未找到则返回基础货币
		return self::BaseCurrency();
	}

	/**
	 * 获取单个货币信息
	 * @author ShopXO
	 * @param  [array] $params [参数]
	 * @return [array]        [货币信息]
	 */
	public static function CurrencyInfoOne($params = [])
	{
		// 参数
		if(empty($params['id']) && empty($params['code']))
		{
			return null;
		}

		// 条件
		$where = [];
		if(!empty($params['id']))
		{
			$where[] = ['id', '=', intval($params['id'])];
		}
		if(!empty($params['code']))
		{
			$where[] = ['code', '=', $params['code']];
		}

		// 获取数据
		$data = Db::name('Currency')->where($where)->find();
		return $data;
	}

	/**
	 * 价格货币转换
	 * @author ShopXO
	 * @param  [float]  $price        [价格]
	 * @param  [string] $currency_code [目标货币代码]
	 * @return [float]                [转换后的价格]
	 */
	public static function CurrencyConvert($price, $currency_code = '')
	{
		// 如果未提供货币代码或价格无效，直接返回原价
		if(empty($currency_code) || !is_numeric($price))
		{
			return $price;
		}

		// 获取目标货币信息
		$currency = self::CurrencyInfo($currency_code);
		if(empty($currency))
		{
			return $price;
		}

		// 获取基础货币
		$base_currency = self::BaseCurrency();
		if(empty($base_currency))
		{
			return $price;
		}

		// 基础货币与目标货币相同，不需要转换
		if($base_currency['code'] == $currency['code'])
		{
			return $price;
		}

		// 进行转换计算并保留2位小数
		$converted_price = round($price * $currency['rate'], 2);
		return $converted_price;
	}

	/**
	 * 格式化货币显示
	 * @author ShopXO
	 * @param  [float]  $price        [价格]
	 * @param  [string] $currency_code [货币代码]
	 * @return [string]               [格式化后的价格字符串]
	 */
	public static function CurrencyFormat($price, $currency_code = '')
	{
		// 获取货币信息
		$currency = self::CurrencyInfo($currency_code);
		if(empty($currency))
		{
			return $price;
		}

		// 转换价格
		$price = self::CurrencyConvert($price, $currency_code);

		// 特殊处理印尼盾，通常显示整数
		if($currency['code'] == 'IDR')
		{
			$price = round($price);
			if($currency['symbol_location'] == 0)
			{
				// 符号在前
				return $currency['symbol'] . number_format($price, 0, ',', '.');
			} else {
				// 符号在后
				return number_format($price, 0, ',', '.') . $currency['symbol'];
			}
		}

		// 其他货币正常处理
		if($currency['symbol_location'] == 0)
		{
			// 符号在前
			return $currency['symbol'] . number_format($price, 2);
		} else {
			// 符号在后
			return number_format($price, 2) . $currency['symbol'];
		}
	}

	/**
	 * 获取或设置当前货币
	 * @author ShopXO
	 * @param  [string] $code [货币代码，为空时获取当前货币]
	 * @return [array]       [当前货币信息]
	 */
	public static function CurrentCurrency($code = null)
	{
		// 如果提供了货币代码，则设置当前货币
		if(!empty($code))
		{
			$currency = self::CurrencyInfo($code);
			if(!empty($currency))
			{
				// 保存到session
				MySession(self::$currency_session_key, $currency['code']);
				return $currency;
			}
		}

		// 尝试从session获取当前货币
		$current_code = MySession(self::$currency_session_key);
		if(!empty($current_code))
		{
			$currency = self::CurrencyInfo($current_code);
			if(!empty($currency))
			{
				return $currency;
			}
		}

		// 默认返回基础货币
		return self::BaseCurrency();
	}

	/**
	 * 更新汇率
	 * @author ShopXO
	 * @param  [array] $params [参数]
	 * @return [array]        [操作结果]
	 */
	public static function UpdateExchangeRates($params = [])
	{
		// 获取基础货币
		$base_currency = self::BaseCurrency();
		if(empty($base_currency)) {
			return DataReturn(MyLang('currency.form_table.base_currency_not_found'), -1);
		}

		// 使用ExchangeRate-API - 免费版
		$api_url = "https://open.er-api.com/v6/latest/{$base_currency['code']}";

		try {
			$response = file_get_contents($api_url);
			$data = json_decode($response, true);

			if(!empty($data) && isset($data['rates'])) {
				// 更新汇率
				foreach($data['rates'] as $code => $rate) {
					// 查找是否存在该货币
					$currency = Db::name('Currency')->where(['code' => $code])->find();
					if(!empty($currency)) {
						Db::name('Currency')->where(['code' => $code])->update([
							'rate' => $rate,
							'upd_time' => time()
						]);
					}
				}

				// 清除缓存
				MyCache(self::$currency_key, null);

				return DataReturn(MyLang('update_success'), 0);
			}

			return DataReturn(MyLang('get_fail'), -1);
		} catch(\Exception $e) {
			return DataReturn(MyLang('update_fail').$e->getMessage(), -1);
		}
	}

	/**
	 * 货币保存
	 * @author ShopXO
	 * @param  [array] $params [输入参数]
	 */
	public static function CurrencySave($params = [])
	{
		// 请求参数
		$p = [
			[
				'checked_type'      => 'empty',
				'key_name'          => 'code',
				'error_msg'         => MyLang('currency.form_table.currency_code_length'),
			],
			[
				'checked_type'      => 'length',
				'key_name'          => 'code',
				'checked_data'      => '3',
				'error_msg'         => MyLang('currency.form_table.currency_code_length'),
			],
			[
				'checked_type'      => 'empty',
				'key_name'          => 'name',
				'error_msg'         => MyLang('currency.form_table.currency_name'),
			],
			[
				'checked_type'      => 'empty',
				'key_name'          => 'symbol',
				'error_msg'         => MyLang('currency.form_table.input_currency_symbol'),
			],
			[
				'checked_type'      => 'empty',
				'key_name'          => 'rate',
				'error_msg'         => MyLang('currency.form_table.valid_exchange_rate'),
			],
		];
		$ret = ParamsChecked($params, $p);
		if($ret !== true)
		{
			return DataReturn($ret, -1);
		}

		// 数据
		$data = [
			'code'              => $params['code'],
			'name'              => $params['name'],
			'symbol'            => $params['symbol'],
			'rate'              => $params['rate'],
			'base_currency'     => isset($params['base_currency']) ? intval($params['base_currency']) : 0,
			'symbol_location'   => isset($params['symbol_location']) ? intval($params['symbol_location']) : 0,
			'sort'              => isset($params['sort']) ? intval($params['sort']) : 0,
			'is_enable'         => isset($params['is_enable']) ? intval($params['is_enable']) : 0,
		];

		// 如果设置为基础货币，则其他货币都不是基础货币
		if($data['base_currency'] == 1)
		{
			Db::name('Currency')->where('id', '>', 0)->update(['base_currency' => 0]);
		}

		// 添加/编辑
		if(empty($params['id']))
		{
			$data['add_time'] = time();
			if(Db::name('Currency')->insertGetId($data) > 0)
			{
				// 清除缓存
				MyCache(self::$currency_key, null);
				return DataReturn(MyLang('insert_success'), 0);
			}
			return DataReturn(MyLang('insert_fail'), -100);
		} else {
			$data['upd_time'] = time();
			if(Db::name('Currency')->where(['id'=>intval($params['id'])])->update($data))
			{
				// 清除缓存
				MyCache(self::$currency_key, null);
				return DataReturn(MyLang('edit_success'), 0);
			}
			return DataReturn(MyLang('edit_fail'), -100);
		}
	}

	/**
	 * 货币删除
	 * @author ShopXO
	 * @param  [array] $params [输入参数]
	 */
	public static function CurrencyDelete($params = [])
	{
		// 参数是否有误
		if(empty($params['ids']))
		{
			return DataReturn(MyLang('currency.form_table.invalid_id'), -1);
		}
		// 是否数组
		if(!is_array($params['ids']))
		{
			$params['ids'] = explode(',', $params['ids']);
		}

		// 循环处理删除
		foreach($params['ids'] as $id)
		{
			// 不能删除基础货币
			$info = Db::name('Currency')->where(['id'=>intval($id)])->find();
			if(!empty($info) && $info['base_currency'] == 1)
			{
				return DataReturn(MyLang('currency.form_table.cannot_delete_base_currency'), -1);
			}

			// 开始删除
			if(Db::name('Currency')->where(['id'=>intval($id)])->delete())
			{
				// 清除缓存
				MyCache(self::$currency_key, null);
			} else {
				return DataReturn(MyLang('delete_fail').'['.intval($id).']', -100);
			}
		}
		return DataReturn(MyLang('delete_success'), 0);
	}

	/**
	 * 状态更新
	 * @author ShopXO
	 * @param  [array] $params [输入参数]
	 */
	public static function CurrencyStatusUpdate($params = [])
	{
		// 请求参数
		$p = [
			[
				'checked_type'      => 'empty',
				'key_name'          => 'id',
				'error_msg'         => MyLang('currency.form_table.invalid_id'),
			],
			[
				'checked_type'      => 'in',
				'key_name'          => 'state',
				'checked_data'      => [0,1],
				'error_msg'         => MyLang('currency.form_table.invalid_status'),
			],
			[
				'checked_type'      => 'empty',
				'key_name'          => 'field',
				'error_msg'         => MyLang('currency.form_table.invalid_field'),
			],
		];
		$ret = ParamsChecked($params, $p);
		if($ret !== true)
		{
			return DataReturn($ret, -1);
		}

		// 不能禁用基础货币
		if($params['field'] == 'is_enable' && $params['state'] == 0)
		{
			$info = Db::name('Currency')->where(['id'=>intval($params['id'])])->find();
			if(!empty($info) && $info['base_currency'] == 1)
			{
				return DataReturn(MyLang('currency.form_table.cannot_disable_base_currency'), -1);
			}
		}

		// 数据更新
		if(Db::name('Currency')->where(['id'=>intval($params['id'])])->update([$params['field']=>intval($params['state']), 'upd_time'=>time()]))
		{
			// 清除缓存
			MyCache(self::$currency_key, null);
			return DataReturn(MyLang('operate_success'), 0);
		}
		return DataReturn(MyLang('operate_fail'), -100);
	}
}
?>
