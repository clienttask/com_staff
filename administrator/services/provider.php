<?php

use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\DI\Container;
use Joomla\CMS\HTML\HTMLRegistry;
use Joomla\DI\ServiceProviderInterface;

defined('_JEXEC') or die;

return new class implements ServiceProviderInterface {
    public function register(Container $container)
    {
        $container->set(
            ComponentInterface::class,
            function (Container $container) {
                $component = new MVCComponent($container->get('JComponentFactory'));
                $component->setNamespace('Joomla\\Component\\Staff');
                return $component;
            }
        );

        $container->set(
            'Joomla\\Component\\Staff\\Administrator\\Service\\HTMLHelperService',
            function (Container $container) {
                $registry = $container->get(HTMLRegistry::class);
                return $registry;
            }
        );
    }
};
