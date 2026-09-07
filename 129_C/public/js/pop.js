const petsitters = await fetch("/api/popPetsitters").then(res => res.json())
// 태그 배열
const tags = ["소형견", "약 먹이기", "대형견", "산책", "소동물", "위탁돌봄", "24시간 케어", "병원동행", "노령견 케어", "특수케어", "고양이", "방문돌봄", "실내놀이", "실내 흡연 없음", "다른 반려동물 없음","마당 있음","대형견 가능","의료 케어"]
const realTags = [...new Set(petsitters.flatMap(p => p.tags.split(",")))]
// 현재 펫시터 탭 상태
let state = { type: "전체", sort:"리뷰순", tags: new Set() }

// 렌더링 함수
function render() {
    let filtered = [...petsitters]
        .filter(p => state.type === "전체" || p.petType === state.type)
        .filter(p => [...state.tags].every(t => p.tags.split(',').includes(t)))
    if (state.sort === "리뷰순") filtered.sort((a, b) => b.reviewCount - a.reviewCount)
    if (state.sort === "평점순") filtered.sort((a, b) => b.rating - a.rating)
    $('.count').textContent = filtered.length

    $(".petsiiter-content").innerHTML = filtered.map(p => `<div class="petsiiter-item ${p.available ? "" : 'disabled'}">
        <div class="img-box">
            <div class="badges">
            <span class="badge">예약 ${p.available ? "가능" : "불가능"}</span></div>
            ${p.rating >= 4.5 && p.reviewCount >= 100 ? "<span class='badge pop'>인기 펫시터</span>" : ""}
            <img src="/asset/C모듈_선수제공파일/images/${p.profile}" alt="펫시터 이미지 ${p.profile}" title="펫시터 이미지 ${p.profile}" draggable="false">
        </div>
        <div class="petsitter-info">
            <h3>${p.name}</h3>
            <div class="info"><strong>${p.region}</strong> · ★ <strong>${p.rating}</strong>(${p.reviewCount}) · 재계약률
                <strong>${p.recontractRate}%</strong></div>
            <div class="price">${p.price.toLocaleString()}원</div>
            <div class="tags">
            ${p.tags.split(',').map(p => `<div class="tag">#${p}</div>`).join("")}
            </div>
        </div>
        <div class="btns">
            <a href="/reserve/${p.idx}">예약하기</a>
            <a href="/wish/${p.idx}">찜하기</a>
        </div>
                </div>`).join("")

    $(".tags-tab-menu").innerHTML = tags.map(t => `  <div class="tag ${state.tags.has(t) ? "active" : ""}" data-tag="${t}">#${t}</div>`).join("")

    // 태그 메뉴 클릭 이벤트
    $$(".tags-tab-menu .tag").forEach(tab => tab.onclick = () => {
        const tag = tab.dataset.tag
        state.tags.has(tag) ? state.tags.delete(tag) : state.tags.add(tag)
        render()
    })
}

$$(".type-tab-nav .tab").forEach(tab => tab.onclick = () => {
    $$(".type-tab-nav .tab").forEach(tabs=>tabs.classList.remove('active'))
    tab.classList.add('active')
    state.type = tab.textContent 
    render()
})
$(".sort-select").onchange = e => {
    state.sort = e.target.value
    render()
}

// 렌더링
render()