<?php
namespace Mcfriends\ContactForPrice\Plugin;

use Magento\Framework\Pricing\Render\PriceBox;
use Magento\Framework\View\LayoutInterface;
use Mcfriends\ContactForPrice\Helper\Data;
use Magento\Catalog\Pricing\Price\FinalPrice;
use Magento\Catalog\Model\Product;

class PriceBoxPlugin
{
    /**
     * @var Data
     */
    private $helper;

    /**
     * @var LayoutInterface
     */
    private $layout;

    /**
     * @param Data            $helper
     * @param LayoutInterface $layout
     */
    public function __construct(
        Data $helper,
        LayoutInterface $layout
    ) {
        $this->helper = $helper;
        $this->layout = $layout;
    }

    /**
     * @param PriceBox $subject
     * @param callable $proceed
     * @return string
     */
    public function aroundToHtml(PriceBox $subject, callable $proceed): string
    {
        if (!$this->helper->isEnabled()) {
            return $proceed();
        }

        try {
            $saleableItem = $subject->getSaleableItem();

            if (!$saleableItem || !($saleableItem instanceof Product)) {
                return $proceed();
            }

            // Use raw catalog price to avoid tax/currency conversion issues
            $price = (float)$saleableItem->getPrice();

            if ($price !== 0.0) {
                return $proceed();
            }

            // Also verify the final price is zero in case a special price overrides it
            $finalValue = (float)$saleableItem
                ->getPriceInfo()
                ->getPrice(FinalPrice::PRICE_CODE)
                ->getValue();

            if ($finalValue !== 0.0) {
                return $proceed();
            }

        } catch (\Exception $e) {
            return $proceed();
        }

        /** @var \Magento\Framework\View\Element\Template $block */
        $block = $this->layout->createBlock(
            \Magento\Framework\View\Element\Template::class,
            'contact_for_price_' . $saleableItem->getId() . '_' . uniqid(),
            [
                'data' => [
                    'template'         => 'Mcfriends_ContactForPrice::contact_price.phtml',
                    'label'            => $this->helper->getLabel(),
                    'hide_add_to_cart' => $this->helper->isHideAddToCart(),
                    'product'          => $saleableItem,
                ]
            ]
        );

        return $block->toHtml();
    }
}
