 
<html lang=fr>
<meta charset=UTF-8>

<body style=margin:0;padding:0;background-color:#f4f4f4>
<table width=100% cellpadding=0 cellspacing=0 style=background-color:#f4f4f4>
<tr>
<td colspan=2 align=center style=padding-bottom:20px><h2 style=margin:0;color:#6c5ce7>🔐 Authentification à deux facteurs
<br>clé de secours</h2>
<tr>
<td align=center>
<table class=container width=600 cellpadding=0 cellspacing=0 style=background-color:#fff;padding:40px;font-family:Arial,sans-serif;border-radius:8px>
<?php
$rows = array_chunk($serial, 2);
?>
  <?php foreach ($rows as $row): ?>
    <tr>
      <td align="center"><?= htmlspecialchars($row[0], ENT_QUOTES, 'UTF-8') ?></td>
      <td align="center">
        <?php if (isset($row[1])): ?>
          <?= htmlspecialchars($row[1], ENT_QUOTES, 'UTF-8') ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
<tr>
<td colspan=2 align=center style=padding-top:30px;font-size:12px;color:#999>'.constant('MAIL_BY_BELCMS').'
</table>';