<?php
function sanitise_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
// Constants for variable names
define("EOI_NUMBER", "EOInumber");
define("TABLE_EOI", "eoi");
define("JOB_NO", 'jobNo');
define("FIRST_NAME", 'firstName');
define("LAST_NAME", 'lastName');
define("BIRTHDATE", 'birthdate');
define("GENDER", 'gender');
define("ADDRESS", 'address');
define("SUBURB", 'suburb');
define("STATE", 'state');
define("POSTCODE", 'postcode');
define("EMAIL", 'email');
define("PHONE_NUMBER", 'phoneNumber');
define("SKILL", 'skill');
define("OTHER_SKILL", "otherSkill");
define('STATUS', 'status');
define("CREATE_ACTION", 'create');
define("DELETE_ACTION", 'delete');
define("EDIT_ACTION", 'edit');
define("SELECT_ACTION", 'select');
define("NEW_STATUS", 'new');
define("CURRENT_STATUS", 'current');
define("FINAL_STATUS", 'final');
define("TABLE_JOB", "job_descriptions");
define("REF_NO", 'ref_no');
define("POSITION", 'position');
define("POS_DESC", 'pos_description');
define("RESPONSIBLE", 'responsible');
define("REQUIREMENT_BASIC", 'requirement_basic');
define("REQUIREMENT_PREFER", 'requirement_prefer');
define("MANAGER", 'manager');
define("SALARY_MIN", 'salary_min');
define("SALARY_MAX", 'salary_max');
