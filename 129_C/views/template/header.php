<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>스킬스 펫 케어</title>
<!-- 스타일 선언 -->
<link rel="stylesheet" href="/style.css">
</head>

<body>
<?php
$user = ss();
if($user && db::fetch("select * from users where idx = '$user->idx' and login_token != '$user->login_token'")) {
    move("/logout");
};
?>
<!-- 헤더 영역 -->
<header>
    <div class="inner-content">
        <a href="./index.html" class="logo"><img src="./asset/logo.png" alt="헤더 로고 이미지" title="헤더 로고 이미지"></a>
        <nav>
            <ul>
                <li class="menu">
                    <input type="text" class="focus-trap">
                    <label class="menu-label">사이트 소개 <div class="arrow">▼</div></label>
                    <ul class="sub-menu">
                        <li><a href="./sub.html">서비스 소개</a></li>
                    </ul>
                </li>
                <li class="menu">
                    <input type="text" class="focus-trap">
                    <label class="menu-label">펫시터 <div class="arrow">▼</div></label>
                    <ul class="sub-menu">
                        <li><a href="/all">전체 펫시터</a></li>
                        <li><a href="/pop">인기 펫시터</a></li>
                        <li><a href="/apply">펫시터 지원</a></li>
                        <li><a href="#">예약하기</a></li>
                    </ul>
                </li>
                <li class="menu">
                    <input type="text" class="focus-trap">
                    <label class="menu-label">돌봄 서비스 <div class="arrow">▼</div></label>
                    <ul class="sub-menu">
                        <li><a href="/service">돌봄 서비스</a></li>
                    </ul>
                </li>
                <li class="menu">
                    <input type="text" class="focus-trap">
                    <label class="menu-label">회원 서비스<div class="arrow">▼</div></label>
                    <ul class="sub-menu">
                        <li><a href="/mypage">마이페이지</a></li>
                        <?php if ($user) { ?>
                            <li onclick="alert('이미 가입된 회원입니다.'); location.href= '/'; return"><a href="#">회원가입</a></li>
                        <?php } else { ?>
                            <li><a href="/" class="reg-btn">회원가입</a></li>
                        <?php } ?>
                    </ul>
                </li>
                <li class="menu">
                    <input type="text" class="focus-trap">
                    <label class="menu-label">관리자 <div class="arrow">▼</div></label>
                    <ul class="sub-menu">
                        <li><a href="/petAdmin">펫시터 지원 관리</a></li>
                        <li><a href="/admin">예약/신청 내역, <br> 회원 관리</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div class="link-box">
            <?php if ($user) { ?>
                <p><?= $user->id ?>(<?= $user->name ?>)</p>
                <p>|</p>
                <a href="/logout">로그아웃</a>
            <?php } else { ?>
                <label class="login-btn">로그인</label>
                <p>|</p>
                <a href="#" class="reg-btn">회원가입</a>
            <?php } ?>
        </div>
    </div>
</header>

<!-- 로그인 모달 -->
<label class="modal auth-modal login-modal">
    <div class="modal-content">
        <div class="modal-header">
            <label class="close-btn-rects login-close-btn">
                <div class="close-btn-rect-1"></div>
                <div class="close-btn-rect-2">×</div>
                <div class="close-btn-rect-3"></div>
            </label>
            <div class="auth-title">
                <h1>Sign In</h1>
                <p>/</p>
                <p>로그인</p>
            </div>
            <form action="/login" method="post">
                <label>
                    <div class="field-label">
                        <p>ID</p>
                        <p>/</p>
                        <p>아이디</p>
                    </div>
                    <input type="text" name="id" id="" placeholder="아이디를 입력해주세요.">
                </label>
                <label>
                    <div class="field-label">
                        <p>PW</p>
                        <p>/</p>
                        <p>비밀번호</p>
                    </div>
                    <input type="password" name="pw" id="" placeholder="비밀번호를 입력해주세요.">
                </label>
                <button>Login</button>
                <div class="sns-icons">
                    <div class="sns"><span class="sns-icon"><img src="/asset/icons/sns1.png" alt="회원가입 구글 sns 아이콘 1" title="회원가입 구글 sns 아이콘 1"></span></div>
                    <div class="sns"><span class="sns-icon"><img src="/asset/icons/sns2.png" alt="회원가입 페이스북 sns 아이콘 2" title="회원가입 페이스북 sns 아이콘 2"></span></div>
                    <div class="sns"><span class="sns-icon"><img src="/asset/icons/sns3.png" alt="회원가입 인스타그램 sns 아이콘 3" title="회원가입 인스타그램 sns 아이콘 3"></span></div>
                </div>
                <p class="link">아직 계정이 없으신가요? <a href="#" class="reg-btn">회원가입</a></p>
            </form>
        </div>
    </div>
