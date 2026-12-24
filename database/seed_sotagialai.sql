SET NAMES utf8mb4;

-- 1. Cập nhật thông tin công ty (table_setting)
UPDATE `table_setting` SET
  `tenvi` = 'THIẾT KẾ WEBSITE GIA LAI — SOTA GROUP',
  `options` = '{"mailertype":"2","ip_host":"103.221.220.66","port_host":"25","secure_host":"tls","email_host":"no-reply@maihienmaixep247.com","password_host":"JOvwQ81iZBu5GAn4oN","host_gmail":"smtp.gmail.com","port_gmail":"587","secure_gmail":"tls","email_gmail":"contact.customer.sotagroup@gmail.com","password_gmail":"yhyzadzejvfuogzk","lang_default":"vi","diachi":"02 Trần Bình Trọng, P. Quy Nhơn, Tỉnh Gia Lai","truso":"Tòa nhà T&M Building, 160 Đường số 20, P. An Nhơn","mst":"0317108429","worktime":"T2–T6 (08h–17h30) • T7 (08h–12h) • Kỹ thuật 24/7","email":"info@sotagroup.vn","hotline":"0939.857.111","hotline_kythuat":"028.6279.8839","hotline_ketoan":"0962.630.824","hotline_cskh":"0985.528.427","hotline_tuyendung":"0961.72.73.70","tuvan_btn_text":"Tư vấn ngay","dienthoai":"0939.857.111","zalo":"0939857111","oaidzalo":"","website":"sotagroup.vn","fanpage":"https://www.facebook.com/sotagroup.vn","toado_iframe":"","toado":"","slogan":"","copyright":"© 2015 – 2026 SOTA Co.,LTD — Chi nhánh Gia Lai."}'
WHERE `id` = 18;

UPDATE `table_seo` SET
  `titlevi` = 'Thiết kế Website Gia Lai — Sota Group | Hosting & Tên miền',
  `keywordsvi` = 'thiết kế website gia lai, hosting nvme, tên miền chính chủ, sota group',
  `descriptionvi` = 'Thiết kế Website chuẩn SEO, Hosting NVMe & Tên miền chính chủ tại Gia Lai. Hỗ trợ kỹ thuật 24/7 bởi Sota Group.'
WHERE `idmuc` = 0 AND `com` = 'setting' AND `act` = 'capnhat' AND `type` = 'setting';

-- 2. Trang tĩnh (table_static)
DELETE FROM `table_static` WHERE `type` IN ('hero-home', 'cta-strip', 'gioi-thieu', 'footer', 'lienhe');
INSERT INTO `table_static` (`tenvi`, `motavi`, `noidungvi`, `type`, `hienthi`, `ngaytao`) VALUES
('Khởi tạo thương hiệu trực tuyến.<br />Đăng ký tên miền &amp; Website chuẩn SEO.', 'Nhập tên miền doanh nghiệp của bạn...', 'Kiểm tra ngay', 'hero-home', 1, UNIX_TIMESTAMP()),
('Bạn cần tư vấn giải pháp phù hợp? Liên hệ ngay đội ngũ<br />chuyên gia tên miền &amp; website SOTA Gia Lai.', 'Liên hệ ngay', 'Chuyên viên SOTA Chi nhánh Gia Lai sẽ liên hệ lại trong 15 phút.', 'cta-strip', 1, UNIX_TIMESTAMP()),
('Về SOTA Group Gia Lai', 'Thiết kế Website chuẩn SEO, Hosting NVMe & Tên miền chính chủ tại Gia Lai.', '<p>SOTA Group đồng hành cùng doanh nghiệp tại TP.HCM và Chi nhánh Gia Lai với hơn 11.000+ website đã bàn giao.</p>', 'gioi-thieu', 1, UNIX_TIMESTAMP()),
('THIẾT KẾ WEBSITE GIA LAI — SOTA GROUP', '', '<p>Giải pháp thiết kế website, tên miền và hosting chuyên nghiệp.</p>', 'footer', 1, UNIX_TIMESTAMP()),
('Liên hệ SOTA Gia Lai', '', '<p>VP Chi nhánh: 02 Trần Bình Trọng, P. Quy Nhơn, Tỉnh Gia Lai — Hotline: 0939.857.111</p>', 'lienhe', 1, UNIX_TIMESTAMP());

-- 3. Hình ảnh tĩnh & Danh sách ảnh (table_photo)
DELETE FROM `table_photo` WHERE `type` IN ('logo', 'favicon', 'mxh', 'doi-tac-truong', 'doi-tac-dn', 'hoat-dong');

INSERT INTO `table_photo` (`photo`, `tenvi`, `type`, `act`, `stt`, `hienthi`, `ngaytao`) VALUES
('sota-logo.png', 'Logo Sota Group', 'logo', 'photo_static', 1, 1, UNIX_TIMESTAMP()),
('sota-logo.png', 'Favicon Sota Group', 'favicon', 'photo_static', 1, 1, UNIX_TIMESTAMP());

