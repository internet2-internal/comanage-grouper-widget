<?php
/**
 * COmanage Registry Grouper Lite Widget HTTP Wrapper
 *
 * Portions licensed to the University Corporation for Advanced Internet
 * Development, Inc. ("UCAID") under one or more contributor license agreements.
 * See the NOTICE file distributed with this work for additional information
 * regarding copyright ownership.
 *
 * UCAID licenses this file to you under the Apache License, Version 2.0
 * (the "License"); you may not use this file except in compliance with the
 * License. You may obtain a copy of the License at:
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @link          http://www.internet2.edu/comanage COmanage Project
 * @package       registry-plugin
 * @since         COmanage Registry v3.2.0
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */

App::uses('HttpSocket', 'Network/Http');
App::uses('GrouperLiteException', 'GrouperLite.Lib/');

/**
 * Class GrouperHTTPWrapper
 * Wrapper class used by Grouper API for ease of use of HttpSocket class
 *
 */
class GrouperHTTPWrapper extends HttpSocket
{
  //Connection array sent to HttpSocket
  private $_request = array();

  // Grouper User Account to access Grouper Web Services
  private $_user;

  // Password of Grouper User Account
  private $_password;

  /**
   * GrouperHTTPWrapper constructor.
   *
   * @param array $config Configuration information, either a string URL or an array of options.
   */
  public function __construct($config = array()) {

    parent::__construct($config);

    // Default is false, can change with the setter below
    $this->config['ssl_verify_peer'] = false;
  }

  /**
   * Setter for SSL Verify Peer
   *
   * @param boolean $val
   */
  public function setSSLVerify(bool $val) {
    $this->config['ssl_verify_peer'] = $val;
  }

  /**
   * Setter - User account for accessing Grouper Web Services
   *
   * @param string $user
   */
  public function setUser(string $user) {

    $this->_user = $user;
  }

  /**
   * Setter - Password for accessing Grouper Web Services
   *
   * @param string $password
   */
  public function setPassword(string $password) {

    $this->_password = $password;
  }

  /**
   * Setter - Header settings needed to call Grouper Web Services
   *
   * @param array $headerSetting
   */
  public function setHeader(array $headerSetting) {
    $this->_request['header'] = $headerSetting;
  }

  /**
   * Send request to Grouper Web Services for Grouper Groups Information
   *
   * @param string $method HTTP RESTful method (example: GET, POST, PUT, etc.)
   * @param string $uri Grouper RESTful endpoint with request string, if applicable
   * @param string $body JSON formatted request, if applicable
   * @return array array of records | array with error message
   * @throws GrouperLiteException If issue with Grouper WS connection
   */
  public function sendRequest(string $method, string $uri, string $body = ''): array {

    $this->_request['method'] = $method;
    $this->_request['uri'] = $this->_parseUri($uri);
    $this->_request['uri']['user'] = $this->_user;
    $this->_request['uri']['pass'] = $this->_password;
    $this->_request['body'] = $body;

    try {
      $results = $this->request($this->_request);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred: ' . var_export($e->getMessage(), true));
      throw new GrouperLiteException('An error occurred talking to Grouper WS');
    }
    return $this->_verifyResults($results);
  }

  /**
   * Verify data from Grouper Web Service came back successfully, if not log error and send to front end.
   *
   * @param HttpSocketResponse $apiResults Results from Grouper WS
   * @return array array of records | array with error message
   * @throws GrouperLiteException If issue with Grouper WS data returned
   */
  private function _verifyResults(HttpSocketResponse $apiResults): array {

    $resBody = array();
    if ($apiResults->isOk()) {
      $resBody = json_decode($apiResults->body(), true);

      $mainKey = key($resBody);
      $apiSuccess = $resBody[$mainKey]['resultMetadata']['resultCode'];

      // Had to add SUCCESS_NOT_ALLOWED and SUCCESS_ALLOWED for checking privs on a group for a user
      if ($apiSuccess != 'SUCCESS' && $apiSuccess != 'SUCCESS_NOT_ALLOWED' && $apiSuccess != 'SUCCESS_ALLOWED') {
        CakeLog::write('error', __METHOD__ .  ': Result Code was ' . var_export($apiSuccess, true));
        CakeLog::write('error', __METHOD__ .  ': Error of ' . var_export($apiResults->body(), true));
        throw new GrouperLiteException('Result from Grouper WS was' . var_export($apiSuccess, true));
      }
    } else {
      CakeLog::write('error', __METHOD__ .  ': Verify error of ' . var_export($apiResults->body(), true));
      throw new GrouperLiteException('An error occurred while talking to Grouper WS');
    }
    return $resBody;
  }
}
