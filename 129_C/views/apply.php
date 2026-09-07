<div class="section-content">
    <div class="title-text">
        <div class="texts">
            <p>펫시터 지원</p>
            <p>Petsitter Apply</p>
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
        <form action="/apply" method="post" class="form">
            <label>이름 <input type="text" name="name" placeholder="이름을 입력해 주세요."></label>
            <label>나이 <input type="number" name="age" placeholder="나이를 입력해 주세요."></label>
            <label>전화번호 <input type="text" name="phone" placeholder="전화번호를 입력해 주세요."></label>
            <label>활동 가능 지역 <input type="text" name="region" placeholder="활동 가능 지역을 입력해 주세요."></label>
            <label>보유 자격증 <input type="text" name="skills" placeholder="보유 자격증을 입력해 주세요."></label>
            <label>지원 동기 <div class="text-label">현재 글자 수: <div class="text-length"></div>자</div> <textarea name="motive" placeholder="지원 동기를 입력해 주세요."></textarea></label>
            <label>가격 <input type="number" name="price" placeholder="가격을 입력해 주세요."></label>
            <!-- 돌봄 가능 동물 선택 필드 -->
            <label>돌봄 가능 동물
                <select name="type">
                    <option value="강아지">강아지</option>
                    <option value="고양이">고양이</option>
                    <option value="소동물">소동물</option>
                    <option value="특수 케어">특수 케어</option>
                </select>
            </label>
            <!-- 태그 선택 필드 -->
            <label>태그
                <input type="hidden" name="tags">
                <div class="tags-grid"></div>
            </label>
            <button>지원하기</button>
        </form>
    </div>
</div>

<script>
    // 모든 입력 필수
    $(".form").onsubmit = e => {
        e.preventDefault()
        if ($$(".form input,.form textarea,.form select").some(i => i.value === "")) return alert("모든 입력 항목은 필수로 입력되어야 합니다.");
        e.target.submit()
    }
    // 실시간 글자 수 체크
    $("[name='motive']").oninput = e => {
        textLength(e.target.value)
    }
    const tagsArr = [ "전체", "소형견", "약 먹이기", "대형견", "산책", "소동물", "위탁돌봄", "24시간 케어", "병원동행", "노령견 케어", "특수케어", "고양이", "방문돌봄", "실내놀이"]
    let tags = new Set();
    function tagRender() {
        $(".tags-grid").innerHTML = tagsArr.map(t => `<div class="tag ${tags.has(t) ? "active" : ""}">${t}</div>`).join("")

        $$(".tags-grid .tag").forEach(tag => tag.onclick = () => {
            if([...tags].length >= 3 && !tags.has(tag.textContent)) return alert("태그는 최대 3개만 입력 가능합니다.");
            tags.has(tag.textContent) ? tags.delete(tag.textContent) : tags.add(tag.textContent)
            $("[name='tags']").value = [...tags].join(",");
            tagRender()
        })
    }
    tagRender()
</script>