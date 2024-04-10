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
App::uses('GrouperLiteWidgetException', 'GrouperLiteWidget.Lib/');

/**
 * Class GrouperHTTPWrapper
 * Wrapper class used by Grouper API for ease of use of HttpSocket class
 *
 */
class GrouperHTTPWrapper extends HttpSocket
{
  /**
   * @var array
   *
   * Connection array sent to HttpSocket
   */
  private array $_request = [];

  /**
   * @var string
   *
   * Grouper User Account to access Grouper Web Services
 */
  private string $_user;

  /**
   * @var string
   *
   * Password of Grouper User Account
   */
  private string $_password;


  /**
   * @var string
   *
   * Grouper Servlet
   */
  private $_urlServlet = '/grouper-ws/servicesRest/';

  /**
   * @var string
   *
   * Grouper Service Url
   */
  private string $_serviceUrl;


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
   * Enable SSL Verify configuration
   *
   * @return void
   */
  public function enableSSLVerify(): void
  {
      $this->config['ssl_verify_peer'] = true;
  }


  /**
   * Disable SSL Verify Configuration
   *
   * @return void
   */
  public function disableSSLVerify(): void
  {
    $this->config['ssl_verify_peer'] = false;
  }

  /**
   * Setter - Header settings needed to call Grouper Web Services
   *
   * @param array $headerSetting
   */
  public function setHeader(array $headerSetting): void
  {
    if (!empty($headerSetting)) {
      $this->_request['header'] = $headerSetting;
    }
  }

  /**
   * Setter - Password for accessing Grouper Web Services
   *
   * @param string $password
   */
  public function setPassword(string $password): void
  {
    if (!empty($password)) {
      $this->_password = $password;
    }
  }

  /**
   * @param   string  $domain
   * @param   string  $version
   *
   * @return void
   */
  public function setServiceUrl(string $domain, string $version): void
  {
    if(!empty($domain) && !empty($version)) {
      $this->_serviceUrl = $domain . $this->_urlServlet . $version;
    }
  }

  /**
   * @return string
   */
  public function getServiceUrl(): string
  {
    return $this->_serviceUrl;
  }

  /**
   * Setter - User account for accessing Grouper Web Services
   *
   * @param string $user
   */
  public function setUser(string $user): void
  {
    if (!empty($user)) {
      $this->_user = $user;
    }
  }

  /**
   * Send request to Grouper Web Services for Grouper Groups Information
   *
   * @param string $method HTTP RESTful method (example: GET, POST, PUT, etc.)
   * @param string $uri Grouper RESTful endpoint with request string, if applicable
   * @param string $body JSON formatted request, if applicable
   * @return array array of records | array with error message
   * @throws GrouperLiteWidgetException If issue with Grouper WS connection
   *
   * TODO: Handle unauthorized request-responses
   * TODO: Handle SUBJECT_NOT_FOUND,
   * TODO: Handle GROUP_NOT_FOUND,
   */
  public function sendRequest(string $method, string $endPoint, string $body = ''): array {
    $uri = "{$this->_serviceUrl}{$endPoint}";
    $this->_request['method'] = $method;
    $this->_request['uri'] = $this->_parseUri($uri);
    $this->_request['uri']['user'] = $this->_user;
    $this->_request['uri']['pass'] = $this->_password;
    $this->_request['body'] = $body;

    CakeLog::write('debug', __METHOD__ . '::connection url: ' . $uri);
    CakeLog::write('debug', __METHOD__ . '::data: ' . $body);
    try {
      $apiResults = $this->request($this->_request);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred: ' . var_export($e->getMessage(), true));
      throw new RuntimeException(_txt('er.notfound-b', array(
                                    _txt('pl.grouperlite.crumb.root'))
                                 ));
    }

    $successHeader = $apiResults->getHeader('X-Grouper-success');
    if (empty($successHeader)) {
      throw new RuntimeException('Web service did not even respond!');
    }

    $payload = json_decode($apiResults->body(), true);

    $code = $apiResults->code;
    $reasonPhrase = $apiResults->reasonPhrase;

    // The request returned with Failed status
    if($successHeader == 'F' && !empty($payload)) {
      CakeLog::write('debug', __METHOD__ .  '::body ' . var_export($apiResults->body(), true));
      CakeLog::write('debug', __METHOD__ .  '::headers: ' . var_export($apiResults->headers, true));

      // I need to pop the element since the key is request specific.
      // For example, it is WsAddMemberResults for an Add request
      $error_payload = array_pop($payload);
      $constant_error = 'GrouperCodesToExceptionClassEnum::' . $error_payload['resultMetadata']['resultCode'];
      $cakeException = defined($constant_error) ? constant($constant_error) : 'BadRequestException';
      if($code == HttpStatusCodesEnum::HTTP_UNAUTHORIZED) {
        $cakeException = 'UnauthorizedException';
      }

      return [
        'error' => true,
        'grouperCode' => $error_payload['resultMetadata']['resultCode'],
        'message' => $error_payload['resultMetadata']['resultMessage'],
        'reasonPhrase' => $reasonPhrase,
        'cakeException' => $cakeException
      ];
    }

//    CakeLog::write('debug', __METHOD__ . '::payload: ' . var_export($payload, true));

    return $payload;
  }
}
