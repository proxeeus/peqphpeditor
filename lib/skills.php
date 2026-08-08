<?php

/*
 * Starting Skills editor.
 *
 * Two DB-backed sections:
 *
 *   1) Training Levels  (class_skill table)
 *      - Column skill_N holds the character LEVEL at which class N first
 *        trains skill N. Value 1 = starting skill, 66 = never learned.
 *      - Referenced by the server as Database::GetTrainlevel(class, skill).
 *
 *   2) Starting Values  (skill_caps table, level=1 rows)
 *      - The `cap` on the level=1 row is used at character creation as the
 *        actual starting skill value (see Client::SetClassStartingSkills in
 *        Server/world/client.cpp). Some entries are ignored by that routine
 *        (specialize-magic skills, all tradeskills except Fishing,
 *        BindWound, AlcoholTolerance) but the DB row still exists.
 */

$SKILL_COUNT_CS  = 74;   // class_skill has skill_0..skill_73
$TRAIN_NEVER     = 66;   // sentinel: skill never learned by class

// Editable class range for class_skill (table only stores 1..15)
$CS_CLASS_MIN = 1;
$CS_CLASS_MAX = 15;

// Editable class range for skill_caps (1..16 present in DB)
$SC_CLASS_MIN = 1;
$SC_CLASS_MAX = 16;

$class_id_param = (isset($_GET['class_id'])) ? intval($_GET['class_id']) : 0;

switch ($action) {
  case 0: // Landing / menu
    $body = new Template("templates/skills/skills.default.tmpl.php");
    break;

  case 1: // View training-level matrix (class_skill)
    $breadcrumbs .= " >> Training Levels";
    $body = new Template("templates/skills/skills.trainlevels.tmpl.php");
    $body->set('classes',      $classes);
    $body->set('skilltypes',   $skilltypes);
    $body->set('skill_count',  $SKILL_COUNT_CS);
    $body->set('train_never',  $TRAIN_NEVER);
    $body->set('cs_class_min', $CS_CLASS_MIN);
    $body->set('cs_class_max', $CS_CLASS_MAX);
    $body->set('rows',         get_class_skill_rows());
    break;

  case 2: // Edit one class's training levels
    check_authorization();
    $breadcrumbs .= " >> <a href='index.php?editor=skills&action=1'>Training Levels</a> >> Edit";
    $body = new Template("templates/skills/skills.trainlevels.edit.tmpl.php");
    $row = get_class_skill_row($class_id_param);
    $body->set('classes',     $classes);
    $body->set('skilltypes',  $skilltypes);
    $body->set('skill_count', $SKILL_COUNT_CS);
    $body->set('train_never', $TRAIN_NEVER);
    $body->set('class_id',    $class_id_param);
    $body->set('row',         $row);
    break;

  case 3: // Update handler for class_skill
    check_authorization();
    update_class_skill_row();
    header("Location: index.php?editor=skills&action=1");
    exit;

  case 4: // View starting-value matrix (skill_caps @ level=1)
    $breadcrumbs .= " >> Starting Values";
    $body = new Template("templates/skills/skills.startvalues.tmpl.php");
    $body->set('classes',      $classes);
    $body->set('skilltypes',   $skilltypes);
    $body->set('sc_class_min', $SC_CLASS_MIN);
    $body->set('sc_class_max', $SC_CLASS_MAX);
    $body->set('values',       get_starting_values());
    $body->set('char_create_ignored', char_create_ignored_skills());
    break;

  case 5: // Edit one class's starting values
    check_authorization();
    $breadcrumbs .= " >> <a href='index.php?editor=skills&action=4'>Starting Values</a> >> Edit";
    $body = new Template("templates/skills/skills.startvalues.edit.tmpl.php");
    $body->set('classes',    $classes);
    $body->set('skilltypes', $skilltypes);
    $body->set('class_id',   $class_id_param);
    $body->set('values',     get_starting_values_for_class($class_id_param));
    $body->set('char_create_ignored', char_create_ignored_skills());
    break;

  case 6: // Update handler for skill_caps @ level=1
    check_authorization();
    update_starting_values();
    header("Location: index.php?editor=skills&action=4");
    exit;
}

/* ------------------------------------------------------------------ */
/*  class_skill (training levels)                                     */
/* ------------------------------------------------------------------ */

function get_class_skill_rows() {
  global $mysql_content_db;

  $query = "SELECT * FROM class_skill ORDER BY class";
  $rows = $mysql_content_db->query_mult_assoc($query);
  return $rows ? $rows : array();
}

function get_class_skill_row($class_id) {
  global $mysql_content_db;

  $class_id = intval($class_id);
  $query = "SELECT * FROM class_skill WHERE class=$class_id";
  return $mysql_content_db->query_assoc($query);
}

