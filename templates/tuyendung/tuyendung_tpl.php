<!-- 1. Hero Banner Tuyển dụng -->
<section class="career-hero">
    <div class="career-hero-inner">
        <span class="career-eyebrow">TUYỂN DỤNG SOTA GIA LAI</span>
        <h1 class="career-hero-title">GIA NHẬP SOTA &mdash; <span>CÙNG KIẾN TẠO TƯƠNG LAI SỐ</span></h1>
        <p class="career-hero-desc">
            SOTA là nơi những bạn trẻ sáng tạo, nhiệt huyết tìm thấy môi trường để bứt phá. Chúng tôi không chỉ tuyển nhân sự &mdash; chúng tôi tìm đồng đội cùng xây dựng giải pháp số cho doanh nghiệp Việt.
        </p>

        <div class="career-stats">
            <div class="career-stat-item">
                <strong>10+</strong>
                <span>Năm hoạt động</span>
            </div>
            <div class="career-stat-item">
                <strong>11.000+</strong>
                <span>Khách hàng tin dùng</span>
            </div>
            <div class="career-stat-item">
                <strong>50+</strong>
                <span>Nhân sự tài năng</span>
            </div>
            <div class="career-stat-item">
                <strong>26T</strong>
                <span>Độ tuổi trung bình</span>
            </div>
        </div>

        <div class="career-hero-actions">
            <a href="#apply-form" class="career-btn-gold">Ứng tuyển ngay</a>
            <a href="#jobs-list" class="career-btn-outline">Xem vị trí tuyển dụng</a>
        </div>
    </div>
</section>

<!-- 2. Đội ngũ SOTA -->
<section class="career-section">
    <div class="career-section-head">
        <h2>Đội ngũ SOTA</h2>
        <p>Trẻ, năng động, không ngừng học hỏi &mdash; đây là những người bạn sẽ đồng hành cùng mỗi ngày.</p>
    </div>
    <div class="career-teams-grid">
        <div class="career-team-card">
            <div class="career-team-icon"><i class="fas fa-chess-king"></i></div>
            <h3>Ban điều hành</h3>
            <span>Leadership Team</span>
            <p>Định hướng chiến lược và xây dựng tầm nhìn dài hạn cho SOTA.</p>
        </div>
        <div class="career-team-card">
            <div class="career-team-icon"><i class="fas fa-handshake"></i></div>
            <h3>Team kinh doanh</h3>
            <span>Sales Team</span>
            <p>Tư vấn giải pháp website, marketing &amp; đồng hành tăng trưởng cùng khách hàng.</p>
        </div>
        <div class="career-team-card">
            <div class="career-team-icon"><i class="fas fa-pen-nib"></i></div>
            <h3>Team thiết kế</h3>
            <span>Design Team</span>
            <p>Sáng tạo giao diện UI/UX hiện đại, bộ nhận diện thương hiệu ấn tượng.</p>
        </div>
        <div class="career-team-card">
            <div class="career-team-icon"><i class="fas fa-code"></i></div>
            <h3>Team kỹ thuật</h3>
            <span>Tech Team</span>
            <p>Phát triển hệ thống web, tối ưu tốc độ, bảo mật và vận hành ổn định 24/7.</p>
        </div>
        <div class="career-team-card">
            <div class="career-team-icon"><i class="fas fa-bullhorn"></i></div>
            <h3>Team marketing</h3>
            <span>Marketing Team</span>
            <p>Triển khai chiến dịch SEO, Ads, Content đa kênh bứt phá doanh thu.</p>
        </div>
    </div>
</section>

