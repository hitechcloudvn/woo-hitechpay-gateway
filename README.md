<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechPAY gateway for WooCommerce: WordPress plugin that adds HiTechPAY as a payment method in a WooCommerce shop"></p>

# HiTechPAY gateway for WooCommerce

**English** · [Tiếng Việt](README.vi.md)

At checkout the plugin creates a signed payment request and sends the buyer to the HiTechPAY payment page. When the payment is done, HiTechPAY notifies the shop, the plugin verifies the signature and moves the order to the status you chose. Settings and buyer texts are in Vietnamese.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/woo-hitechpay-gateway-en.pptx), [PDF](docs/presentation/woo-hitechpay-gateway-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="In the plugin: Checkout method; Signed requests; Payment notice; Order statuses; Bank accounts; Updates"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Checkout → Request → Pay → Notice"></p>

## Requirements

| | |
| --- | --- |
| WordPress | 4.6 or later, tested up to 5.8 according to `README.txt` |
| WooCommerce | Active |
| HiTechPAY | Partner code, access key and secret key |

## Installation

1. Download the release archive or clone the repository.
2. Put the folder `woo-hitechpay-gateway` in `/wp-content/plugins/`, or upload the archive in **Plugins → Add New → Upload Plugin**.
3. Activate the plugin in the **Plugins** menu.
4. Open **WooCommerce → Settings → Payments → HiTechPAY** and fill in the settings.

## Settings

| Setting | Meaning |
| --- | --- |
| Partner Code, Access Key, Secret Key | Credentials from HiTechPAY. Keep the secret key out of tickets and screenshots |
| API Endpoint | Default `https://payment.hitechpay.vn/v1/gateway/api/create` |
| Title, description, button text | What the buyer sees at checkout |
| Order description | Default `DH{{orderid}}`, the order number is filled in |
| Statuses | Order status after creation, success and failure |
| Bank accounts | Accounts offered for the payment |

## How a payment is confirmed

1. The plugin signs the order data with HMAC-SHA256 and sends it to the API endpoint.
2. HiTechPAY returns a payment URL and the buyer is redirected there.
3. HiTechPAY calls `https://<shop>/wc-api/WC_Gateway_hitechpay/` with the result.
4. The plugin computes the signature again. Only a matching notice changes the order.

The shop must be reachable from the internet over HTTPS, otherwise the notice cannot arrive.

## Before you go live

- Deny web access to `.log` files in the plugins folder, for example on nginx with `location ~* \.log$ { deny all; }`.
- Saving the settings stores the bank accounts in WooCommerce's own bank transfer option. If you also use WooCommerce bank transfer, check its accounts afterwards.

## Support

[HiTechCloud](https://hitechcloud.vn) · [GitHub](https://github.com/hitechcloudvn/woo-hitechpay-gateway) · [GitLab](https://gitlab.com/hitechcloudvn/woo-hitechpay-gateway)

The WordPress plugin description with the changelog is in [README.txt](README.txt).

## License

GPLv2 or later, see [license.txt](license.txt). The bundled `plugin-update-checker` library has its own license file in its folder.

## Project documents

[License](license.txt) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md)
