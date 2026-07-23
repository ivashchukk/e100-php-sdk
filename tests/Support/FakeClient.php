<?php

declare(strict_types=1);

namespace E100\Sdk\Tests\Support;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class FakeClient implements ClientInterface
{
    /** @var list<ResponseInterface|\Throwable> */
    private array $queue;

    /** @var list<RequestInterface> */
    public array $requests = [];

    public function __construct(ResponseInterface|\Throwable ...$queue)
    {
        $this->queue = array_values($queue);
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;
        $next = array_shift($this->queue);
        if ($next instanceof \Throwable) {
            throw $next;
        }
        if (!$next instanceof ResponseInterface) {
            throw new \LogicException('No fake response is queued.');
        }

        return $next;
    }

    public function lastRequest(): RequestInterface
    {
        if ([] === $this->requests) {
            throw new \LogicException('No request has been sent.');
        }

        return $this->requests[count($this->requests) - 1];
    }
}
