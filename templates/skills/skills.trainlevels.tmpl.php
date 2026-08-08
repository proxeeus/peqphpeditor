  <div class="table_container" style="width: auto; display: inline-block;">
    <div class="table_header">
      <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
          <td>
            Training Levels &mdash; <code>class_skill</code>
            (value = character level at which the skill becomes trainable;
            <strong>1</strong> = starting skill, <strong><?=$train_never?></strong> = never)
          </td>
        </tr>
      </table>
    </div>
    <table class="table_content2" cellspacing="0" cellpadding="3" style="border-collapse: collapse;">
      <tr>
        <th align="left" style="padding: 4px 8px; border-bottom: 1px solid #666;">Skill</th>
<?php
  // Build a lookup of class-row by class id for quick access.
  $by_class = array();
  foreach ($rows as $r) {
    $by_class[(int)$r['class']] = $r;
  }
  // Header: one column per class id present in the table (bounded by cs_class_min..max)
  for ($cid = $cs_class_min; $cid <= $cs_class_max; $cid++) {
    if (!isset($by_class[$cid])) continue;
    $cname = isset($classes[$cid]) ? $classes[$cid] : "Class $cid";
?>
        <th align="center" style="padding: 4px 6px; border-bottom: 1px solid #666; min-width: 44px;">
          <?=htmlspecialchars($cname)?>
        </th>
<?php } ?>
        <th style="padding: 4px 6px; border-bottom: 1px solid #666;">&nbsp;</th>
      </tr>

<?php
  for ($sid = 0; $sid < $skill_count; $sid++) {
    $sname = isset($skilltypes[$sid]) ? $skilltypes[$sid] : "skill#$sid";
    $zebra = ($sid % 2 == 0) ? "#BBBBBB" : "#AAAAAA";
?>
      <tr bgcolor="<?=$zebra?>">
        <td style="padding: 3px 8px;"><strong><?=htmlspecialchars($sname)?></strong>
          <span style="color:#555;">(<?=$sid?>)</span></td>
<?php
    for ($cid = $cs_class_min; $cid <= $cs_class_max; $cid++) {
      if (!isset($by_class[$cid])) continue;
      $val = isset($by_class[$cid]["skill_$sid"]) ? (int)$by_class[$cid]["skill_$sid"] : $train_never;
      if ($val == $train_never) {
        $cell = '<span style="color:#888;">&mdash;</span>';
      } elseif ($val == 1) {
        $cell = '<strong style="color:#006600;">1</strong>';
      } else {
        $cell = '<span style="color:#333;">L' . $val . '</span>';
      }
?>
        <td align="center" style="padding: 3px 6px;"><?=$cell?></td>
<?php } ?>
        <td>&nbsp;</td>
      </tr>
<?php } ?>

      <tr>
        <td style="padding: 8px;">&nbsp;</td>
<?php
  for ($cid = $cs_class_min; $cid <= $cs_class_max; $cid++) {
    if (!isset($by_class[$cid])) continue;
?>
        <td align="center" style="padding: 8px 4px;">
          <a href="index.php?editor=skills&amp;action=2&amp;class_id=<?=$cid?>"
             title="Edit training levels for <?=htmlspecialchars($classes[$cid])?>">
            <img src="images/edit.gif" width="13" height="13" border="0" alt="Edit">
          </a>
        </td>
<?php } ?>
        <td>&nbsp;</td>
      </tr>
    </table>
  </div>
