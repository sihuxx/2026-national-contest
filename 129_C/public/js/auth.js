const users = await fetch("/api/users").then(res => res.json())
let idSame = false
$(".reg-modal form").onsubmit = e => {
    e.preventDefault()
    const pw = $(".reg-modal [name='pw']").value
    const email = $(".reg-modal [name='email']").value
    const phone = $(".reg-modal [name='phone']").value
    $$(".error-msg").forEach(msg => msg.textContent = "")
    if ($$(".reg-modal input").some(i => i.value === "")) { return alert("모든 입력 값은 필수입니다.") }
    if (!/^(?=.*[a-z])*(?=.*\d)(?=.*[^a-z\d\s])\S+$/i.test(pw) || pw.length < 8) { return $(".pw-error-msg").textContent = "비밀번호는 영문과 숫자, 특수문자를 모두 포함하여 8자 이상이어야 합니다." }
    if (!/^\d+$/.test(phone)) { return $(".phone-error-msg").textContent = "전화번호는 숫자만 입력 가능합니다." }
    if (!/.+@.+\..+/.test(email)) { return $(".email-error-msg").textContent = "이메일은 형식에 맞춰서 입력해야 합니다." }
    if (users.find(u => u.email === email)) { return$(".email-error-msg").textContent = "중복된 이메일입니다." }
    if (!idSame) { return $(".id-error-msg").textContent = "아이디 중복 검사를 진행해주세요." }
    e.target.submit()
}
const id = $(".reg-modal [name='id']")
idSame = false
$(".id-same-btn").onclick = () => {
    if (id.value === "") return alert("아이디를 입력해 주세요.")
    if (users.find(u => u.id === id.value)) {
        alert("사용 불가능한 아이디입니다.")
    } else {
        idSame = true
        alert("사용 가능한 아이디입니다.");
    }
}
id.oninput = e => idSame = false
$(".login-modal form").onsubmit = e => {
    e.preventDefault()
    if ($$(".login-modal input").some(i => i.value === "")) return alert("모든 입력 값은 필수입니다.");
    e.target.submit()
}
$$(".login-btn").forEach(btn => btn.onclick = () => {
    openModal('login-modal')
    closeModal('reg-modal')
})
$$(".reg-btn").forEach(btn => btn.onclick = () => {
    openModal('reg-modal')
    closeModal('login-modal')
})
$(".reg-close-btn").onclick = () => closeModal("reg-modal")
$(".login-close-btn").onclick = () => closeModal("login-modal")
