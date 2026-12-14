<?php

declare(strict_types=1);

namespace Klsoft\Yii3Swoole;

use Swoole\Http\Request;
use Swoole\Http\Response;
use Throwable;
use Yiisoft\Di\StateResetter;
use Yiisoft\ErrorHandler\Middleware\ErrorCatcher;
use Yiisoft\Yii\Http\Application;
use Yiisoft\Yii\Http\Handler\ThrowableHandler;

/** @api */
readonly class SwooleRequestHandler implements SwooleRequestHandlerInterface
{
    public function __construct(
        private Application                   $application,
        private PsrRequestConverterInterface  $psrRequestConverter,
        private PsrResponseConverterInterface $psrResponseConverter,
        private ErrorCatcher                  $errorCatcher,
        private StateResetter                 $stateResetter,
    ) {}

    #[\Override]
    public function onRequest(Request $request, Response $response): void
    {
        $serverRequest = $this->psrRequestConverter->from($request);
        try {
            $psrResponse = $this->application->handle($serverRequest);
            $this->psrResponseConverter->emit($response, $psrResponse);
        } catch (Throwable $throwable) {
            $handler = new ThrowableHandler($throwable);
            $psrResponse = $this->errorCatcher->process($serverRequest, $handler);
            $this->psrResponseConverter->emit($response, $psrResponse);
        }
        $this->application->afterEmit($psrResponse);
        $this->stateResetter->reset();
    }
}
