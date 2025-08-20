<?php
namespace Magento\CloudComponents\Console\Command\CacheEvict;

/**
 * Interceptor class for @see \Magento\CloudComponents\Console\Command\CacheEvict
 */
class Interceptor extends \Magento\CloudComponents\Console\Command\CacheEvict implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\CloudComponents\Model\Cache\Evictor $evictor)
    {
        $this->___init();
        parent::__construct($evictor);
    }

    /**
     * {@inheritdoc}
     */
    public function run(\Symfony\Component\Console\Input\InputInterface $input, \Symfony\Component\Console\Output\OutputInterface $output) : int
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'run');
        return $pluginInfo ? $this->___callPlugins('run', func_get_args(), $pluginInfo) : parent::run($input, $output);
    }
}
