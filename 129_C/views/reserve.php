<div class="section-content">
    <div class="title-text">
        <!-- 타이틀 텍스트 -->
        <div class="texts">
            <p>예약하기</p>
            <p>Reservation</p>
        </div>
        <div class="lines">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
    </div>
    <div class="content form-content">
        <!-- 폼 도형들 -->
        <div class="form-rects">
            <div class="form-rect-1"></div>
            <div class="form-rect-2"></div>
        </div>
        <div class="form-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <!-- 기본 폼 -->
        <form action="/reserve" method="post" class="form">
            <input type="hidden" name="idx" value="<?= $idx ?>">
            <label>이름 <input type="text" name="name" placeholder="이름을 입력해 주세요."></label>
            <label>전화번호 <input type="text" name="phone" placeholder="전화번호를 입력해 주세요."></label>
            <label>반려동물 종류 <input type="text" name="type" placeholder="반려동물 종류를 입력해 주세요."></label>
            <label>예약 날짜 <input type="date" min="<?= date("Y-m-d") ?>" name="date" placeholder="예약 날짜를 입력해 주세요."></label>
            <label>요청 사항 <div class="text-label">현재 글자 수: <div class="text-length">0</div>자</div> <textarea name="request" placeholder="요청 사항을 입력해 주세요."></textarea></label>
            <button>예약하기</button>
        </form>
    </div>
</div>

<script>
    // 모든 입력 필수
    $(".form").onsubmit = e => {
        e.preventDefault()
        if ($$(".form input,.form textarea").some(i => i.value === "")) return alert("모든 입력 항목은 필수로 입력되어야 합니다.");
        e.target.submit()
    }
    // 실시간 글자 수 체크
    $("[name='request']").oninput = e => {
        textLength(e.target.value)
    }
</script>