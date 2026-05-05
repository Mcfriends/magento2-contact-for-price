<?php
namespace Mcfriends\ContactForPrice\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    const XML_PATH_ENABLED         = 'contact_for_price/general/enabled';
    const XML_PATH_LABEL           = 'contact_for_price/general/label';
    const XML_PATH_HIDE_ADD_TO_CART = 'contact_for_price/general/hide_add_to_cart';

    /**
     * @param Context $context
     */
    public function __construct(Context $context)
    {
        parent::__construct($context);
    }

    /**
     * Check if the module is enabled.
     *
     * @param null|int|string $storeId
     * @return bool
     */
    public function isEnabled($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get the label to display in place of the price.
     *
     * @param null|int|string $storeId
     * @return string
     */
    public function getLabel($storeId = null): string
    {
        $label = $this->scopeConfig->getValue(
            self::XML_PATH_LABEL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $label ?: 'Contact for Price';
    }

    /**
     * Check if the Add to Cart button should be hidden.
     *
     * @param null|int|string $storeId
     * @return bool
     */
    public function isHideAddToCart($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_HIDE_ADD_TO_CART,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