</label>
<!-- 회원가입 모달 -->
<label class="modal auth-modal reg-modal">
    <div class="modal-content">
        <div class="modal-header">
            <label class="close-btn-rects reg-close-btn">
                <div class="close-btn-rect-1"></div>
                <div class="close-btn-rect-2">×</div>
                <div class="close-btn-rect-3"></div>
            </label>
            <div class="auth-title">
                <h1>Sign Up</h1>
                <p>/</p>
                <p>회원가입</p>
            </div>
            <form action="/reg" method="post">
                <label>
                    <div class="field-label">
                        <p>ID</p>
                        <p>/</p>
                        <p>아이디</p>
                    </div>
                    <div class="label">
                        <input type="text" name="id" id="" placeholder="아이디를 입력해주세요.">
                        <button type="button" class="btn id-same-btn">아이디 중복 확인</button>
                    </div>
                    <div class="error-msg id-error-msg"></div>
                </label>
                <label>
                    <div class="field-label">
                        <p>PW</p>
                        <p>/</p>
                        <p>비밀번호</p>
                    </div>
                    <input type="password" name="pw" id="" placeholder="비밀번호를 입력해주세요.">
                    <div class="error-msg pw-error-msg"></div>
                </label>
                <label>
                    <div class="field-label">
                        <p>NAME</p>
                        <p>/</p>
                        <p>이름</p>
                    </div>
                    <input type="text" name="name" id="" placeholder="이름을 입력해주세요.">
                </label>
                <label>
                    <div class="field-label">
                        <p>PHONE</p>
                        <p>/</p>
                        <p>전화번호</p>
                    </div>
                    <input type="text" name="phone" placeholder="전화번호를 입력해주세요.">
                    <div class="error-msg phone-error-msg"></div>
                </label>
                <label>
                    <div class="field-label">
                        <p>EMAIL</p>
                        <p>/</p>
                        <p>이메일</p>
                    </div>
                    <input type="text" name="email" placeholder="이메일을 입력해주세요.">
                    <div class="error-msg email-error-msg"></div>
                </label>
                <button>Sign Up</button>
                <div class="sns-icons">
                    <div class="sns"><span class="sns-icon"><img src="./asset/icons/sns1.png" alt="회원가입 구글 sns 아이콘 1" title="회원가입 구글 sns 아이콘 1"></span></div>
                    <div class="sns"><span class="sns-icon"><img src="./asset/icons/sns2.png" alt="회원가입 페이스북 sns 아이콘 2" title="회원가입 페이스북 sns 아이콘 2"></span></div>
                    <div class="sns"><span class="sns-icon"><img src="./asset/icons/sns3.png" alt="회원가입 인스타그램 sns 아이콘 3" title="회원가입 인스타그램 sns 아이콘 3"></span></div>
                </div>
                <p class="link">이미 계정이 있으신가요? <a href="#" class="login-btn">로그인</a></p>
            </form>
        </div>
    </div>
</label>
<div class="toast-area"></div>

<script src="/js/lib.js"></script>
<script src="/js/auth.js" type="module"></script>
<script>
    async function toast() {
        const ss = <?= json_encode($user) ?>;
        if(!ss) return;
        const { msg }= await fetch("/api/toast").then(res => res.json());
        if(msg == null) return
        const toast= newEl("div", {
            textContent: msg
        });
        $(".toast-area").append(toast);
        setTimeout(() => toast.remove(), 3000);
    }
    setInterval(() => toast(), 3000);
</script>