INSERT INTO `table_photo` (`photo`, `tenvi`, `link`, `type`, `act`, `stt`, `hienthi`, `ngaytao`) VALUES
('social-zalo.png', 'Zalo', 'https://zalo.me/0939857111', 'mxh', 'man_photo', 1, 1, UNIX_TIMESTAMP()),
('social-messenger.png', 'Messenger', 'https://m.me/sotagroup.vn', 'mxh', 'man_photo', 2, 1, UNIX_TIMESTAMP()),
('social-youtube.jpg', 'YouTube', 'https://www.youtube.com/@sotagroup', 'mxh', 'man_photo', 3, 1, UNIX_TIMESTAMP()),
('social-facebook.png', 'Facebook', 'https://www.facebook.com/sotagroup.vn', 'mxh', 'man_photo', 4, 1, UNIX_TIMESTAMP()),
('social-viber.png', 'Viber', 'viber://chat?number=%2B84939857111', 'mxh', 'man_photo', 5, 1, UNIX_TIMESTAMP()),
('social-tiktok.jpg', 'TikTok', 'https://www.tiktok.com/@sotagroup.vn', 'mxh', 'man_photo', 6, 1, UNIX_TIMESTAMP());

-- Vòng trong: 11 Đối tác trường học
INSERT INTO `table_photo` (`photo`, `tenvi`, `type`, `act`, `stt`, `hienthi`, `ngaytao`) VALUES
('06fptuniversitycantho-17790.png', 'Đại học FPT', 'doi-tac-truong', 'man_photo', 1, 1, UNIX_TIMESTAMP()),
('05vanlanguniversity-46300.png', 'Đại học Văn Lang', 'doi-tac-truong', 'man_photo', 2, 1, UNIX_TIMESTAMP()),
('10huituniversity-24940.png', 'Đại học Công Thương TP.HCM (HUIT)', 'doi-tac-truong', 'man_photo', 3, 1, UNIX_TIMESTAMP()),
('09hutechuniversity-44960.png', 'Đại học Công nghệ TP.HCM (HUTECH)', 'doi-tac-truong', 'man_photo', 4, 1, UNIX_TIMESTAMP()),
('images-96790.png', 'Đại học Ngoại ngữ - Tin học (HUFLIT)', 'doi-tac-truong', 'man_photo', 5, 1, UNIX_TIMESTAMP()),
('01vanhienuniversity-52310.png', 'Đại học Văn Hiến', 'doi-tac-truong', 'man_photo', 6, 1, UNIX_TIMESTAMP()),
('19nguyen-tat-thanh-8570.jpg', 'Đại học Nguyễn Tất Thành', 'doi-tac-truong', 'man_photo', 7, 1, UNIX_TIMESTAMP()),
('images-8033.jpg', 'Cao đẳng FPT Polytechnic', 'doi-tac-truong', 'man_photo', 8, 1, UNIX_TIMESTAMP()),
('07caodangcongnghethuduc-80700.png', 'Cao đẳng Công nghệ Thủ Đức (TDC)', 'doi-tac-truong', 'man_photo', 9, 1, UNIX_TIMESTAMP()),
('08caodangkinhtedoingoai-98900.png', 'Cao đẳng Kinh tế Đối ngoại (COFER)', 'doi-tac-truong', 'man_photo', 10, 1, UNIX_TIMESTAMP()),
('02caodangcongnghethongtintphcm-78890.png', 'Cao đẳng CNTT TP.HCM (ITC)', 'doi-tac-truong', 'man_photo', 11, 1, UNIX_TIMESTAMP());

-- Vòng ngoài: 12 Khách hàng doanh nghiệp
INSERT INTO `table_photo` (`photo`, `tenvi`, `type`, `act`, `stt`, `hienthi`, `ngaytao`) VALUES
('khach-hang-cua-sao-kim-10-coteccons-1-21420.png', 'Coteccons', 'doi-tac-dn', 'man_photo', 1, 1, UNIX_TIMESTAMP()),
('khach-hang-cua-sao-kim-12-deoca-28480.png', 'Tập đoàn Đèo Cả', 'doi-tac-dn', 'man_photo', 2, 1, UNIX_TIMESTAMP()),
('khach-hang-cua-sao-kim-18-austdoor-98060.png', 'Austdoor', 'doi-tac-dn', 'man_photo', 3, 1, UNIX_TIMESTAMP()),
('khach-hang-cua-sao-kim-21-fecon-68280.png', 'Fecon', 'doi-tac-dn', 'man_photo', 4, 1, UNIX_TIMESTAMP()),
('khach-hang-cua-sao-kim-24-uni-president-84450.png', 'Uni-President', 'doi-tac-dn', 'man_photo', 5, 1, UNIX_TIMESTAMP()),
('khach-hang-cua-sao-kim-32-sonha-88390.png', 'Tập đoàn Sơn Hà', 'doi-tac-dn', 'man_photo', 6, 1, UNIX_TIMESTAMP()),
('khach-hang-cua-sao-kim-33-tonkin-land-53900.png', 'Tonkin Land', 'doi-tac-dn', 'man_photo', 7, 1, UNIX_TIMESTAMP()),
('logo-9379-69940.png', 'Bún Tươi Nguyễn Bính', 'doi-tac-dn', 'man_photo', 8, 1, UNIX_TIMESTAMP()),
('nhi-binh-plastic-logo-3632-95410.png', 'Nhị Bình Plastic', 'doi-tac-dn', 'man_photo', 9, 1, UNIX_TIMESTAMP()),
('logo-8sangbds-7313.png', '8 Sang BDS Company', 'doi-tac-dn', 'man_photo', 10, 1, UNIX_TIMESTAMP()),
('18805163-6921-6122.png', 'Nam Tri Construction', 'doi-tac-dn', 'man_photo', 11, 1, UNIX_TIMESTAMP()),
('iconslogo-01-1-5088-66500.png', 'ICONS', 'doi-tac-dn', 'man_photo', 12, 1, UNIX_TIMESTAMP());

