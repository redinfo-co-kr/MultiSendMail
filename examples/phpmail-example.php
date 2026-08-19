<?php
/**
 * PHP 내장 mail() 함수를 이용한 발송 예제
 *
 * 서버에 sendmail / postfix 등 로컬 메일 발송 환경이 설정되어 있어야 정상 동작합니다.
 * (예: `php.ini`의 sendmail_path, 또는 리눅스 postfix 설정)
 */

require_once __DIR__ . '/../multiSendMail.php';

use multiSendMail\multiSendMail;

$mail = new multiSendMail([
    'module' => 'phpmail',
    'debug'  => 1,
]);

$mail->setOption('from', 'sender@example.com', '보내는사람');
$mail->setOption('to', 'receiver@example.com', '받는사람');
$mail->setOption('subject', '[테스트] PHP mail() 발송 예제');
$mail->setOption('body', '<b>PHP 내장 mail() 함수로 발송된 테스트 메일입니다.</b>');

$result = $mail->sendmail();

echo $result === true ? '메일 발송 성공' : '메일 발송 실패';
