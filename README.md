<p align="center"><a href="https://www.concept24.ro" target="_blank"><img src="https://www.concept24.ro/images/settings/cRMRwgu8VIrFOtTQYJbAOzRkhV8jdMOL8Yy7qQcJ.png" width="400" alt="C24 CMS"></a></p>

# Product Attribute

A Laravel Nova field for setting the values of an attribute on a product. It suggests the existing values and creates the ones that are missing.

> Part of the **C24CMS** e-commerce platform. The field works with the platform's own models and tables (listed under *Requirements*), so it is not a general purpose field.

## Requirements

| | Versions |
|---|---|
| PHP | 8.2 or newer |
| Laravel | 11 – 13 |
| Laravel Nova | 4 and 5 |
| Platform models | `App\Modules\Catalog\Models\Attribute`, `AttributeValue`, `ProductAttributeModel` |

## Installation

```bash
composer require concept24/product-attribute
```

The service provider is discovered automatically; there is nothing to publish.

## Usage

One field for each attribute. The name of the field attribute must end with the id of the product attribute, because that is how the field knows what to save:

```php
use Concept24\ProductAttribute\ProductAttribute;

foreach ($attributes as $item) {
    $fields[] = ProductAttribute::make($item->name, "product_attribute_{$item->id}")
        ->options($model, $item);   // the product and the attribute
}
```

Load `values` and `attribute_group` on the attributes before the loop. If the attribute has a group, the label becomes „Attribute (Group)”.

## How saving works

For each value typed by the user, the field looks for an existing value of the attribute with the same slug. If there is none, it creates one, with the same text in every language from `config('translatable.locales')`.

## Versions

| Version | Changes |
|---|---|
| 3.0.2 | Works on both Nova 4 and Nova 5 |
| 3.0.1 | Laravel 13; Nova 5 only |

## License

MIT
