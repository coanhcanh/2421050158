-- SQL minh họa mô hình phim, đạo diễn, thể loại và quan hệ nhiều-nhiều.
-- Trước khi chạy trong DB có sẵn, hãy kiểm tra tên bảng/cột và sao lưu dữ liệu.

CREATE DATABASE IF NOT EXISTS netflix
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE netflix;

-- Bảng đạo diễn: mỗi đạo diễn có khóa chính id tự tăng.
CREATE TABLE IF NOT EXISTS dao_dien (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ho_ten VARCHAR(255) NOT NULL,
  ngay_sinh DATE NULL
) ENGINE=InnoDB;

-- Danh mục thể loại phim.
CREATE TABLE IF NOT EXISTS the_loai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_the_loai VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Bảng phim: dao_dien_id là khóa ngoại trỏ sang dao_dien.id.
CREATE TABLE IF NOT EXISTS phim (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_phim VARCHAR(255) NOT NULL,
  quoc_gia VARCHAR(100) NULL,
  dao_dien_id INT NULL,
  nam_phat_hanh YEAR NULL,
  mo_ta TEXT NULL,

  -- Khi đổi id đạo diễn, cập nhật tham chiếu; xóa đạo diễn thì đặt NULL.
  CONSTRAINT fk_phim_dao_dien
    FOREIGN KEY (dao_dien_id) REFERENCES dao_dien(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL,

  -- Index giúp truy vấn/join theo đạo diễn hiệu quả hơn.
  INDEX idx_phim_dao_dien (dao_dien_id)
) ENGINE=InnoDB;

-- Quan hệ phim–thể loại là N–N nên dùng bảng trung gian.
CREATE TABLE IF NOT EXISTS phim_the_loai (
  phim_id INT NOT NULL,
  the_loai_id INT NOT NULL,

  -- Khóa ghép chống gán cùng thể loại cho một phim nhiều lần.
  PRIMARY KEY (phim_id, the_loai_id),

  CONSTRAINT fk_ptl_phim
    FOREIGN KEY (phim_id) REFERENCES phim(id)
    ON UPDATE CASCADE ON DELETE CASCADE,

  CONSTRAINT fk_ptl_theloai
    FOREIGN KEY (the_loai_id) REFERENCES the_loai(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- INSERT: thêm dữ liệu mẫu.
-- INSERT INTO dao_dien (ho_ten) VALUES ('Nguyễn Văn A');

-- SELECT + JOIN: lấy tên phim và tên đạo diễn thay vì chỉ hiển thị mã id.
-- SELECT p.id, p.ten_phim, d.ho_ten AS ten_dao_dien
-- FROM phim AS p
-- LEFT JOIN dao_dien AS d ON d.id = p.dao_dien_id;

-- UPDATE: luôn có WHERE để chỉ cập nhật đúng bản ghi.
-- UPDATE phim SET quoc_gia = 'Việt Nam' WHERE id = 1;

-- DELETE: kiểm tra id trước khi xóa; thao tác này có thể xóa dữ liệu thật.
-- DELETE FROM phim WHERE id = 1;
