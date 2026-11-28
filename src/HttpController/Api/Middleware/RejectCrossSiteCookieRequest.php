<?php declare(strict_types=1);

namespace Movary\HttpController\Api\Middleware;

use Movary\Domain\User\Service\Authentication;
use Movary\Util\Json;
use Movary\ValueObject\Http\Header;
use Movary\ValueObject\Http\Request;
use Movary\ValueObject\Http\Response;
use Movary\ValueObject\Http\StatusCode;

/**
 * The API accepts the browser's login cookie as well as X-Movary-Token. With the
 * cookie, a state-changing call needs proof that it comes from Pathary's own pages:
 * SameSite=Lax keeps the cookie off cross-site POSTs, but not off requests from a
 * sibling subdomain (same site, different origin).
 *
 * Browsers label every request with Sec-Fetch-Site, which page scripts cannot set.
 * Anything other than same-origin is refused. Requests without the header (API
 * clients, scripts, webhooks) and requests without the cookie (token clients) are
 * not affected.
 *
 * Registered by RouterService for every API route.
 */
class RejectCrossSiteCookieRequest implements MiddlewareInterface
{
    private const array SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    // "none" is a user-initiated navigation (address bar, bookmark), never a page script.
    private const array ALLOWED_FETCH_SITES = ['same-origin', 'none'];

    public function __construct(
        private readonly Authentication $authenticationService,
    ) {
    }

    // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
    public function __invoke(Request $request) : ?Response
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if (in_array($method, self::SAFE_METHODS, true) === true) {
            return null;
        }

        if ($this->authenticationService->hasAuthenticationCookie() === false) {
            return null;
        }

        $fetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? null;
        if ($fetchSite === null || in_array(strtolower($fetchSite), self::ALLOWED_FETCH_SITES, true) === true) {
            return null;
        }

        return Response::create(
            StatusCode::createForbidden(),
            Json::encode(['error' => 'Cross-origin requests with the login cookie are not allowed, use X-Movary-Token']),
            [Header::createContentTypeJson()],
        );
    }
}
