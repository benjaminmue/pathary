<?php declare(strict_types=1);

namespace Tests\Unit\Movary\HttpController\Api\Middleware;

use Movary\Domain\User\Service\Authentication;
use Movary\HttpController\Api\Middleware\RejectCrossSiteCookieRequest;
use Movary\ValueObject\Http\Request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(RejectCrossSiteCookieRequest::class)]
class RejectCrossSiteCookieRequestTest extends TestCase
{
    private array $serverBackup;

    protected function setUp() : void
    {
        $this->serverBackup = $_SERVER;
        unset($_SERVER['HTTP_SEC_FETCH_SITE']);
    }

    protected function tearDown() : void
    {
        $_SERVER = $this->serverBackup;
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function foreignFetchSiteProvider() : iterable
    {
        yield 'sibling subdomain' => ['same-site'];
        yield 'other site' => ['cross-site'];
        yield 'upper case' => ['CROSS-SITE'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unsafeMethodProvider() : iterable
    {
        yield 'POST' => ['POST'];
        yield 'PUT' => ['PUT'];
        yield 'DELETE' => ['DELETE'];
        yield 'PATCH' => ['PATCH'];
    }

    #[DataProvider('foreignFetchSiteProvider')]
    public function testCookieWriteFromForeignOriginIsForbidden(string $fetchSite) : void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['HTTP_SEC_FETCH_SITE'] = $fetchSite;

        self::assertSame(403, $this->subject(hasCookie: true)($this->createStub(Request::class))?->getStatusCode()->getCode());
    }

    #[DataProvider('unsafeMethodProvider')]
    public function testEveryUnsafeMethodIsChecked(string $method) : void
    {
        $_SERVER['REQUEST_METHOD'] = $method;
        $_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-site';

        self::assertSame(403, $this->subject(hasCookie: true)($this->createStub(Request::class))?->getStatusCode()->getCode());
    }

    public function testCookieWriteFromOwnOriginPasses() : void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-origin';

        self::assertNull($this->subject(hasCookie: true)($this->createStub(Request::class)));
    }

    public function testCookieWriteWithoutFetchMetadataPasses() : void
    {
        // Non-browser clients do not send Sec-Fetch-Site and cannot be forged by a web page.
        $_SERVER['REQUEST_METHOD'] = 'POST';

        self::assertNull($this->subject(hasCookie: true)($this->createStub(Request::class)));
    }

    public function testTokenClientWithoutCookieIsNotAffected() : void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';

        self::assertNull($this->subject(hasCookie: false)($this->createStub(Request::class)));
    }

    public function testSafeMethodWithCookieFromForeignOriginPasses() : void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';

        self::assertNull($this->subject(hasCookie: true)($this->createStub(Request::class)));
    }

    private function subject(bool $hasCookie) : RejectCrossSiteCookieRequest
    {
        $authentication = $this->createStub(Authentication::class);
        $authentication->method('hasAuthenticationCookie')->willReturn($hasCookie);

        return new RejectCrossSiteCookieRequest($authentication);
    }
}
