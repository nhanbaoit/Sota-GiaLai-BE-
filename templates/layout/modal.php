<div class="contact-modal" id="contact-modal" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title" hidden>
    <div class="contact-modal-backdrop" id="contact-modal-backdrop"></div>
    <div class="contact-modal-dialog">
        <button type="button" class="contact-modal-close" id="close-contact-modal" aria-label="Đóng hộp thoại">&times;</button>
        <h3 id="contact-modal-title">Nhận tư vấn &amp; Báo giá miễn phí</h3>
        <p class="modal-sub">Chuyên viên SOTA Chi nhánh Gia Lai sẽ liên hệ lại trong 15 phút.</p>
        <form class="contact-form" id="contact-form" method="post" action="ajax/ajax_tuvan.php">
            <input type="hidden" id="c-domain" name="domain" value="" />
            <label for="c-name">Họ và tên</label>
            <input type="text" id="c-name" name="name" placeholder="Nguyễn Văn A" required />

            <label for="c-phone">Số điện thoại / Zalo</label>
            <input type="tel" id="c-phone" name="phone" placeholder="0939 857 111" required />

            <label for="c-service">Dịch vụ quan tâm</label>
            <select id="c-service" name="service">
                <option value="Thiết kế Website chuẩn SEO">Thiết kế Website chuẩn SEO</option>
                <option value="Đăng ký Tên miền chính chủ">Đăng ký Tên miền chính chủ</option>
                <option value="Hosting NVMe tốc độ cao">Hosting NVMe tốc độ cao</option>
                <option value="Branding & Quảng cáo Google">Branding &amp; Quảng cáo Google</option>
            </select>

            <button type="submit" class="btn btn-gold btn-full">Gửi yêu cầu tư vấn</button>
            <p class="form-status" id="form-status" aria-live="polite"></p>
        </form>
    </div>
</div>

<button type="button" class="back-to-top" id="back-to-top" aria-label="Lên đầu trang" title="Lên đầu trang">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15" />
    </svg>
</button>
