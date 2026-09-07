<?php
$applys = db::fetchAll("select * from applys where reject is null and accept is null order by date asc");
?>

<div class="section-content">
    <section>
        <div class="title-text">
            <div class="texts">
                <p>펫시터 지원 관리</p>
                <p>Petsitter Apply Admin</p>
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
                    <th>나이</th>
                    <th>전화번호</th>
                    <th>활동 가능 지역</th>
                    <th>보유 자격증</th>
                    <th>지원 동기</th>
                    <th>돌봄 가능 동물</th>
                    <th>관리</th>
                </thead>
                <tbody>
                    <?php foreach ($applys as $apply) { ?>
                        <tr>
                            <td><?= $apply->name ?></td>
                            <td><?= $apply->age ?></td>
                            <td><?= $apply->phone ?></td>
                            <td><?= $apply->region ?></td>
                            <td><?= $apply->skills ?></td>
                            <td><?= $apply->motive ?></td>
                            <td><?= $apply->type ?></td>
                            <td>
                                <form method="post" class="btns">
                                    <input type="hidden" name="user_idx" value="<?= $apply->user_idx ?>">
                                    <input type="hidden" name="apply_idx" value="<?= $apply->idx ?>">
                                    <button formaction="/applyAccept" class="btn">승인</button>
                                    <button formaction="/applyReject" class="btn delete">거절</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>