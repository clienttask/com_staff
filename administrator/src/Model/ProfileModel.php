<?php

namespace Joomla\Component\Staff\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;

class ProfileModel extends AdminModel
{
    protected $text_prefix = 'COM_STAFF';

    public function getTable($type = 'Profile', $prefix = 'Joomla\\Component\\Staff\\Administrator\\Table\\', $config = [])
    {
        return parent::getTable($type, $prefix, $config);
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm('com_staff.profile', 'profile', ['control' => 'jform', 'load_data' => $loadData]);
        return $form ?: false;
    }

    protected function loadFormData()
    {
        $data = parent::loadFormData();
        return $data;
    }
}
