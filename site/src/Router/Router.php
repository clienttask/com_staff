<?php

namespace Joomla\Component\Staff\Site\Router;

defined('_JEXEC') or die;

use Joomla\CMS\Component\Router\RouterInterface;
use Joomla\CMS\Component\Router\Rules\Menu;
use Joomla\CMS\Component\Router\Rules\Standard;

class Router implements RouterInterface
{
    protected $rules = [];

    public function __construct($app, $menu)
    {
        $this->rules[] = new Menu($this, $app, $menu);
        $this->rules[] = new Standard($this, $app, $menu);
    }

    public function parse(&$segments)
    {
        return [];
    }

    public function build(&$query)
    {
        $segments = [];
        return $segments;
    }
}
