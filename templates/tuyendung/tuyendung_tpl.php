<!-- 1. Hero Banner Tuyển dụng (Light Gold-Cream Editorial) -->
<section class="career-hero">
    <div class="career-hero-inner">
        <span class="career-eyebrow">TUYỂN DỤNG SOTA GIA LAI</span>
        <h1 class="career-hero-title">Gia nhập SOTA &mdash; <span>Cùng kiến tạo tương lai số</span></h1>
        <p class="career-hero-desc">
            SOTA là nơi những bạn trẻ sáng tạo, nhiệt huyết tìm thấy môi trường để bứt phá. Chúng tôi không chỉ tuyển nhân sự &mdash; chúng tôi tìm đồng đội cùng xây dựng giải pháp số cho doanh nghiệp Việt.
        </p>

        <div class="career-hero-actions">
            <a href="#jobs-list" class="career-btn-gold">Xem vị trí đang tuyển</a>
            <a href="#apply-form" class="career-btn-outline">Gửi CV ứng tuyển</a>
        </div>
    </div>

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
</section>

<!-- 2. Các vị trí đang tuyển dụng (Đưa lên trước để ứng viên thấy ngay cơ hội) -->
<section class="career-section" id="jobs-list">
    <div class="career-section-head">
        <div>
            <h2>Các vị trí đang tuyển dụng</h2>
            <p>Chọn vị trí phù hợp để xem chi tiết hoặc ứng tuyển nhanh trong 2 phút.</p>
        </div>
    </div>

    <?php if (!empty($jobs_all)) {
        $careerGroups = array();
        if (!empty($job_lists)) {
            foreach ($job_lists as $jl) {
                $lid = (int)$jl['id'];
                if (!empty($jobs_by_list[$lid])) {
                    $careerGroups[] = array(
                        'key' => 'group-' . $lid,
                        'title' => $jl['ten' . $lang],
                        'jobs' => $jobs_by_list[$lid],
                    );
                }
            }
            if (!empty($jobs_by_list[0])) {
                $careerGroups[] = array(
                    'key' => 'group-0',
                    'title' => 'Các vị trí khác',
                    'jobs' => $jobs_by_list[0],
                );
            }
        } else {
            $careerGroups[] = array(
                'key' => 'group-all',
                'title' => '',
                'jobs' => $jobs_all,
            );
        }
    ?>
        <?php if (!empty($job_lists) && !empty($careerGroups)) { ?>
            <div class="subpage-filter-pills career-filter-bar" role="tablist" aria-label="Lọc nhóm vị trí">
                <button type="button" class="filter-pill is-active" data-job-filter="all">Tất cả (<?= count($jobs_all) ?>)</button>
                <?php foreach ($careerGroups as $cg) { ?>
                    <button type="button" class="filter-pill" data-job-filter="<?= htmlspecialchars($cg['key'], ENT_QUOTES, 'UTF-8', false) ?>">
                        <?= htmlspecialchars($cg['title'], ENT_QUOTES, 'UTF-8', false) ?> (<?= count($cg['jobs']) ?>)
                    </button>
                <?php } ?>
            </div>
        <?php } ?>

        <?php foreach ($careerGroups as $cg) { ?>
            <div class="career-group-block" data-job-group="<?= htmlspecialchars($cg['key'], ENT_QUOTES, 'UTF-8', false) ?>">
                <?php if ($cg['title'] !== '') { ?>
                    <h3 class="career-group-title"><?= htmlspecialchars($cg['title'], ENT_QUOTES, 'UTF-8', false) ?></h3>
                <?php } ?>
                <div class="career-jobs-grid">
                    <?php foreach ($cg['jobs'] as $job) {
                        $jopt = (!empty($job['options'])) ? json_decode($job['options'], true) : array();
                        $hinhthuc = !empty($jopt['hinhthuc']) ? $jopt['hinhthuc'] : 'Full-time';
                        $thunhap = !empty($jopt['thunhap']) ? $jopt['thunhap'] : 'Thỏa thuận';
                        $jobName = $job['ten' . $lang];
                    ?>
                        <article class="career-job-card">
                            <div class="career-job-main">
                                <div class="career-job-tags">
                                    <span class="career-tag"><?= htmlspecialchars($hinhthuc, ENT_QUOTES, 'UTF-8', false) ?></span>
                                    <span class="career-tag is-gold"><?= htmlspecialchars($thunhap, ENT_QUOTES, 'UTF-8', false) ?></span>
                                </div>
                                <h4 class="career-job-title">
                                    <a href="<?= $job[$sluglang] ?>" title="<?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?></a>
                                </h4>
                                <p class="career-job-desc"><?= htmlspecialchars(strip_tags(htmlspecialchars_decode($job['mota' . $lang])), ENT_QUOTES, 'UTF-8', false) ?></p>
                            </div>
                            <div class="career-job-actions">
                                <a class="career-detail-link" href="<?= $job[$sluglang] ?>">Xem chi tiết &rarr;</a>
                                <button type="button" class="career-apply-trigger" data-apply-job="<?= htmlspecialchars($jobName, ENT_QUOTES, 'UTF-8', false) ?>">Ứng tuyển</button>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="career-empty-state">
            <div class="career-empty-icon"><i class="fas fa-paper-plane"></i></div>
            <h3>Hiện chưa có đợt tuyển dụng mới tại chi nhánh Gia Lai</h3>
            <p>Bạn vẫn có thể gửi CV ứng tuyển chủ động qua form bên dưới &mdash; bộ phận nhân sự SOTA sẽ lưu hồ sơ và liên hệ ngay khi có vị trí phù hợp.</p>
            <a href="#apply-form" class="career-btn-gold">Gửi CV ứng tuyển chủ động</a>
        </div>
    <?php } ?>
</section>

<!-- 3. Quyền lợi & Đội ngũ (Gọn, thoáng, không nhồi khung) -->
<section class="career-section career-perks-band">
    <div class="career-section-head">
        <h2>Quyền lợi &amp; Môi trường tại SOTA</h2>
        <p>Minh bạch trong đãi ngộ, chủ động trong công việc và luôn có mentor đồng hành.</p>
    </div>
    <div class="career-benefits-grid">
        <div class="career-benefit-card">
            <span class="career-benefit-num">01</span>
            <div>
                <h3>Thu nhập hấp dẫn</h3>
                <p>Lương cứng + hoa hồng không giới hạn. Review định kỳ và thưởng hiệu suất theo quý/năm.</p>
            </div>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">02</span>
            <div>
                <h3>Chế độ rõ ràng</h3>
                <p>BHXH, BHYT đầy đủ, hợp đồng minh bạch, nghỉ phép năm và thưởng lễ Tết theo quy định.</p>
            </div>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">03</span>
            <div>
                <h3>Học hỏi &amp; Mentor 1-1</h3>
                <p>Đào tạo nội bộ thực chiến từ senior, tiếp cận công nghệ và quy trình chuẩn agency.</p>
            </div>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">04</span>
            <div>
                <h3>Lộ trình thăng tiến</h3>
                <p>Cơ hội lên Team Lead, Quản lý trong 6&ndash;12 tháng dựa trên năng lực và kết quả thực tế.</p>
            </div>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">05</span>
            <div>
                <h3>Team &amp; Culture</h3>
                <p>Teambuilding định kỳ, sinh nhật, tiệc cuối năm và văn hóa hỗ trợ lẫn nhau mỗi ngày.</p>
            </div>
        </div>
        <div class="career-benefit-card">
            <span class="career-benefit-num">06</span>
            <div>
                <h3>5 Khối chuyên môn</h3>
                <p>Ban điều hành, Kinh doanh, Thiết kế UI/UX, Kỹ thuật Web/App và Digital Marketing.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. Văn hóa SOTA -->
<section class="career-culture-band">
    <div class="career-section-head">
        <h2>Văn hóa SOTA</h2>
        <p>3 giá trị cốt lõi định hình cách chúng tôi làm việc mỗi ngày.</p>
    </div>
    <div class="career-culture-grid">
        <div class="career-culture-card">
            <span>01 &bull; TINH THẦN</span>
            <h3>Kết quả là thước đo duy nhất</h3>
            <p>Mọi nỗ lực đều hướng đến giá trị thực tế cho khách hàng và doanh nghiệp.</p>
        </div>
        <div class="career-culture-card">
            <span>02 &bull; TẬN TÂM</span>
            <h3>Đồng hành trong từng bước</h3>
            <p>Tận tâm với công việc, trách nhiệm với đồng đội và khách hàng trong mọi dự án.</p>
        </div>
        <div class="career-culture-card">
            <span>03 &bull; TỐC ĐỘ</span>
            <h3>Luôn sẵn sàng, mọi lúc</h3>
            <p>Tinh thần linh hoạt, công cụ hiện đại, hỗ trợ 24/7 để bạn làm việc hiệu quả nhất.</p>
        </div>
    </div>
</section>

<!-- 5. Đăng ký ứng tuyển -->
<section class="career-section" id="apply-form">
    <div class="career-apply-wrap">
        <div class="career-apply-info">
            <div class="career-apply-badge">Phản hồi nhanh trong 24h</div>
            <h2>Đăng ký ứng tuyển</h2>
            <p>Điền thông tin và đính kèm CV bên cạnh &mdash; bộ phận nhân sự SOTA Gia Lai sẽ liên hệ hẹn lịch trao đổi sớm nhất.</p>

            <ul class="career-contact-list">
                <li>
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <strong>Hotline tuyển dụng</strong>
                        <span><?= !empty($optsetting['hotline_tuyendung']) ? htmlspecialchars($optsetting['hotline_tuyendung'], ENT_QUOTES, 'UTF-8', false) : (!empty($optsetting['hotline']) ? htmlspecialchars($optsetting['hotline'], ENT_QUOTES, 'UTF-8', false) : '0961.72.73.70') ?></span>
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
                    <input id="ut-ten" name="ten" type="text" placeholder="Nguyễn Văn A" pattern=".*\S.*" title="Vui lòng nhập họ tên hợp lệ (không chỉ khoảng trắng)" required>
                </div>
                <div class="career-field">
                    <label for="ut-dienthoai">Số điện thoại *</label>
                    <input id="ut-dienthoai" name="dienthoai" type="tel" placeholder="09xx xxx xxx" pattern="[0-9+][0-9\s.\-]{7,17}[0-9]" title="Nhập số điện thoại hợp lệ (9–15 chữ số)" required>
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
                        <?php if (!empty($jobs_all)) { ?>
                            <?php foreach ($jobs_all as $job) {
                                $jn = $job['ten' . $lang];
                            ?>
                                <option value="<?= htmlspecialchars($jn, ENT_QUOTES, 'UTF-8', false) ?>"><?= htmlspecialchars($jn, ENT_QUOTES, 'UTF-8', false) ?></option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value="Kinh doanh / Tư vấn giải pháp">Kinh doanh / Tư vấn giải pháp</option>
                            <option value="Thiết kế Website / UI-UX">Thiết kế Website / UI-UX</option>
                            <option value="Digital Marketing / Content SEO">Digital Marketing / Content SEO</option>
                            <option value="Thực tập sinh">Thực tập sinh</option>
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
                <label for="ut-cv">Hồ sơ ứng tuyển / CV (PDF, Word, Ảnh &bull; tối đa 5MB)</label>
                <label for="ut-cv" class="career-dropzone" id="career-dropzone-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span id="career-file-text">Nhấn để chọn file CV từ máy tính</span>
                </label>
                <input id="ut-cv" name="cv_file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="career-file-hidden">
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
                g.style.display = (target === 'all' || g.getAttribute('data-job-group') === target) ? '' : 'none';
            });
        });
    });

    // 2. Click "Ứng tuyển" -> pre-select position & scroll to form
    var selectEl = document.getElementById('ut-vitri');
    var formEl = document.getElementById('career-apply-form');
    document.querySelectorAll('[data-apply-job]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var jobName = btn.getAttribute('data-apply-job');
            if (selectEl && jobName) selectEl.value = jobName;
            var targetEl = document.getElementById('apply-form');
            if (targetEl) targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // 3. File input display name
    var fileInput = document.getElementById('ut-cv');
    var fileText = document.getElementById('career-file-text');
    if (fileInput && fileText) {
        fileInput.addEventListener('change', function () {
            fileText.textContent = (fileInput.files && fileInput.files.length > 0)
                ? ('Đã chọn: ' + fileInput.files[0].name)
                : 'Nhấn để chọn file CV từ máy tính';
        });
    }

    // 4. Submit application via AJAX
    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('career-submit-btn');
            var feedback = document.getElementById('career-form-feedback');
            var tenVal = (document.getElementById('ut-ten')?.value || '').trim();
            var phoneVal = (document.getElementById('ut-dienthoai')?.value || '').trim();
            var phoneDigits = phoneVal.replace(/\D/g, '');
            if (!tenVal || !/^[0-9+(][0-9\s.\-()]{7,17}[0-9]$/.test(phoneVal) || phoneDigits.length < 9 || phoneDigits.length > 15) {
                feedback.textContent = 'Vui lòng nhập đúng Họ tên và Số điện thoại hợp lệ (9–15 chữ số).';
                feedback.className = 'career-form-feedback is-error';
                return;
            }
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
                    if (fileText) fileText.textContent = 'Nhấn để chọn file CV từ máy tính';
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
