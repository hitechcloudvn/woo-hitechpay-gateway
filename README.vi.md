<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="Cổng HiTechPAY cho WooCommerce: Plugin WordPress thêm HiTechPAY làm phương thức thanh toán trong cửa hàng WooCommerce"></p>

# Cổng HiTechPAY cho WooCommerce

[English](README.md) · **Tiếng Việt**

Khi khách đặt hàng, plugin tạo yêu cầu thanh toán có chữ ký và đưa khách sang trang thanh toán HiTechPAY. Thanh toán xong, HiTechPAY báo về cửa hàng, plugin kiểm tra chữ ký rồi chuyển đơn sang trạng thái bạn đã chọn. Màn hình cấu hình và nội dung cho người mua đều bằng tiếng Việt.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/woo-hitechpay-gateway-vi.pptx), [PDF](docs/presentation/woo-hitechpay-gateway-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Plugin có gì: Phương thức thanh toán; Yêu cầu có chữ ký; Thông báo thanh toán; Trạng thái đơn; Tài khoản ngân hàng; Cập nhật"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Đặt hàng → Tạo yêu cầu → Trả tiền → Báo về"></p>

## Yêu cầu

| | |
| --- | --- |
| WordPress | Từ 4.6, đã thử tới 5.8 theo `README.txt` |
| WooCommerce | Đang hoạt động |
| HiTechPAY | Mã đối tác, access key và secret key |

## Cài đặt

1. Tải bản phát hành hoặc clone repo.
2. Đặt thư mục `woo-hitechpay-gateway` vào `/wp-content/plugins/`, hoặc tải tệp nén lên ở **Plugins → Add New → Upload Plugin**.
3. Kích hoạt plugin trong menu **Plugins**.
4. Mở **WooCommerce → Settings → Payments → HiTechPAY** và điền cấu hình.

## Cấu hình

| Ô cấu hình | Ý nghĩa |
| --- | --- |
| Partner Code, Access Key, Secret Key | Thông tin do HiTechPAY cấp. Không đưa secret key vào ticket hay ảnh chụp màn hình |
| API Endpoint | Mặc định `https://payment.hitechpay.vn/v1/gateway/api/create` |
| Tiêu đề, mô tả, chữ trên nút | Nội dung người mua thấy khi thanh toán |
| Mô tả đơn hàng | Mặc định `DH{{orderid}}`, mã đơn được điền tự động |
| Trạng thái | Trạng thái đơn khi mới tạo, thành công và thất bại |
| Tài khoản ngân hàng | Các tài khoản dùng để nhận tiền |

## Thanh toán được xác nhận thế nào

1. Plugin ký dữ liệu đơn hàng bằng HMAC-SHA256 và gửi tới API Endpoint.
2. HiTechPAY trả về địa chỉ thanh toán, người mua được chuyển sang đó.
3. HiTechPAY gọi `https://<cửa-hàng>/wc-api/WC_Gateway_hitechpay/` để báo kết quả.
4. Plugin tính lại chữ ký. Chỉ thông báo khớp chữ ký mới làm đơn hàng thay đổi.

Cửa hàng phải truy cập được từ internet qua HTTPS, nếu không thông báo sẽ không tới.

## Trước khi chạy thật

- Hãy chặn truy cập web tới tệp `.log` trong thư mục plugin, ví dụ trên nginx: `location ~* \.log$ { deny all; }`.
- Khi lưu cấu hình, tài khoản ngân hàng được ghi vào chính tuỳ chọn chuyển khoản của WooCommerce. Nếu bạn cũng dùng cách chuyển khoản đó, hãy kiểm tra lại tài khoản sau khi lưu.

## Hỗ trợ

[HiTechCloud](https://hitechcloud.vn) · [GitHub](https://github.com/hitechcloudvn/woo-hitechpay-gateway) · [GitLab](https://gitlab.com/hitechcloudvn/woo-hitechpay-gateway)

Phần mô tả theo định dạng WordPress, kèm lịch sử thay đổi, nằm trong [README.txt](README.txt).

## Giấy phép

GPLv2 trở lên, xem [license.txt](license.txt). Thư viện `plugin-update-checker` đi kèm có tệp giấy phép riêng trong thư mục của nó.

## Tài liệu dự án

[Giấy phép](license.txt) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md)
