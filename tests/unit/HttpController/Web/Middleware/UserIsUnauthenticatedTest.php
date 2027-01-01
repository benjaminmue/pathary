<?php declare(strict_types=1);

namespace Tests\Unit\Movary\HttpController\Web\Middleware;

use Movary\Domain\User\Service\Authentication;
use Movary\HttpController\Web\Middleware\UserIsUnauthenticated;
use Movary\Service\ApplicationUrlService;
use Movary\Service\ServerSettings;
use Movary\ValueObject\Http\Request;
use Movary\ValueObject\Http\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[CoversClass(UserIsUnauthenticated::class)]
class UserIsUnauthenticatedTest extends TestCase
{
    public function testAnonymousRequestPasses() : void
    {
        self::assertNull($this->invoke(isAuthenticated: false, applicationUrl: null));
    }

    #[TestWith([null, '/'])]
    #[TestWith(['https://pathary.example', 'https://pathary.example'])]
    public function testLoggedInUserIsSentToHomePage(?string $applicationUrl, string $expectedLocation) : void
    {
        $response = $this->invoke(isAuthenticated: true, applicationUrl: $applicationUrl);

        self::assertNotNull($response);
        self::assertSame(303, $response->getStatusCode()->getCode());
        self::assertSame(['Location: ' . $expectedLocation], array_map('strval', $response->getHeaders()));
    }

    private function invoke(bool $isAuthenticated, ?string $applicationUrl) : ?Response
    {
        $authentication = $this->createStub(Authentication::class);
        $authentication->method('isUserAuthenticatedWithCookie')->willReturn($isAuthenticated);

        $serverSettings = $this->createStub(ServerSettings::class);
        $serverSettings->method('getApplicationUrl')->willReturn($applicationUrl);

        $subject = new UserIsUnauthenticated($authentication, new ApplicationUrlService($serverSettings));

        return $subject($this->createStub(Request::class));
    }
}
