  <table class="edit_form" style="width: 520px;">
    <tr>
      <td class="edit_form_header">Starting Skills &mdash; Sections</td>
    </tr>
    <tr>
      <td class="edit_form_content">
        <p style="margin: 0 0 8px 0;">
          Two views on the class/skill tables used by the server:
        </p>
        <ul style="margin: 0 0 10px 18px; padding: 0;">
          <li>
            <a href="index.php?editor=skills&amp;action=1"><strong>Training Levels</strong></a>
            &nbsp;&mdash;&nbsp; edit <code>class_skill</code>: which skills each class
            can learn and at what level (value <code>1</code> = starting skill,
            <code>66</code> = never).
          </li>
          <li style="margin-top: 6px;">
            <a href="index.php?editor=skills&amp;action=4"><strong>Starting Values</strong></a>
            &nbsp;&mdash;&nbsp; edit <code>skill_caps</code> at
            <code>level = 1</code>: the actual numeric skill value each class
            is given at character creation.
          </li>
        </ul>
        <p style="margin: 8px 0 0 0; font-size: 10px; color: #333;">
          Note: character creation
          (<code>Client::SetClassStartingSkills</code> in
          <code>Server/world/client.cpp</code>) ignores the L1 cap for
          specialize-magic skills, all tradeskills except Fishing, BindWound
          and AlcoholTolerance &mdash; those rows still exist in the DB but
          have no effect on the character's initial skill value.
          Swimming and Sense Heading starting values are overridden by the
          <code>Skills:SwimmingStartValue</code> /
          <code>Skills:SenseHeadingStartValue</code> rules.
        </p>
      </td>
    </tr>
  </table>
