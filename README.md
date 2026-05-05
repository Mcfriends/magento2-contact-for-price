# magento2-contact-for-price

A Magento2 Plugin to show contact for price for catalog items with a price 
of zero.

### Supported Magento Versions

Magento 2.3.2+, 2.3, 2.4.

### Installation

Download or clone the repository and upload it to `app/code` directory of 
your Magento2 installation. 

Then run the following commands:


```sh
# 1. Enable the module
php bin/magento module:enable YourCompany_ContactForPrice

# 2. Run setup upgrade to register it
php bin/magento setup:upgrade

# 3. Compile DI (skip on developer mode if preferred)
php bin/magento setup:di:compile

# 4. Deploy static content (adjust locale as needed)
php bin/magento setup:static-content:deploy -f

# 5. Flush cache
php bin/magento cache:flush
```

> NOTE: Only en_US translation is supported at the moment. This should not be
> a problem for nearly any English language speaker as the actual texts are 
> configurable on the admin dashboard.


### Setup

- Go to Stores → Configuration → Catalog → Contact for Price in the admin to 
manage the toggle, label text, and cart-button visibility.
- Any product with its price set to 0 will now show "Contact for Price" on 
both the category listing and the product detail page.
- To disable the feature entirely without touching files, just flip the 
toggle in admin and flush cache.


> IMPORTANT: Once installed and enabled, the extension is on by default

### License

MIT
