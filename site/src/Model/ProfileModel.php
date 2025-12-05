<?php

namespace Joomla\Component\Staff\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ItemModel;

class ProfileModel extends ItemModel
{
    protected function populateState()
    {
        $app = \Joomla\CMS\Factory::getApplication();
        $id = $app->input->getInt('id');
        $this->setState('profile.id', $id);
    }

    public function getItem($id = null)
    {
        $id = $id ?: (int) $this->getState('profile.id');
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__staff_profiles'))
            ->where($db->quoteName('id') . ' = ' . (int) $id)
            ->where($db->quoteName('published') . ' = 1');

        $db->setQuery($query);
        return $db->loadObject();
    }
}
