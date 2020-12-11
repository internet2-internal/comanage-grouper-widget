<?php

App::uses('HttpSocket', 'Network/Http');

class GrouperHTTPWrapper extends HttpSocket
{

  private $_request = array();
  private $_user;
  private $_password;

  public function __construct($config = array())
  {
    parent::__construct($config);
    //Setting to default to false, can change with the setter below
    $this->config['ssl_verify_peer'] = false;
  }

  public function setSSLVerify($val)
  {
    $this->config['ssl_verify_peer'] = $val;
  }

  public function setUser($user)
  {
    $this->_user = $user;
  }

  public function setPassword($password)
  {
    $this->_password = $password;
  }

  public function setHeader($headerSetting)
  {
    $this->_request['header'] = $headerSetting;
  }

  public function sendRequest($method, $uri, $body = '')
  {
    $this->_request['method'] = $method;
    $this->_request['uri'] = $this->_parseUri($uri);
    $this->_request['uri']['user'] = $this->_user;
    $this->_request['uri']['pass'] = $this->_password;
    $this->_request['body'] = $body;

    try {
      $results = $this->request($this->_request);
    } catch(Throwable $e) {
      CakeLog::write('error', 'Grouper API: An error occurred: ' . print_r($e->getMessage(), true));
      $results = array(
        'code' => 500,
        'errorMessage' => 'An error occurred in reaching the Grouper API, please check the logs and your settings.'
      );
      return array();
    }

    return $this->_verifyResults($results);
  }

  private function _verifyResults($apiResults)
  {
    $resBody = array();
    if ($apiResults->isOk()) {
      $resBody = json_decode($apiResults->body(), true);

      $mainKey = key($resBody);
      $apiSuccess = $resBody[$mainKey]['resultMetadata']['resultCode'];

      if ($apiSuccess != 'SUCCESS') {
        CakeLog::write('error',
          'Grouper API: Result Code was not SUCCESS, it was: ' . print_r($apiSuccess, true));
        $resBody = array();
      }
    } else {
      CakeLog::write('error',
        'Grouper API Error: ' . print_r($apiResults->body(), true));
    }
    return $resBody;
  }
}
