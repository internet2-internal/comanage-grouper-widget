<?php


class GrouperUsersController extends GrouperLiteAppController
{
    public $helpers = array('Html', 'Form');
    public $name = 'GrouperUsers';

    public function index()
    {
        //TODO - verify change this to correct source for user!!  Right now returning same value.
        $this->set('grouperuser', $this->GrouperUser->getUser('axel.stohn@at.internet2.edu'));
    }
}
