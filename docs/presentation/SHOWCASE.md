<p align="center"><img src="images/banner-en.png" alt="HiTechPAY gateway for WooCommerce"></p>

# HiTechPAY gateway for WooCommerce: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

WordPress plugin that adds HiTechPAY as a payment method in a WooCommerce shop.

Download: [PowerPoint](woo-hitechpay-gateway-en.pptx) · [PDF](woo-hitechpay-gateway-en.pdf)

## Matching transfers by hand

| Before | With this project |
| --- | --- |
| Staff look for transfers in the bank app | The order is updated by a signed notice |
| Buyers write the wrong transfer note | The order number is sent with the request |
| Every order needs a status change | Statuses for created, paid and failed are preset |

## In the plugin

<img src="images/features-en.png" alt="Checkout method; Signed requests; Payment notice; Order statuses; Bank accounts; Updates">

## One payment

<img src="images/flow-en.png" alt="Checkout → Request → Pay → Notice">

## Files

| Part | What it does |
| --- | --- |
| woo-hitechpay-gateway.php | Plugin start and update check |
| class-wc-gateway-hitechpay.php | Settings, payment request and notice |
| includes/assets/ | Styles and icons |
| plugin-update-checker | Bundled update library, with its own licence |
| README.txt | The WordPress plugin description |

## Set it up

1. Get the partner code and keys from HiTechPAY
2. Install and activate the plugin
3. Enter the keys and the bank accounts
4. Pay for a cheap test product and check the order status

```bash
# WordPress admin: Plugins, Add New, Upload Plugin
# or with WP-CLI, from the release archive
wp plugin install woo-hitechpay-gateway.zip --activate

# WooCommerce, Settings, Payments, HiTechPAY:
#   Partner Code, Access Key, Secret Key
#   API Endpoint
#     https://payment.hitechpay.vn/v1/gateway/api/create
```

## Known limits

- **Older WordPress tested.** README.txt lists 5.8 as the last tested version
- **Protect log files.** Block web access to .log files on your server
- **Shared bank accounts.** Saving the settings replaces WooCommerce's bank transfer accounts
- **Vietnamese screens.** The settings page has no English version

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](woo-hitechpay-gateway-en.pdf)
