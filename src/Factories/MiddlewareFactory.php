<?php
class MiddlewareFactory
{
    public static function createPipeline(array $middlewares)
    {
        return new MiddlewarePipeline($middlewares);
    }
}
