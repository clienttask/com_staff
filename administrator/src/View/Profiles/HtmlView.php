<?php
namespace Joomla\Component\Staff\Administrator\View\Profiles;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $items;

    public function display($tpl = null)
    {
        // Get data from the model
        $this->items = $this->get('Items');

        // Add toolbar
        ToolbarHelper::title('COM_STAFF_PROFILES_LIST', 'user');
        ToolbarHelper::addNew('profile.add');
        ToolbarHelper::editList('profile.edit');
        ToolbarHelper::publish('profiles.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('profiles.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'profiles.delete');

        parent::display($tpl);
    }
}
