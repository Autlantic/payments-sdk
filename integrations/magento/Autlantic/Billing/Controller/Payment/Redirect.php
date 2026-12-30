<?php

declare(strict_types=1);

namespace Autlantic\Magento\Controller\Payment;

use Autlantic\Billing\AutlanticBillingException;
use Autlantic\Magento\Helper\CheckoutErrors;
use Autlantic\Magento\Helper\ClientFactory;
use Autlantic\Magento\Helper\Config;
use Autlantic\Magento\Helper\OrderIndex;
use Autlantic\Magento\Helper\OrderMatch;
use Autlantic\Magento\Helper\OrderMeta;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Sales\Api\OrderRepositoryInterface;

class Redirect implements HttpGetActionInterface
{
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly ClientFactory $clientFactory,
        private readonly Config $config,
        private readonly OrderIndex $orderIndex,
        private readonly CheckoutErrors $checkoutErrors,
        private readonly RedirectFactory $redirectFactory,
        private readonly ManagerInterface $messageManager,
    ) {
    }

    public function execute()
    {
        $redirect = $this->redirectFactory->create();
        $orderId = (int) $this->checkoutSession->getLastOrderId();
        if ($orderId <= 0) {
            $this->messageManager->addErrorMessage(__('Order not found.'));

            return $redirect->setPath('checkout/cart');
        }

        $order = $this->orderRepository->get($orderId);
        $storeId = (int) $order->getStoreId();

        if (!OrderMeta::currencySupported($order)) {
            $this->messageManager->addErrorMessage(__('Autlantic Billing supports USD, USDC, EUR, or EURC.'));

            return $redirect->setPath('checkout/cart');
        }

        $amount = OrderMeta::amountUsdc($order);
        if ($amount <= 0) {
            $this->messageManager->addErrorMessage(__('Order total must be greater than zero.'));

            return $redirect->setPath('checkout/cart');
        }

        $existingLinkId = OrderMeta::get($order, OrderMeta::PAYMENT_LINK_ID);
        $existingUrl = OrderMeta::get($order, OrderMeta::PAYMENT_LINK_URL);
        if ($existingUrl === '') {
            $existingUrl = OrderMeta::get($order, OrderMeta::CHECKOUT_URL);
        }
        $storedAmount = OrderMeta::get($order, OrderMeta::LINK_AMOUNT);
        $amountUnchanged = $storedAmount !== ''
            && OrderMatch::amountMatches((float) $storedAmount, $amount);
        $token = OrderMeta::settlementToken($order);
        $storedToken = OrderMeta::get($order, OrderMeta::SETTLEMENT_TOKEN);
        $tokenUnchanged = $storedToken === $token
            || ($storedToken === '' && $token === \Autlantic\Billing\Settlement::TOKEN_USDC);

        if ($existingLinkId !== ''
            && $existingUrl !== ''
            && $amountUnchanged
            && $tokenUnchanged
            && !$order->hasInvoices()
        ) {
            $this->clientFactory->log(
                sprintf('Reusing payment link %s for order %s', $existingLinkId, $order->getIncrementId()),
                $storeId,
            );

            return $redirect->setUrl($existingUrl);
        }

        try {
            $billing = $this->clientFactory->create($storeId);

            if ($existingLinkId !== '') {
                try {
                    $billing->disablePaymentLink($existingLinkId);
                    $this->clientFactory->log(
                        sprintf('Disabled previous payment link %s', $existingLinkId),
                        $storeId,
                    );
                } catch (AutlanticBillingException $e) {
                    $this->clientFactory->log('disablePaymentLink: ' . $e->getMessage(), $storeId);
                }
            }

            $merchantRefPrefix = 'm2_' . $order->getIncrementId();
            $successUrl = $order->getStore()->getUrl('checkout/onepage/success');
            $cancelUrl = $order->getStore()->getUrl('checkout/cart');

            $body = [
                'amountUsdc' => $amount,
                'settlementToken' => $token,
                'merchantRefPrefix' => $merchantRefPrefix,
                'description' => sprintf('Magento order #%s', $order->getIncrementId()),
                'maxUses' => 1,
                'successUrl' => $successUrl,
                'cancelUrl' => $cancelUrl,
                'collectEmail' => true,
                'metadata' => [
                    'm2_order_id' => (string) $order->getEntityId(),
                    'm2_increment_id' => (string) $order->getIncrementId(),
                    'm2_store_id' => (string) $storeId,
                    'm2_store' => $order->getStore()->getBaseUrl(),
                ],
            ];

            $payout = $this->config->getPayoutAddress($storeId);
            if ($payout !== '') {
                $body['payoutAddressEvm'] = $payout;
            }

            $created = $billing->createPaymentLink($body);
            $paymentLink = is_array($created['paymentLink'] ?? null) ? $created['paymentLink'] : [];
            $url = (string) ($created['url'] ?? '');
            $linkId = (string) ($paymentLink['id'] ?? '');
            if ($url === '' || $linkId === '') {
                throw new AutlanticBillingException('Payment link response missing url or id', 'api_error');
            }

            OrderMeta::set($order, OrderMeta::PAYMENT_LINK_ID, $linkId);
            OrderMeta::set($order, OrderMeta::PAYMENT_LINK_URL, $url);
            OrderMeta::set($order, OrderMeta::CHECKOUT_URL, $url);
            OrderMeta::set($order, OrderMeta::MERCHANT_REF, $merchantRefPrefix);
            OrderMeta::set($order, OrderMeta::MODE, $billing->mode);
            OrderMeta::set($order, OrderMeta::LINK_AMOUNT, (string) $amount);
            OrderMeta::set($order, OrderMeta::SETTLEMENT_TOKEN, $token);
            $this->orderIndex->remember('payment_link', $linkId, (int) $order->getEntityId());

            $order->setState(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT);
            $pendingStatus = $order->getConfig()->getStateDefaultStatus(
                \Magento\Sales\Model\Order::STATE_PENDING_PAYMENT,
            );
            $order->setStatus($pendingStatus ?: 'pending');
            $order->addCommentToStatusHistory(__('Awaiting %1 payment via Autlantic checkout.', $token));
            $this->orderRepository->save($order);

            $this->checkoutErrors->clear();
            $this->clientFactory->log(
                sprintf('Created payment link %s for order %s', $linkId, $order->getIncrementId()),
                $storeId,
            );

            return $redirect->setUrl($url);
        } catch (\Throwable $e) {
            $this->checkoutErrors->recordException($e);
            $this->clientFactory->log('Redirect failed: ' . $e->getMessage(), $storeId);
            $this->messageManager->addErrorMessage(
                __('Autlantic payment failed. Please try again or contact the store.'),
            );

            return $redirect->setPath('checkout/cart');
        }
    }
}
