<?php

namespace Joomla\Component\Staff\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;

class ProfilesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__staff_profiles'))
            ->where($db->quoteName('published') . ' = 1');

        return $query;
    }
}
