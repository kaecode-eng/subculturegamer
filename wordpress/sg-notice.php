<?php
/**
 * Plugin Name: SG 사이트 공지 띠
 * Description: 모든 페이지 맨 위에 한 줄 공지를 띄우고, 종료 시각이 지나면 저절로 숨긴다.
 * Version: 1.0.0
 *
 * 설치: wp-content/mu-plugins/sg-notice.php 로 업로드하거나,
 *       Code Snippets에 첫 줄 <?php 를 뺀 나머지를 PHP 스니펫(「어디서나 실행」)으로 붙여넣는다. 둘 중 하나만.
 * 다음 공지: 아래 SG_NOTICE_* 세 값만 바꾼다. ID를 바꾸면 전에 닫은 방문자에게도 다시 보인다.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 공지 ID(닫기 기록 저장 키). 공지마다 새 값으로.
const SG_NOTICE_ID = '2026-12-wedding';
// 종료 시각(Unix 초). 1798729200 = 2027-01-01 00:00 KST → 2026-12-31 23:59까지 보인다.
// 다른 날짜는 터미널에서 date -d '2027-01-01T00:00:00+09:00' +%s 로 구한다.
const SG_NOTICE_END = 1798729200;
// 공지 문구(HTML 허용: <strong>, <a>).
const SG_NOTICE_HTML = '💍 결혼식과 신혼여행으로 <strong>12월 말까지</strong> 블로그를 잠시 쉽니다. 새 글과 댓글 답변이 늦어지는 점 양해 부탁드려요. 1월에 다시 뵐게요!';

add_action( 'wp_body_open', 'sg_notice_render', 5 );

function sg_notice_render() {
	// 서버 쪽 1차 차단: 종료 뒤 새로 만들어지는 페이지에는 아예 넣지 않는다.
	if ( time() >= SG_NOTICE_END ) {
		return;
	}
	$id  = esc_attr( SG_NOTICE_ID );
	$end = (int) SG_NOTICE_END;
	?>
<style id="sg-notice-css" data-no-optimize="1">
.sg-notice{background:var(--sg-accent,#5F4B8B);color:#fff;font-size:15px;line-height:1.55;word-break:keep-all}
.sg-notice[hidden]{display:none}
.sg-notice-inner{max-width:1200px;margin:0 auto;padding:10px 52px 10px 20px;position:relative;box-sizing:border-box;text-align:center}
.sg-notice p{margin:0}
.sg-notice strong{font-weight:700}
.sg-notice a{color:#fff;text-decoration:underline}
.sg-notice-close{position:absolute;top:50%;right:10px;transform:translateY(-50%);width:36px;height:36px;padding:0;border:0;border-radius:50%;background:transparent;color:#fff;font-size:22px;line-height:36px;cursor:pointer}
.sg-notice-close:hover,.sg-notice-close:focus-visible{background:rgb(255 255 255 / .18)}
@media (max-width:781px){.sg-notice{font-size:14px}.sg-notice-inner{padding:9px 48px 9px 16px;text-align:left}}
</style>
<div class="sg-notice" id="sg-notice" role="note" aria-label="공지" data-id="<?php echo $id; ?>" data-end="<?php echo $end; ?>" hidden>
	<div class="sg-notice-inner">
		<p><?php echo wp_kses( SG_NOTICE_HTML, array( 'strong' => array(), 'a' => array( 'href' => array() ) ) ); ?></p>
		<button type="button" class="sg-notice-close" aria-label="공지 닫기">×</button>
	</div>
</div>
<script id="sg-notice-js" data-no-optimize="1" data-no-defer="1">
(function(){
	// 브라우저 쪽 2차 차단: 캐시된 옛 페이지라도 종료 시각이 지나면 보이지 않는다.
	var el=document.getElementById('sg-notice');if(!el)return;
	var key='sg-notice-closed-'+el.getAttribute('data-id');
	if(Date.now()>=Number(el.getAttribute('data-end'))*1000)return;
	try{if(localStorage.getItem(key))return;}catch(e){}
	el.hidden=false;
	el.querySelector('.sg-notice-close').addEventListener('click',function(){
		el.hidden=true;
		try{localStorage.setItem(key,'1');}catch(e){}
	});
})();
</script>
	<?php
}
