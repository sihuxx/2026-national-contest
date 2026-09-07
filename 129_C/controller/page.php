<?php
// 링크 이동
get("/", function () {
    views("main");
});
get("/sub", function () {
    views("sub");
});
get("/all", function () {
    views("petsitter/all");
});
get("/pop", function () {
    views("petsitter/pop");
});
get("/apply", function () {
    if (!ss()) move("/", "로그인 후 이용해 주세요.");
    views("apply");
});
get("/service", function () {
    if (!ss()) move("/", "로그인 후 이용해 주세요.");
    views("service");
});
get("/reserve/{idx}", function ($idx) {
    if (!ss()) back("로그인 후 이용해 주세요.");
    views("reserve", ["idx" => $idx]);
});
get("/mypage", function () {
    if (!ss()) move("/", "로그인 후 이용해 주세요.");
    views("mypage");
});
get("/admin", function () {
    if (!ss() || ss()->isAdmin == 0) back("관리자 페이지입니다.");
    views("admin/admin");
});
get("/petAdmin", function () {
    if (!ss() || ss()->isAdmin == 0) back("관리자 페이지입니다.");
    views("admin/pet");
});
get("/api/users", function () {
    echo json_encode(db::fetchAll("select * from users"));
});
// 회원가입 & 로그인 & 로그아웃
post('/reg', function () {
    extract($_POST);
    if (db::fetch("select * from users where id = '$id'")) {
        back("중복된 아이디입니다.");
    } else {
        db::exec("insert into users (id,pw,name,phone,email) values ('$id','$pw','$name','$phone','$email')");
        move("/", "회원가입이 완료되었습니다");
    }
});
post("/login", function () {
    extract($_POST);
    $user = db::fetch("select * from users where id = '$id'");
    $token = bin2hex(random_bytes(32));
    if ($user->ban !== null) back("{$user->ban}부터 활동 가능합니다.");
    if ($user && $user->pw == $pw) {
        db::exec("update users set login_token = '$token' where idx = '$user->idx'");
        $user = db::fetch("select * from users where idx = '$user->idx'");
        $_SESSION["ss"] = $user;
        move("/", "로그인이 완료되었습니다.");
    } else {
        back("아이디 또는 비밀번호가 일치하지 않습니다");
    }
});
get("/logout", function () {
    $user = ss();
    if ($user) {
        db::exec("update users set login_token =null where idx= '$user->idx' and login_token ='$user->login_token'");
    }
    session_destroy();
    move("/", "로그아웃 되었습니다.");
});
get("/api/petsitters", function () {
    echo json_encode(db::fetchAll("select * from petsitters"));
});
get("/api/popPetsitters", function () {
    echo json_encode(db::fetchAll("select * from petsitters where rating >= 4.5 and reviewCount >= 100"));
});
// 찜하기
get("/wish/{idx}", function ($idx) {
    $user = ss();
    if (!$user) back("로그인 후 이용해 주세요.");
    db::exec("insert into wishs (user_idx, petsitter_idx) values ('$user->idx', '$idx')");
    move("/", "관심 펫시터로 등록하였습니다.");
});
// 지원하기
post("/apply", function () {
    extract($_POST);
    $user = ss();
    db::exec("insert into applys ( name, age, phone, region, skills, motive, price, type, tags, user_idx ) values ( '$name', '$age', '$phone', '$region', '$skills', '$motive', '$price', '$type', '$tags', '$user->idx')");
    move("/", "펫시터 지원이 완료되었습니다.");
});
// 예약하기
post("/reserve", function () {
    extract($_POST);
    $user = ss();
    if (db::fetch("select * from reserves where petsitter_idx = '$idx' and date = '$date'")) back("이미 예약된 날짜입니다.");
    db::exec("insert into reserves ( name, phone, type, date, request, user_idx, petsitter_idx) values ( '$name', '$phone', '$type', '$date', '$request', '$user->idx', '$idx')");;
    move("/", "펫시터 예약이 완료되었습니다.");
});
post('/service', function () {
    extract($_POST);
    $user = ss();
    db::exec("insert into services ( name, phone, type, service, date, request, user_idx) values ( '$name', '$phone', '$type', '$service', '$date', '$request', '$user->idx')");
    move("/", "돌봄 서비스 신청이 완료되었습니다.");
});
post("/petAdd", function () {
    extract($_POST);
    $file = $_FILES["image"];
    $user = ss();
    $image = time() . $file["name"];
    move_uploaded_file($file["tmp_name"], "./asset/pet/$image");
    db::exec("insert into pets( image, name, type, breed, age, gender, point, user_idx) values ( '$image', '$name', '$type', '$breed', '$age', '$gender', '$point', '$user->idx')");
    move('/mypage', "반려동물 정보가 추가되었습니다.");
});
post("/petEdit", function () {
    extract($_POST);
    $file = $_FILES["image"];
    if ($file["name"]) {
        $image = time() . $file["name"];
        move_uploaded_file($file["tmp_name"], "./asset/pet/$image");
        db::exec("update pets set image = '$image', name ='$name',type ='$type',breed ='$breed',age ='$age',gender ='$gender',point ='$point' where idx = '$idx'");
    } else {
        db::exec("update pets set  name ='$name',type ='$type',breed ='$breed',age ='$age',gender ='$gender',point ='$point' where idx = '$idx'");
    }
    move('/mypage', "반려동물 정보가 수정되었습니다.");
});
post("/myInfoEdit", function () {
    extract($_POST);
    $user = ss();
    $file = $_FILES["profile"];
    if ($file["name"]) {
        $profile = time() . $_FILES["name"];
        move_uploaded_file($file['tmp_name'], "./asset/profile/$profile");
        db::exec("update users set id = '$id',name = '$name',phone = '$phone',email = '$email',profile = '$profile' where idx = '$user->idx'");
    } else {
        db::exec("update users set id = '$id',name = '$name',phone = '$phone',email = '$email' where idx = '$user->idx'");
    }
    move("/mypage", "내 정보가 수정되었습니다.");
});
post("/cancel", function () {
    extract($_POST);
    db::exec("delete from $table where idx = '$idx'");
    move("/mypage", "취소가 완료되었습니다.");
});
post("/ban", function () {
    extract($_POST);
    $date = date("Y-m-d", strtotime("+ {$day} day"));
    db::exec("update users set ban = '$date' where idx = '$idx'");
    move('/admin', "해당 회원이 {$date}까지 이용금지 되었습니다.");
});
post("/userDelete", function () {
    extract($_POST);
    db::exec("delete from users where idx = '$idx'");
    move("/admin", "회원이 삭제되었습니다.");
});
get("/reserveCancel/{idx}", function ($idx) {
    if (!ss() || ss()->isAdmin == 0) back("관리자만 이용할 수 있는 기능입니다.");
    db::exec("delete from reserves where idx = '$idx'");
    move("/admin", "취소가 완료되었습니다.");
});
get("/serviceCancel/{idx}", function ($idx) {
    if (!ss() || ss()->isAdmin == 0) back("관리자만 이용할 수 있는 기능입니다.");
    db::exec("delete from services where idx = '$idx'");
    move("/admin", "취소가 완료되었습니다.");
});
post("/applyAccept", function () {
    extract($_POST);
    $apply = db::fetch("select * from applys where idx = '$apply_idx'");
    $apply_user = db::fetch("select * from users where idx = '$user_idx'");
    db::exec("insert into petsitters (name, region, petType, price, available, profile, tags) values ( '$apply->name', '$apply->region', '$apply->type', '$apply->price', 1, '$apply_user->profile', '$apply->tags')");
    db::exec("update applys set accept = now() where idx = '$apply_idx'");
    move("/petAdmin", "승인이 완료되었습니다.");
});
post("/applyReject", function () {
    extract($_POST);
    db::exec("update applys set reject = now() where idx = '$apply_idx'");
    move('/petAdmin', "거절이 완료되었습니다.");
});
get("/api/toast", function () {
    $user = ss();
    if (!$user) echo json_encode(["msg" => null]);
    $accept = db::fetch("select * from applys where user_idx = '$user->idx' and accept > now() - interval 3 second");
    $reject = db::fetch("select * from applys where user_idx = '$user->idx' and reject > now() - interval 3 second");
    if ($accept) echo json_encode(["msg" => "승인이 완료되었습니다."]);
    else if ($reject) echo json_encode(["msg" => "거절이 완료되었습니다."]);
    else echo json_encode(["msg" => null]);
});