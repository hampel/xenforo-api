<?php

declare(strict_types=1);

namespace Hampel\XenForo\Api\Tests\Fixture;

use Hampel\XenForo\Api\Endpoint\Endpoint;
use Hampel\XenForo\Api\Result\ApiResponse;
use Hampel\XenForo\Api\Upload;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * An add-on whose API wants the calling board named on every request.
 *
 * The shape is a real one: a licensing add-on that logs which board checked in, and
 * refuses a request that does not say. The board is per caller, so it lives on a copy made
 * by forBoard() rather than on the instance Client::endpoint() shares - and an unidentified
 * instance sends nothing extra.
 *
 * Each helper is re-exposed publicly so the test can prove the hook covers all six.
 */
final class BoardIdentified extends Endpoint
{
    private ?string $boardUrl = null;

    public function forBoard(string $boardUrl): static
    {
        $endpoint = clone $this;
        $endpoint->boardUrl = $boardUrl;

        return $endpoint;
    }

    protected function prepareRequest(RequestInterface $request): RequestInterface
    {
        return $this->boardUrl === null ? $request : $request->withHeader('X-Board-Url', $this->boardUrl);
    }

    public function get(): ApiResponse
    {
        return $this->apiGet('licensing/check', ['product' => 7]);
    }

    public function post(): ApiResponse
    {
        return $this->apiPost('licensing/activate', ['key' => 'abc']);
    }

    public function put(): ApiResponse
    {
        return $this->apiPut('licensing/7', ['note' => 'x']);
    }

    public function raw(): ResponseInterface
    {
        return $this->apiGetRaw('licensing/7/download');
    }

    public function upload(): ApiResponse
    {
        return $this->apiUpload('licensing/7/proof', ['note' => 'x'], ['file' => Upload::fromString('x', 'proof.txt')]);
    }

    public function delete(): ApiResponse
    {
        return $this->apiDelete('licensing/7', ['reason' => 'gone'], ['note' => 'x']);
    }
}
