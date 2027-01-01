# Infrangible EAV Attribute Option Image

Shows images for the options of product attributes on the product page, for example the logo of the brand, care symbols
or certificates.

## How it works

- **Upload:** every product attribute with saved options has the tab "Option Images" (Stores > Attributes > Product).
  Each option can get an image in the format JPG, PNG or GIF. The images are assigned when the attribute is saved. New
  options can get an image after they were saved.
- **Product page:** the images appear wherever the theme shows the value of the attribute, for example in the tab "More
  Information". The attribute has to be visible on the storefront. Options without image show their text.
- **All kinds of options:** dropdowns, multiple selects and swatches. The images are independent of the swatches, which
  Magento uses for selecting a variant.
- **Accessibility:** if only the image is shown, the text of the option in the language of the store view is its
  alternative text.

Removing an image from an option keeps the file in `pub/media/catalog/attribute/option`.

## Configuration

Stores > Configuration > Infrangible Solutions > Attribute Option Images, per store view.

| Setting                           | Default        |
|-----------------------------------|----------------|
| General > Display                 | Image and Text |
| General > Maximum Height (Pixels) | 40             |

## Hyvä

Hyvä themes are supported without another module.

The styles are part of the styles of the theme, which have to be generated again after the installation:

```bash
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
```

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-eav-attribute-option-image
bin/magento module:enable Infrangible_EavAttributeOptionImage
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible EAV Attribute Option Image is licensed under the MIT License - see the LICENSE file for details.
