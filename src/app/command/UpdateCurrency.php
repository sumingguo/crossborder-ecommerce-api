<?php
namespace app\command; // 命名空间定义

use think\console\Command; // 引入命令行基础类
use think\console\Input; // 引入命令行输入类
use think\console\Output; // 引入命令行输出类
use app\service\CurrencyService; // 引入货币服务类

class UpdateCurrency extends Command
{
	// 配置命令行指令
	// 该方法用于定义命令的名称和描述
	// 在控制台中使用 `php think update:currency` 来执行此命令
	// 该命令将更新货币汇率
	// 通过调用 CurrencyService 的 UpdateExchangeRates 方法来实现
	// 输出结果到控制台，显示更新是否成功
	// 如果更新成功，输出成功消息
	// 如果更新失败，输出失败消息
	protected function configure()
	{
		$this->setName('update:currency')
			->setDescription('更新货币汇率');
	}

	// 执行命令行指令
	protected function execute(Input $input, Output $output)
	{
		$output->writeln("开始更新货币汇率...");

		// 调用服务更新汇率
		$result = CurrencyService::UpdateExchangeRates(['currency_code' => 'CNY']);

		if($result['code'] == 0)
		{
			$output->writeln("汇率更新成功：" . $result['msg']);
		} else {
			$output->writeln("汇率更新失败：" . $result['msg']);
		}
	}
}
