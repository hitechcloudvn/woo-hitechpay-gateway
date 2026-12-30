<p align="center"><img src="images/banner-vi.png" alt="Cổng HiTechPAY cho WooCommerce"></p>

# Showcase: Cổng HiTechPAY cho WooCommerce

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Plugin WordPress thêm HiTechPAY làm phương thức thanh toán trong cửa hàng WooCommerce.

Tải về: [PowerPoint](woo-hitechpay-gateway-vi.pptx) · [PDF](woo-hitechpay-gateway-vi.pdf)

## Dò chuyển khoản bằng tay

| Trước đây | Với dự án này |
| --- | --- |
| Nhân viên mở ứng dụng ngân hàng để tìm tiền về | Đơn hàng tự cập nhật theo thông báo có chữ ký |
| Khách ghi sai nội dung chuyển khoản | Mã đơn được gửi kèm yêu cầu |
| Đơn nào cũng phải đổi trạng thái | Đặt sẵn trạng thái khi tạo, thành công, thất bại |

## Plugin có gì

<img src="images/features-vi.png" alt="Phương thức thanh toán; Yêu cầu có chữ ký; Thông báo thanh toán; Trạng thái đơn; Tài khoản ngân hàng; Cập nhật">

## Một lần thanh toán

<img src="images/flow-vi.png" alt="Đặt hàng → Tạo yêu cầu → Trả tiền → Báo về">

## Các tệp

| Thành phần | Nhiệm vụ |
| --- | --- |
| woo-hitechpay-gateway.php | Khởi động plugin và kiểm tra bản mới |
| class-wc-gateway-hitechpay.php | Cấu hình, tạo yêu cầu và nhận thông báo |
| includes/assets/ | Kiểu trình bày và biểu tượng |
| plugin-update-checker | Thư viện cập nhật đi kèm, có giấy phép riêng |
| README.txt | Phần mô tả theo định dạng của WordPress |

## Thiết lập

1. Lấy mã đối tác và khoá từ HiTechPAY
2. Cài và kích hoạt plugin
3. Nhập khoá và tài khoản ngân hàng
4. Mua thử một món rẻ rồi xem trạng thái đơn

```bash
# WordPress admin: Plugins, Add New, Upload Plugin
# or with WP-CLI, from the release archive
wp plugin install woo-hitechpay-gateway.zip --activate

# WooCommerce, Settings, Payments, HiTechPAY:
#   Partner Code, Access Key, Secret Key
#   API Endpoint
#     https://payment.hitechpay.vn/v1/gateway/api/create
```

## Hạn chế đã biết

- **Thử trên WordPress cũ.** README.txt ghi bản đã thử gần nhất là 5.8
- **Bảo vệ tệp nhật ký.** Hãy chặn truy cập web tới tệp .log trên máy chủ
- **Dùng chung tài khoản ngân hàng.** Lưu cấu hình sẽ ghi đè tài khoản của cách chuyển khoản WooCommerce
- **Chỉ có tiếng Việt.** Trang cấu hình chưa có bản tiếng Anh

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](woo-hitechpay-gateway-vi.pdf)
