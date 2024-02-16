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
}