-- Hoạt động & Đội ngũ
INSERT INTO `table_photo` (`photo`, `tenvi`, `type`, `act`, `stt`, `hienthi`, `ngaytao`) VALUES
('sota-team-2.jpg', 'Tư vấn & kết nối doanh nghiệp', 'hoat-dong', 'man_photo', 1, 1, UNIX_TIMESTAMP()),
('sota-activity-1.jpg', 'Ký kết hợp tác MOU cùng HUFLIT', 'hoat-dong', 'man_photo', 2, 1, UNIX_TIMESTAMP()),
('sota-activity-2.jpg', 'Đồng hành đào tạo cùng FPT Polytechnic', 'hoat-dong', 'man_photo', 3, 1, UNIX_TIMESTAMP()),
('sota-team-1.jpg', 'Đội ngũ Sota tại hội nghị doanh nghiệp', 'hoat-dong', 'man_photo', 4, 1, UNIX_TIMESTAMP());

-- 4. Xóa dữ liệu cũ các type news cần seed
DELETE FROM `table_news_list` WHERE `type` IN ('du-an', 'goi-hosting');
DELETE FROM `table_news` WHERE `type` IN ('du-an', 'bang-gia-ten-mien', 'goi-hosting', 'thong-so-hosting', 'dich-vu-mo-rong', 'quy-trinh', 'thanh-tuu', 'feedback');

-- 4A. Ngành dự án & 6 Dự án tiêu biểu
INSERT INTO `table_news_list` (`tenvi`, `tenkhongdauvi`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Du lịch', 'du-lich', 'du-an', 1, 1, UNIX_TIMESTAMP()),
('Landing Page', 'landing-page', 'du-an', 2, 1, UNIX_TIMESTAMP()),
('Điện lạnh / Điện máy', 'dien-lanh-dien-may', 'du-an', 3, 1, UNIX_TIMESTAMP()),
('Y tế & Nha khoa', 'y-te-nha-khoa', 'du-an', 4, 1, UNIX_TIMESTAMP()),
('Spa Thẩm Mỹ', 'spa-tham-my', 'du-an', 5, 1, UNIX_TIMESTAMP()),
('Bất động sản', 'bat-dong-san', 'du-an', 6, 1, UNIX_TIMESTAMP());

INSERT INTO `table_news` (`id_list`, `tenvi`, `tenkhongdauvi`, `motavi`, `noidungvi`, `photo`, `noibat`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='du-lich' AND `type`='du-an' LIMIT 1), 'WEBSITE DU LỊCH', 'website-du-lich', 'Cổng giới thiệu tour & đặt lịch trình trực tuyến.', '<p>Thiết kế website du lịch chuẩn SEO, tích hợp đặt tour trực tuyến.</p>', 'project-1.jpg', 1, 'du-an', 1, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='landing-page' AND `type`='du-an' LIMIT 1), 'THIẾT KẾ LANDING PAGE', 'thiet-ke-landing-page', 'Trang đích sự kiện, thiệp cưới & giới thiệu dịch vụ.', '<p>Landing page tối ưu tỷ lệ chuyển đổi trên mobile & desktop.</p>', 'project-2.jpg', 1, 'du-an', 2, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='dien-lanh-dien-may' AND `type`='du-an' LIMIT 1), 'WEBSITE ĐIỆN LẠNH GIA HIỂN', 'website-dien-lanh-gia-hien', 'Danh mục máy lạnh, thông số & đặt lịch lắp đặt.', '<p>Website giới thiệu sản phẩm điện máy, thông số kỹ thuật rõ ràng.</p>', 'project-3.jpg', 1, 'du-an', 3, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='y-te-nha-khoa' AND `type`='du-an' LIMIT 1), 'WEBSITE LABO NHA KHOA', 'website-labo-nha-khoa', 'Phòng khám nha khoa, đội ngũ bác sĩ & đặt lịch hẹn.', '<p>Website y tế & nha khoa chuẩn UX/UI.</p>', 'project-4.jpg', 1, 'du-an', 4, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='spa-tham-my' AND `type`='du-an' LIMIT 1), 'WEBSITE SPA NỮ HOÀNG HẢI YẾN', 'website-spa-nu-hoang-hai-yen', 'Thẩm mỹ viện, liệu trình chăm sóc & tư vấn dịch vụ.', '<p>Website thẩm mỹ viện sang trọng, đặt lịch tư vấn nhanh.</p>', 'project-5.jpg', 1, 'du-an', 5, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='bat-dong-san' AND `type`='du-an' LIMIT 1), 'WEBSITE BẤT ĐỘNG SẢN BCONS', 'website-bat-dong-san-bcons', 'Landing page dự án căn hộ, mặt bằng & bảng giá.', '<p>Landing page bất động sản chuyên nghiệp, thu hút khách hàng tiềm năng.</p>', 'project-6.jpg', 1, 'du-an', 6, 1, UNIX_TIMESTAMP());

