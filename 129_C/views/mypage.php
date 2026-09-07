<?php
$user = ss();
$pets = db::fetchAll("select * from pets where user_idx = '$user->idx'");
$wishs = db::fetchAll("select * from petsitters where idx in (select petsitter_idx from wishs where user_idx = '$user->idx')");
$today = date("Y-m-d");
$reserves = db::fetchAll("select * from reserves where date > '$today'");
$services = db::fetchAll("select * from services where date > '$today'");
?>

<div class="section-content sub-section">
    <section>
        <div class="title-text">
            <div class="texts">
                <p>마이페이지</p>
                <p>My Page</p>
            </div>
            <div class="lines">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
        </div>
        <!-- 내정보 영역 -->
        <button class="btn" onclick="openModal('pet-add-modal')">반려동물 정보 등록</button>
        <div class="content mypage-content">
            <div class="title-text">
                <div class="texts">
                    <p>내 정보</p>
                    <p>My Information</p>
                </div>
                <div class="lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
            </div>
            <div class="content">
                <div class="profile">
                    <?php if ($user->profile !== null) { ?>
                        <img src="/asset/profile/<?= $user->profile ?>" alt="유저 프로필 이미지" title="유저 프로필 이미지">
                    <?php } ?>
                    <div class="profile-info">
                        <h3>@<?= $user->id ?></h3>
                        <p>이름: <strong><?= $user->name ?></strong></p>
                        <p>이메일: <strong><?= $user->email ?></strong></p>
                        <p>전화번호: <strong><?= $user->phone ?></strong></p>
                        <button class="btn" onclick="openModal('myinfo-edit-modal')">내 정보 수정</button>
                    </div>
                </div>
            </div>
            <!-- 반려동물 프로필 영역 -->
            <div class="title-text">
                <div class="texts">
                    <p>반려동물 프로필</p>
                    <p>Pet Profile</p>
                </div>
                <div class="lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
            </div>
            <div class="content">
                <div class="pet-grid">
                    <?php foreach ($pets as $pet) { ?>
                        <div class="pet-item">
                            <img src="/asset/pet/<?= $pet->image ?>" alt="반려동물 프로필 이미지" title="반려동물 프로필 이미지">
                            <div class="pet-info">
                                <h3><?= $pet->name ?></h3>
                                <div class="pet-info-grid">
                                    <p>종류: <?= $pet->type ?></p>
                                    <p>품종: <?= $pet->breed ?></p>
                                    <p>나이: <?= $pet->age ?></p>
                                    <p>성별: <?= $pet->gender ?></p>
                                    <p>특이사항: <?= $pet->point ?></p>
                                </div>
                                <button class="btn" onclick="openModal('pet-edit-modal-<?= $pet->idx ?>')">반려동물 정보 수정</button>
                            </div>
                        </div>


                        <!-- 반려동물 정보 수정 모달 -->
                        <div class="modal pet-edit-modal pet-edit-modal-<?= $pet->idx ?>">
                            <div class="default-content">
                                <h3>반려동물 정보 수정</h3>
                                <form action="/petEdit" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="idx" value="<?= $pet->idx ?>">
                                    <img src="/asset/pet/<?= $pet->image ?>" alt="반려동물 이미지" title="반려동물 이미지">
                                    <label>사진 <input type="file" name="image"></label>
                                    <label>이름 <input type="text" value="<?= $pet->name ?>" name="name" placeholder="이름을 입력해 주세요."></label>
                                    <label>종류 <input type="text" value="<?= $pet->type ?>" name="type" placeholder="종류을 입력해 주세요."></label>
                                    <label>품종 <input type="text" value="<?= $pet->breed ?>" name="breed" placeholder="품종을 입력해 주세요."></label>
                                    <label>나이 <input type="number" value="<?= $pet->age ?>" name="age" placeholder="나이을 입력해 주세요."></label>
                                    <label>성별 <input type="text" value="<?= $pet->gender ?>" name="gender" placeholder="성별을 입력해 주세요."></label>
                                    <label>특이사항 <textarea name="point" placeholder="특이사항을 입력해 주세요."><?= $pet->point ?></textarea></label>
                                    <div class="btns">
                                        <button>등록</button>
                                        <button type="button" onclick="closeModal('pet-edit-modal-<?= $pet->idx ?>')">닫기</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!-- 찜한 펫시터 영역 -->
            <div class="title-text">
                <div class="texts">
                    <p>찜한 펫시터</p>
                    <p>Wish Petsitter</p>
                </div>
                <div class="lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
            </div>
            <div class="content">
                <div class="petsiiter-content">
                    <?php foreach($wishs as $wish) { 
                        $tags = explode(",", $wish->tags);
                        ?>
                        <div class="petsiiter-item">
                        <div class="img-box">
                            <span class="badge">예약 가능</span>
                            <img src="./asset/C모듈_선수제공파일/images/<?= $wish->profile ?>" alt="펫시터 이미지 1" title="펫시터 이미지 1" draggable="false">
                        </div>
                        <div class="petsitter-info">
                            <h3><?= $wish->name ?></h3>
                            <div class="info"><strong><?= $wish->region ?></strong> · ★ <strong><?= $wish->rating ?></strong>(<?= $wish->name ?>) · 재계약률
                                <strong><?= $wish->recontractRate ?>%</strong>
                            </div>
                            <div class="price"><?= number_format($wish->price) ?>원</div>
                            <div class="tags">
                                <?php foreach($tags as $tag) { ?>
                                    <div class="tag">#<?= $tag ?></div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="title-text">
                <div class="texts">
                    <p>펫시터 예약</p>
                    <p>Petsitter Reservation</p>
                </div>
                <div class="lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
            </div>
            <div class="content">
                <table class="table">
                    <thead>
                        <th>이름</th>
                        <th>반려동물 종류</th>
                        <th>예약날짜</th>
                        <th>요청 사항</th>
                        <th>관리</th>
                    </thead>
                    <tbody>
                        <?php foreach ($reserves as $reserve) { ?>
                            <tr>
                                <td><?= $reserve->name ?></td>
                                <td><?= $reserve->type ?></td>
                                <td><?= $reserve->date ?></td>
                                <td><?= $reserve->request ?></td>
                                <td><button class="btn" onclick="openModal('reserve-cancel-modal-<?= $reserve->idx ?>')">취소</button></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="title-text">
                <div class="texts">
                    <p>돌봄 서비스 신청 내역</p>
                    <p>Care Service</p>
                </div>
                <div class="lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
            </div>
            <div class="content">
                <table class="table">
                    <thead>
                        <th>이름</th>
                        <th>반려동물 종류</th>
                        <th>요청 서비스</th>
                        <th>예약날짜</th>
                        <th>요청 사항</th>
                        <th>관리</th>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service) { ?>
                            <tr>
                                <td><?= $service->name ?></td>
                                <td><?= $service->type ?></td>
                                <td><?= $service->service ?></td>
                                <td><?= $service->date ?></td>
                                <td><?= $service->request ?></td>
                                <td><button class="btn" onclick="openModal('service-cancel-modal-<?= $service->idx ?>')">취소</button></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal pet-add-modal">
    <div class="default-content">
        <h3>반려동물 정보 등록</h3>
        <form action="/petAdd" method="post" enctype="multipart/form-data">
            <label>사진 <input type="file" name="image"></label>
            <label>이름 <input type="text" name="name" placeholder="이름을 입력해 주세요."></label>
            <label>종류 <input type="text" name="type" placeholder="종류을 입력해 주세요."></label>
            <label>품종 <input type="text" name="breed" placeholder="품종을 입력해 주세요."></label>
            <label>나이 <input type="number" name="age" placeholder="나이를 입력해 주세요."></label>
            <label>성별 <input type="text" name="gender" placeholder="성별을 입력해 주세요."></label>
            <label>특이사항 <textarea name="point" placeholder="특이사항을 입력해 주세요."></textarea></label>
            <div class="btns">
                <button>등록</button>
                <button type="button" onclick="closeModal('pet-add-modal')">닫기</button>
            </div>
        </form>
    </div>
</div>

<div class="modal myinfo-edit-modal">
    <div class="default-content">
        <h3>내 정보 수정</h3>
        <form action="/myInfoEdit" method="post" enctype="multipart/form-data">
            <?php if ($user->profile) { ?>
                <img src="/asset/profile/<?= $user->profile ?>" alt="프로필 이미지" title="프로필 이미지">
            <?php } ?>
            <label>프로필 <input type="file" name="profile"></label>
            <label>아이디 <input type="text" name="id" placeholder="아이디를 입력해 주세요."></label>
            <label>이름 <input type="text" name="name" placeholder="이름을 입력해 주세요."></label>
            <label>이메일 <input type="text" name="email" placeholder="이메일을 입력해 주세요."></label>
            <label>전화번호 <input type="text" name="phone" placeholder="전화번호를 입력해 주세요."></label>
            <div class="btns">
                <button>수정</button>
                <button type="button" onclick="closeModal('myinfo-edit-modal')">닫기</button>
            </div>
        </form>
    </div>
</div>
<?php foreach ($reserves as $reserve) { ?>
    <div class="modal reserve-cancel-modal-<?= $reserve->idx ?>">
        <div class="default-content">
            <h3>펫시터 예약 취소</h3>
            <form action="/cancel" method="post" >
                <input type="hidden" name="table" value="reserves">
                <input type="hidden" name="idx" value="<?= $reserve->idx ?>">
                <label>취소 사유 <textarea name="reason" placeholder="취소 사유를 입력해주세요."></textarea></label>
                <div class="btns">
                    <button>취소</button>
                    <button type="button" onclick="closeModal('reserve-cancel-modal-<?= $reserve->idx ?>')">닫기</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>
<?php foreach ($services as $service) { ?>
    <div class="modal service-cancel-modal-<?= $service->idx ?>">
        <div class="default-content">
            <h3>돌봄 서비스 신청 취소</h3>
            <form action="/cancel" method="post">
                <input type="hidden" name="table" value="services">
                <input type="hidden" name="idx" value="<?= $service->idx ?>">
                <label>취소 사유 <textarea name="reason" placeholder="취소 사유를 입력해주세요."></textarea></label>
                <div class="btns">
                    <button>취소</button>
                    <button type="button" onclick="closeModal('service-cancel-modal-<?= $service->idx ?>')">닫기</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>