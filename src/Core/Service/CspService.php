<?php
/**
 * Mirasvit
 *
 * This source file is subject to the Mirasvit Software License, which is available at https://mirasvit.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to http://www.magentocommerce.com for more information.
 *
 * @category  Mirasvit
 * @package   mirasvit/module-core
 * @version   1.4.47
 * @copyright Copyright (C) 2025 Mirasvit (https://mirasvit.com/)
 */


declare(strict_types=1);

namespace Mirasvit\Core\Service;

use Magento\Framework\App\ObjectManager;

class CspService
{
    public static function getObjectManager()
    {
        return ObjectManager::getInstance();
    }

    public function getHtmlRenderer(): ?object
    {
        if (class_exists('Magento\Framework\View\Helper\SecureHtmlRenderer')) {
            return self::getObjectManager()
                ->create(\Magento\Framework\View\Helper\SecureHtmlRenderer::class);
        }
        return null;
    }

    /**
     * The request's CSP nonce, or null when the platform has no CSP support.
     *
     * Resolved with get(), never create(): CspNonceProvider memoises one nonce per instance and
     * registers it with the DynamicCollector, so a fresh instance mints a fresh nonce and appends
     * another 'nonce-...' source to the script-src header. Every caller must share one instance,
     * or the header grows by one nonce per inline script rendered.
     */
    public static function getNonce(): ?string
    {
        if (class_exists('Magento\Csp\Helper\CspNonceProvider')) {
            return self::getObjectManager()
                ->get(\Magento\Csp\Helper\CspNonceProvider::class)->generateNonce();
        }
        return null;
    }
}