function update_class_skill_row() {
  global $mysql_content_db, $SKILL_COUNT_CS, $TRAIN_NEVER;

  $class_id = intval($_POST['class_id']);
  if ($class_id <= 0) {
    return;
  }

  $sets = array();
  for ($i = 0; $i < $SKILL_COUNT_CS; $i++) {
    $key = "skill_$i";
    if (!isset($_POST[$key])) {
      continue;
    }
    $v = trim($_POST[$key]);
    if ($v === '' || strtolower($v) === 'never') {
      $v = $TRAIN_NEVER;
    }
    $v = intval($v);
    if ($v < 1)  $v = 1;
    if ($v > $TRAIN_NEVER) $v = $TRAIN_NEVER;
    $sets[] = "`$key`=$v";
  }
  if (empty($sets)) {
    return;
  }

  $sets_sql = implode(', ', $sets);
  $query = "UPDATE class_skill SET $sets_sql WHERE class=$class_id";
  $mysql_content_db->query_no_result($query);
}

/* ------------------------------------------------------------------ */
/*  skill_caps (starting values)                                      */
/* ------------------------------------------------------------------ */

/**
 * Returns nested array:  $out[class_id][skill_id] = cap
 * for rows in skill_caps where level=1.
 */
function get_starting_values() {
  global $mysql_content_db;

  $query = "SELECT class_id, skill_id, cap
              FROM skill_caps
             WHERE level=1
          ORDER BY class_id, skill_id";
  $rows = $mysql_content_db->query_mult_assoc($query);

  $out = array();
  if ($rows) {
    foreach ($rows as $r) {
      $out[(int)$r['class_id']][(int)$r['skill_id']] = (int)$r['cap'];
    }
  }
  return $out;
}

function get_starting_values_for_class($class_id) {
  global $mysql_content_db;

  $class_id = intval($class_id);
  $query = "SELECT skill_id, cap
              FROM skill_caps
             WHERE level=1 AND class_id=$class_id
          ORDER BY skill_id";
  $rows = $mysql_content_db->query_mult_assoc($query);

  $out = array();
  if ($rows) {
    foreach ($rows as $r) {
      $out[(int)$r['skill_id']] = (int)$r['cap'];
    }
  }
  return $out;
}

/**
 * Insert or update every submitted (skill_id, cap) for a class at level=1.
 * We keep the write set to what's actually posted so we never touch other
 * levels or other classes.
 */
function update_starting_values() {
  global $mysql_content_db, $skilltypes;

  $class_id = intval($_POST['class_id']);
  if ($class_id <= 0) {
    return;
  }

  // Existing L1 rows so we know INSERT vs UPDATE
  $existing = get_starting_values_for_class($class_id);

  foreach ($skilltypes as $sid => $sname) {
    if ($sid < 0) continue;                 // '-1 => None'
    $key = "cap_$sid";
    if (!array_key_exists($key, $_POST)) {
      continue;                             // skill not on the form
    }
    $v = trim($_POST[$key]);
    if ($v === '') $v = 0;
    $v = intval($v);
    if ($v < 0) $v = 0;

    if (array_key_exists($sid, $existing)) {
      $query = "UPDATE skill_caps SET cap=$v
                  WHERE class_id=$class_id AND skill_id=$sid AND level=1";
      $mysql_content_db->query_no_result($query);
    } else {
      // Only add a row if we're actually storing a non-zero cap; a missing
      // row is treated as 0 elsewhere in the codebase.
      if ($v > 0) {
        $query = "INSERT INTO skill_caps (skill_id, class_id, level, cap, class_)
                          VALUES ($sid, $class_id, 1, $v, $class_id)";
        $mysql_content_db->query_no_result($query);
      }
    }
  }
}

/**
 * Skills that Client::SetClassStartingSkills (Server/world/client.cpp:2203)
 * ignores at character creation: their L1 cap in skill_caps has no effect
 * on the actual starting value the character is given.
 *
 * Returns an assoc set keyed by skill_id => true.
 */
function char_create_ignored_skills() {
  // Skill ids per EQ::skills enum in Server/common/skills.h
  //   9  BindWound
  //   43 SpecializeAbjure
  //   44 SpecializeAlteration
  //   45 SpecializeConjuration
  //   46 SpecializeDivination
  //   47 SpecializeEvocation
  //   56 MakePoison        (tradeskill)
  //   57 Tinkering         (tradeskill)
  //   58 Research          (tradeskill)
  //   59 Alchemy           (tradeskill)
  //   60 Baking            (tradeskill)
  //   61 Tailoring         (tradeskill)
  //   63 Blacksmithing     (tradeskill)
  //   64 Fletching         (tradeskill)
  //   65 Brewing           (tradeskill)
  //   66 AlcoholTolerance
  //   68 JewelryMaking     (tradeskill)
  //   69 Pottery           (tradeskill)
  //   55 Fishing is INCLUDED (only tradeskill applied at char-create).
  return array(
     9 => true,
    43 => true, 44 => true, 45 => true, 46 => true, 47 => true,
    56 => true, 57 => true, 58 => true, 59 => true,
    60 => true, 61 => true, 63 => true, 64 => true, 65 => true,
    66 => true, 68 => true, 69 => true,
  );
}

?>
