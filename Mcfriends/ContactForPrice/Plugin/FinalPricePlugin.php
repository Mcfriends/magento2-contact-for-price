<?php
namespace Mcfriends\ContactForPrice\Plugin;

use Magento\Catalog\Pricing\Price\FinalPrice;
use Mcfriends\ContactForPrice\Helper\Data;

class FinalPricePlugin
{
    /**
     * @var Data
     */
    private $helper;

    /**
     * @param Data $helper
     */
    public function __construct(Data $helper)
    {
        $this->helper = $helper;
    }

    /**
     * After getValue: if the module is enabled and the price is 0, return null
     * so downstream renderers know not to show a numeric price.
     *
     * @param FinalPrice $subject
     * @param float|null $result
     * @return float|null
     */
    public function afterGetValue(FinalPrice $subject, $result)
    {
        if (!$this->helper->isEnabled()) {
            return $result;
        }

        if ($result === null || (float)$result === 0.0) {
            return null;
        }

        return $result;
    }
}
