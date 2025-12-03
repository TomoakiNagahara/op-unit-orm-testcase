<?php
/**	op-unit-orm-testcase:/t_testcase.php
 *
 * @created   2025-12-01
 * @package   op-unit-orm-testcase
 * @copyright 2025 Tomoaki Nagahara All Rights Reserved.
 */

/**	Declare strict type
 *
 */
declare(strict_types=1);

/**	Namespace
 *
 */
namespace OP;

//	...
$label = 'default';

//	...
$config = [
	'driver'   => 'mysql',
	'host'     => 'localhost',
	'user'     => 'testcase',
	'password' => 'testcase',
	'database' => 'testcase',
];

//	...
if(!OP()->Unit()->ORM()->Connect($config, $label) ){
	D("Did not connect.", $config);
	return;
}

//	...
$qql = " testcase.t_testcase.ai > 0 ";
$record = OP()->Unit()->ORM()->Find($qql);
if(!$record->isFound() ){
	D("Does not found.", $qql);
	return;
}

//	...
OP()->Unit()->ORM()->Save($record);

/* @var $record \OP\UNIT\ORM\Record */
$record->Form()->Display();
while( $message = $record->Error() ){
	OP()->Html($message);
}
