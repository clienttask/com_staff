<?php

namespace Joomla\Component\Staff\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class ProfileTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__staff_profiles', 'id', $db);
    }

    public function check()
    {
        $this->name = trim($this->name);
        if (!$this->alias) {
            $this->alias = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($this->name);
        }
        return true;
    }
}
