<?php

/**
 * WARNING: Running tests will post and delete through the actual Twitter account when updating or saving VCR cassettes.
 */

declare(strict_types=1);

namespace Abraham\TwitterOAuth\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Abraham\TwitterOAuth\HttpClientInterface;
use Abraham\TwitterOAuth\TwitterOAuth;
use Abraham\TwitterOAuth\TwitterOAuthException;

class TwitterOAuthTest extends TestCase
{
    /** @var TwitterOAuth */
    protected $twitter;
    /** @var MockHttpClient */
    protected $mockClient;

    protected function setUp(): void
    {
        $this->mockClient = new MockHttpClient();
        $this->twitter = new TwitterOAuth(
            CONSUMER_KEY,
            CONSUMER_SECRET,
            ACCESS_TOKEN,
            ACCESS_TOKEN_SECRET,
            $this->mockClient,
        );
    }

    public function testGetUsersMe()
    {
        $this->mockClient->useFixture('testGetUsersMe');
        $user = $this->twitter->get('users/me', [
            'user.fields' => 'created_at',
        ]);
        $this->assertEquals(200, $this->twitter->getLastHttpCode());
        $this->assertObjectHasProperty('created_at', $user->data);
    }

    public function testApiVersion1Unsupported()
    {
        $this->expectException(TwitterOAuthException::class);
        $this->twitter->setApiVersion('1.1');
    }

    #[DataProvider('putBodyProvider')]
    public function testPutSendsParametersOnlyInBody(
        array $options,
        string $expectedBody,
    ) {
        $client = new class implements HttpClientInterface {
            public array $requests = [];

            public function request(
                string $url,
                string $method,
                array $headers,
                string $body,
                array $curlOptions,
            ): array {
                $this->requests[] = compact('url', 'method', 'body');
                return ['body' => '{}', 'headers' => [], 'httpCode' => 200];
            }
        };
        $twitter = new TwitterOAuth(
            CONSUMER_KEY,
            CONSUMER_SECRET,
            ACCESS_TOKEN,
            ACCESS_TOKEN_SECRET,
            $client,
        );
        $twitter->put(
            'lists/1',
            ['name' => 'new name', 'private' => false],
            $options,
        );
        $this->assertSame(
            [
                [
                    'url' => 'https://api.x.com/2/lists/1',
                    'method' => 'PUT',
                    'body' => $expectedBody,
                ],
            ],
            $client->requests,
        );
    }

    public static function putBodyProvider(): array
    {
        return [
            'json' => [[], '{"name":"new name","private":false}'],
            'form encoded' => [
                ['jsonPayload' => false],
                'name=new%20name&private=false',
            ],
        ];
    }
}
