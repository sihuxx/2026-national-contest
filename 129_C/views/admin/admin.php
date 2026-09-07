<?php
$reserves = db::fetchAll("select * from reserves order by date asc");
$services = db::fetchAll("select * from services order by date asc");
$users = db::fetchAll("select * from users where isAdmin != 1 order by date asc");
?>

<div class="section-content sub-section">
    <section>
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
                    <th>회원 이름</th>
                    <th>회원 아이디</th>
                    <th>전화번호</th>
                    <th>반려동물 종류</th>
                    <th>예약날짜</th>
                    <th>요청 사항</th>
                    <th>관리</th>
                </thead>
                <tbody>
                    <?php foreach ($reserves as $reserve) {
                        $user = db::fetch("select * from users where idx = '$reserve->user_idx'");
                        ?>
                        <tr>
                            <td><?= $user->name ?></td>
                            <td><?= $user->id ?></td>
                            <td><?= $user->phone ?></td>
                            <td><?= $reserve->type ?></td>
                            <td><?= $reserve->date ?></td>
                            <td><?= $reserve->request ?></td>
                            <td><a class="btn" href="/reserveCancel/<?= $reserve->idx ?>">취소</a></td>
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
                    <th>회원 이름</th>
                    <th>회원 아이디</th>
                    <th>전화번호</th>
                    <th>반려동물 종류</th>
                    <th>요청 서비스</th>
                    <th>예약날짜</th>
                    <th>요청 사항</th>
                    <th>관리</th>
                </thead>
                <tbody>
                    <?php foreach ($services as $service) { 
                        $user = db::fetch("select * from users where idx = '$service->idx'");
                        ?>
                        <tr>
                            <td><?= $user->name ?></td>
                            <td><?= $user->id ?></td>
                            <td><?= $user->phone ?></td>
                            <td><?= $service->type ?></td>
                            <td><?= $service->service ?></td>
                            <td><?= $service->date ?></td>
                            <td><?= $service->request ?></td>
                            <td><a class="btn" href="/serviceCancel/<?= $service->idx ?>">취소</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="title-text">
            <div class="texts">
                <p>회원 관리</p>
                <p>User Admin</p>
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
                    <th>아이디</th>
                    <th>이메일</th>
                    <th>전화번호</th>
                    <th>가입일</th>
                    <th>관리</th>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) { ?>
                        <tr>
                            <td><?= $user->name ?></td>
                            <td><?= $user->id ?></td>
                            <td><?= $user->email ?></td>
                            <td><?= $user->phone ?></td>
                            <td><?= $user->date ?></td>
                            <td>
                                <div class="btns">
                                    <button  onclick="openModal('delete-modal-<?= $user->idx ?>')" class="btn delete">삭제</button>
                                    <button onclick="openModal('ban-modal-<?= $user->idx ?>')" class="btn">이용금지</button>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php foreach ($users as $user) { ?>
    <div class="modal ban-modal-<?= $user->idx ?>">
        <div class="default-content">
            <h3>이용금지</h3>
            <form action="/ban" method="post">
                <input type="hidden" name="idx" value="<?= $user->idx ?>">
                <label>이용금지 기간 <input type="number" name="day" placeholder="이용금지 기간을 입력해 주세요."></label>
                <div class="btns">
                    <button>이용금지</button>
                    <button type="button" onclick="closeModal('ban-modal-<?= $user->idx ?>')">닫기</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<?php foreach ($users as $user) { ?>
    <div class="modal delete-modal-<?= $user->idx ?>">
        <div class="default-content">
            <h3><?= $user->id ?>님 계정을 삭제하시겠습니까?</h3>
            <form action="/userDelete" method="post">
                <input type="hidden" name="idx" value="<?= $user->idx ?>">
                <div class="btns">
                    <button>삭제</button>
                    <button type="button" onclick="closeModal('ban-modal-<?= $user->idx ?>')">닫기</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>