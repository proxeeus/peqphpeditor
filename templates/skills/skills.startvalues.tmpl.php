  <div class="table_container" style="width: auto; display: inline-block;">
    <div class="table_header">
      <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
          <td>
            Starting Skill Values &mdash; <code>skill_caps</code> at
            <code>level = 1</code> &nbsp;(cap = actual value at character
            creation for skills the game logic applies at L1)
          </td>
        </tr>
      </table>
    </div>
    <table class="table_content2" cellspacing="0" cellpadding="3" style="border-collapse: collapse;">
      <tr>
        <th align="left" style="padding: 4px 8px; border-bottom: 1px solid #666;">Skill</th>
<?php
  // Only show class columns that have at least one L1 row.
  $active_classes = array();
  for ($cid = $sc_class_min; $cid <= $sc_class_max; $cid++) {
    if (!empty($values[$cid])) {
      $active_classes[] = $cid;
    }
  }
  foreach ($active_classes as $cid) {
    $cname = isset($classes[$cid]) ? $classes[$cid] : "Class $cid";
?>
        <th align="center" style="padding: 4px 6px; border-bottom: 1px solid #666; min-width: 44px;">
          <?=htmlspecialchars($cname)?>
        </th>
<?php } ?>
        <th style="padding: 4px 6px; border-bottom: 1px solid #666;">&nbsp;</th>
      </tr>

<?php
  // Union of every skill_id present in any class L1 row, sorted asc.
  $skill_ids = array();
  foreach ($values as $cid => $sk_map) {
    foreach ($sk_map as $sid => $cap) {
      $skill_ids[$sid] = true;
    }
  }
  ksort($skill_ids);
  $skill_ids = array_keys($skill_ids);

  $row_idx = 0;
  foreach ($skill_ids as $sid) {
    $sname = isset($skilltypes[$sid]) ? $skilltypes[$sid] : "skill#$sid";
    $zebra = ($row_idx % 2 == 0) ? "#BBBBBB" : "#AAAAAA";
    $ignored = isset($char_create_ignored[$sid]);
?>
      <tr bgcolor="<?=$zebra?>">
        <td style="padding: 3px 8px;">
          <strong><?=htmlspecialchars($sname)?></strong>
          <span style="color:#555;">(<?=$sid?>)</span>
<?php if ($ignored): ?>
          <span title="Ignored by Client::SetClassStartingSkills at character creation"
                style="color:#888;">&#9432;</span>
<?php endif; ?>
        </td>
<?php
    foreach ($active_classes as $cid) {
      if (isset($values[$cid][$sid])) {
        $cap = (int)$values[$cid][$sid];
        if ($cap == 0) {
          $cell = '<span style="color:#888;">0</span>';
        } else {
          $cell = '<strong>' . $cap . '</strong>';
        }
      } else {
        $cell = '<span style="color:#888;">&mdash;</span>';
      }
?>
        <td align="center" style="padding: 3px 6px;"><?=$cell?></td>
<?php } ?>
        <td>&nbsp;</td>
      </tr>
<?php
    $row_idx++;
  }
?>

      <tr>
        <td style="padding: 8px;">&nbsp;</td>
<?php foreach ($active_classes as $cid): ?>
        <td align="center" style="padding: 8px 4px;">
          <a href="index.php?editor=skills&amp;action=5&amp;class_id=<?=$cid?>"
             title="Edit starting values for <?=htmlspecialchars($classes[$cid])?>">
            <img src="images/edit.gif" width="13" height="13" border="0" alt="Edit">
          </a>
        </td>
<?php endforeach; ?>
        <td>&nbsp;</td>
      </tr>
    </table>

    <div style="padding: 8px 12px; background-color: #DDD; font-size: 10px; color: #333;">
      <strong>Legend:</strong>
      &nbsp;<strong>10</strong> = starting cap applied,
      &nbsp;<span style="color:#888;">0</span> = row exists with cap 0,
      &nbsp;<span style="color:#888;">&mdash;</span> = no row for this (class, skill) at L1,
      &nbsp;<span style="color:#888;">&#9432;</span> = row exists but the char-create routine
      does not consume it (BindWound, AlcoholTolerance, Specialize-*, most tradeskills).
    </div>
  </div>
