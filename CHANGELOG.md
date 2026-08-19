# Changelog

이 프로젝트의 주요 변경사항을 기록합니다.
형식은 [Keep a Changelog](https://keepachangelog.com/ko/1.0.0/)를 참고합니다.

## [3.0] - 2026-08-19

Claude 코드리뷰로 발견된 항목을 전량 반영한 보안/안정성 패치입니다.

### Security
- `emailChk()` 정규식에 앵커(`^`/`$`)가 없어 `good@ex.com\r\nRCPT TO:<evil@x.com>` 같은 문자열도
  통과하던 문제 패치 — 이메일 헤더 인젝션 / SMTP 커맨드 인젝션 방지.
  `\A...\z`로 앵커링하고, 개행문자(`\r`,`\n`)가 하나라도 포함되면 그 자체로 거부하도록 변경.
- SMTP 연결 시 `stream_socket_client()`가 없는 환경에서 `fsockopen()`으로 폴백하던 경로 제거 —
  이 폴백은 TLS 컨텍스트(인증서 검증)를 적용할 수 없어 2.0에서 추가한 `verify_peer` 보호가
  조용히 무력화되는 지점이었음. 이제 명시적으로 실패 처리(fail-closed).
- 비동기 소켓통신(`applyAsyncSocketClient`)의 `https://` 요청도 `fsockopen("ssl://"..)`라
  인증서 검증이 전혀 없었던 것을 발견 — SMTP와 동일한 `verify_peer` 컨텍스트로 교체.
- 비동기 통신 서명 방식을 "공유비밀의 고정 해시"(payload 내용과 무관, 노출되면 전혀 다른
  내용으로 재전송 가능)에서 "payload 내용을 HMAC"하는 방식으로 변경 — payload를 한 글자만
  바꿔도 서명이 무효화됨.
  ⚠️ **프로토콜이 바뀌므로 송신측/수신측을 반드시 함께 3.0으로 올릴 것**
  (2.0 송신 + 3.0 수신, 또는 그 반대 조합은 동작하지 않음).

### Fixed
- `debug()` 호출 인자 순서가 뒤바뀌어 있던 8곳 수정. `debug($msg, $line, $return)` 시그니처인데
  from/to/cc/bcc 이메일 형식 오류 처리에서 전부 `debug(__LINE__*-1, "메시지")` 순서로 호출되고
  있었음(1.0부터 있던 버그). 실제 크래시는 없었으나 디버그 로그의 line/msg 필드가 뒤바뀌어 표시됨.

## [2.0] - 2026-07-01

보안/안정성 패치.

### Security
- `unserialize()` → `json_decode()`로 변경 (PHP Object Injection 취약점 패치).
- 비동기 통신 서명 비교에 타이밍 공격 방지를 위해 `hash_equals()` 적용.
- SMTP 연결 시 TLS 인증서 검증(`verify_peer`/`verify_peer_name`) 옵션을 명시적으로 추가.
- `gethostbyname()`으로 연결주소를 미리 IP로 치환하던 기존 방식 제거 — 내부망 SSRF 우회 가능성과
  SNI 불일치 문제가 있어 호스트명을 그대로 사용하도록 변경.
- AUTH LOGIN 단계의 username/password(base64)가 msg 로그에 그대로 노출되던 문제 마스킹 처리.
- 설정값 뷰(`viewConfig`)에서 SMTP 비밀번호를 화면에 그대로 노출하던 문제 마스킹 처리.

### Fixed
- `support('get_msgid')`로 잘못 호출되어 실제 case(`msgid`)와 불일치 — 항상 빈 Message-ID가
  생성되던 문제 수정.
- 예측 가능한 난수 사용 방지를 위해 `mt_rand()` → `random_int()`로 변경 (CSPRNG 불가 환경 폴백 유지).
- 587 포트 STARTTLS 지원 추가.
- CLI(cron) 환경에서 `$_SERVER['HTTP_HOST']` 의존성 제거 (`smtp.ehlo_host` 설정 추가).
- 소켓/SMTP 연결 실패, 첨부파일 파트 키 누락 등에 대한 방어 코드 다수 추가.
- PHP 8 환경에서 `preg_match` 실패 시(`$matches` 비어있음) 발생하던 워닝 방지.

## [1.0] - 2022-08-21

최초 배포.

### Added
- SMTP 직접 통신 발송 (AUTH LOGIN)
- PHP 내장 `mail()` 발송
- 첨부파일 다중 첨부
- CC / BCC 지원
- 비동기 소켓 발송 (fire-and-forget)
