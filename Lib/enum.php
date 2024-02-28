<?php

class ErrorsEnum {
  const Error = ['status' => 'ERROR', 'message' => 'ERROR'];
  const Exception  = ['status' => 'ERROR', 'message' => 'EXCEPTION'];
  const NoAccess = ['status' => 'ERROR', 'message' => 'NO ACCESS'];
  const NotAdded = ['status' => 'ERROR', 'message' => 'NOT ADDED'];
  const NotDeleted = ['status' => 'ERROR', 'message' => 'NOT DELETED'];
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
  const EXECUTE_FAILED = 'EXECUTE_FAILED';
  const GROUP_NOT_FOUND = 'GROUP_NOT_FOUND';
  const IS_MEMBER = 'IS_MEMBER';
  const NO_SUCH_OBJECT = 'NO_SUCH_OBJECT';
  const PROBLEM_WITH_ASSIGNMENT = 'PROBLEM_WITH_ASSIGNMENT';
  const SUBJECT_NOT_FOUND = 'SUBJECT_NOT_FOUND';
  const SUCCESS   = 'SUCCESS';
  const SUCCESS_NO_INFO = 'SUCCESS_NO_INFO';
}

class GrouperCodesToExceptionClassEnum {
  const EXECUTE_FAILED = 'BadRequestException';
  const GROUP_NOT_FOUND = 'NotFoundException';
  const NO_SUCH_OBJECT = 'NotFoundException';
  const PROBLEM_WITH_ASSIGNMENT = 'BadRequestException';
  const SUBJECT_NOT_FOUND = 'NotFoundException';
  const SUCCESS_NO_INFO = 'MethodNotAllowedException';
}

class GrouperGroupTypeEnum {
  const ADMIN = 'admin';
  const OPTINS = 'optins';
  const OPTOUTS = 'optouts';
  const STEM_ADMIN = 'stemAdmin';
  const UPDATE = 'update';
}