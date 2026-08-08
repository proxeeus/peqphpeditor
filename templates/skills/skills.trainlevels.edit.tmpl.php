<?php
  $cname = isset($classes[$class_id]) ? $classes[$class_id] : "Class $class_id";
?>
  <div class="edit_form" style="width: 620px;">
    <div class="edit_form_header">
      Training Levels &mdash; Edit <?=htmlspecialchars($cname)?> (<?=$class_id?>)
    </div>
    <div class="edit_form_content">
<?php if (!$row): ?>
      <p style="color: red;">No <code>class_skill</code> row for class <?=$class_id?>.</p>
      <a href="index.php?editor=skills&amp;action=1">&laquo; Back</a>
<?php else: ?>
      <p style="margin: 0 0 8px 0;">
        Enter the character level at which this class first trains each skill.
        Use <code>1</code> for a starting skill, <code>66</code> (or leave the
        word <code>never</code>) for skills the class cannot learn.
      </p>
      <form name="trainlevels" method="post"
            action="index.php?editor=skills&amp;action=3">
        <input type="hidden" name="class_id" value="<?=$class_id?>">
        <table cellpadding="3" cellspacing="0" style="border-collapse: collapse; width: 100%;">
          <tr>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">Skill</th>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">Level</th>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">Skill</th>
            <th align="left" style="padding: 3px 6px; border-bottom: 1px solid #666;">Level</th>
          </tr>
<?php
  // Two-column layout for compactness
  $per_col = (int)ceil($skill_count / 2);
  for ($i = 0; $i < $per_col; $i++) {
    $sid_l = $i;
    $sid_r = $i + $per_col;
    $zebra = ($i % 2 == 0) ? "#BBBBBB" : "#AAAAAA";
?>
          <tr bgcolor="<?=$zebra?>">
<?php
    foreach (array($sid_l, $sid_r) as $sid) {
      if ($sid >= $skill_count) {
        echo "<td>&nbsp;</td><td>&nbsp;</td>";
        continue;
      }
      $sname = isset($skilltypes[$sid]) ? $skilltypes[$sid] : "skill#$sid";
      $val   = isset($row["skill_$sid"]) ? (int)$row["skill_$sid"] : $train_never;
?>
            <td style="padding: 2px 6px;">
              <strong><?=htmlspecialchars($sname)?></strong>
              <span style="color:#555;">(<?=$sid?>)</span>
            </td>
            <td style="padding: 2px 6px;">
              <input type="number" min="1" max="<?=$train_never?>"
                     name="skill_<?=$sid?>" value="<?=$val?>"
                     size="4" style="width: 56px;">
              <?php if ($val == $train_never) echo '<span style="color:#888;">(never)</span>'; ?>
            </td>
<?php } ?>
          </tr>
<?php } ?>
        </table>
        <br>
        <center>
          <input type="submit" value="Save Training Levels">&nbsp;
          <input type="button" value="Cancel" onClick="location.href='index.php?editor=skills&amp;action=1'">
        </center>
      </form>
<?php endif; ?>
    </div>
  </div>
