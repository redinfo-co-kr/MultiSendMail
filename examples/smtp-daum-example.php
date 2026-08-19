<?php
/**
 * Daum(한메일) SMTP 발송 예제
 *
 * 사전 준비
 * 1) Daum 메일 접속 > 환경설정 > POP3/IMAP/SMTP > 외부 메일 프로그램에서 SMTP 사용 허용 설정
 * 2) smtp.username 에는 "아이디@daum.net" 전체가 아니라 "아이디"만 입력
 * 3) smtp.password 에는 Daum 로그인 비밀번호(2단계 인증 사용 중이면 앱 비밀번호) 입력
 */

require_once __DIR__ . '/../multiSendMail.php';
// composer 사용 시: require_once __DIR__ . '/../vendor/autoload.php';

use multiSendMail\multiSendMail;

$mail = new multiSendMail([
    'module'        => 'smtp',
    'smtp.host'     => 'smtp.daum.net',
    'smtp.port'     => 465, // 465(SSL) 또는 587(STARTTLS) 지원
    'smtp.username' => 'your-daum-id',       // @daum.net 제외한 아이디
    'smtp.password' => 'your-daum-password',
    'debug'         => 1, // 실패 원인을 화면에 출력
    'msg'           => 1, // 발송 과정을 실시간으로 화면에 출력
]);

$mail->setOption('from', 'your-daum-id@daum.net', '보내는사람');
$mail->setOption('to', 'receiver@example.com', '받는사람');
$mail->setOption('subject', '[테스트] Daum SMTP 발송 예제');
$mail->setOption('body', '<h1>안녕하세요</h1><p>Daum SMTP를 통한 발송 테스트입니다.</p>');

$result = $mail->sendmail();

echo $result === true ? '메일 발송 성공' : '메일 발송 실패';
