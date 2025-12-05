<?php

namespace Joomla\Component\Staff\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

class ProfilesController extends AdminController
{
    public function getModel($name = 'Profile', $prefix = 'Joomla\\Component\\Staff\\Administrator\\Model\\', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
