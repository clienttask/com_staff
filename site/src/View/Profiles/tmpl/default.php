<?php
defined('_JEXEC') or die;

$items = $this->items ?? [];
?>

<div class="com-staff-profiles">
  <?php foreach ($items as $item): ?>
    <div class="staff-card">
      <?php if (!empty($item->photo)): ?>
        <img src="<?php echo htmlspecialchars($item->photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?>" />
      <?php endif; ?>
      <h3>
        <a href="<?php echo 'index.php?option=com_staff&view=profile&id=' . (int) $item->id; ?>">
          <?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?>
        </a>
      </h3>
      <p><?php echo htmlspecialchars($item->position, ENT_QUOTES, 'UTF-8'); ?></p>
      <p><?php echo htmlspecialchars($item->department, ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
  <?php endforeach; ?>
</div>
