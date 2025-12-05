<?php
defined('_JEXEC') or die;

$item = $this->item;
$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_staff');

if (!$item) {
    echo '<p>' . JText::_('JGLOBAL_RESOURCE_NOT_FOUND') . '</p>';
    return;
}

$showEmail = (int) $params->get('show_email', 0);
?>

<div class="com-staff-profile">
  <h2><?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?></h2>
  <?php if (!empty($item->photo)): ?>
    <img src="<?php echo htmlspecialchars($item->photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <p><strong>Position:</strong> <?php echo htmlspecialchars($item->position, ENT_QUOTES, 'UTF-8'); ?></p>
  <p><strong>Department:</strong> <?php echo htmlspecialchars($item->department, ENT_QUOTES, 'UTF-8'); ?></p>
  <?php if ($showEmail && !empty($item->email)): ?>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($item->email, ENT_QUOTES, 'UTF-8'); ?></p>
  <?php endif; ?>
  <div class="bio">
    <?php echo $item->bio; ?>
  </div>
</div>
