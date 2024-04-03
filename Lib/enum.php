<?php

class ErrorsEnum {
  const Error = ['status' => 'ERROR', 'message' => 'Error'];
  const Exception  = ['status' => 'ERROR', 'message' => 'Exception'];
  const NoAccess = ['status' => 'ERROR', 'message' => 'No Access'];
  const NotAdded = ['status' => 'ERROR', 'message' => 'Not Added'];
  const Conflict = ['status' => 'ERROR', 'message' => 'Already Exists'];
  const NotDeleted = ['status' => 'ERROR', 'message' => 'Not Deleted'];
}

class GrouperSpecialGroups {
  /** Group whose members can create Groups via Template process */
  const TEMPLATE_CREATION_GROUP = 'ref:workinggroupadmins';

  /** Group whose members cannot see Grouper button, even if admin */
  const GROUPER_VISIBLE_GROUP = 'app:comanage:LiteUI:grouperVisible';

  /* Stem for email groups, only email groups using this stem are viewable */
  const GROUPER_EMAIL_STEM = 'app:sympa';
}

// https://software.internet2.edu/grouper/doc/master/grouper-ws-parent/grouper-ws/apidocs/edu/internet2/middleware/grouper/ws/rest/WsRestResultProblem.html
// https://software.internet2.edu/grouper/doc/master/grouper-ws-parent/grouper-ws/apidocs/edu/internet2/middleware/grouper/ws/coresoap/WsAddMemberResult.WsAddMemberResultCode.html#
class GrouperResultCodesEnum {
  const SUCCESS_ALREADY_EXISTED = 'SUCCESS_ALREADY_EXISTED';
  const EXECUTE_FAILED = 'EXECUTE_FAILED';
  const GROUP_NOT_FOUND = 'GROUP_NOT_FOUND';
  const IS_MEMBER = 'IS_MEMBER';
  const IS_NOT_MEMBER = 'IS_NOT_MEMBER';
  const INSUFFICIENT_PRIVILEGES = 'INSUFFICIENT_PRIVILEGES';
  const INVALID_QUERY = 'INVALID_QUERY';
  const NO_SUCH_OBJECT = 'NO_SUCH_OBJECT';
  const PROBLEM_WITH_ASSIGNMENT = 'PROBLEM_WITH_ASSIGNMENT';
  const PROBLEM_GETTING_MEMBERS = 'PROBLEM_GETTING_MEMBERS';
  const SUBJECT_NOT_FOUND = 'SUBJECT_NOT_FOUND';
  const SUCCESS   = 'SUCCESS';
  const SUCCESS_INSERTED   = 'SUCCESS_INSERTED';
  const SUCCESS_NO_CHANGES_NEEDED = 'SUCCESS_NO_CHANGES_NEEDED';
  const SUCCESS_NO_INFO = 'SUCCESS_NO_INFO';
  const SUCCESS_UPDATED   = 'SUCCESS_UPDATED';
}

class GrouperCodesToExceptionClassEnum {
  const EXECUTE_FAILED = 'BadRequestException';
  const GROUP_NOT_FOUND = 'NotFoundException';
  const INSUFFICIENT_PRIVILEGES = 'UnauthorizedException';
  const INVALID_QUERY = 'BadRequestException';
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

class GrouperConfigEnums {
  //  https://github.com/Internet2/grouper/blob/GROUPER_4_BRANCH/grouper/src/grouper/edu/internet2/middleware/grouper/cfg/GrouperConfig.java
  const ALL = 'GrouperAll';
}