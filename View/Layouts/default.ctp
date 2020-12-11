<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

$cakeDescription = __d('cake_dev', 'CakePHP: the rapid development php framework');
$cakeVersion = __d('cake_dev', 'CakePHP %s', Configure::version())
?>
<!DOCTYPE html>
<html>
<head>
    <?php echo $this->Html->charset(); ?>
    <title>
        <?php echo $this->fetch('title'); ?>
    </title>
    <?php
        print $this->Html->css('GrouperLite.fonts/Font-Awesome-4.6.3/css/font-awesome.min') . "\n    ";
        print $this->Html->css('GrouperLite.bootstrap') . "\n    ";
        print $this->Html->css('GrouperLite.co-grouper-base') . "\n    ";
        print $this->Html->css('GrouperLite.co-grouper-plugin') . "\n    ";
    ?>
    <!-- Load JavaScript -->
    <?php /* only JQuery here - other scripts at bottom */
      print $this->Html->script('GrouperLite.jquery-3.5.1.min.js') . "\n    ";
      print $this->Html->script('GrouperLite.bootstrap.bundle.js') . "\n    ";
      print $this->Html->script('GrouperLite.typeahead.bundle.js') . "\n    ";
    ?>
    <?php
        echo $this->fetch('GrouperLite.meta');
        echo $this->fetch('GrouperLite.css');
        echo $this->fetch('GrouperLite.script');
    ?>
</head>
<body>
    <div id="container" class="px-5">
        <div id="content">
            <?php echo $this->element('GrouperLite.Flash/container'); ?>
            <?php echo $this->fetch('content'); ?>
        </div>
    </div>
    <?php echo $this->element('sql_dump'); ?>
</body>
</html>
