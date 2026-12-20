<?php
namespace app\admin\form;

use think\facade\Db;

/**
 * 货币动态表格
 */
class Currency
{
	// 基础条件
	public $condition_base = [];

	/**
	 * 入口
	 * @param array $params
	 * @return array
	 */
	public function Run($params = [])
	{
		$lang = MyLang('currency.form_table');
		return [
			// 基础配置
			'base' => [
				'key_field'     => 'id',
				'is_search'     => 1,
				'is_delete'     => 1,
				'is_middle'     => 0,
			],
			// 表单配置
			'form' => [
				[
					'view_type'     => 'checkbox',
					'is_checked'    => 0,
					'align'         => 'center',
					'width'         => 80,
				],
				[
					'label'         => 'ID',
					'view_type'     => 'field',
					'view_key'      => 'id',
					'is_sort'       => 1,
					'search_config' => [
						'form_type'         => 'input',
						'where_type'        => '=',
					],
				],
				[
					'label'         => $lang['name'],
					'view_type'     => 'field',
					'view_key'      => 'name',
					'is_sort'       => 1,
					'search_config' => [
                        'form_type'           => 'select',
                        'form_name'           => 'id',
                        'where_type_custom'   => 'in',
                        'where_value_custom'  => 'WhereValueCurrencyType',
                        'data'                => $this->CurrencyTypeList(),
                        'is_multiple'         => 1,
                    ],
				],
				[
					'label'         => $lang['code'],
					'view_type'     => 'field',
					'view_key'      => 'code',
					'is_sort'       => 1,
					'search_config' => [
						'form_type'         => 'input',
						'where_type'        => '=',
					],
				],
				[
					'label'         => $lang['symbol'],
					'view_type'     => 'field',
					'view_key'      => 'symbol',
					'is_sort'       => 1,
					'search_config' => [
						'form_type'         => 'input',
						'where_type'        => '=',
					],
				],
				[
					'label'         => $lang['symbol_location'],
					'view_type'     => 'field',
					'view_key'      => 'symbol_location',
					'view_data'     => [
						0 => $lang['symbol_location_before'],
						1 => $lang['symbol_location_after'] ,
					],
					'is_sort'       => 1,
					'search_config' => [
                        'form_type'         => 'select',
                        'form_name'         => 'symbol_location',
                        'where_type'        => 'in',
                        'data'              =>  [
							0 => $lang['symbol_location_before'],
							1 => $lang['symbol_location_after'] ,
						],
                        'data_key'          => 'id',
                        'data_name'         => 'symbol_location',
                        'is_multiple'       => 1,
                    ],
				],
				[
					'label'         => $lang['rate'],
					'view_type'     => 'field',
					'view_key'      => 'rate',
					'is_sort'       => 1,
					'search_config' => [
						'form_type'         => 'input',
						'where_type'        => '=',
					],
				],
				[
					'label'         => $lang['base_currency'],
					'view_type'     => 'field',
					'view_key'      => 'base_currency',
					'view_data'     => [
						0 => $lang['no'],
						1 => $lang['yes'],
					],
					'is_sort'       => 1,
					'search_config' => [
                        'form_type'         => 'select',
                        'form_name'         => 'base_currency',
                        'where_type'        => 'in',
                        'data'              =>  [
							0 => $lang['no'],
							1 => $lang['yes'],
						],
                        'data_key'          => 'id',
                        'data_name'         => 'base_currency',
                        'is_multiple'       => 1,
                    ],
				],
				 [
                    'label'         => $lang['is_enable'],
                    'view_type'     => 'status',
                    'view_key'      => 'is_enable',
                    'post_url'      => MyUrl('admin/currency/statusupdate'),
                    'is_form_su'    => 1,
                    'align'         => 'center',
                    'is_sort'       => 1,
                    'width'         => 130,
                    'search_config' => [
                        'form_type'         => 'select',
                        'where_type'        => 'in',
                        'data'              =>  [
							0 => $lang['no'],
							1 => $lang['yes'],
						],
                        'data_key'          => 'id',
                        'data_name'         => 'is_enable',
                        'is_multiple'       => 1,
                    ],
                ],
				[
                    'label'         => $lang['upd_time'],
                    'view_type'     => 'field',
                    'view_key'      => 'upd_time',
                    'is_sort'       => 1,
                    'search_config' => [
                        'form_type'         => 'datetime',
                    ],
                ],
				[
					'label'         => $lang['operate'],
					'view_type'     => 'operate',
					'view_key'      => 'currency/module/operate',
					'align'         => 'center',
					'fixed'         => 'right',
				],
			],
			// 数据配置
			'data'  => [
				'table_name'    => 'Currency',
				'is_page'       => 1,
				'is_handle_time_field' => 1,
				'handle_time_field' => ['upd_time'],  // 所有需要处理的时间字段
			],
		];
	}

	/**
     * 货币类型列表
     * @author  Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2022-04-14
     * @desc    description
     */
    public function CurrencyTypeList()
    {
        return Db::name('Currency')->group('name')->column('name', 'name');
    }

	/**
     * 货币类型条件处理
     * @author  Devil
     * @blog    http://gong.gg/
     * @version 1.0.0
     * @date    2020-06-08
     * @desc    description
     * @param   [string]          $value    [条件值]
     * @param   [array]           $params   [输入参数]
     */
    public function WhereValueCurrencyType($value, $params = [])
    {
        if(!empty($value))
        {
            // 获取用户 id
            $ids = Db::name('Currency')->where('name', 'in', $value)->column('id');

            // 避免空条件造成无效的错觉
            return empty($ids) ? [0] : $ids;
        }
        return $value;
    }
}