<?php
  $cname = isset($classes[$class_id]) ? $classes[$class_id] : "Class $class_id";
?>
  <div class="edit_form" style="width: 720px;">
    <div class="edit_form_header">
      Starting Values &mdash; Edit <?=htmlspecialchars($cname)?> (<?=$class_id?>)
      &mdash; <code>skill_caps @ level=1</code>
    </div>
    <div class="edit_form_content">
      <p style="margin: 0 0 8px 0;">
        Enter the starting <code>cap</code> for each skill. Leave <code>0</code>
        (or blank) to mean &ldquo;no starting value&rdquo;. Missing skill_ids
        are shown as <code>0</code>; saving a non-zero value inserts a new
        <code>skill_caps</code> row at level&nbsp;1 for this class.
      </p>
      <form name="startvalues" method="post"
            action="index.php?editor=skills&amp;action=6">
        <input type="hidden" name="class_id" value="<?=$class_id?>">
        <table cellpadding="3" cellspacing="0" style="border-collapse: collapse; width: 100%;">
          <tr>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">Skill</th>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">L1 Cap</th>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">Skill</th>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">L1 Cap</th>
          </tr>
<?php
  // Two-column layout across every skill id in $skilltypes (except -1 "None")
  $sids = array();
  foreach ($skilltypes as $sid => $sname) {
    if ($sid < 0) continue;
    $sids[] = $sid;
  }
  $n       = count($sids);
  $per_col = (int)ceil($n / 2);
  for ($i = 0; $i < $per_col; $i++) {
    $sid_l = isset($sids[$i])           ? $sids[$i]           : null;
    $sid_r = isset($sids[$i + $per_col]) ? $sids[$i + $per_col] : null;
    $zebra = ($i % 2 == 0) ? "#BBBBBB" : "#AAAAAA";
?>
          <tr bgcolor="<?=$zebra?>">
<?php
    foreach (array($sid_l, $sid_r) as $sid) {
      if ($sid === null) {
        echo "<td>&nbsp;</td><td>&nbsp;</td>";
        continue;
      }
      $sname   = isset($skilltypes[$sid]) ? $skilltypes[$sid] : "skill#$sid";
      $cap     = isset($values[$sid]) ? (int)$values[$sid] : 0;
      $ignored = isset($char_create_ignored[$sid]);
?>
            <td style="padding: 2px 6px;">
              <strong><?=htmlspecialchars($sname)?></strong>
              <span style="color:#555;">(<?=$sid?>)</span>
<?php if ($ignored): ?>
              <span title="Ignored by Client::SetClassStartingSkills at character creation"
                    style="color:#888;">&#9432;</span>
<?php endif; ?>
            </td>
            <td style="padding: 2px 6px;">
              <input type="number" min="0" name="cap_<?=$sid?>"
                     value="<?=$cap?>" size="6" style="width: 72px;">
            </td>
<?php } ?>
          </tr>
<?php } ?>
        </table>
        <br>
        <center>
          <input type="submit" value="Save Starting Values">&nbsp;
          <input type="button" value="Cancel" onClick="location.href='index.php?editor=skills&amp;action=4'">
        </center>
      </form>
    </div>
  </div>
