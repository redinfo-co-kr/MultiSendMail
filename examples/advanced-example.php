<?php
/**
 * 고급 사용 예제
 * - 다중 수신자 / CC / BCC
 * - 첨부파일 다중 첨부
 * - 비동기 소켓 발송(fire-and-forget) 설정 예시
 * - 발송 전 설정/옵션 확인용 view 메소드
 */

require_once __DIR__ . '/../multiSendMail.php';

use multiSendMail\multiSendMail;

$mail = new multiSendMail([
    'module'        => 'smtp',
    'smtp.host'     => 'smtp.example.com',
    'smtp.port'     => 587, // 587: TLS, 465: SSL
    'smtp.username' => 'user@example.com',
    'smtp.password' => 'app-password',
    'debug'         => 1,
    'msg'           => 1,

    // 비동기 소켓 발송 (선택)
    // 실제 SMTP 통신을 다른 서버(worker)에 위임하고 즉시 리턴합니다(fire-and-forget).
    // 수신측(worker) 서버도 반드시 동일 버전(3.0)의 multiSendMail 로 요청을 처리해야 합니다.
    // 'async.use' => 1,
    // 'async.url' => 'https://worker.example.com/send-mail-worker.php',
    // 'async.key' => 'shared-secret-change-me', // 기본값에서 반드시 변경할 것
]);

// 보내는 사람
$mail->setOption('from', 'user@example.com', '고객센터');

// 받는 사람 (호출할 때마다 누적 - 여러 명 가능)
$mail->setOption('to', 'user1@example.com', '받는사람1');
$mail->setOption('to', 'user2@example.com', '받는사람2');

// 참조 / 숨은참조
$mail->setOption('cc', 'cc@example.com', '참조자');
$mail->setOption('bcc', 'bcc@example.com');

$mail->setOption('subject', '[안내] 고급 발송 예제');
$mail->setOption('body', '<h2>첨부파일이 포함된 안내 메일입니다.</h2>');

// 첨부파일 (여러 번 호출하면 다중 첨부, 경로는 실제 파일 경로로 교체)
$mail->setAttach(__DIR__ . '/sample-files/invoice.pdf', '청구서.pdf', 'application/pdf');
$mail->setAttach(__DIR__ . '/sample-files/photo.jpg', '사진.jpg', 'image/jpeg');

// 발송 전 설정/옵션/첨부파일을 확인하고 싶을 때 (HTML로 출력 - CLI에선 태그가 그대로 보임)
// $mail->viewSet();

$result = $mail->sendmail();

if ($result === true) {
    echo '메일 발송 성공';
} else {
    // debug => 1 인 경우 실패 원인이 화면에 함께 출력됨
    echo '메일 발송 실패';
}