<!-- 3. Các vị trí đang tuyển dụng -->
<section class="career-section" id="jobs-list">
    <div class="career-section-head">
        <h2>Các vị trí đang tuyển dụng</h2>
        <p>Chọn vị trí phù hợp với năng lực của bạn để xem mô tả chi tiết hoặc ứng tuyển nhanh trong 2 phút.</p>
    </div>

    <?php if (!empty($job_lists)) { ?>
        <div class="subpage-filter-pills career-filter-bar" role="tablist" aria-label="Lọc nhóm vị trí">
            <button type="button" class="filter-pill is-active" data-job-filter="all">Tất cả (<?= count($jobs_all) ?>)</button>
            <?php foreach ($job_lists as $jl) {
                $cnt = isset($jobs_by_list[(int)$jl['id']]) ? count($jobs_by_list[(int)$jl['id']]) : 0;
            ?>
                <button type="button" class="filter-pill" data-job-filter="group-<?= (int)$jl['id'] ?>">
                    <?= htmlspecialchars($jl['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?> (<?= $cnt ?>)
                </button>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if (!empty($job_lists)) { ?>
        <?php foreach ($job_lists as $jl) {
            $lid = (int)$jl['id'];
            $groupJobs = $jobs_by_list[$lid] ?? array();
            if (empty($groupJobs)) continue;
        ?>
            <div class="career-group-block" data-job-group="group-<?= $lid ?>">
                <h3 class="career-group-title"><?= htmlspecialchars($jl['ten' . $lang], ENT_QUOTES, 'UTF-8', false) ?></h3>
                <div class="career-jobs-grid">
                    <?php foreach ($groupJobs as $job) {
                        $jopt = (!empty($job['options'])) ? json_decode($job['options'], true) : array();
                        $hinhthuc = !empty($jopt['hinhthuc']) ? $jopt['hinhthuc'] : 'Full-time';
                        $thunhap = !empty($jopt['thunhap']) ? $jopt['thunhap'] : 'Thỏa thuận';
                        $jobName = $job['ten' . $lang];
                    ?>
                        <article class="career-job-card">
                            <div class="career-job-top">
                                <span class="career-job-icon"><i class="fas fa-briefcase"></i></span>
                                <div class="career-job-tags">
                                    <span class="career-tag"><?= htmlspecialchars($hinhthuc, ENT_QUOTES, 'UTF-8', false) ?></span>
                                    <span class="career-tag is-gold"><?= htmlspecialchars($thunhap, ENT_QUOTES, 'UTF-8', false) ?></span>
                                </div>
                            </div>
                            <h4 class="career-job-title">
                                <a href="<?= $job[$sluglang] ?>" title="<?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?></a>
                            </h4>
                            <p class="career-job-desc"><?= htmlspecialchars(strip_tags(htmlspecialchars_decode($job['mota' . $lang])), ENT_QUOTES, 'UTF-8', false) ?></p>
                            <div class="career-job-actions">
                                <button type="button" class="career-apply-trigger" data-apply-job="<?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?>">Ứng tuyển ngay</button>
                                <a class="career-detail-link" href="<?= $job[$sluglang] ?>">Chi tiết &rarr;</a>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    <?php } elseif (!empty($jobs_all)) { ?>
        <div class="career-jobs-grid">
            <?php foreach ($jobs_all as $job) {
                $jobName = $job['ten' . $lang];
            ?>
                <article class="career-job-card">
                    <h4 class="career-job-title"><a href="<?= $job[$sluglang] ?>"><?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?></a></h4>
                    <p class="career-job-desc"><?= htmlspecialchars(strip_tags(htmlspecialchars_decode($job['mota' . $lang])), ENT_QUOTES, 'UTF-8', false) ?></p>
                    <div class="career-job-actions">
                        <button type="button" class="career-apply-trigger" data-apply-job="<?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?>">Ứng tuyển ngay</button>
                        <a class="career-detail-link" href="<?= $job[$sluglang] ?>">Chi tiết &rarr;</a>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="alert alert-warning">Hiện chưa có vị trí tuyển dụng nào được mở.</div>
    <?php } ?>
</section>

<!-- 4. Quyền lợi khi làm việc tại SOTA -->
<section class="career-section">
    <div class="career-section-head">
        <h2>Quyền lợi khi làm việc tại SOTA</h2>
        <p>Môi trường minh bạch, ghi nhận xứng đáng và luôn tạo điều kiện để bạn phát triển sự nghiệp.</p>
    </div>
    <div class="career-benefits-grid">
        <div class="career-benefit-card">
            <span class="career-benefit-num">01</span>
            <h3>Thu nhập hấp dẫn</h3>
            <p>Lương cứng + hoa hồng không giới hạn. Review định kỳ và thưởng hiệu suất theo quý/năm.</p>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">02</span>
            <h3>Chế độ rõ ràng</h3>
            <p>BHXH, BHYT đầy đủ, hợp đồng minh bạch, nghỉ phép năm và thưởng lễ Tết theo quy định.</p>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">03</span>
            <h3>Team &amp; Party</h3>
            <p>Teambuilding định kỳ, tiệc cuối năm, sinh nhật, các hoạt động gắn kết đội nhóm.</p>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">04</span>
            <h3>Học hỏi không giới hạn</h3>
            <p>Chương trình đào tạo nội bộ, chia sẻ kiến thức thực chiến, mentor 1-1 từ senior.</p>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">05</span>
            <h3>Lộ trình thăng tiến</h3>
            <p>Cơ hội lên Team Lead, Quản lý trong 6&ndash;12 tháng nếu đạt kết quả tốt và chủ động.</p>
        </div>
    </div>
</section>

<!-- 5. Văn hóa SOTA -->
<section class="career-culture-band">
    <div class="career-section-head is-dark">
        <h2>Văn hóa SOTA</h2>
        <p>3 giá trị cốt lõi định hình cách chúng tôi làm việc và phát triển mỗi ngày.</p>
    </div>
    <div class="career-culture-grid">
        <div class="career-culture-card">
            <span>TINH THẦN</span>
            <h3>Kết quả là thước đo duy nhất</h3>
            <p>Mọi nỗ lực đều hướng đến giá trị thực tế cho khách hàng và doanh nghiệp.</p>
        </div>
        <div class="career-culture-card">
            <span>TẬN TÂM</span>
            <h3>Đồng hành trong từng bước</h3>
            <p>Tận tâm với công việc, trách nhiệm với đồng đội và khách hàng trong mọi dự án.</p>
        </div>
        <div class="career-culture-card">
            <span>TỐC ĐỘ</span>
            <h3>Luôn sẵn sàng, mọi lúc</h3>
            <p>Tinh thần linh hoạt, công cụ hiện đại, hỗ trợ 24/7 để bạn làm việc hiệu quả nhất.</p>
        </div>
    </div>
</section>

<!-- 6. Đăng ký ứng tuyển -->
<section class="career-section" id="apply-form">
    <div class="career-section-head">
        <h2>Đăng ký ứng tuyển</h2>
        <p>Điền form ứng tuyển bên dưới hoặc liên hệ trực tiếp bộ phận nhân sự &mdash; chúng tôi sẽ phản hồi trong vòng 24 giờ.</p>
    </div>

    <div class="career-apply-wrap">
        <div class="career-apply-info">
            <div class="career-apply-badge"><i class="fas fa-bolt"></i> Phản hồi nhanh trong 24h</div>
            <h3>Ứng tuyển trực tiếp tại SOTA Gia Lai</h3>
            <p>Chuẩn bị sẵn CV (PDF/DOCX) hoặc để lại thông tin cơ bản, đội ngũ nhân sự sẽ liên hệ trao đổi lịch phỏng vấn sớm nhất.</p>

            <ul class="career-contact-list">
                <li>
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <strong>Hotline tuyển dụng</strong>
                        <span><?= !empty($optsetting['hotline']) ? htmlspecialchars($optsetting['hotline'], ENT_QUOTES, 'UTF-8', false) : '0961.72.73.79' ?></span>
                    </div>
                </li>
                <li>
                    <i class="fas fa-envelope"></i>
                    <div>
                        <strong>Email nhận hồ sơ</strong>
                        <span><?= !empty($optsetting['email']) ? htmlspecialchars($optsetting['email'], ENT_QUOTES, 'UTF-8', false) : 'info@sotagroup.vn' ?></span>
                    </div>
                </li>
                <li>
                    <i class="fas fa-clock"></i>
                    <div>
                        <strong>Thời gian làm việc</strong>
                        <span>Thứ 2 &ndash; Thứ 7 (08:00 &ndash; 17:30)</span>
                    </div>
                </li>
                <li>
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>Văn phòng làm việc</strong>
                        <span><?= !empty($optsetting['diachi']) ? htmlspecialchars($optsetting['diachi'], ENT_QUOTES, 'UTF-8', false) : 'Gia Lai &amp; TP. Hồ Chí Minh' ?></span>
                    </div>
                </li>
            </ul>
        </div>

        <form id="career-apply-form" class="career-apply-form" enctype="multipart/form-data">
            <div class="career-form-row">
                <div class="career-field">
                    <label for="ut-ten">Họ và tên *</label>
                    <input id="ut-ten" name="ten" type="text" placeholder="Nguyễn Văn A" required>
                </div>
                <div class="career-field">
                    <label for="ut-dienthoai">Số điện thoại *</label>
                    <input id="ut-dienthoai" name="dienthoai" type="tel" placeholder="09xx xxx xxx" required>
                </div>
            </div>

            <div class="career-form-row">
                <div class="career-field">
                    <label for="ut-email">Email *</label>
                    <input id="ut-email" name="email" type="email" placeholder="email@gmail.com" required>
                </div>
                <div class="career-field">
                    <label for="ut-vitri">Vị trí ứng tuyển *</label>
                    <select id="ut-vitri" name="chude" required>
                        <option value="">-- Chọn vị trí --</option>
                        <?php foreach ($jobs_all as $job) {
                            $jn = $job['ten' . $lang];
                        ?>
                            <option value="<?= htmlspecialchars($jn, ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($jn, ENT_QUOTES, 'UTF-8', false) ?></option>
                        <?php } ?>
                        <option value="Vị trí khác">Vị trí khác</option>
                    </select>
                </div>
            </div>

            <div class="career-field">
                <label for="ut-noidung">Giới thiệu bản thân (tùy chọn)</label>
                <textarea id="ut-noidung" name="noidung" rows="3" placeholder="Bạn có kinh nghiệm gì? Tại sao bạn muốn gia nhập SOTA?"></textarea>
            </div>

            <div class="career-field">
                <label for="ut-cv">Hồ sơ ứng tuyển (PDF / Word / Ảnh, tối đa 5MB)</label>
                <input id="ut-cv" name="cv_file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="career-file-input">
            </div>

            <div id="career-form-feedback" class="career-form-feedback" aria-live="polite"></div>

            <button type="submit" id="career-submit-btn" class="career-submit-btn">Gửi đăng ký ứng tuyển</button>
        </form>
    </div>
</section>

<script>
(function () {
    // 1. Filter jobs by group
    var filterBtns = document.querySelectorAll('[data-job-filter]');
    var jobGroups = document.querySelectorAll('[data-job-group]');
    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-job-filter');
            filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
            jobGroups.forEach(function (g) {
                if (target === 'all' || g.getAttribute('data-job-group') === target) {
                    g.style.display = '';
                } else {
                    g.style.display = 'none';
                }
            });
        });
    });

    // 2. Click "Ứng tuyển ngay" -> pre-select position & scroll to form
    var selectEl = document.getElementById('ut-vitri');
    var formEl = document.getElementById('career-apply-form');
    document.querySelectorAll('[data-apply-job]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var jobName = btn.getAttribute('data-apply-job');
            if (selectEl && jobName) {
                selectEl.value = jobName;
            }
            var targetEl = document.getElementById('apply-form');
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // 3. Submit application via AJAX
    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('career-submit-btn');
            var feedback = document.getElementById('career-form-feedback');
            var fd = new FormData(formEl);

            btn.disabled = true;
            btn.textContent = 'Đang gửi hồ sơ...';
            feedback.className = 'career-form-feedback';
            feedback.textContent = '';

            fetch('ajax/ajax_ungtuyen.php', {
                method: 'POST',
                body: fd
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                feedback.textContent = res.message || 'Đã xử lý xong.';
                feedback.className = 'career-form-feedback ' + (res.ok ? 'is-success' : 'is-error');
                if (res.ok) {
                    formEl.reset();
                }
            })
            .catch(function () {
                feedback.textContent = 'Có lỗi kết nối. Vui lòng thử lại sau.';
                feedback.className = 'career-form-feedback is-error';
            })
            .finally(function () {
                btn.disabled = false;
                btn.textContent = 'Gửi đăng ký ứng tuyển';
            });
        });
    }
})();
</script>
