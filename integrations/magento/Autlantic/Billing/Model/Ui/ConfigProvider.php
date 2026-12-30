<?php

declare(strict_types=1);

namespace Autlantic\Magento\Model\Ui;

use Autlantic\Billing\Settlement;
use Autlantic\Magento\Helper\Config;
use Autlantic\Magento\Helper\OrderMeta;
use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Store\Model\StoreManagerInterface;

final class ConfigProvider implements ConfigProviderInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly StoreManagerInterface $storeManager,
    ) {
    }

    public function getConfig(): array
    {
        $store = $this->storeManager->getStore();
        $storeId = (int) $store->getId();
        $currency = (string) $store->getCurrentCurrencyCode();
        $token = OrderMeta::currencyCodeSupported($currency)
            ? Settlement::settlementTokenForStoreCurrency($currency)
            : Settlement::TOKEN_USDC;
        $title = trim($this->config->getTitle($storeId));
        if ($title === '' || $title === 'USDC (Autlantic)' || $title === 'EURC (Autlantic)') {
            $title = $token . ' (Autlantic)';
        }

        return [
            'payment' => [
                'autlantic' => [
                    'title' => $title,
                    'description' => __('Pay with %1 on Base. You will connect a wallet on Autlantic checkout.', $token)->render(),
                    'isActive' => $this->config->isActive($storeId),
                ],
            ],
        ];
    }
}
