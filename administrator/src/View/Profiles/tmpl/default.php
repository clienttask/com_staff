<?php
defined('_JEXEC') or die;

$items = $this->items ?? [];
?>

<table class="table table-striped">
  <thead>
    <tr>
      <th><?php echo JText::_('COM_STAFF_FIELD_NAME_LABEL'); ?></th>
      <th><?php echo JText::_('COM_STAFF_FIELD_POSITION_LABEL'); ?></th>
      <th><?php echo JText::_('COM_STAFF_FIELD_DEPARTMENT_LABEL'); ?></th>
      <th><?php echo JText::_('JPUBLISHED'); ?></th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): ?>
      <tr>
        <td><?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($item->position, ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($item->department, ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo $item->published ? JText::_('JYES') : JText::_('JNO'); ?></td>
        <td>
          <a href="index.php?option=com_staff&task=profile.edit&id=<?php echo (int) $item->id; ?>" class="btn btn-small">
            <?php echo JText::_('JEDIT'); ?>
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
