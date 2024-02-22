<?php

class ErrorsEnum {
  const Exception  = array('status' => 'ERROR', 'message' => 'EXCEPTION');
  const NotDeleted = array('status' => 'ERROR', 'message' => 'NOT DELETED');
  const NotAdded = array('status' => 'ERROR', 'message' => 'NOT ADDED');
  const Error = array('status' => 'ERROR', 'message' => 'ERROR');
  const NoAccess = array('status' => 'ERROR', 'message' => 'NO ACCESS');
}

class GrouperSpecialGroups {
  /** Group whose members can create Groups via Template process */
  const TEMPLATE_CREATION_GROUP = 'ref:workinggroupadmins';

  /** Group whose members cannot see Grouper button, even if admin */
  const GROUPER_VISIBLE_GROUP = 'app:comanage:LiteUI:grouperVisible';

  /* Stem for email groups, only email groups using this stem are viewable */
  const GROUPER_EMAIL_STEM = 'app:sympa';
}

class GrouperResultCodesEnum {
  const IS_MEMBER = 'IS_MEMBER';
  const SUCCESS   = 'SUCCESS';
  const GROUP_NOT_FOUND = 'GROUP_NOT_FOUND';
  const SUBJECT_NOT_FOUND = 'SUBJECT_NOT_FOUND';
  const NO_SUCH_OBJECT = 'NO_SUCH_OBJECT';
  const SUCCESS_NO_INFO = 'SUCCESS_NO_INFO';
  const EXECUTE_FAILED = 'EXECUTE_FAILED';
}

class GrouperGroupTypeEnum {
  const OPTINS = 'optins';
  const OPTOUTS = 'optouts';
  const ADMIN = 'admin';
  const UPDATE = 'update';
  const STEM_ADMIN = 'stemAdmin';
}