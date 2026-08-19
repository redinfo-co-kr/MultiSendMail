# multiSendMail

PHP 기반 멀티 메일 발송 라이브러리 — SMTP 직접 통신 / PHP `mail()` / 비동기 소켓 발송을 지원합니다.

## 특징
- SMTP AUTH LOGIN 직접 통신 (25 / 465 / 587 포트, TLS 인증서 검증 강제)
- PHP 내장 `mail()` 발송, 필요 시 자동 선택(`module => 'auto'`)
- 첨부파일 다중 첨부 (multipart/mixed)
- CC / BCC 지원
- 비동기 소켓 발송 (fire-and-forget, payload HMAC 서명 검증)
- 이메일 헤더 / SMTP 커맨드 인젝션 방지
- 디버그 로그 / 실시간 발송 로그 뷰

## 요구사항
- PHP 7.1 이상
- OpenSSL 확장 (TLS 사용 시)

## 설치

### Composer
```bash
composer require redinfo/multi-send-mail
```

### 수동 설치
`multiSendMail.php` 파일을 프로젝트에 복사한 뒤 include/require 하세요.
```php
require_once 'multiSendMail.php';
use multiSendMail\multiSendMail;
```

## 빠른 시작 (SMTP)
```php
<?php
require_once 'vendor/autoload.php'; // 또는 require_once 'multiSendMail.php';

use multiSendMail\multiSendMail;

$mail = new multiSendMail([
    'module'        => 'smtp',
    'smtp.host'     => 'smtp.example.com',
    'smtp.port'     => 465,
    'smtp.username' => 'user@example.com',
    'smtp.password' => 'app-password',
    'debug'         => 1,
]);

$mail->setOption('from', 'user@example.com', '보내는사람');
$mail->setOption('to', 'to@example.com', '받는사람');
$mail->setOption('subject', '테스트 메일');
$mail->setOption('body', '<b>안녕하세요</b>');

$result = $mail->sendmail();

echo $result === true ? '발송 성공' : '발송 실패';
```

더 많은 예제는 [examples/](examples/) 폴더를 참고하세요.
- [examples/smtp-daum-example.php](examples/smtp-daum-example.php) — Daum(한메일) SMTP 발송 예제
- [examples/phpmail-example.php](examples/phpmail-example.php) — PHP `mail()` 발송 예제
- [examples/advanced-example.php](examples/advanced-example.php) — 다중수신/CC/BCC/첨부파일/비동기 발송 등 고급 예제

## 설정 옵션 (config)

| 키 | 기본값 | 설명 |
|---|---|---|
| `module` | `'smtp'` | 발송 방식: `smtp` / `phpmail` / `auto` |
| `smtp.host` | `''` | SMTP 호스트 |
| `smtp.port` | `25` | SMTP 포트 (25 / 465 / 587 지원) |
| `smtp.username` | `''` | SMTP 인증 ID |
| `smtp.password` | `''` | SMTP 인증 비밀번호 |
| `smtp.socket_timout` | `10` | 소켓 연결 타임아웃(초). ⚠ 키 이름 오타(`timout`)는 하위호환을 위해 그대로 유지됨 |
| `smtp.ehlo_host` | `''` | EHLO에 사용할 호스트명. 미지정 시 자동탐지, CLI에선 `localhost` |
| `debug` | `0` | `1`이면 실패 시 디버그 정보 출력 |
| `msg` | `0` | `1`이면 발송 과정 로그를 실시간 출력 |
| `charset` | `'UTF-8'` | 인코딩 |
| `ctype` | `'text/html'` | 본문 컨텐츠 타입 |
| `async.use` | `0` | `1`이면 비동기 소켓 발송 사용 |
| `async.url` | `''` | 비동기 소켓 발송 대상 URL |
| `async.key` | `'multiSendMail'` | 비동기 통신 HMAC 서명 공유키 (반드시 변경해서 사용) |
| `async.encrypt` | `'sha256'` | 비동기 통신 HMAC 해시 알고리즘 |

## 옵션 (option) — `setOption()`

| 키 | 사용법 | 비고 |
|---|---|---|
| `from` | `setOption('from', $email, $name = null)` | 호출 시마다 교체 |
| `to` | `setOption('to', $email, $name = null)` | 호출할 때마다 누적(여러 명 가능) |
| `cc` | `setOption('cc', $email, $name = null)` | 누적 |
| `bcc` | `setOption('bcc', $email, $name = null)` | 누적 |
| `subject` | `setOption('subject', $subject)` | |
| `body` | `setOption('body', $body)` | HTML 가능 (`ctype` 참고) |

## 첨부파일
```php
$mail->setAttach('/path/to/file.pdf', 'file.pdf', 'application/pdf');
```
여러 번 호출하면 다중 첨부됩니다.

## 확인용 메소드
- `viewConfig()` / `viewOption()` / `viewAttach()` / `viewSet()` — 현재 설정/옵션/첨부파일을 HTML로 출력 (비밀번호는 마스킹됨)
- `clearConfig()` / `clearOption()` / `clearAttach()` / `clearSet()` — 초기화

## 보안 참고
- 이메일 주소는 개행문자(`\r`, `\n`) 포함 시 거부되어 헤더/SMTP 커맨드 인젝션을 방지합니다.
- TLS 연결 시 인증서 검증(`verify_peer`)이 강제되며, 검증이 불가능한 환경에서는 조용히 우회하지 않고 발송을 중단합니다(fail-closed).
- 비동기 소켓 발송은 payload 내용을 HMAC 서명하여 위변조를 방지합니다. `async.key`는 반드시 기본값에서 변경해서 사용하세요.
  **송신측/수신측 버전을 반드시 맞춰야 합니다** (3.0 프로토콜은 2.0과 호환되지 않습니다).

## 라이선스
MIT License. [LICENSE](LICENSE) 참고.

## 변경 이력
[CHANGELOG.md](CHANGELOG.md) 참고.

## 제작
R BLOG ([redinfo.co.kr](https://www.redinfo.co.kr)) — lcy@redinfo.co.kr
가이드: https://www.redinfo.co.kr/post/view/116