-- 4B. Bảng giá 41 đuôi Tên miền (6 thẻ noibat=1 + Marquee)
INSERT INTO `table_news` (`tenvi`, `motavi`, `options`, `noibat`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('.vn', 'Khẳng định thương hiệu & bảo hộ pháp lý tại Việt Nam.', '{"nhom":"vn","gia_khoitao":"825.000đ","gia_duytri":"480.000đ","gia_cu":"900.000đ","gia_transfer":"Miễn phí","badge":"Phổ biến"}', 1, 'bang-gia-ten-mien', 1, 1, UNIX_TIMESTAMP()),
('.com.vn', 'Lựa chọn hàng đầu cho công ty thương mại & dịch vụ.', '{"nhom":"vn","gia_khoitao":"695.000đ","gia_duytri":"360.000đ","gia_cu":"780.000đ","gia_transfer":"Miễn phí","badge":"Doanh nghiệp"}', 1, 'bang-gia-ten-mien', 2, 1, UNIX_TIMESTAMP()),
('.com', 'Tên miền thương mại toàn cầu phổ biến và uy tín nhất.', '{"nhom":"intl","gia_khoitao":"448.200đ","gia_duytri":"448.200đ","gia_cu":"520.000đ","gia_transfer":"Miễn phí","badge":"Quốc tế"}', 1, 'bang-gia-ten-mien', 3, 1, UNIX_TIMESTAMP()),
('.net', 'Phù hợp cho doanh nghiệp công nghệ, hạ tầng & dịch vụ số.', '{"nhom":"intl","gia_khoitao":"490.000đ","gia_duytri":"490.000đ","gia_cu":"550.000đ","gia_transfer":"Miễn phí","badge":""}', 1, 'bang-gia-ten-mien', 4, 1, UNIX_TIMESTAMP()),
('.org', 'Chuẩn mực cho tổ chức, hiệp hội và dự án cộng đồng.', '{"nhom":"intl","gia_khoitao":"385.000đ","gia_duytri":"385.000đ","gia_cu":"450.000đ","gia_transfer":"Miễn phí","badge":""}', 1, 'bang-gia-ten-mien', 5, 1, UNIX_TIMESTAMP()),
('.edu.vn', 'Dành riêng cho trường học, trung tâm đào tạo tại Việt Nam.', '{"nhom":"vn","gia_khoitao":"400.000đ","gia_duytri":"200.000đ","gia_cu":"480.000đ","gia_transfer":"Miễn phí","badge":"Giáo dục"}', 1, 'bang-gia-ten-mien', 6, 1, UNIX_TIMESTAMP()),
('.us', '', '{"nhom":"intl","gia_khoitao":"259.000đ","gia_duytri":"259.000đ","gia_cu":"320.000đ","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 7, 1, UNIX_TIMESTAMP()),
('.health.vn', '', '{"nhom":"vn","gia_khoitao":"200.000đ","gia_duytri":"200.000đ","gia_cu":"350.000đ","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 8, 1, UNIX_TIMESTAMP()),
('.ap.vn', '', '{"nhom":"vn","gia_khoitao":"60.000đ","gia_duytri":"Liên hệ","gia_cu":"650.000đ","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 9, 1, UNIX_TIMESTAMP()),
('.net.vn', '', '{"nhom":"vn","gia_khoitao":"695.000đ","gia_duytri":"360.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 10, 1, UNIX_TIMESTAMP()),
('.info.vn', '', '{"nhom":"vn","gia_khoitao":"400.000đ","gia_duytri":"200.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 11, 1, UNIX_TIMESTAMP()),
('.gov.vn', '', '{"nhom":"vn","gia_khoitao":"400.000đ","gia_duytri":"200.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 12, 1, UNIX_TIMESTAMP()),
('.pro.vn', '', '{"nhom":"vn","gia_khoitao":"400.000đ","gia_duytri":"200.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 13, 1, UNIX_TIMESTAMP()),
('.on.vn', '', '{"nhom":"vn","gia_khoitao":"400.000đ","gia_duytri":"400.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 14, 1, UNIX_TIMESTAMP()),
('.ad.vn', '', '{"nhom":"vn","gia_khoitao":"200.000đ","gia_duytri":"200.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 15, 1, UNIX_TIMESTAMP()),
('.biz.vn', '', '{"nhom":"vn","gia_khoitao":"445.000đ","gia_duytri":"355.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 16, 1, UNIX_TIMESTAMP()),
('.name.vn', '', '{"nhom":"vn","gia_khoitao":"400.000đ","gia_duytri":"200.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 17, 1, UNIX_TIMESTAMP()),
('.eu', '', '{"nhom":"intl","gia_khoitao":"368.000đ","gia_duytri":"368.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 18, 1, UNIX_TIMESTAMP()),
('.biz', '', '{"nhom":"intl","gia_khoitao":"429.000đ","gia_duytri":"429.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 19, 1, UNIX_TIMESTAMP()),
('.asia', '', '{"nhom":"intl","gia_khoitao":"439.000đ","gia_duytri":"439.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 20, 1, UNIX_TIMESTAMP()),
('.cc', '', '{"nhom":"intl","gia_khoitao":"300.000đ","gia_duytri":"300.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 21, 1, UNIX_TIMESTAMP()),
('.info', '', '{"nhom":"intl","gia_khoitao":"695.000đ","gia_duytri":"695.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 22, 1, UNIX_TIMESTAMP()),
('.name', '', '{"nhom":"intl","gia_khoitao":"320.000đ","gia_duytri":"320.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 23, 1, UNIX_TIMESTAMP()),
('.pro', '', '{"nhom":"intl","gia_khoitao":"750.000đ","gia_duytri":"750.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 24, 1, UNIX_TIMESTAMP()),
('.me', '', '{"nhom":"intl","gia_khoitao":"750.000đ","gia_duytri":"750.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 25, 1, UNIX_TIMESTAMP()),
('.tel', '', '{"nhom":"intl","gia_khoitao":"430.000đ","gia_duytri":"430.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 26, 1, UNIX_TIMESTAMP()),
('.ws', '', '{"nhom":"intl","gia_khoitao":"904.000đ","gia_duytri":"904.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 27, 1, UNIX_TIMESTAMP()),
('.top', '', '{"nhom":"intl","gia_khoitao":"250.000đ","gia_duytri":"250.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 28, 1, UNIX_TIMESTAMP()),
('.tv', '', '{"nhom":"intl","gia_khoitao":"829.000đ","gia_duytri":"829.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 29, 1, UNIX_TIMESTAMP()),
('.archi', '', '{"nhom":"intl","gia_khoitao":"829.000đ","gia_duytri":"2.993.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 30, 1, UNIX_TIMESTAMP()),
('.mobi', '', '{"nhom":"intl","gia_khoitao":"1.088.000đ","gia_duytri":"1.088.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 31, 1, UNIX_TIMESTAMP()),
('.bz', '', '{"nhom":"intl","gia_khoitao":"849.000đ","gia_duytri":"849.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 32, 1, UNIX_TIMESTAMP()),
('.in', '', '{"nhom":"intl","gia_khoitao":"619.000đ","gia_duytri":"619.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 33, 1, UNIX_TIMESTAMP()),
('.co.uk', '', '{"nhom":"intl","gia_khoitao":"300.000đ","gia_duytri":"300.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 34, 1, UNIX_TIMESTAMP()),
('.co', '', '{"nhom":"intl","gia_khoitao":"770.000đ","gia_duytri":"770.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 35, 1, UNIX_TIMESTAMP()),
('.xyz', '', '{"nhom":"intl","gia_khoitao":"459.000đ","gia_duytri":"459.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 36, 1, UNIX_TIMESTAMP()),
('.tech', '', '{"nhom":"intl","gia_khoitao":"1.440.000đ","gia_duytri":"1.440.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 37, 1, UNIX_TIMESTAMP()),
('.dev', '', '{"nhom":"intl","gia_khoitao":"490.000đ","gia_duytri":"490.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 38, 1, UNIX_TIMESTAMP()),
('.host', '', '{"nhom":"intl","gia_khoitao":"2.434.000đ","gia_duytri":"2.434.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 39, 1, UNIX_TIMESTAMP()),
('.press', '', '{"nhom":"intl","gia_khoitao":"1.857.000đ","gia_duytri":"1.857.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 40, 1, UNIX_TIMESTAMP()),
('.app', '', '{"nhom":"intl","gia_khoitao":"490.000đ","gia_duytri":"490.000đ","gia_cu":"","gia_transfer":"Miễn phí","badge":""}', 0, 'bang-gia-ten-mien', 41, 1, UNIX_TIMESTAMP());

-- 4C. Nhóm Hosting (4 Tabs) & 12 Gói Hosting
INSERT INTO `table_news_list` (`tenvi`, `tenkhongdauvi`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Cá Nhân', 'hosting-personal', 'goi-hosting', 1, 1, UNIX_TIMESTAMP()),
('Phổ Thông', 'hosting-standard', 'goi-hosting', 2, 1, UNIX_TIMESTAMP()),
('Chuyên Nghiệp', 'hosting-pro', 'goi-hosting', 3, 1, UNIX_TIMESTAMP()),
('VIP', 'hosting-vip', 'goi-hosting', 4, 1, UNIX_TIMESTAMP());

INSERT INTO `table_news` (`id_list`, `tenvi`, `motavi`, `options`, `noibat`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
-- Tab Cá Nhân
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-personal' AND `type`='goi-hosting' LIMIT 1), 'Gói 3GB', 'Website cá nhân, landing page', '{"gia":"279.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"3GB","bandwidth":"70GB","email_dn":"","subdomain":"30","mysql":"3","addon_domain":"Có hỗ trợ","park_domain":"Có hỗ trợ"}', 0, 'goi-hosting', 1, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-personal' AND `type`='goi-hosting' LIMIT 1), 'Gói 4GB', 'Website giới thiệu & tin tức', '{"gia":"350.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"4GB","bandwidth":"120GB","email_dn":"","subdomain":"40","mysql":"4","addon_domain":"4","park_domain":"40"}', 1, 'goi-hosting', 2, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-personal' AND `type`='goi-hosting' LIMIT 1), 'Gói 5GB', 'Cửa hàng nhỏ, blog chuyên sâu', '{"gia":"406.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"5GB","bandwidth":"160GB","email_dn":"","subdomain":"60","mysql":"5","addon_domain":"5","park_domain":"60"}', 0, 'goi-hosting', 3, 1, UNIX_TIMESTAMP()),
-- Tab Phổ Thông
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-standard' AND `type`='goi-hosting' LIMIT 1), 'Gói 16GB', 'Doanh nghiệp vừa & nhỏ', '{"gia":"840.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"16GB","bandwidth":"Không giới hạn","email_dn":"","subdomain":"Không giới hạn","mysql":"16","addon_domain":"16","park_domain":"Không giới hạn"}', 0, 'goi-hosting', 1, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-standard' AND `type`='goi-hosting' LIMIT 1), 'Gói 20GB', 'Website bán hàng & đa ngành', '{"gia":"1.000.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"20GB","bandwidth":"Không giới hạn","email_dn":"","subdomain":"Không giới hạn","mysql":"20","addon_domain":"20","park_domain":"Không giới hạn"}', 1, 'goi-hosting', 2, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-standard' AND `type`='goi-hosting' LIMIT 1), 'Gói 30GB', 'Hệ thống nhiều website con', '{"gia":"1.340.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"30GB","bandwidth":"Không giới hạn","email_dn":"","subdomain":"Không giới hạn","mysql":"30","addon_domain":"30","park_domain":"Không giới hạn"}', 0, 'goi-hosting', 3, 1, UNIX_TIMESTAMP()),
-- Tab Chuyên Nghiệp
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-pro' AND `type`='goi-hosting' LIMIT 1), 'Gói 100GB', 'Doanh nghiệp lưu lượng lớn', '{"gia":"3.888.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"100GB","bandwidth":"Không giới hạn","email_dn":"—","subdomain":"Không giới hạn","mysql":"Không giới hạn","addon_domain":"Không giới hạn","park_domain":"Không giới hạn"}', 0, 'goi-hosting', 1, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-pro' AND `type`='goi-hosting' LIMIT 1), 'Gói 120GB', 'Sàn TMĐT & hệ thống doanh nghiệp', '{"gia":"4.428.000đ","donvi":"/tháng","badge":"","nvme":"120GB","bandwidth":"Không giới hạn","email_dn":"Không giới hạn","subdomain":"Không giới hạn","mysql":"Không giới hạn","addon_domain":"Không giới hạn","park_domain":"Không giới hạn"}', 1, 'goi-hosting', 2, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-pro' AND `type`='goi-hosting' LIMIT 1), 'Gói 130GB', 'Tối ưu hiệu năng đa dịch vụ', '{"gia":"4.430.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"130GB","bandwidth":"Không giới hạn","email_dn":"—","subdomain":"Không giới hạn","mysql":"Không giới hạn","addon_domain":"Không giới hạn","park_domain":"Không giới hạn"}', 0, 'goi-hosting', 3, 1, UNIX_TIMESTAMP()),
-- Tab VIP
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-vip' AND `type`='goi-hosting' LIMIT 1), 'Gói 300GB', 'Hạ tầng chuyên biệt cao cấp', '{"gia":"8.000.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"300GB","bandwidth":"Không giới hạn","email_dn":"—","subdomain":"Không giới hạn","mysql":"Không giới hạn","addon_domain":"Không giới hạn","park_domain":"Không giới hạn"}', 0, 'goi-hosting', 1, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-vip' AND `type`='goi-hosting' LIMIT 1), 'Gói 500GB', 'Tập đoàn, cổng dữ liệu lớn', '{"gia":"11.000.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"500GB","bandwidth":"Không giới hạn","email_dn":"Không giới hạn","subdomain":"Không giới hạn","mysql":"Không giới hạn","addon_domain":"Không giới hạn","park_domain":"Không giới hạn"}', 1, 'goi-hosting', 2, 1, UNIX_TIMESTAMP()),
((SELECT id FROM `table_news_list` WHERE `tenkhongdauvi`='hosting-vip' AND `type`='goi-hosting' LIMIT 1), 'Gói 1TB', 'Tài nguyên tối đa & ưu tiên 24/7', '{"gia":"16.000.000đ","donvi":"/tháng","badge":"BEST SELLER","nvme":"1TB","bandwidth":"Không giới hạn","email_dn":"Không giới hạn","subdomain":"Không giới hạn","mysql":"Không giới hạn","addon_domain":"Không giới hạn","park_domain":"Không giới hạn"}', 0, 'goi-hosting', 3, 1, UNIX_TIMESTAMP());

-- 4D. Thông số kỹ thuật Hosting
INSERT INTO `table_news` (`tenvi`, `motavi`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Hạ tầng NVMe & LiteSpeed', 'Ổ cứng NVMe Enterprise tốc độ đọc/ghi cao, hỗ trợ HTTP/3 & LSCache.', 'thong-so-hosting', 1, 1, UNIX_TIMESTAMP()),
('Bảo mật & SSL Miễn phí', 'Cài đặt SSL tự động, tường lửa Imunify360 chống DDoS & mã độc 24/7.', 'thong-so-hosting', 2, 1, UNIX_TIMESTAMP()),
('Sao lưu & Chuyển dữ liệu', 'Backup tự động hàng tuần và hỗ trợ chuyển website từ nơi khác về miễn phí.', 'thong-so-hosting', 3, 1, UNIX_TIMESTAMP());

-- 4E. Dịch vụ Mở rộng (Bento Grid 2x2)
INSERT INTO `table_news` (`tenvi`, `motavi`, `options`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Thiết kế Web', 'SOTA Group là công ty cung cấp dịch vụ thiết kế website chuyên nghiệp, chuẩn UX/UI, chuẩn SEO.', '{"card_size":"sm","icon_key":"web","cta_text":"Nhận tư vấn Thiết kế Web"}', 'dich-vu-mo-rong', 1, 1, UNIX_TIMESTAMP()),
('Branding', 'Thiết kế hồ sơ năng lực chuyên nghiệp, ấn tượng, khả năng trúng thầu cao. Hơn 3.000+ hồ sơ năng lực đã được SOTA triển khai.', '{"card_size":"lg","icon_key":"branding","cta_text":"Tư vấn Branding"}', 'dich-vu-mo-rong', 2, 1, UNIX_TIMESTAMP()),
('Quản trị', 'Hệ sinh thái Quản trị web / Quản trị Fanpage / Quản trị Zalo / Quản trị Shopee / Quản trị TikTok chuyên nghiệp.', '{"card_size":"lg","icon_key":"manage","cta_text":"Tư vấn Quản trị"}', 'dich-vu-mo-rong', 3, 1, UNIX_TIMESTAMP()),
('Quảng cáo', 'Đối tác Cao cấp của Google (Google Premier) từ năm 2018. Kinh nghiệm cài đặt và tối ưu quảng cáo Google.', '{"card_size":"sm","icon_key":"ads","cta_text":"Tư vấn Quảng cáo"}', 'dich-vu-mo-rong', 4, 1, UNIX_TIMESTAMP());

-- 4F. Quy trình 6 bước
INSERT INTO `table_news` (`tenvi`, `motavi`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Khám phá & Ký kết', 'Tiếp nhận yêu cầu, khám phá và tư vấn giải pháp thiết kế website >> Ký kết hợp đồng triển khai.', 'quy-trinh', 1, 1, UNIX_TIMESTAMP()),
('Thiết kế Concept', 'Thiết kế >> Sau đó tiến hành trình bày trước doanh nghiệp, thống nhất concept.', 'quy-trinh', 2, 1, UNIX_TIMESTAMP()),
('Phát triển Front - Back End', 'Tiến hành lập trình website, hoàn thiện các chức năng, hệ thống cơ sở dữ liệu, server.', 'quy-trinh', 3, 1, UNIX_TIMESTAMP()),
('Kiểm thử', 'Liên tục thử nghiệm, kiểm tra, điều chỉnh để đảm bảo Website đạt chất lượng cao nhất.', 'quy-trinh', 4, 1, UNIX_TIMESTAMP()),
('Bàn giao & Nghiệm thu', 'Xuất bản chạy website trên môi trường thực. Đào tạo đội ngũ quản trị, khai thác hiệu quả website >> Tiến hành nghiệm thu dự án.', 'quy-trinh', 5, 1, UNIX_TIMESTAMP()),
('Duy trì & Mở rộng', 'Duy trì website của doanh nghiệp hoạt động ổn định. Phát triển tính năng mới đáp ứng nhu cầu mở rộng.', 'quy-trinh', 6, 1, UNIX_TIMESTAMP());

-- 4G. 4 Con số thành tựu (Stats)
INSERT INTO `table_news` (`tenvi`, `options`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Website đã bàn giao', '{"target":"11000","suffix":"+","pad":"0"}', 'thanh-tuu', 1, 1, UNIX_TIMESTAMP()),
('Nhân sự kỹ thuật', '{"target":"70","suffix":"+","pad":"0"}', 'thanh-tuu', 2, 1, UNIX_TIMESTAMP()),
('Giải thưởng công nghệ', '{"target":"18","suffix":"","pad":"0"}', 'thanh-tuu', 3, 1, UNIX_TIMESTAMP()),
('Trụ sở TP.HCM & Gia Lai', '{"target":"2","suffix":"","pad":"2"}', 'thanh-tuu', 4, 1, UNIX_TIMESTAMP());

-- 4H. 9 Cảm nhận khách hàng (chia 3 cột)
INSERT INTO `table_news` (`tenvi`, `motavi`, `diachi`, `options`, `type`, `stt`, `hienthi`, `ngaytao`) VALUES
('Anh Lê Đức Thắng', '"Website công ty làm xong chạy rất mượt, đội ngũ Sota hỗ trợ chỉnh sửa giao diện và SEO từ khóa lên top nhanh ngoài mong đợi."', 'Google • 2 tháng trước', '{"stars":"5"}', 'feedback', 1, 1, UNIX_TIMESTAMP()),
('Chị Thu Hà', '"Mình làm web bán cà phê đặc sản ở Pleiku, các bạn kỹ thuật Sota Gia Lai qua hỗ trợ tận nơi rất nhiệt tình, giao diện đẹp chuẩn mobile."', 'Google • 3 tháng trước', '{"stars":"5"}', 'feedback', 2, 1, UNIX_TIMESTAMP()),
('Anh Khoa Nguyễn', '"Hosting NVMe bên Sota chạy ổn định cả năm không bị gián đoạn, tốc độ load trang rất nhanh."', 'Google • 4 tháng trước', '{"stars":"5"}', 'feedback', 3, 1, UNIX_TIMESTAMP()),
('Chị Trần Thị Minh', '"Dùng dịch vụ thiết kế web & tên miền của Sota hơn 3 năm nay vẫn cực kỳ ổn định. Đội ngũ support phản hồi nhanh gọn."', 'Google • 1 tháng trước', '{"stars":"5"}', 'feedback', 4, 1, UNIX_TIMESTAMP()),
('Anh Nguyễn Hoàng Nam', '"Quy trình làm việc rõ ràng từng bước, bản demo gửi đúng hẹn và đúng ý nhận diện thương hiệu của bên mình."', 'Google • 3 tháng trước', '{"stars":"5"}', 'feedback', 5, 1, UNIX_TIMESTAMP()),
('Anh Dũng BĐS', '"Giá gói doanh nghiệp hợp lý, tặng kèm tên miền và hosting năm đầu nên tiết kiệm được nhiều chi phí ban đầu."', 'Google • 5 tháng trước', '{"stars":"5"}', 'feedback', 6, 1, UNIX_TIMESTAMP()),
('Anh Phạm Văn Phúc', '"Có chi nhánh Sota ngay tại Gia Lai nên mỗi lần cần nâng cấp tính năng hay bảo trì website rất yên tâm, trao đổi trực tiếp dễ hiểu."', 'Google • 2 tháng trước', '{"stars":"5"}', 'feedback', 7, 1, UNIX_TIMESTAMP()),
('Chị Ngọc Lan', '"Trang B2B nhiều danh mục sản phẩm mà lọc tìm rất nhanh, khách hàng đối tác vào xem đều khen chuyên nghiệp."', 'Google • 4 tháng trước', '{"stars":"5"}', 'feedback', 8, 1, UNIX_TIMESTAMP()),
('Anh Văn Hòa', '"Dịch vụ Sota rất ok nhé, đội ngũ kỹ thuật hỗ trợ chuyển dữ liệu và cấu hình SSL miễn phí nhanh trong ngày."', 'Google • 5 tháng trước', '{"stars":"5"}', 'feedback', 9, 1, UNIX_TIMESTAMP());
